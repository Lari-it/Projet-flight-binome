<?php
declare(strict_types=1);

class PasswordResetController {
    private PDO $db;
    private User $userModel;
    
    public function __construct() {
        $this->db = Flight::get('db');
        $this->userModel = new User();
    }

    private function checkRateLimit(string $email): bool {
        // Count requests in the last hour for this email
        // Since tokens expire after 30 min, we check expires_at > now - 90 min
        // (30 min validity + 60 min ago = 90 min to capture tokens created in last hour)
        $stmt = $this->db->prepare('
            SELECT COUNT(*) as count
            FROM password_reset pr
            JOIN user u ON pr.user_id = u.id
            WHERE u.email = ?
            AND pr.expires_at > datetime(\'now\', \'-90 minutes\')
        ');
        $stmt->execute([$email]);
        $result = $stmt->fetch();

        // Allow max 3 requests per hour
        return ($result['count'] ?? 0) < 3;
    }
    
    public function request(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();

            $email = trim($_POST['email'] ?? '');

            // Rate limiting: check if too many requests in last hour (using expires_at as proxy)
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM password_reset WHERE expires_at > datetime(\'now\', \'-30 minutes\')');
            $stmt->execute();
            $recentRequests = (int) $stmt->fetchColumn();

            if ($recentRequests >= 10) {
                flash('error', 'Trop de demandes de réinitialisation. Veuillez réessayer dans une heure.');
                redirect('/forgot-password');
                return;
            }

            // Always show same message (don't reveal if email exists)
            if (!empty($email)) {
                $user = $this->userModel->findByEmail($email);

                if ($user !== null && $user['is_active']) {
                    // Check if user already has a valid token in last hour
                    $stmt = $this->db->prepare('SELECT COUNT(*) FROM password_reset WHERE user_id = ? AND expires_at > datetime(\'now\') AND used_at IS NULL');
                    $stmt->execute([$user['id']]);
                    $existingValidToken = (int) $stmt->fetchColumn();

                    if ($existingValidToken > 0) {
                        flash('success', 'Si cet email existe, un lien de réinitialisation a été envoyé.');
                        redirect('/login');
                        return;
                    }

                    // Generate token
                    $token = bin2hex(random_bytes(32));
                    $tokenHash = hash('sha256', $token);
                    $expiresAt = date('Y-m-d H:i:s', strtotime('+30 minutes'));

                    // Store token
                    $stmt = $this->db->prepare('INSERT INTO password_reset (user_id, token_hash, expires_at) VALUES (?, ?, ?)');
                    $stmt->execute([$user['id'], $tokenHash, $expiresAt]);

                    // Log the link (in dev mode, no SMTP configured)
                    $resetLink = 'http://' . $_SERVER['HTTP_HOST'] . '/reset-password/' . $token;
                    $logMessage = "Password reset link for $email: $resetLink\n";
                    file_put_contents(__DIR__ . '/../log/mail.log', $logMessage, FILE_APPEND);
                }
            }

            flash('success', 'Si cet email existe, un lien de réinitialisation a été envoyé.');
            redirect('/login');
        }
        
        $content = '<h1>Mot de passe oublié</h1>';
        $content .= '<form method="POST" action="/forgot-password">';
        $content .= csrf_field();
        $content .= '<div><label>Email:</label><br><input type="email" name="email" required></div><br>';
        $content .= '<button type="submit">Envoyer le lien</button>';
        $content .= ' <a href="/login">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function reset(string $token): void {
        $tokenHash = hash('sha256', $token);

        // Check token
        $stmt = $this->db->prepare('SELECT pr.*, u.id as user_id FROM password_reset pr JOIN user u ON pr.user_id = u.id WHERE pr.token_hash = ? AND pr.used_at IS NULL AND pr.expires_at > datetime(\'now\')');
        $stmt->execute([$tokenHash]);
        $reset = $stmt->fetch();

        if ($reset === false) {
            flash('error', 'Ce lien de réinitialisation est invalide ou a expiré.');
            redirect('/forgot-password');
            return;
        }

        // Check if token is already used (double-check)
        if ($reset['used_at'] !== null) {
            flash('error', 'Ce lien de réinitialisation a déjà été utilisé.');
            redirect('/forgot-password');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();
            
            $newPassword = $_POST['new_password'] ?? '';
            $newPasswordConfirm = $_POST['new_password_confirm'] ?? '';
            
            $errors = [];
            
            if (strlen($newPassword) < 8) {
                $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }
            
            if (!preg_match('/[A-Za-z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
                $errors[] = 'Le mot de passe doit contenir au moins une lettre et un chiffre.';
            }
            
            if ($newPassword !== $newPasswordConfirm) {
                $errors[] = 'La confirmation ne correspond pas.';
            }
            
            if (empty($errors)) {
                try {
                    $this->userModel->updatePassword($reset['user_id'], $newPassword);
                    
                    // Mark token as used
                    $stmt = $this->db->prepare('UPDATE password_reset SET used_at = datetime(\'now\') WHERE id = ?');
                    $stmt->execute([$reset['id']]);
                    
                    session_regenerate_id(true);
                    flash('success', 'Mot de passe réinitialisé avec succès. Vous pouvez maintenant vous connecter.');
                    redirect('/login');
                } catch (Exception $e) {
                    log_error('Password reset error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue.';
                }
            }
            
            if (!empty($errors)) {
                flash('error', implode('<br>', $errors));
            }
        }
        
        $content = '<h1>Réinitialiser le mot de passe</h1>';
        $content .= '<form method="POST" action="/reset-password/' . $token . '">';
        $content .= csrf_field();
        $content .= '<div><label>Nouveau mot de passe:</label><br><input type="password" name="new_password" required></div><br>';
        $content .= '<div><label>Confirmation:</label><br><input type="password" name="new_password_confirm" required></div><br>';
        $content .= '<button type="submit">Réinitialiser</button>';
        $content .= ' <a href="/login">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
}
