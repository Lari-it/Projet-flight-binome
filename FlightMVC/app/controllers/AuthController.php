<?php
declare(strict_types=1);

class AuthController {
    private User $userModel;
    private PDO $db;
    private AuditLog $auditLog;

    public function __construct() {
        $this->userModel = new User();
        $this->db = Flight::get('db');
        $this->auditLog = new AuditLog();
    }

    private function createEmailVerificationToken(int $userId, string $email): void {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $stmt = $this->db->prepare('INSERT INTO email_verification (user_id, token_hash, expires_at) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $tokenHash, $expiresAt]);

        // Log the verification link (in dev mode, no SMTP configured)
        $verifyLink = 'http://' . $_SERVER['HTTP_HOST'] . '/verify-email/' . $token;
        $logMessage = "Email verification link for $email: $verifyLink\n";
        file_put_contents(__DIR__ . '/../log/mail.log', $logMessage, FILE_APPEND);
    }
    
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();
            
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';
            
            // Validation
            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Le nom est obligatoire.';
            }
            
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'L\'email est invalide.';
            }
            
            if ($this->userModel->findByEmail($email) !== null) {
                $errors[] = 'Cet email est déjà utilisé.';
            }
            
            if (strlen($password) < 8) {
                $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }
            
            if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
                $errors[] = 'Le mot de passe doit contenir au moins une lettre et un chiffre.';
            }
            
            if ($password !== $passwordConfirm) {
                $errors[] = 'La confirmation du mot de passe ne correspond pas.';
            }
            
            if (empty($errors)) {
                try {
                    $userId = $this->userModel->create($name, $email, $password);
                    $this->createEmailVerificationToken($userId, $email);
                    flash('success', 'Compte créé avec succès. Un lien de vérification a été envoyé à votre adresse email.');
                    redirect('/login');
                } catch (Exception $e) {
                    log_error('Registration error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue lors de la création du compte.';
                }
            }
            
            if (!empty($errors)) {
                set_old_input(['name' => $name, 'email' => $email]);
                flash('error', implode('<br>', $errors));
                redirect('/register');
            }
        }
        
        require __DIR__ . '/../views/auth/register.php';
    }
    
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();
            
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            // Check rate limiting (simple implementation)
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $rateLimitKey = "login_attempts_{$email}_{$ip}";
            
            if (isset($_SESSION[$rateLimitKey]) && $_SESSION[$rateLimitKey]['count'] >= 5 && (time() - $_SESSION[$rateLimitKey]['first_attempt']) < 600) {
                flash('error', 'Trop de tentatives. Réessayez dans 10 minutes.');
                redirect('/login');
            }
            
            $user = $this->userModel->findByEmail($email);
            
            // Generic error message (don't reveal if email exists)
            if ($user === null || !password_verify($password, $user['password_hash'])) {
                // Track failed attempt
                if (!isset($_SESSION[$rateLimitKey])) {
                    $_SESSION[$rateLimitKey] = ['count' => 0, 'first_attempt' => time()];
                }
                $_SESSION[$rateLimitKey]['count']++;

                // Log failed login attempt
                $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
                $this->auditLog->logFailedLogin($email, $ip);

                flash('error', 'Identifiants incorrects.');
                redirect('/login');
            }
            
            // Check if account is active
            if (!$user['is_active']) {
                flash('error', 'Ce compte a été désactivé.');
                redirect('/login');
            }
            
            // Successful login
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            unset($_SESSION[$rateLimitKey]);

            // Check if email is verified
            if ($this->userModel->isEmailVerified($user['id'])) {
                $intendedUrl = $_SESSION['_intended_url'] ?? '/';
                unset($_SESSION['_intended_url']);
                flash('success', 'Connexion réussie.');
                redirect($intendedUrl);
            } else {
                flash('warning', 'Connexion réussie. Veuillez vérifier votre adresse email pour accéder à toutes les fonctionnalités.');
                redirect('/profile');
            }
        }
        
        require __DIR__ . '/../views/auth/login.php';
    }
    
    public function logout(): void {
        CsrfMiddleware::check();
        session_destroy();
        session_start();
        flash('success', 'Vous avez été déconnecté.');
        redirect('/login');
    }
}
