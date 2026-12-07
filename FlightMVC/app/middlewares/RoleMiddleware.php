<?php
declare(strict_types=1);

class RoleMiddleware {
    /**
     * Require specific roles
     * @param array $roles Array of allowed roles
     */
    public static function require(array $roles): void {
        $user = current_user();
        
        if ($user === null) {
            flash('error', 'Vous devez être connecté pour accéder à cette page.');
            redirect('/login');
        }
        
        if (!in_array($user['role'], $roles, true)) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }
}
