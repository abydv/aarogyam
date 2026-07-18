<?php
namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\ServiceModel;
use App\Models\DoctorModel;
use Config\Services;

class Appointment extends BaseController
{
    public function book()
    {
        $sm = new ServiceModel();
        $dm = new DoctorModel();
        return view('appointment/book', [
            'title' => lang('App.nav.book'),
            'services' => $sm->where('is_active',1)->findAll(),
            'doctors' => $dm->where('is_active',1)->findAll(),
            'prefill_service' => (int) $this->request->getGet('service'),
        ]);
    }

    public function submit()
    {
        $rules = [
            'name' => 'required',
            'email' => 'required|valid_email',
            'phone' => 'required',
            'service_id' => 'required|integer',
            'appointment_date' => 'required',
            'appointment_time' => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $sm = new ServiceModel();
        $service = $sm->find((int) $this->request->getPost('service_id'));
        $data = [
            'user_id' => session()->get('user_id'),
            'service_id' => $service['id'] ?? null,
            'doctor_id' => (int) $this->request->getPost('doctor_id') ?: null,
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'appointment_date' => $this->request->getPost('appointment_date'),
            'appointment_time' => $this->request->getPost('appointment_time'),
            'notes' => $this->request->getPost('notes'),
            'amount' => (float) ($service['price'] ?? 0),
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ];
        $am = new AppointmentModel();
        $id = $am->insert($data);

        // Fire admin email (best-effort)
        try {
            $email = Services::email();
            $email->setFrom(env('email.fromEmail','noreply@example.com'), env('email.fromName','Aarogyam'));
            $email->setTo(env('email.adminEmail','admin@example.com'));
            $email->setSubject('New appointment booking #'.$id);
            $email->setMessage(view('emails/appointment_admin', array_merge($data, ['id'=>$id, 'service'=>$service])));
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
        $service = (new ServiceModel())->find($appt['service_id']);
        return view('appointment/success', [
            'title' => 'Booking Confirmed',
            'appointment' => $appt,
            'service' => $service,
            'razorpay_key' => env('razorpay.keyId'),
        ]);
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
