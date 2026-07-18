<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Payments extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('payments p')
            ->select('p.*, a.name as patient_name, a.appointment_date, a.appointment_time')
            ->join('appointments a','a.id = p.appointment_id','left')
            ->orderBy('p.id','DESC')->get()->getResultArray();

        $totals = $db->table('payments')
            ->selectSum('amount','total')->where('status','success')->get()->getRowArray();
        $today = $db->table('payments')
            ->selectSum('amount','total')
            ->where('status','success')
            ->where('DATE(created_at)', date('Y-m-d'))
            ->get()->getRowArray();
        $month = $db->table('payments')
            ->selectSum('amount','total')
            ->where('status','success')
            ->where('created_at >=', date('Y-m-01').' 00:00:00')
            ->get()->getRowArray();

        return view('admin/payments/index', [
            'title' => 'Payments · Accounting',
            'items' => $rows,
            'totals' => [
                'lifetime' => (float)($totals['total'] ?? 0),
                'today'    => (float)($today['total'] ?? 0),
                'month'    => (float)($month['total'] ?? 0),
                'count'    => count(array_filter($rows, fn($r)=>$r['status']==='success')),
            ],
        ]);
    }
}
