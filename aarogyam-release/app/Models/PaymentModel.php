<?php
namespace App\Models;
use CodeIgniter\Model;
class PaymentModel extends Model {
    protected $table='payments'; protected $primaryKey='id';
    protected $allowedFields=['appointment_id','user_id','amount','currency','method','razorpay_order_id','razorpay_payment_id','status','raw_response'];
    protected $useTimestamps=true; protected $returnType='array';
}
