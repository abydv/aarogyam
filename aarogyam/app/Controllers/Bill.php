<?php
namespace App\Controllers;

use App\Models\BillModel;

class Bill extends BaseController
{
    public function view(int $id)
    {
        $bill = (new BillModel())->find($id);
        if (!$bill) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        // Only bill owner or admin can view
        $uid = session()->get('user_id'); $role = session()->get('role');
        if ($bill['user_id'] != $uid && !in_array($role,['admin','receptionist'],true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('bill/view', [
            'seo_title' => 'Invoice '.$bill['invoice_number'],
            'bill' => $bill, 'items' => json_decode($bill['items_json'] ?: '[]', true),
        ]);
    }

    public function printable(int $id)
    {
        $bill = (new BillModel())->find($id);
        if (!$bill) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $uid = session()->get('user_id'); $role = session()->get('role');
        if ($bill['user_id'] != $uid && !in_array($role,['admin','receptionist'],true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('bill/print', ['bill'=>$bill, 'items'=>json_decode($bill['items_json'] ?: '[]', true)]);
    }
}
