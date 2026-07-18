<?php
namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\PaymentModel;
use App\Models\BillModel;
use Razorpay\Api\Api;

class Payment extends BaseController
{
    /**
     * POST /payment/create
     * Body: appointment_id, gateway (razorpay|phonepe)
     */
    public function create()
    {
        $appointmentId = (int) $this->request->getPost('appointment_id');
        $gateway = (string) $this->request->getPost('gateway') ?: setting('payment.default_gateway','razorpay');

        $am = new AppointmentModel();
        $appt = $am->find($appointmentId);
        if (! $appt || $appt['user_id'] != session()->get('user_id')) {
            return $this->response->setJSON(['error' => 'Invalid appointment'])->setStatusCode(400);
        }
        $amount = (int) round(((float) $appt['amount']) * 100);
        if ($amount <= 0) $amount = (int) round(((float) setting('booking.consultation_fee','500')) * 100);

        if ($gateway === 'phonepe') return $this->createPhonePe($appt, $amount);
        return $this->createRazorpay($appt, $amount);
    }

    private function createRazorpay(array $appt, int $amount)
    {
        if (setting('payment.razorpay.enabled','1') !== '1') {
            return $this->response->setJSON(['error'=>'Razorpay disabled'])->setStatusCode(400);
        }
        try {
            $api = new Api(env('razorpay.keyId'), env('razorpay.keySecret'));
            $order = $api->order->create([
                'receipt' => 'appt_'.$appt['id'],
                'amount' => $amount,
                'currency' => env('razorpay.currency','INR'),
                'notes' => ['appointment_id'=>(string)$appt['id']],
            ]);
            (new AppointmentModel())->update($appt['id'], ['razorpay_order_id'=>$order['id']]);
            (new PaymentModel())->insert([
                'appointment_id'=>$appt['id'],'user_id'=>session()->get('user_id'),
                'amount'=>$amount/100,'currency'=>env('razorpay.currency','INR'),
                'method'=>'razorpay','razorpay_order_id'=>$order['id'],'status'=>'created',
            ]);
            return $this->response->setJSON([
                'gateway' => 'razorpay',
                'order_id' => $order['id'],
                'amount' => $amount,
                'currency' => env('razorpay.currency','INR'),
                'key' => env('razorpay.keyId'),
                'name' => setting('site.name','Kesav Aarogyam'),
                'description' => 'Appointment #'.$appt['id'],
                'prefill' => ['name'=>$appt['name'],'email'=>$appt['email'],'contact'=>$appt['phone']],
            ]);
        } catch (\Throwable $e) {
            log_message('error', $e->getMessage());
            return $this->response->setJSON(['error'=>$e->getMessage()])->setStatusCode(500);
        }
    }

