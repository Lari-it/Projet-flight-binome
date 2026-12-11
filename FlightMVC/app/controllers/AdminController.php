<?php
declare(strict_types=1);

class AdminController {
    private User $userModel;
    private AuditLog $auditLog;

    public function __construct() {
        $this->userModel = new User();
        $this->auditLog = new AuditLog();
    }
    
    public function users(): void {
        AuthMiddleware::check();
        
        if (!can('admin.users')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $this->userModel->paginate($page);
        $currentUser = current_user();
        
        $content = '<h1>Gestion des comptes</h1>';
        
        $content .= '<table border="1" cellpadding="5">';
        $content .= '<tr><th>ID</th><th>Nom</th><th>Email</th><th>Rôle</th><th>Actif</th><th>Créé le</th><th>Actions</th></tr>';
        
        foreach ($result['items'] as $user) {
            $content .= '<tr>';
            $content .= '<td>' . $user['id'] . '</td>';
            $content .= '<td>' . e($user['name']) . '</td>';
            $content .= '<td>' . e($user['email']) . '</td>';
            $content .= '<td>' . e($user['role']) . '</td>';
            $content .= '<td>' . ($user['is_active'] ? 'Oui' : 'Non') . '</td>';
            $content .= '<td>' . format_date($user['created_at']) . '</td>';
            $content .= '<td>';
            
            $isSelf = $user['id'] === $currentUser['id'];
            
            if (!$isSelf) {
                $content .= '<a href="/admin/users/' . $user['id'] . '/role">Changer rôle</a> ';
                $content .= '<a href="/admin/users/' . $user['id'] . '/toggle">' . ($user['is_active'] ? 'Désactiver' : 'Activer') . '</a>';
            } else {
                $content .= '(Votre compte)';
            }
            
            $content .= '</td>';
            $content .= '</tr>';
        }
        
        $content .= '</table>';
        
        // Pagination
        if ($result['pages'] > 1) {
            $content .= '<p>Page ' . $page . ' sur ' . $result['pages'] . '</p>';
            $content .= '<p>';
            for ($i = 1; $i <= $result['pages']; $i++) {
                if ($i === $page) {
                    $content .= $i . ' ';
                } else {
                    $content .= '<a href="/admin/users?page=' . $i . '">' . $i . '</a> ';
                }
            }
            $content .= '</p>';
        }
        
        $content .= '<p><a href="/">Retour</a></p>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function updateRole(int $id): void {
        AuthMiddleware::check();
        
        if (!can('admin.users')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        CsrfMiddleware::check();
        
        $currentUser = current_user();
        if ($id === $currentUser['id']) {
            flash('error', 'Vous ne pouvez pas modifier votre propre rôle.');
            redirect('/admin/users');
            return;
        }
        
        $user = $this->userModel->findById($id);
        if ($user === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $newRole = $_POST['role'] ?? '';
        
        if (!in_array($newRole, ['user', 'manager', 'admin'], true)) {
            flash('error', 'Rôle invalide.');
            redirect('/admin/users');
            return;
        }
        
        try {
            $oldRole = $user['role'];
            $this->userModel->updateRole($id, $newRole);
            $this->auditLog->logRoleChange($id, $oldRole, $newRole, $currentUser['id']);
            flash('success', 'Rôle mis à jour avec succès.');
        } catch (Exception $e) {
            log_error('Role update error: ' . $e->getMessage());
            flash('error', 'Une erreur est survenue.');
        }
        
        redirect('/admin/users');
    }
    
    public function toggleActive(int $id): void {
        AuthMiddleware::check();
        
        if (!can('admin.users')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        CsrfMiddleware::check();
        
        $currentUser = current_user();
        if ($id === $currentUser['id']) {
            flash('error', 'Vous ne pouvez pas désactiver votre propre compte.');
            redirect('/admin/users');
            return;
        }
        
        $user = $this->userModel->findById($id);
        if ($user === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        try {
            $this->userModel->toggleActive($id, !$user['is_active']);
            flash('success', 'Compte ' . ($user['is_active'] ? 'désactivé' : 'activé') . ' avec succès.');
        } catch (Exception $e) {
            log_error('Toggle active error: ' . $e->getMessage());
            flash('error', 'Une erreur est survenue.');
        }
        
        redirect('/admin/users');
    }
}
