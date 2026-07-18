<?php
namespace App\Models;

use CodeIgniter\Model;

class BillModel extends Model
{
    protected $table='bills'; protected $primaryKey='id';
    protected $allowedFields=['appointment_id','user_id','invoice_number','issued_date','bill_to_name','bill_to_email','bill_to_phone','bill_to_address','bill_to_gstin','items_json','subtotal','discount','coupon_code','tax_percent','tax_amount','total','notes','terms','status','payment_method','payment_ref'];
    protected $useTimestamps=true; protected $returnType='array';

    public function nextNumber(): string
    {
        $sm = new SettingModel();
        $prefix = $sm->get('invoice.prefix','AAR-');
        $n = (int) $sm->get('invoice.next_number','1001');
        $sm->put('invoice.next_number', (string)($n + 1));
        return $prefix . date('Y') . '-' . str_pad((string)$n, 5, '0', STR_PAD_LEFT);
    }
}
