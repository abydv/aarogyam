<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AppointmentModel;
use App\Models\TreatmentHistoryModel;
use App\Models\ServiceModel;
use App\Models\DoctorModel;

class Appointments extends BaseController
{
    public function index()
    {
        $status = $this->request->getGet('status');
        $db = \Config\Database::connect();
        $q = $db->table('appointments a')
            ->select('a.*, s.title_en as service_title_en, d.name as doctor_name, u.name as user_name')
            ->join('services s','s.id = a.service_id','left')
            ->join('doctors d','d.id = a.doctor_id','left')
            ->join('users u','u.id = a.user_id','left')
            ->orderBy('a.appointment_date','DESC');
        if ($status) $q->where('a.status', $status);
        return view('admin/appointments/index', [
            'title' => 'Appointments', 'items' => $q->get()->getResultArray(), 'status' => $status,
        ]);
    }

    public function view(int $id)
    {
        $db = \Config\Database::connect();
        $appt = $db->table('appointments a')
            ->select('a.*, s.title_en as service_title, d.name as doctor_name, u.name as user_name, u.email as user_email')
            ->join('services s','s.id = a.service_id','left')
            ->join('doctors d','d.id = a.doctor_id','left')
            ->join('users u','u.id = a.user_id','left')
            ->where('a.id',$id)->get()->getRowArray();
        if (! $appt) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $history = (new TreatmentHistoryModel())->where('appointment_id',$id)->orderBy('id','DESC')->findAll();
        return view('admin/appointments/view', [
            'title' => 'Appointment #'.$id, 'appt' => $appt, 'history' => $history,
            'doctors' => (new DoctorModel())->findAll(),
        ]);
    }

    public function updateStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        (new AppointmentModel())->update($id, ['status' => $status]);
        return redirect()->back()->with('success','Status updated');
    }

    public function addHistory(int $id)
    {
        $appt = (new AppointmentModel())->find($id);
        if (! $appt) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $data = [
            'user_id' => $appt['user_id'],
            'appointment_id' => $id,
            'doctor_id' => (int) $this->request->getPost('doctor_id') ?: $appt['doctor_id'],
            'diagnosis' => $this->request->getPost('diagnosis'),
            'prescription' => $this->request->getPost('prescription'),
            'notes' => $this->request->getPost('notes'),
            'visit_date' => $this->request->getPost('visit_date') ?: date('Y-m-d'),
        ];
        (new TreatmentHistoryModel())->insert($data);
        (new AppointmentModel())->update($id, ['status' => 'completed']);
        return redirect()->back()->with('success','Treatment record added');
    }
}
