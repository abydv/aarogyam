<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CouponModel;
use App\Models\ServiceModel;

class Coupons extends BaseController
{
    public function index() { return view('admin/coupons/index',['title'=>'Discount Coupons','items'=>(new CouponModel())->orderBy('id','DESC')->findAll()]); }
    public function create() { return view('admin/coupons/form',['title'=>'New Coupon','item'=>null,'services'=>(new ServiceModel())->findAll()]); }
    public function store() {
        $data = $this->request->getPost();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        $data['service_id'] = $data['service_id'] ?: null;
        $data['valid_from'] = $data['valid_from'] ?: null;
        $data['valid_to'] = $data['valid_to'] ?: null;
        $data['max_uses'] = $data['max_uses'] ?: null;
        $data['max_discount'] = $data['max_discount'] ?: null;
        (new CouponModel())->insert($data);
        return redirect()->to('/admin/coupons')->with('success','Coupon created');
    }
    public function edit(int $id) { return view('admin/coupons/form',['title'=>'Edit Coupon','item'=>(new CouponModel())->find($id),'services'=>(new ServiceModel())->findAll()]); }
    public function update(int $id) {
        $data = $this->request->getPost();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        $data['service_id'] = $data['service_id'] ?: null;
        $data['valid_from'] = $data['valid_from'] ?: null;
        $data['valid_to'] = $data['valid_to'] ?: null;
        $data['max_uses'] = $data['max_uses'] ?: null;
        $data['max_discount'] = $data['max_discount'] ?: null;
        (new CouponModel())->update($id, $data);
        return redirect()->to('/admin/coupons')->with('success','Coupon updated');
    }
    public function delete(int $id) { (new CouponModel())->delete($id); return redirect()->to('/admin/coupons')->with('success','Deleted'); }
}
