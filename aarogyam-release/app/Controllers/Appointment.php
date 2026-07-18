<?php
namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\AppointmentServiceModel;
use App\Models\ServiceModel;
use App\Models\DoctorModel;
use App\Models\CouponModel;
use App\Models\WorkingHourModel;
use App\Models\HolidayModel;
use Config\Services;

class Appointment extends BaseController
{
    public function book()
    {
        if (! setting('booking.enabled','1')) {
            return view('appointment/disabled', ['seo_title' => 'Booking Currently Closed']);
        }
        return view('appointment/book', [
            'seo_title' => lang('App.nav.book') . ' · ' . setting('site.name'),
            'seo_desc' => 'Book your Panchkarma or naturopathy consultation online at Kesav Aarogyam.',
            'services' => (new ServiceModel())->where('is_active',1)->findAll(),
            'doctors'  => (new DoctorModel())->where('is_active',1)->findAll(),
            'prefill_service' => (int) $this->request->getGet('service'),
            'advance_days' => (int) setting('booking.advance_days','60'),
            'min_notice_hours' => (int) setting('booking.min_notice_hours','2'),
            'consultation_fee' => (float) setting('booking.consultation_fee','500'),
            'tax_percent' => (float) setting('booking.tax_percent','0'),
        ]);
    }

    public function slots()
    {
        $date = (string) $this->request->getPost('date');
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return $this->response->setJSON(['slots'=>[]]);
        $holiday = (new HolidayModel())->where('date', $date)->first();
        if ($holiday) return $this->response->setJSON(['slots'=>[], 'reason' => 'Holiday: '.$holiday['reason']]);
        return $this->response->setJSON(['slots' => (new WorkingHourModel())->slotsForDate($date)]);
    }

    public function checkCoupon()
    {
        $code = (string) $this->request->getPost('code');
        $svc  = (array)  $this->request->getPost('service_ids');
        $subtotal = (float) $this->request->getPost('subtotal');
        $r = (new CouponModel())->apply($code, $subtotal, array_map('intval',$svc));
        return $this->response->setJSON($r);
    }

