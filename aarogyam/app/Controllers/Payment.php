<?php
namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\PaymentModel;
use Razorpay\Api\Api;

class Payment extends BaseController
{
    public function create()
    {
        $appointmentId = (int) $this->request->getPost('appointment_id');
        $am = new AppointmentModel();
        $appt = $am->find($appointmentId);
        if (! $appt || $appt['user_id'] != session()->get('user_id')) {
            return $this->response->setJSON(['error' => 'Invalid appointment'])->setStatusCode(400);
        }
        $amount = (int) round(((float) $appt['amount']) * 100);
        if ($amount <= 0) $amount = (int) round(((float) setting('booking.consultation_fee','500')) * 100);

        try {
            $api = new Api(env('razorpay.keyId'), env('razorpay.keySecret'));
            $order = $api->order->create([
                'receipt' => 'appt_' . $appointmentId,
                'amount' => $amount,
                'currency' => env('razorpay.currency', 'INR'),
                'notes' => ['appointment_id' => (string) $appointmentId],
            ]);
            $am->update($appointmentId, ['razorpay_order_id' => $order['id']]);

            (new PaymentModel())->insert([
                'appointment_id' => $appointmentId,
                'user_id' => session()->get('user_id'),
                'amount' => $amount/100,
                'currency' => env('razorpay.currency','INR'),
                'method' => 'razorpay',
                'razorpay_order_id' => $order['id'],
                'status' => 'created',
            ]);

            return $this->response->setJSON([
                'order_id' => $order['id'],
                'amount' => $amount,
                'currency' => env('razorpay.currency','INR'),
                'key' => env('razorpay.keyId'),
                'name' => setting('site.name','Kesav Aarogyam'),
                'description' => 'Appointment #'.$appointmentId,
                'prefill' => [
                    'name' => $appt['name'], 'email' => $appt['email'], 'contact' => $appt['phone'],
                ],
            ]);
        } catch (\Throwable $e) {
            log_message('error', $e->getMessage());
            return $this->response->setJSON(['error' => $e->getMessage()])->setStatusCode(500);
        }
    }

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
            (new AppointmentModel())->update($apptId, [
                'razorpay_payment_id' => $paymentId,
                'payment_status' => 'paid',
                'status' => 'confirmed',
            ]);
            $pm->where('razorpay_order_id',$orderId)->set([
                'razorpay_payment_id' => $paymentId, 'status' => 'success',
                'raw_response' => json_encode(['payment_id'=>$paymentId,'signature'=>$signature]),
            ])->update();
            return $this->response->setJSON(['status' => 'ok']);
        } catch (\Throwable $e) {
            $pm->where('razorpay_order_id',$orderId)->set(['status'=>'failed','raw_response'=>$e->getMessage()])->update();
            log_message('error', 'Razorpay verify failed: '.$e->getMessage());
            return $this->response->setJSON(['status' => 'fail', 'error' => $e->getMessage()])->setStatusCode(400);
        }
    }
}
