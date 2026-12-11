<?php
declare(strict_types=1);

class UserPreference {
    private PDO $db;

    public function __construct() {
        $this->db = Flight::get('db');
    }

    public function getByUserId(int $userId): ?array {
        $stmt = $this->db->prepare('SELECT * FROM user_preference WHERE user_id = ?');
        $stmt->execute([$userId]);
        $pref = $stmt->fetch();
        return $pref ?: null;
    }

    public function create(int $userId, string $language = 'fr', bool $notificationsEnabled = true): void {
        $stmt = $this->db->prepare('INSERT INTO user_preference (user_id, language, notifications_enabled) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $language, $notificationsEnabled ? 1 : 0]);
    }

    public function update(int $userId, string $language, bool $notificationsEnabled): void {
        $stmt = $this->db->prepare('UPDATE user_preference SET language = ?, notifications_enabled = ?, updated_at = datetime("now") WHERE user_id = ?');
        $stmt->execute([$language, $notificationsEnabled ? 1 : 0, $userId]);
    }

    public function getOrCreate(int $userId): array {
        $pref = $this->getByUserId($userId);
        if ($pref === null) {
            $this->create($userId);
            $pref = $this->getByUserId($userId);
        }
        return $pref;
    }
}
