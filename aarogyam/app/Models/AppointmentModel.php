<?php
namespace App\Models;
use CodeIgniter\Model;
class AppointmentModel extends Model {
    protected $table='appointments'; protected $primaryKey='id';
    protected $allowedFields=['user_id','service_id','doctor_id','name','email','phone','appointment_date','appointment_time','notes','status','payment_status','razorpay_order_id','razorpay_payment_id','amount'];
    protected $useTimestamps=true; protected $returnType='array';
}
