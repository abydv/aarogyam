<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\WorkingHourModel;
use App\Models\HolidayModel;

class Hours extends BaseController
{
    private $days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];

    public function index()
    {
        return view('admin/hours/index', [
            'title' => 'Working Hours & Holidays',
            'hours' => (new WorkingHourModel())->orderBy('day_of_week')->findAll(),
            'holidays' => (new HolidayModel())->orderBy('date','DESC')->findAll(),
            'days' => $this->days,
        ]);
    }

    public function save()
    {
        $wm = new WorkingHourModel();
        $post = $this->request->getPost('hours');
        foreach ((array) $post as $id => $row) {
            $wm->update((int)$id, [
                'start_time' => $row['start_time'] ?? '09:00',
                'end_time'   => $row['end_time'] ?? '18:00',
                'slot_minutes' => (int)($row['slot_minutes'] ?? 60),
                'max_per_slot' => (int)($row['max_per_slot'] ?? 1),
                'is_closed'    => isset($row['is_closed']) ? 1 : 0,
            ]);
        }
        return redirect()->to('/admin/hours')->with('success','Working hours updated');
    }

    public function addHoliday()
    {
        $date = (string)$this->request->getPost('date');
        $reason = (string)$this->request->getPost('reason');
        if ($date) (new HolidayModel())->insert(['date'=>$date,'reason'=>$reason]);
        return redirect()->to('/admin/hours')->with('success','Holiday added');
    }
    public function deleteHoliday(int $id)
    {
        (new HolidayModel())->delete($id);
        return redirect()->to('/admin/hours')->with('success','Holiday removed');
    }
}
