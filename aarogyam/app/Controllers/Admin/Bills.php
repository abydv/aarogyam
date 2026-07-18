<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BillModel;

class Bills extends BaseController
{
    public function index()
    {
        $status = $this->request->getGet('status');
        $db = \Config\Database::connect();
        $q = $db->table('bills b')
            ->select('b.*, a.appointment_date, a.appointment_time, u.name as patient')
            ->join('appointments a','a.id = b.appointment_id','left')
            ->join('users u','u.id = b.user_id','left')
            ->orderBy('b.id','DESC');
        if ($status) $q->where('b.status',$status);
        return view('admin/bills/index', ['title'=>'Bills & Invoices','items'=>$q->get()->getResultArray(),'status'=>$status]);
    }
    public function view(int $id)
    {
        $bm = new BillModel();
        $bill = $bm->find($id);
        if (!$bill) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('admin/bills/view', ['title'=>'Invoice '.$bill['invoice_number'],'bill'=>$bill,'items'=>json_decode($bill['items_json'] ?: '[]', true)]);
    }
    public function edit(int $id)
    {
        $bill = (new BillModel())->find($id);
        if (!$bill) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('admin/bills/edit', ['title'=>'Edit Invoice '.$bill['invoice_number'],'bill'=>$bill,'items'=>json_decode($bill['items_json'] ?: '[]', true)]);
    }
    public function update(int $id)
    {
        $p = $this->request->getPost();
        $items = [];
        $names = $p['item_name'] ?? [];
        $prices = $p['item_price'] ?? [];
        $qtys = $p['item_qty'] ?? [];
        $subtotal = 0;
        for ($i = 0; $i < count($names); $i++) {
            $name = trim((string)$names[$i]);
            if ($name === '') continue;
            $price = (float)$prices[$i];
            $qty = (int)($qtys[$i] ?? 1);
            $amount = $price * $qty;
            $items[] = ['name'=>$name,'qty'=>$qty,'price'=>$price,'amount'=>$amount];
            $subtotal += $amount;
        }
        $discount = (float)($p['discount'] ?? 0);
        $taxPct = (float)($p['tax_percent'] ?? 0);
        $taxable = max(0, $subtotal - $discount);
        $tax = round($taxable * $taxPct / 100, 2);
        $total = round($taxable + $tax, 2);

        (new BillModel())->update($id, [
            'bill_to_name' => $p['bill_to_name'] ?? '',
            'bill_to_email' => $p['bill_to_email'] ?? '',
            'bill_to_phone' => $p['bill_to_phone'] ?? '',
            'bill_to_address' => $p['bill_to_address'] ?? '',
            'bill_to_gstin' => $p['bill_to_gstin'] ?? '',
            'items_json' => json_encode(array_values($items)),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax_percent' => $taxPct,
            'tax_amount' => $tax,
            'total' => $total,
            'notes' => $p['notes'] ?? '',
            'terms' => $p['terms'] ?? '',
        ]);
        return redirect()->to('/admin/bills/'.$id)->with('success','Invoice updated');
    }
    public function markPaid(int $id)
    {
        (new BillModel())->update($id, [
            'status'=>'paid',
            'payment_method' => $this->request->getPost('payment_method') ?: 'manual',
            'payment_ref' => $this->request->getPost('payment_ref'),
        ]);
        return redirect()->back()->with('success','Marked paid');
    }
}
