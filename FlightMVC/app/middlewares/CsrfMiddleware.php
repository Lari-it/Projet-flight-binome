<?php
declare(strict_types=1);

class CsrfMiddleware {
    public static function check(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            
            if (!verify_csrf_token($token)) {
                http_response_code(419);
                echo '<h1>Erreur de validation CSRF</h1>';
                echo '<p>Le jeton de sécurité est invalide ou a expiré. Veuillez réessayer.</p>';
                echo '<p><a href="javascript:history.back()">Retour</a></p>';
                exit;
            }
        }
    }
}
