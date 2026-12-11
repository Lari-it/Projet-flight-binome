<?php
declare(strict_types=1);

class EmailVerificationController {
    private User $userModel;
    private PDO $db;

    public function __construct() {
        $this->userModel = new User();
        $this->db = Flight::get('db');
    }

    public function verify(string $token): void {
        $user = $this->userModel->findByVerificationToken($token);

        if ($user === null) {
            flash('error', 'Ce lien de vérification est invalide ou a expiré.');
            redirect('/login');
            return;
        }

        // Mark email as verified
        $this->userModel->markEmailAsVerified($user['id']);

        // Mark token as used
        $tokenHash = hash('sha256', $token);
        $stmt = $this->db->prepare('UPDATE email_verification SET used_at = datetime(\'now\') WHERE token_hash = ?');
        $stmt->execute([$tokenHash]);

        flash('success', 'Votre adresse email a été vérifiée avec succès. Vous pouvez maintenant vous connecter.');
        redirect('/login');
    }

    public function resend(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();

            $userId = current_user_id();
            if ($userId === null) {
                flash('error', 'Vous devez être connecté pour renvoyer le lien de vérification.');
                redirect('/login');
                return;
            }

            $user = $this->userModel->findById($userId);
            if ($user === null) {
                flash('error', 'Utilisateur introuvable.');
                redirect('/profile');
                return;
            }

            // Check if already verified
            if ($this->userModel->isEmailVerified($userId)) {
                flash('success', 'Votre adresse email est déjà vérifiée.');
                redirect('/profile');
                return;
            }

            // Rate limiting: max 3 resend requests per hour
            if (!$this->checkResendRateLimit($userId)) {
                flash('error', 'Trop de demandes. Veuillez réessayer dans 1 heure.');
                redirect('/profile');
                return;
            }

            // Create new verification token
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);
            $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));

            $stmt = $this->db->prepare('INSERT INTO email_verification (user_id, token_hash, expires_at) VALUES (?, ?, ?)');
            $stmt->execute([$userId, $tokenHash, $expiresAt]);

            // Log the verification link
            $verifyLink = 'http://' . $_SERVER['HTTP_HOST'] . '/verify-email/' . $token;
            $logMessage = "Email verification link for {$user['email']}: $verifyLink\n";
            file_put_contents(__DIR__ . '/../log/mail.log', $logMessage, FILE_APPEND);

            flash('success', 'Un nouveau lien de vérification a été envoyé à votre adresse email.');
            redirect('/profile');
        }

        redirect('/profile');
    }

    private function checkResendRateLimit(int $userId): bool {
        $stmt = $this->db->prepare('
            SELECT COUNT(*) as count
            FROM email_verification
            WHERE user_id = ?
            AND expires_at > datetime(\'now\', \'-1 hour\')
        ');
        $stmt->execute([$userId]);
        $result = $stmt->fetch();

        return ($result['count'] ?? 0) < 3;
    }
}
