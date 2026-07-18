<?php
namespace App\Models;
use CodeIgniter\Model;
class WorkingHourModel extends Model {
    protected $table='working_hours'; protected $primaryKey='id';
    protected $allowedFields=['day_of_week','start_time','end_time','slot_minutes','max_per_slot','is_closed'];
    protected $useTimestamps=false; protected $returnType='array';

    public function slotsForDate(string $date): array {
        $dow = (int) date('w', strtotime($date));
        $row = $this->where('day_of_week', $dow)->first();
        if (!$row || $row['is_closed']) return [];
        $slots = [];
        $start = strtotime($row['start_time']);
        $end   = strtotime($row['end_time']);
        $step  = ((int) $row['slot_minutes']) * 60;
        for ($t = $start; $t + $step <= $end + 1; $t += $step) {
            $slots[] = date('H:i', $t);
        }
        // Exclude fully booked slots
        $db = \Config\Database::connect();
        $countByTime = [];
        $counts = $db->table('appointments')
            ->select('appointment_time, COUNT(*) as c')
            ->where('appointment_date', $date)
            ->whereIn('status',['pending','confirmed'])
            ->groupBy('appointment_time')->get()->getResultArray();
        foreach ($counts as $c) $countByTime[$c['appointment_time']] = (int)$c['c'];
        $max = (int) $row['max_per_slot'];
        return array_values(array_filter($slots, fn($s) => ($countByTime[$s] ?? 0) < $max));
    }
}
