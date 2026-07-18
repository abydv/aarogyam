<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Reports extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        // Monthly revenue for last 12 months
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("-$i months"));
            $row = $db->table('payments')
                ->selectSum('amount','total')
                ->selectCount('id','count')
                ->where('status','success')
                ->where("strftime('%Y-%m', created_at)", $ym)  // SQLite; MySQL uses DATE_FORMAT
                ->get()->getRowArray();
            // fallback MySQL query
            if (!$row || $row['total'] === null) {
                try {
                    $mysqlRow = $db->query("SELECT SUM(amount) as total, COUNT(*) as count FROM payments WHERE status='success' AND DATE_FORMAT(created_at,'%Y-%m') = ?", [$ym])->getRowArray();
                    if ($mysqlRow && $mysqlRow['total'] !== null) $row = $mysqlRow;
                } catch (\Throwable $e) {}
            }
            $months[] = ['month' => date('M Y', strtotime($ym.'-01')), 'total' => (float)($row['total'] ?? 0), 'count' => (int)($row['count'] ?? 0)];
        }

        $topServices = $db->query("
            SELECT s.title_en, COUNT(aps.id) as bookings, SUM(aps.price) as revenue
            FROM appointment_services aps
            JOIN services s ON s.id = aps.service_id
            JOIN appointments a ON a.id = aps.appointment_id
            WHERE a.status != 'cancelled'
            GROUP BY s.id
            ORDER BY bookings DESC
            LIMIT 10
        ")->getResultArray();

        return view('admin/reports/index', [
            'title' => 'Reports',
            'months' => $months,
            'topServices' => $topServices,
        ]);
    }
}
