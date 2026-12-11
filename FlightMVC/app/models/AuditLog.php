<?php
declare(strict_types=1);

class AuditLog {
    private PDO $db;

    public function __construct() {
        $this->db = Flight::get('db');
    }

    public function log(?int $userId, string $action, string $targetTable, ?int $targetId = null, ?string $details = null): bool {
        $stmt = $this->db->prepare('
            INSERT INTO audit_log (user_id, action, target_table, target_id, details)
            VALUES (?, ?, ?, ?, ?)
        ');
        return $stmt->execute([$userId, $action, $targetTable, $targetId, $details]);
    }

    public function logFailedLogin(string $email, string $ip): void {
        $details = json_encode(['email' => $email, 'ip' => $ip]);
        $this->log(null, 'login_failed', 'user', null, $details);
    }

    public function logRoleChange(int $userId, string $oldRole, string $newRole, int $changedBy): void {
        $details = json_encode(['old_role' => $oldRole, 'new_role' => $newRole]);
        $this->log($changedBy, 'role_changed', 'user', $userId, $details);
    }

    public function logDelete(int $userId, string $targetTable, int $targetId, bool $isLogical = true): void {
        $action = $isLogical ? 'soft_delete' : 'hard_delete';
        $details = json_encode(['is_logical' => $isLogical]);
        $this->log($userId, $action, $targetTable, $targetId, $details);
    }

    public function paginate(int $page = 1, int $perPage = 20, ?string $actionFilter = null, ?int $userIdFilter = null, ?string $dateFrom = null, ?string $dateTo = null): array {
        $offset = ($page - 1) * $perPage;

        $sql = 'SELECT al.*, u.name as user_name FROM audit_log al LEFT JOIN user u ON al.user_id = u.id WHERE 1=1';
        $params = [];

        if ($actionFilter !== null) {
            $sql .= ' AND al.action = ?';
            $params[] = $actionFilter;
        }

        if ($userIdFilter !== null) {
            $sql .= ' AND al.user_id = ?';
            $params[] = $userIdFilter;
        }

        if ($dateFrom !== null) {
            $sql .= ' AND al.created_at >= ?';
            $params[] = $dateFrom;
        }

        if ($dateTo !== null) {
            $sql .= ' AND al.created_at <= ?';
            $params[] = $dateTo;
        }

        $sql .= ' ORDER BY al.created_at DESC LIMIT ? OFFSET ?';

        $stmt = $this->db->prepare($sql);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param);
        }
        $stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();

        // Count total
        $countSql = 'SELECT COUNT(*) FROM audit_log WHERE 1=1';
        $countParams = [];

        if ($actionFilter !== null) {
            $countSql .= ' AND action = ?';
            $countParams[] = $actionFilter;
        }

        if ($userIdFilter !== null) {
            $countSql .= ' AND user_id = ?';
            $countParams[] = $userIdFilter;
        }

        if ($dateFrom !== null) {
            $countSql .= ' AND created_at >= ?';
            $countParams[] = $dateFrom;
        }

        if ($dateTo !== null) {
            $countSql .= ' AND created_at <= ?';
            $countParams[] = $dateTo;
        }

        $countStmt = $this->db->prepare($countSql);
        foreach ($countParams as $i => $param) {
            $countStmt->bindValue($i + 1, $param);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        return [
            'items' => $items,
            'page' => $page,
            'pages' => (int) ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage,
        ];
    }
}
