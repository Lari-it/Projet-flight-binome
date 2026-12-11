<?php
declare(strict_types=1);

class DashboardModel {
    private PDO $db;
    
    public function __construct() {
        $this->db = Flight::get('db');
    }
    
    public function getKPIs(?string $from = null, ?string $to = null): array {
        $today = date('Y-m-d');
        $currentMonth = date('Y-m');
        
        // Filter conditions
        $dateFilter = '';
        $params = [];
        
        if ($from !== null && $to !== null) {
            $dateFilter = ' AND r.start_date >= ? AND r.end_date <= ?';
            $params = [$from, $to];
        }
        
        // Ongoing rentals
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM rental WHERE status = \'ongoing\' AND deleted_at IS NULL' . $dateFilter);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param);
        }
        $stmt->execute();
        $ongoingRentals = (int) $stmt->fetchColumn();
        
        // Available vehicles today
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM vehicle WHERE status = \'available\' AND deleted_at IS NULL');
        $stmt->execute();
        $availableVehicles = (int) $stmt->fetchColumn();
        
        // Total vehicles
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM vehicle WHERE deleted_at IS NULL');
        $stmt->execute();
        $totalVehicles = (int) $stmt->fetchColumn();
        
        // Revenue this month (non-cancelled)
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(total), 0) FROM rental WHERE status != \'cancelled\' AND deleted_at IS NULL AND strftime(\'%Y-%m\', start_date) = ?');
        $stmt->execute([$currentMonth]);
        $monthlyRevenue = (int) $stmt->fetchColumn();
        
        // Occupation rate
        $occupationRate = $totalVehicles > 0 ? round((($totalVehicles - $availableVehicles) / $totalVehicles) * 100, 2) : 0;
        
        // Late rentals (end_date < today and status = ongoing)
        $stmt = $this->db->prepare('SELECT r.*, c.last_name, c.first_name FROM rental r JOIN customer c ON r.customer_id = c.id WHERE r.status = \'ongoing\' AND r.end_date < ? AND r.deleted_at IS NULL ORDER BY r.end_date ASC');
        $stmt->execute([$today]);
        $lateRentals = $stmt->fetchAll();

        // Low stock vehicles (categories with less available vehicles than threshold)
        $stmt = $this->db->query('
            SELECT c.id as category_id, c.label as category_label, c.stock_threshold,
                   COUNT(v.id) as available_count
            FROM category c
            LEFT JOIN vehicle v ON v.category_id = c.id AND v.status = \'available\' AND v.deleted_at IS NULL
            WHERE c.deleted_at IS NULL
            GROUP BY c.id
            HAVING available_count < c.stock_threshold OR (c.stock_threshold > 0 AND available_count = 0)
        ');
        $lowStockCategories = $stmt->fetchAll();
        
        // Monthly revenue series (last 6 months)
        $monthlySeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $stmt = $this->db->prepare('SELECT COALESCE(SUM(total), 0) FROM rental WHERE status != \'cancelled\' AND deleted_at IS NULL AND strftime(\'%Y-%m\', start_date) = ?');
            $stmt->execute([$month]);
            $monthlySeries[] = [
                'month' => $month,
                'revenue' => (int) $stmt->fetchColumn()
            ];
        }
        
        return [
            'ongoing_rentals' => $ongoingRentals,
            'available_vehicles' => $availableVehicles,
            'total_vehicles' => $totalVehicles,
            'monthly_revenue' => $monthlyRevenue,
            'occupation_rate' => $occupationRate,
            'late_rentals' => $lateRentals,
            'low_stock_categories' => $lowStockCategories,
            'monthly_series' => $monthlySeries,
            'calculated_at' => date('Y-m-d H:i:s'),
            'filter' => [
                'from' => $from,
                'to' => $to
            ]
        ];
    }
}
