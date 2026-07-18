<?php
namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\TreatmentHistoryModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $uid = session()->get('user_id');
        $am = new AppointmentModel();
        $th = new TreatmentHistoryModel();
        $data = [
            'title' => lang('App.dashboard.title'),
            'upcoming' => $am->where('user_id',$uid)->where('appointment_date >=', date('Y-m-d'))
                ->whereIn('status',['pending','confirmed'])->orderBy('appointment_date')->findAll(5),
            'recent_history' => $th->where('user_id',$uid)->orderBy('visit_date','DESC')->findAll(5),
            'stats' => [
                'total' => $am->where('user_id',$uid)->countAllResults(),
                'pending' => $am->where('user_id',$uid)->where('status','pending')->countAllResults(),
                'completed' => $am->where('user_id',$uid)->where('status','completed')->countAllResults(),
            ],
        ];
        return view('dashboard/index', $data);
    }

    public function appointments()
    {
        $uid = session()->get('user_id');
        $db = \Config\Database::connect();
        $rows = $db->table('appointments a')
            ->select('a.*, d.name as doctor_name')
            ->join('doctors d','d.id = a.doctor_id','left')
            ->where('a.user_id',$uid)->orderBy('a.appointment_date','DESC')->get()->getResultArray();
        // Attach services per appointment
        foreach ($rows as &$r) {
            $r['services'] = $db->table('appointment_services aps')
                ->select('s.title_en, s.title_hi, aps.price')
                ->join('services s','s.id = aps.service_id','left')
                ->where('aps.appointment_id', $r['id'])->get()->getResultArray();
        }
        return view('dashboard/appointments', ['title' => lang('App.dashboard.upcoming'), 'items' => $rows]);
    }

    public function history()
    {
        $uid = session()->get('user_id');
        $db = \Config\Database::connect();
        $rows = $db->table('treatment_history t')
            ->select('t.*, d.name as doctor_name, a.appointment_date, s.title_en as service_title_en, s.title_hi as service_title_hi')
            ->join('doctors d','d.id = t.doctor_id','left')
            ->join('appointments a','a.id = t.appointment_id','left')
            ->join('services s','s.id = a.service_id','left')
            ->where('t.user_id',$uid)->orderBy('t.visit_date','DESC')->get()->getResultArray();
        return view('dashboard/history', ['title' => lang('App.dashboard.history'), 'items' => $rows]);
    }

    public function bills()
    {
        $uid = session()->get('user_id');
        $rows = (new \App\Models\BillModel())->where('user_id',$uid)->orderBy('id','DESC')->findAll();
        return view('dashboard/bills', ['title'=>'My Invoices','items'=>$rows]);
    }

    public function profile()
    {
        $uid = session()->get('user_id');
        $u = (new UserModel())->find($uid);
        return view('dashboard/profile', ['title' => lang('App.dashboard.profile'), 'user' => $u]);
    }

    public function updateProfile()
    {
        $uid = session()->get('user_id');
        $data = $this->request->getPost(['name','phone','gender','dob','address']);
        (new UserModel())->update($uid, $data);
        session()->set('user_name', $data['name']);
        return redirect()->to('/dashboard/profile')->with('success','Profile updated');
    }
}