    private function createPhonePe(array $appt, int $amount)
    {
        if (setting('payment.phonepe.enabled','0') !== '1') {
            return $this->response->setJSON(['error'=>'PhonePe disabled'])->setStatusCode(400);
        }
        $merchantId = setting('payment.phonepe.merchant_id');
        $saltKey    = setting('payment.phonepe.salt_key');
        $saltIndex  = (int) setting('payment.phonepe.salt_index','1');
        $envMode    = setting('payment.phonepe.env','UAT');
        if (! $merchantId || ! $saltKey) {
            return $this->response->setJSON(['error'=>'PhonePe not configured. Set merchant_id & salt_key in Admin → Settings → Payment.'])->setStatusCode(500);
        }
        $baseUrl = $envMode === 'PROD'
            ? 'https://api.phonepe.com/apis/hermes'
            : 'https://api-preprod.phonepe.com/apis/pg-sandbox';

        $txnId = 'AAR' . $appt['id'] . 'T' . time();
        $payload = [
            'merchantId' => $merchantId,
            'merchantTransactionId' => $txnId,
            'merchantUserId' => 'USR' . $appt['user_id'],
            'amount' => $amount,
            'redirectUrl' => site_url('payment/phonepe/callback/'.$appt['id']),
            'redirectMode' => 'POST',
            'callbackUrl'  => site_url('payment/phonepe/callback/'.$appt['id']),
            'mobileNumber' => preg_replace('/\D/','',$appt['phone']) ?: '9999999999',
            'paymentInstrument' => ['type' => 'PAY_PAGE'],
        ];
        $b64 = base64_encode(json_encode($payload));
        $path = '/pg/v1/pay';
        $sig  = hash('sha256', $b64 . $path . $saltKey) . '###' . $saltIndex;

        $ch = curl_init($baseUrl . $path);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode(['request'=>$b64]),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json','accept: application/json','X-VERIFY: '.$sig],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
        ]);
        $resp = curl_exec($ch);
        $err  = curl_error($ch);
        curl_close($ch);
        $data = json_decode($resp, true);

        if (!$data || empty($data['success'])) {
            log_message('error', 'PhonePe create failed: ' . $resp . ' err='.$err);
            return $this->response->setJSON(['error'=>'PhonePe error: '.($data['message'] ?? $err ?: 'unknown')])->setStatusCode(500);
        }
        (new PaymentModel())->insert([
            'appointment_id'=>$appt['id'],'user_id'=>session()->get('user_id'),
            'amount'=>$amount/100,'currency'=>'INR','method'=>'phonepe',
            'razorpay_order_id'=>$txnId,'status'=>'created','raw_response'=>$resp,
        ]);
        $redirect = $data['data']['instrumentResponse']['redirectInfo']['url'] ?? null;
        return $this->response->setJSON([
            'gateway'=>'phonepe',
            'redirect_url' => $redirect,
            'txn_id' => $txnId,
        ]);
    }

    /**
     * POST /payment/verify — Razorpay callback
     */
    public function verify()
    {
        $orderId   = (string) $this->request->getPost('razorpay_order_id');
        $paymentId = (string) $this->request->getPost('razorpay_payment_id');
        $signature = (string) $this->request->getPost('razorpay_signature');
        $apptId    = (int) $this->request->getPost('appointment_id');

        $pm = new PaymentModel();
        try {
            $api = new Api(env('razorpay.keyId'), env('razorpay.keySecret'));
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature'  => $signature,
            ]);
            $this->markPaid($apptId, 'razorpay', $paymentId, $orderId);
            $pm->where('razorpay_order_id',$orderId)->set([
                'razorpay_payment_id'=>$paymentId,'status'=>'success',
                'raw_response'=>json_encode(['payment_id'=>$paymentId,'signature'=>$signature]),
            ])->update();
            return $this->response->setJSON(['status'=>'ok']);
        } catch (\Throwable $e) {
            $pm->where('razorpay_order_id',$orderId)->set(['status'=>'failed','raw_response'=>$e->getMessage()])->update();
            log_message('error', 'Razorpay verify failed: '.$e->getMessage());
            return $this->response->setJSON(['status'=>'fail','error'=>$e->getMessage()])->setStatusCode(400);
        }
    }

    /**
     * PhonePe callback / redirect landing
     */
    public function phonepeCallback(int $appointmentId)
    {
        $txnId = (string) ($this->request->getPost('transactionId') ?: $this->request->getGet('transactionId'));
        if (!$txnId) {
            $pm = new PaymentModel();
            $p = $pm->where('appointment_id',$appointmentId)->where('method','phonepe')->orderBy('id','DESC')->first();
            $txnId = $p['razorpay_order_id'] ?? '';
        }
        if (!$txnId) return redirect()->to('/dashboard/appointments')->with('error','Payment reference missing.');

        $merchantId = setting('payment.phonepe.merchant_id');
        $saltKey    = setting('payment.phonepe.salt_key');
        $saltIndex  = (int) setting('payment.phonepe.salt_index','1');
        $envMode    = setting('payment.phonepe.env','UAT');
        $baseUrl = $envMode === 'PROD'
            ? 'https://api.phonepe.com/apis/hermes'
            : 'https://api-preprod.phonepe.com/apis/pg-sandbox';

        $path = "/pg/v1/status/{$merchantId}/{$txnId}";
        $sig  = hash('sha256', $path . $saltKey) . '###' . $saltIndex;

        $ch = curl_init($baseUrl . $path);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => ['Content-Type: application/json','X-VERIFY: '.$sig,'X-MERCHANT-ID: '.$merchantId],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
        ]);
        $resp = curl_exec($ch); curl_close($ch);
        $data = json_decode($resp, true);
        $pm = new PaymentModel();
        if (($data['success'] ?? false) && ($data['code'] ?? '') === 'PAYMENT_SUCCESS') {
            $paymentId = $data['data']['transactionId'] ?? $txnId;
            $this->markPaid($appointmentId, 'phonepe', $paymentId, $txnId);
            $pm->where('razorpay_order_id',$txnId)->set(['razorpay_payment_id'=>$paymentId,'status'=>'success','raw_response'=>$resp])->update();
            return redirect()->to('/appointment/success/'.$appointmentId)->with('success','Payment received via PhonePe.');
        }
        $pm->where('razorpay_order_id',$txnId)->set(['status'=>'failed','raw_response'=>$resp])->update();
        return redirect()->to('/appointment/success/'.$appointmentId)->with('error','PhonePe payment failed or pending: '.($data['message'] ?? 'unknown'));
    }

    private function markPaid(int $appointmentId, string $method, string $paymentId, string $ref): void
    {
        (new AppointmentModel())->update($appointmentId, [
            'razorpay_payment_id' => $paymentId,
            'payment_status' => 'paid', 'status' => 'confirmed',
        ]);
        // Also mark the bill paid
        (new BillModel())->where('appointment_id', $appointmentId)->set([
            'status' => 'paid', 'payment_method' => $method, 'payment_ref' => $paymentId,
        ])->update();
    }
}
