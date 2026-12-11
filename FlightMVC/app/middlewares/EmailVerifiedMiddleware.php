<?php
declare(strict_types=1);

class EmailVerifiedMiddleware {
    public static function check(): void {
        // First check if user is authenticated
        if (current_user() === null) {
            redirect('/login');
            return;
        }

        $userId = current_user_id();
        $userModel = new User();
        if (!$userModel->isEmailVerified($userId)) {
            flash('error', 'Vous devez vérifier votre adresse email pour accéder à cette fonctionnalité.');
            redirect('/profile');
            return;
        }
    }
}
