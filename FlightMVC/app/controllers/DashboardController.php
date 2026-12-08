<?php
declare(strict_types=1);

class DashboardController {
    private DashboardModel $dashboardModel;
    
    public function __construct() {
        $this->dashboardModel = new DashboardModel();
    }
    
    public function index(): void {
        AuthMiddleware::check();
        
        if (!can('dashboard')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $from = $_GET['from'] ?? null;
        $to = $_GET['to'] ?? null;
        
        // Validate dates
        if ($from !== null && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $from = null;
        }
        if ($to !== null && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $to = null;
        }
        
        $kpi = $this->dashboardModel->getKPIs($from, $to);
        
        $content = '<h1>Tableau de bord</h1>';
        
        // Filter form
        $content .= '<form method="GET" action="/dashboard">';
        $content .= '<label>Période du:</label> <input type="date" name="from" value="' . e($from ?? '') . '">';
        $content .= ' <label>au:</label> <input type="date" name="to" value="' . e($to ?? '') . '">';
        $content .= ' <button type="submit">Filtrer</button>';
        if ($from !== null || $to !== null) {
            $content .= ' <a href="/dashboard">Effacer</a>';
        }
        $content .= '</form>';
        
        $content .= '<p><small>Calculé le: ' . e($kpi['calculated_at']) . '</small></p>';
        
        // KPIs
        $content .= '<h2>Indicateurs clés</h2>';
        $content .= '<table border="1" cellpadding="10">';
        $content .= '<tr><td><strong>Contrats en cours:</strong></td><td>' . $kpi['ongoing_rentals'] . '</td></tr>';
        $content .= '<tr><td><strong>Véhicules disponibles:</strong></td><td>' . $kpi['available_vehicles'] . ' / ' . $kpi['total_vehicles'] . '</td></tr>';
        $content .= '<tr><td><strong>Taux d\'occupation:</strong></td><td>' . $kpi['occupation_rate'] . '%</td></tr>';
        $content .= '<tr><td><strong>Chiffre d\'affaires du mois:</strong></td><td>' . format_money($kpi['monthly_revenue']) . '</td></tr>';
        $content .= '</table>';
        
        // Late rentals
        if (!empty($kpi['late_rentals'])) {
            $content .= '<h2 style="color: red;">Contrats en retard (' . count($kpi['late_rentals']) . ')</h2>';
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th>N°</th><th>Client</th><th>Date de fin</th></tr>';
            foreach ($kpi['late_rentals'] as $rental) {
                $content .= '<tr>';
                $content .= '<td><a href="/rentals/' . $rental['id'] . '">' . $rental['id'] . '</a></td>';
                $content .= '<td>' . e($rental['last_name']) . ' ' . e($rental['first_name']) . '</td>';
                $content .= '<td>' . format_date($rental['end_date']) . '</td>';
                $content .= '</tr>';
            }
            $content .= '</table>';
        }
        
        // Monthly series
        $content .= '<h2>Chiffre d\'affaires mensuel (6 derniers mois)</h2>';
        $content .= '<table border="1" cellpadding="5">';
        $content .= '<tr><th>Mois</th><th>CA</th></tr>';
        foreach ($kpi['monthly_series'] as $item) {
            $content .= '<tr>';
            $content .= '<td>' . e($item['month']) . '</td>';
            $content .= '<td>' . format_money($item['revenue']) . '</td>';
            $content .= '</tr>';
        }
        $content .= '</table>';
        
        // JSON data for potential chart
        $content .= '<h3>Données JSON (pour graphiques)</h3>';
        $content .= '<pre>' . e(json_encode($kpi['monthly_series'], JSON_PRETTY_PRINT)) . '</pre>';
        
        require __DIR__ . '/../views/layout.php';
    }
}
