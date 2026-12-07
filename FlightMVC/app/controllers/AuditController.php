<?php
declare(strict_types=1);

class AuditController {
    private PDO $db;
    
    public function __construct() {
        $this->db = Flight::get('db');
    }
    
    public function index(): void {
        AuthMiddleware::check();
        
        if (!can('audit')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 50;
        $offset = ($page - 1) * $perPage;
        
        $userId = isset($_GET['user_id']) && $_GET['user_id'] !== '' ? (int) $_GET['user_id'] : null;
        $action = $_GET['action'] ?? '';
        $table = $_GET['table'] ?? '';
        $from = $_GET['from'] ?? null;
        $to = $_GET['to'] ?? null;
        
        $sql = 'SELECT al.*, u.name as user_name FROM audit_log al LEFT JOIN user u ON al.user_id = u.id WHERE 1=1';
        $params = [];
        
        if ($userId !== null) {
            $sql .= ' AND al.user_id = ?';
            $params[] = $userId;
        }
        
        if ($action !== '') {
            $sql .= ' AND al.action = ?';
            $params[] = $action;
        }
        
        if ($table !== '') {
            $sql .= ' AND al.target_table = ?';
            $params[] = $table;
        }
        
        if ($from !== null) {
            $sql .= ' AND al.created_at >= ?';
            $params[] = $from;
        }
        
        if ($to !== null) {
            $sql .= ' AND al.created_at <= ?';
            $params[] = $to;
        }
        
        $sql .= ' ORDER BY al.created_at DESC LIMIT ? OFFSET ?';
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param, PDO::PARAM_STR);
        }
        $stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();
        
        // Count total
        $countSql = str_replace('SELECT al.*, u.name as user_name', 'SELECT COUNT(*)', $sql);
        $countSql = str_replace(' ORDER BY al.created_at DESC LIMIT ? OFFSET ?', '', $countSql);
        $countStmt = $this->db->prepare($countSql);
        foreach ($params as $i => $param) {
            $countStmt->bindValue($i + 1, $param, PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();
        
        // Get users for filter
        $usersStmt = $this->db->query('SELECT DISTINCT u.id, u.name FROM audit_log al JOIN user u ON al.user_id = u.id ORDER BY u.name');
        $users = $usersStmt->fetchAll();
        
        $content = '<h1>Journal d\'audit</h1>';
        
        // Filter form
        $content .= '<form method="GET" action="/admin/audit">';
        $content .= '<select name="user_id"><option value="">Tous utilisateurs</option>';
        foreach ($users as $user) {
            $selected = $userId === (int) $user['id'] ? ' selected' : '';
            $content .= '<option value="' . $user['id'] . '"' . $selected . '>' . e($user['name']) . '</option>';
        }
        $content .= '</select>';
        $content .= '<select name="action"><option value="">Toutes actions</option>';
        $content .= '<option value="create"' . ($action === 'create' ? ' selected' : '') . '>Création</option>';
        $content .= '<option value="update"' . ($action === 'update' ? ' selected' : '') . '>Modification</option>';
        $content .= '<option value="delete"' . ($action === 'delete' ? ' selected' : '') . '>Suppression</option>';
        $content .= '<option value="restore"' . ($action === 'restore' ? ' selected' : '') . '>Restauration</option>';
        $content .= '<option value="login"' . ($action === 'login' ? ' selected' : '') . '>Connexion</option>';
        $content .= '<option value="logout"' . ($action === 'logout' ? ' selected' : '') . '>Déconnexion</option>';
        $content .= '</select>';
        $content .= '<select name="table"><option value="">Toutes tables</option>';
        $content .= '<option value="customer"' . ($table === 'customer' ? ' selected' : '') . '>Clients</option>';
        $content .= '<option value="vehicle"' . ($table === 'vehicle' ? ' selected' : '') . '>Véhicules</option>';
        $content .= '<option value="rental"' . ($table === 'rental' ? ' selected' : '') . '>Contrats</option>';
        $content .= '<option value="category"' . ($table === 'category' ? ' selected' : '') . '>Catégories</option>';
        $content .= '<option value="agency"' . ($table === 'agency' ? ' selected' : '') . '>Agences</option>';
        $content .= '<option value="user"' . ($table === 'user' ? ' selected' : '') . '>Utilisateurs</option>';
        $content .= '</select>';
        $content .= '<input type="date" name="from" value="' . e($from ?? '') . '" placeholder="Du">';
        $content .= '<input type="date" name="to" value="' . e($to ?? '') . '" placeholder="Au">';
        $content .= '<button type="submit">Filtrer</button>';
        if ($userId !== null || $action !== '' || $table !== '' || $from !== null || $to !== null) {
            $content .= ' <a href="/admin/audit">Effacer</a>';
        }
        $content .= '</form>';
        
        // Table
        $content .= '<table border="1" cellpadding="5">';
        $content .= '<tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Table</th><th>ID</th><th>Détails</th></tr>';
        
        foreach ($items as $log) {
            $content .= '<tr>';
            $content .= '<td>' . e($log['created_at']) . '</td>';
            $content .= '<td>' . e($log['user_name'] ?? '-') . '</td>';
            $content .= '<td>' . e($log['action']) . '</td>';
            $content .= '<td>' . e($log['target_table']) . '</td>';
            $content .= '<td>' . ($log['target_id'] ?? '-').'</td>';
            $content .= '<td>' . e($log['details'] ?? '-') . '</td>';
            $content .= '</tr>';
        }
        
        $content .= '</table>';
        
        // Pagination
        if ($total > $perPage) {
            $pages = (int) ceil($total / $perPage);
            $content .= '<p>Page ' . $page . ' sur ' . $pages . ' - Total: ' . $total . '</p>';
            $content .= '<p>';
            for ($i = 1; $i <= $pages; $i++) {
                $params = http_build_query(array_filter(['page' => $i, 'user_id' => $userId, 'action' => $action, 'table' => $table, 'from' => $from, 'to' => $to]));
                if ($i === $page) {
                    $content .= $i . ' ';
                } else {
                    $content .= '<a href="/admin/audit?' . $params . '">' . $i . '</a> ';
                }
            }
            $content .= '</p>';
        }
        
        $content .= '<p><a href="/">Retour</a></p>';
        
        require __DIR__ . '/../views/layout.php';
    }
}
