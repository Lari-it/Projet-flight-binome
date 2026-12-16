<?php
declare(strict_types=1);

class ProfileController {
    private User $userModel;
    private PDO $db;

    public function __construct() {
        $this->userModel = new User();
        $this->db = Flight::get('db');
    }

    private function createEmailChangeToken(int $userId, string $newEmail): void {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $stmt = $this->db->prepare('INSERT INTO email_change_request (user_id, new_email, token_hash, expires_at) VALUES (?, ?, ?, ?)');
        $stmt->execute([$userId, $newEmail, $tokenHash, $expiresAt]);

        // Log the verification link
        $verifyLink = 'http://' . $_SERVER['HTTP_HOST'] . '/confirm-email-change/' . $token;
        $logMessage = "Email change verification link for $newEmail: $verifyLink\n";
        file_put_contents(__DIR__ . '/../log/mail.log', $logMessage, FILE_APPEND);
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
                    $stmt = $this->db->prepare('SELECT password_hash FROM user WHERE id = ?');
                    $stmt->execute([$user['id']]);
                    $hashRow = $stmt->fetch();

                    if ($hashRow && !password_verify($currentPassword, $hashRow['password_hash'])) {
                        $errors[] = 'Le mot de passe actuel est incorrect.';
                    }
                }
            }
            
            if (empty($errors)) {
                try {
                    // If email changed, send verification link instead of updating directly
                    if ($email !== $user['email']) {
                        $this->createEmailChangeToken($user['id'], $email);
                        flash('success', 'Un lien de vérification a été envoyé à votre nouvelle adresse email. L\'ancienne adresse reste active jusqu\'à la confirmation.');
                        redirect('/profile');
                    } else {
                        // Only update name if email didn't change
                        $this->userModel->update($user['id'], $name, $user['email']);
                        session_regenerate_id(true);
                        flash('success', 'Profil mis à jour avec succès.');
                        redirect('/profile');
                    }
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
        $photoUrl = profile_photo_url($user);
        $roleLabels = ['user' => 'Agent', 'manager' => 'Gestionnaire', 'admin' => 'Administrateur'];

        ob_start();
        ?>
        <div class="profile-page">
            <header class="profile-page-heading">
                <span class="profile-eyebrow">ESPACE PERSONNEL</span>
                <h1>Mon profil</h1>
                <p>Consultez et mettez à jour les informations de votre compte.</p>
            </header>

            <section class="profile-overview card" aria-label="Résumé du profil">
                <div class="profile-portrait">
                    <?php if ($photoUrl !== null): ?>
                        <img src="<?= e($photoUrl) ?>" alt="Photo de profil de <?= e($user['name']) ?>">
                    <?php else: ?>
                        <span aria-hidden="true"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span>
                    <?php endif; ?>
                </div>
                <div class="profile-summary">
                    <span class="profile-role-badge"><?= e($roleLabels[$user['role']] ?? $user['role']) ?></span>
                    <h2><?= e($user['name']) ?></h2>
                    <p><?= e($user['email']) ?></p>
                    <span class="profile-verification <?= $isEmailVerified ? 'is-verified' : 'is-pending' ?>">
                        <?= $isEmailVerified ? 'Adresse e-mail vérifiée' : 'Adresse e-mail à vérifier' ?>
                    </span>
                    <?php if (!$isEmailVerified): ?>
                        <form method="POST" action="/resend-verification" class="profile-resend-form">
                            <?= csrf_field() ?>
                            <button type="submit" class="profile-text-button">Renvoyer le lien de vérification</button>
                        </form>
                    <?php endif; ?>
                </div>
                <div class="profile-member-since">
                    <small>Membre depuis</small>
                    <strong><?= e(format_date(substr((string) $user['created_at'], 0, 10))) ?></strong>
                </div>
            </section>

            <section class="profile-photo-card card">
                <div class="profile-section-heading">
                    <span class="profile-section-icon" aria-hidden="true">◎</span>
                    <div><h2>Photo de profil</h2><p>Ajoutez une photo pour personnaliser votre espace.</p></div>
                </div>
                <form method="POST" action="/profile/photo" enctype="multipart/form-data" class="profile-photo-form">
                    <?= csrf_field() ?>
                    <label class="profile-file-control">
                        <span>Choisir une image</span>
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
                    </label>
                    <small>JPG, PNG ou WebP · 2 Mo maximum</small>
                    <button class="btn btn-primary" type="submit">Enregistrer la photo</button>
                </form>
            </section>

            <div class="profile-settings-grid">
                <section class="profile-form-card card">
                    <div class="profile-section-heading">
                        <span class="profile-section-icon" aria-hidden="true">✎</span>
                        <div><h2>Informations personnelles</h2><p>Vos informations de compte et de contact.</p></div>
                    </div>
                    <form method="POST" action="/profile" class="profile-form">
                        <?= csrf_field() ?>
                        <label for="profile-name">Nom complet</label>
                        <input id="profile-name" type="text" name="name" value="<?= e($user['name']) ?>" autocomplete="name" required>
                        <label for="profile-email">Adresse e-mail</label>
                        <input id="profile-email" type="email" name="email" value="<?= e($user['email']) ?>" autocomplete="email" required>
                        <label for="profile-current-password">Mot de passe actuel <span>(nécessaire uniquement pour changer l’adresse e-mail)</span></label>
                        <input id="profile-current-password" type="password" name="current_password" autocomplete="current-password">
                        <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
                    </form>
                </section>

                <section class="profile-form-card card">
                    <div class="profile-section-heading">
                        <span class="profile-section-icon" aria-hidden="true">◇</span>
                        <div><h2>Sécurité du compte</h2><p>Choisissez un nouveau mot de passe sécurisé.</p></div>
                    </div>
                    <form method="POST" action="/profile/password" class="profile-form">
                        <?= csrf_field() ?>
                        <label for="profile-old-password">Mot de passe actuel</label>
                        <input id="profile-old-password" type="password" name="old_password" autocomplete="current-password" required>
                        <label for="profile-new-password">Nouveau mot de passe</label>
                        <input id="profile-new-password" type="password" name="new_password" autocomplete="new-password" minlength="8" required>
                        <label for="profile-confirm-password">Confirmer le nouveau mot de passe</label>
                        <input id="profile-confirm-password" type="password" name="new_password_confirm" autocomplete="new-password" minlength="8" required>
                        <button class="btn btn-primary" type="submit">Changer le mot de passe</button>
                    </form>
                </section>
            </div>
        </div>
        <?php
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    public function updatePhoto(): void {
        AuthMiddleware::check();
        CsrfMiddleware::check();

        $user = current_user();
        if ($user === null) {
            redirect('/login');
            return;
        }

        $upload = $_FILES['photo'] ?? null;
        if (!is_array($upload) || !isset($upload['error']) || $upload['error'] === UPLOAD_ERR_NO_FILE) {
            flash('error', 'Choisissez une photo avant de l’envoyer.');
            redirect('/profile');
        }

        $uploadErrors = [
            UPLOAD_ERR_INI_SIZE => 'La photo dépasse la taille maximale autorisée par le serveur.',
            UPLOAD_ERR_FORM_SIZE => 'La photo dépasse la taille maximale autorisée.',
            UPLOAD_ERR_PARTIAL => 'Le téléversement de la photo est incomplet.',
            UPLOAD_ERR_NO_TMP_DIR => 'Le serveur ne dispose pas du dossier temporaire requis.',
            UPLOAD_ERR_CANT_WRITE => 'Le serveur n’a pas pu enregistrer la photo.',
            UPLOAD_ERR_EXTENSION => 'Le serveur a interrompu le téléversement de la photo.',
        ];
        if ($upload['error'] !== UPLOAD_ERR_OK) {
            flash('error', $uploadErrors[$upload['error']] ?? 'Le téléversement de la photo a échoué.');
            redirect('/profile');
        }

        if (!isset($upload['tmp_name'], $upload['size']) || !is_uploaded_file($upload['tmp_name'])) {
            flash('error', 'Le fichier envoyé n’est pas une image téléversée valide.');
            redirect('/profile');
        }
        $actualSize = filesize($upload['tmp_name']);
        if ($actualSize === false || $actualSize > 2 * 1024 * 1024) {
            flash('error', 'La photo ne doit pas dépasser 2 Mo.');
            redirect('/profile');
        }

        $imageInfo = @getimagesize($upload['tmp_name']);
        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if ($imageInfo === false || !isset($allowedTypes[$mimeType]) || $imageInfo['mime'] !== $mimeType) {
            flash('error', 'Format non accepté. Choisissez une image JPG, PNG ou WebP.');
            redirect('/profile');
        }
        if ($imageInfo[0] > 6000 || $imageInfo[1] > 6000 || $imageInfo[0] * $imageInfo[1] > 16000000) {
            flash('error', 'Les dimensions de la photo sont trop grandes.');
            redirect('/profile');
        }

        $directory = __DIR__ . '/../../public/assets/images/profiles';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            log_error('Could not create profile photo directory: ' . $directory);
            flash('error', 'Le serveur ne peut pas préparer le stockage des photos.');
            redirect('/profile');
        }

        $extension = $allowedTypes[$mimeType];
        $destination = $directory . '/user-' . (int) $user['id'] . '.' . $extension;
        if (!move_uploaded_file($upload['tmp_name'], $destination)) {
            log_error('Could not save uploaded profile photo for user ' . (int) $user['id']);
            flash('error', 'Le serveur n’a pas pu enregistrer la photo.');
            redirect('/profile');
        }

        foreach (array_diff(['jpg', 'png', 'webp'], [$extension]) as $oldExtension) {
            $oldPhoto = $directory . '/user-' . (int) $user['id'] . '.' . $oldExtension;
            if (is_file($oldPhoto) && !unlink($oldPhoto)) {
                log_error('Could not remove previous profile photo: ' . $oldPhoto);
            }
        }

        flash('success', 'Votre photo de profil a été mise à jour.');
        redirect('/profile');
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

    public function confirmEmailChange(string $token): void {
        AuthMiddleware::check();

        $userId = current_user_id();
        if ($userId === null) {
            redirect('/login');
            return;
        }

        $tokenHash = hash('sha256', $token);

        // Check token
        $stmt = $this->db->prepare('
            SELECT * FROM email_change_request
            WHERE user_id = ? AND token_hash = ? AND used_at IS NULL AND expires_at > datetime(\'now\')
        ');
        $stmt->execute([$userId, $tokenHash]);
        $request = $stmt->fetch();

        if ($request === false) {
            flash('error', 'Ce lien de confirmation est invalide ou a expiré.');
            redirect('/profile');
            return;
        }

        // Check if new email is still available
        $existingUser = $this->userModel->findByEmail($request['new_email']);
        if ($existingUser !== null && $existingUser['id'] !== $userId) {
            flash('error', 'Cette adresse email est déjà utilisée par un autre compte.');
            redirect('/profile');
            return;
        }

        // Update email and reset verification status
        $this->userModel->updateEmail($userId, $request['new_email']);

        // Mark token as used
        $stmt = $this->db->prepare('UPDATE email_change_request SET used_at = datetime(\'now\') WHERE id = ?');
        $stmt->execute([$request['id']]);

        session_regenerate_id(true);
        flash('success', 'Votre adresse email a été changée avec succès. Veuillez la vérifier à nouveau.');
        redirect('/profile');
    }
}