    public function submit()
    {
        $rules = [
            'name' => 'required',
            'email' => 'required|valid_email',
            'phone' => 'required',
            'service_ids' => 'required',
            'appointment_date' => 'required',
            'appointment_time' => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        // Validate services
        $serviceIds = array_map('intval', (array) $this->request->getPost('service_ids'));
        $serviceIds = array_values(array_unique(array_filter($serviceIds)));
        if (empty($serviceIds)) {
            return redirect()->back()->withInput()->with('error', 'Please select at least one therapy.');
        }
        $sm = new ServiceModel();
        $services = $sm->whereIn('id', $serviceIds)->findAll();
        $subtotal = array_sum(array_map(fn($s) => (float)$s['price'], $services));

        // Coupon
        $couponCode = strtoupper(trim((string) $this->request->getPost('coupon_code')));
        $discount = 0.0;
        if ($couponCode !== '') {
            $r = (new CouponModel())->apply($couponCode, $subtotal, $serviceIds);
            if ($r['ok']) $discount = (float) $r['discount'];
            else $couponCode = '';
        }
        $taxPercent = (float) setting('booking.tax_percent','0');
        $taxable = max(0, $subtotal - $discount);
        $tax = round($taxable * $taxPercent / 100, 2);
        $total = round($taxable + $tax, 2);

        // Enforce online-payment-only policy — no COD
        $requirePayment = (bool) (int) setting('booking.require_payment','1');

        $data = [
            'user_id' => session()->get('user_id'),
            'service_id' => $serviceIds[0] ?? null,     // legacy single-service link
            'doctor_id'  => (int) $this->request->getPost('doctor_id') ?: null,
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'appointment_date' => $this->request->getPost('appointment_date'),
            'appointment_time' => $this->request->getPost('appointment_time'),
            'notes' => $this->request->getPost('notes'),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'coupon_code' => $couponCode ?: null,
            'amount' => $total,
            'status' => 'pending',
            'payment_status' => $requirePayment ? 'unpaid' : 'pay_on_arrival',
        ];
        $am = new AppointmentModel();
        $id = $am->insert($data);

        // Junction rows
        $asm = new AppointmentServiceModel();
        foreach ($services as $s) $asm->insert(['appointment_id'=>$id, 'service_id'=>$s['id'], 'price'=>$s['price']]);

        // Auto-generate bill / invoice
        if (setting('invoice.enabled','1') === '1') {
            $bm = new \App\Models\BillModel();
            $items = array_map(fn($s) => [
                'name'  => $s['title_en'],
                'qty'   => 1,
                'price' => (float) $s['price'],
                'amount'=> (float) $s['price'],
            ], $services);
            $bm->insert([
                'appointment_id' => $id,
                'user_id' => session()->get('user_id'),
                'invoice_number' => $bm->nextNumber(),
                'issued_date' => date('Y-m-d'),
                'bill_to_name'    => $data['name'],
                'bill_to_email'   => $data['email'],
                'bill_to_phone'   => $data['phone'],
                'bill_to_address' => '',
                'items_json' => json_encode($items),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'coupon_code' => $couponCode ?: null,
                'tax_percent' => $taxPercent,
                'tax_amount' => $tax,
                'total' => $total,
                'notes' => 'Booked on ' . date('d M Y H:i'),
                'terms' => setting('invoice.terms',''),
                'status' => 'unpaid',
            ]);
        }

        // If coupon applied — increment usage
        if ($couponCode) {
            $db = \Config\Database::connect();
            $db->query('UPDATE coupons SET uses_count = uses_count + 1 WHERE code = ?', [$couponCode]);
        }

        // Send admin email (best-effort)
        try {
            $email = Services::email();
            $email->setFrom(env('email.fromEmail','noreply@example.com'), env('email.fromName','Aarogyam'));
            $email->setTo(env('email.adminEmail','admin@example.com'));
            $email->setSubject('New appointment booking #'.$id);
            $email->setMessage(view('emails/appointment_admin', array_merge($data, ['id'=>$id, 'services'=>$services, 'tax'=>$tax])));
            $email->send();
        } catch (\Throwable $e) { log_message('error', $e->getMessage()); }

        return redirect()->to('/appointment/success/'.$id);
    }

    public function success(int $id)
    {
        $am = new AppointmentModel();
        $appt = $am->find($id);
        if (! $appt || $appt['user_id'] != session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $db = \Config\Database::connect();
        $services = $db->table('appointment_services aps')
            ->select('aps.*, s.title_en, s.title_hi, s.slug')
            ->join('services s','s.id = aps.service_id','left')
            ->where('aps.appointment_id',$id)->get()->getResultArray();
        $bill = $db->table('bills')->where('appointment_id',$id)->get()->getRowArray();
        return view('appointment/success', [
            'seo_title' => 'Booking Confirmed #'.$id,
            'appointment' => $appt,
            'services' => $services,
            'bill' => $bill,
            'razorpay_key' => env('razorpay.keyId'),
            'require_payment' => (bool)(int) setting('booking.require_payment','1'),
            'terms' => setting_lang('booking.terms'),
            'gateways' => $this->availableGateways(),
        ]);
    }

    private function availableGateways(): array
    {
        $out = [];
        if (setting('payment.razorpay.enabled','1') === '1') $out[] = 'razorpay';
        if (setting('payment.phonepe.enabled','0') === '1') $out[] = 'phonepe';
        if (empty($out)) $out = ['razorpay'];
        return $out;
    }

    public function cancel(int $id)
    {
        $am = new AppointmentModel();
        $appt = $am->find($id);
        if ($appt && $appt['user_id'] == session()->get('user_id')) {
            $am->update($id, ['status' => 'cancelled']);
        }
        return redirect()->to('/dashboard/appointments')->with('success','Appointment cancelled.');
    }
}
