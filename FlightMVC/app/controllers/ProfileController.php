<?php
declare(strict_types=1);

class ProfileController {
    private User $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function index(): void {
        AuthMiddleware::check();
        
        $user = current_user();
        if ($user === null) {
            redirect('/login');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();
            
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $currentPassword = $_POST['current_password'] ?? '';
            
            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Le nom est obligatoire.';
            }
            
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'L\'email est invalide.';
            }
            
            // Check if email changed
            if ($email !== $user['email']) {
                $existingUser = $this->userModel->findByEmail($email);
                if ($existingUser !== null && $existingUser['id'] !== $user['id']) {
                    $errors[] = 'Cet email est déjà utilisé.';
                }
                
                // Require current password if email changes
                if (empty($currentPassword)) {
                    $errors[] = 'Le mot de passe actuel est requis pour changer l\'email.';
                } else {
                    // Verify current password
                    $userWithPass = $this->userModel->findById($user['id']);
                    $stmt = Flight::get('db')->prepare('SELECT password_hash FROM user WHERE id = ?');
                    $stmt->execute([$user['id']]);
                    $hashRow = $stmt->fetch();
                    
                    if ($hashRow && !password_verify($currentPassword, $hashRow['password_hash'])) {
                        $errors[] = 'Le mot de passe actuel est incorrect.';
                    }
                }
            }
            
            if (empty($errors)) {
                try {
                    $this->userModel->update($user['id'], $name, $email);
                    session_regenerate_id(true);
                    flash('success', 'Profil mis à jour avec succès.');
                    redirect('/profile');
                } catch (Exception $e) {
                    log_error('Profile update error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue.';
                }
            }
            
            if (!empty($errors)) {
                flash('error', implode('<br>', $errors));
            }
        }
        
        $user = current_user();
        $isEmailVerified = $this->userModel->isEmailVerified($user['id']);

        $content = '<h1>Mon Profil</h1>';

        // Email verification status
        if ($isEmailVerified) {
            $content .= '<div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">';
            $content .= '✓ Votre adresse email est vérifiée.';
            $content .= '</div>';
        } else {
            $content .= '<div style="background: #fff3cd; color: #856404; padding: 10px; border-radius: 5px; margin-bottom: 20px;">';
            $content .= '⚠ Votre adresse email n\'est pas encore vérifiée. ';
            $content .= '<form method="POST" action="/resend-verification" style="display: inline;">';
            $content .= csrf_field();
            $content .= '<button type="submit" style="background: #007bff; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Renvoyer le lien</button>';
            $content .= '</form>';
            $content .= '</div>';
        }

        $content .= '<form method="POST" action="/profile">';
        $content .= csrf_field();
        $content .= '<div><label>Nom:</label><br><input type="text" name="name" value="' . e($user['name']) . '" required></div><br>';
        $content .= '<div><label>Email:</label><br><input type="email" name="email" value="' . e($user['email']) . '" required></div><br>';
        $content .= '<div><label>Mot de passe actuel (requis seulement pour changer l\'email):</label><br><input type="password" name="current_password"></div><br>';
        $content .= '<button type="submit">Mettre à jour</button>';
        $content .= '</form>';
        
        $content .= '<h2>Changer le mot de passe</h2>';
        $content .= '<form method="POST" action="/profile/password">';
        $content .= csrf_field();
        $content .= '<div><label>Ancien mot de passe:</label><br><input type="password" name="old_password" required></div><br>';
        $content .= '<div><label>Nouveau mot de passe:</label><br><input type="password" name="new_password" required></div><br>';
        $content .= '<div><label>Confirmation:</label><br><input type="password" name="new_password_confirm" required></div><br>';
        $content .= '<button type="submit">Changer le mot de passe</button>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function updatePassword(): void {
        AuthMiddleware::check();
        
        $user = current_user();
        if ($user === null) {
            redirect('/login');
            return;
        }
        
        CsrfMiddleware::check();
        
        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $newPasswordConfirm = $_POST['new_password_confirm'] ?? '';
        
        $errors = [];
        
        if (empty($oldPassword)) {
            $errors[] = 'L\'ancien mot de passe est requis.';
        }
        
        if (strlen($newPassword) < 8) {
            $errors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }
        
        if (!preg_match('/[A-Za-z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
            $errors[] = 'Le mot de passe doit contenir au moins une lettre et un chiffre.';
        }
        
        if ($newPassword !== $newPasswordConfirm) {
            $errors[] = 'La confirmation ne correspond pas.';
        }
        
        // Verify old password
        $stmt = Flight::get('db')->prepare('SELECT password_hash FROM user WHERE id = ?');
        $stmt->execute([$user['id']]);
        $hashRow = $stmt->fetch();
        
        if ($hashRow && !password_verify($oldPassword, $hashRow['password_hash'])) {
            $errors[] = 'L\'ancien mot de passe est incorrect.';
        }
        
        if (empty($errors)) {
            try {
                $this->userModel->updatePassword($user['id'], $newPassword);
                session_regenerate_id(true);
                flash('success', 'Mot de passe changé avec succès.');
            } catch (Exception $e) {
                log_error('Password update error: ' . $e->getMessage());
                $errors[] = 'Une erreur est survenue.';
            }
        }
        
        if (!empty($errors)) {
            flash('error', implode('<br>', $errors));
        }
        
        redirect('/profile');
    }
}
