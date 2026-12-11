<?php
declare(strict_types=1);

class EmailVerifiedMiddleware {
    public static function check(): void {
        $userId = current_user_id();
        if ($userId === null) {
            redirect('/login');
            return;
        }

        $userModel = new User();
        if (!$userModel->isEmailVerified($userId)) {
            flash('error', 'Vous devez vérifier votre adresse email pour accéder à cette fonctionnalité.');
            redirect('/profile');
            return;
        }
    }
}
