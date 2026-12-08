<?php
declare(strict_types=1);

class AuthMiddleware {
    public static function check(): void {
        if (current_user() === null) {
            $_SESSION['_intended_url'] = $_SERVER['REQUEST_URI'] ?? '/';
            flash('error', 'Vous devez être connecté pour accéder à cette page.');
            redirect('/login');
        }
    }
}
