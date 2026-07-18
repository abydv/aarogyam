<?php
namespace App\Models;
use CodeIgniter\Model;

class CouponModel extends Model
{
    protected $table='coupons'; protected $primaryKey='id';
    protected $allowedFields=['code','title','type','value','min_amount','max_discount','valid_from','valid_to','max_uses','uses_count','service_id','is_active'];
    protected $useTimestamps=true; protected $returnType='array';

    /**
     * Validate coupon against a subtotal and optional service_ids array.
     * Returns ['ok'=>bool, 'discount'=>float, 'reason'=>string, 'coupon'=>array|null]
     */
    public function apply(string $code, float $subtotal, array $serviceIds = []): array
    {
        $c = $this->where('code', strtoupper(trim($code)))->where('is_active',1)->first();
        if (!$c) return ['ok'=>false,'discount'=>0,'reason'=>'Invalid code','coupon'=>null];
        $today = date('Y-m-d');
        if ($c['valid_from'] && $today < $c['valid_from']) return ['ok'=>false,'discount'=>0,'reason'=>'Coupon not yet active','coupon'=>null];
        if ($c['valid_to']   && $today > $c['valid_to'])   return ['ok'=>false,'discount'=>0,'reason'=>'Coupon expired','coupon'=>null];
        if ($c['max_uses']   && (int)$c['uses_count'] >= (int)$c['max_uses']) return ['ok'=>false,'discount'=>0,'reason'=>'Coupon fully redeemed','coupon'=>null];
        if ($subtotal < (float)$c['min_amount']) return ['ok'=>false,'discount'=>0,'reason'=>'Minimum ₹'.$c['min_amount'].' required','coupon'=>null];
        if ($c['service_id'] && !in_array((int)$c['service_id'], array_map('intval',$serviceIds), true)) {
            return ['ok'=>false,'discount'=>0,'reason'=>'Coupon applies to a specific service only','coupon'=>null];
        }
        $discount = $c['type'] === 'percent'
            ? ($subtotal * (float)$c['value'] / 100)
            : (float) $c['value'];
        if ($c['max_discount']) $discount = min($discount, (float)$c['max_discount']);
        $discount = min($discount, $subtotal);
        return ['ok'=>true,'discount'=>round($discount,2),'reason'=>'Applied','coupon'=>$c];
    }
}
