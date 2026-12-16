<?php
declare(strict_types=1);

class CategoryController {
    private Category $categoryModel;
    private AuditLog $auditLog;

    public function __construct() {
        $this->categoryModel = new Category();
        $this->auditLog = new AuditLog();
    }
    
    public function index(): void {
        AuthMiddleware::check();
        
        $categories = $this->categoryModel->all();
        
        $content = '<h1>Catégories</h1>';
        
        if (can('categories.create')) {
            $content .= '<p><a href="/categories/new">Nouvelle catégorie</a></p>';
        }
        
        $content .= '<table border="1" cellpadding="5">';
        $content .= '<tr><th>Libellé</th><th>Description</th><th>Actions</th></tr>';
        
        foreach ($categories as $category) {
            $content .= '<tr>';
            $content .= '<td>' . e($category['label']) . '</td>';
            $content .= '<td>' . e($category['description'] ?? '-') . '</td>';
            $content .= '<td>';
            if (can('categories.edit')) {
                $content .= '<a href="/categories/' . $category['id'] . '/edit">Modifier</a> ';
            }
            if (can('categories.delete')) {
                $content .= '<a href="/categories/' . $category['id'] . '/delete">Supprimer</a>';
            }
            $content .= '</td>';
            $content .= '</tr>';
        }
        
        $content .= '</table>';
        $content .= '<p><a href="/">Retour</a></p>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function create(): void {
        AuthMiddleware::check();
        
        if (!can('categories.create')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            clear_old_input();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();

            // Anti-double-submit
            $formToken = $_POST['_form_token'] ?? '';
            if (!verify_form_token($formToken)) {
                flash('error', 'Formulaire déjà soumis. Veuillez rafraîchir la page.');
                redirect('/categories/new');
            }

            $label = trim($_POST['label'] ?? '');
            $description = trim($_POST['description'] ?? '') ?: null;

            $errors = [];

            if (empty($label)) {
                $errors['label'] = 'Le libellé est obligatoire.';
            }

            if ($this->categoryModel->findByLabel($label) !== null) {
                $errors['label'] = 'Ce libellé existe déjà.';
            }

            if (empty($errors)) {
                try {
                    $this->categoryModel->create($label, $description);
                    flash('success', 'Catégorie créée avec succès.');
                    redirect('/categories');
                } catch (Exception $e) {
                    log_error('Category creation error: ' . $e->getMessage());
                    $errors['general'] = 'Une erreur est survenue.';
                }
            }

            if (!empty($errors)) {
                set_old_input(['label' => $label, 'description' => $description, 'errors' => $errors]);
                flash('error', 'Veuillez corriger les erreurs ci-dessous.');
            }
        }
        
        $content = '<h1>Nouvelle Catégorie</h1>';
        $content .= '<form method="POST" action="/categories">';
        $content .= csrf_field();
        $content .= '<input type="hidden" name="_form_token" value="' . form_token() . '">';
        $content .= '<div><label>Libellé:</label><br><input type="text" name="label" value="' . e(old('label')) . '" required></div><br>';
        $content .= '<div><label>Description:</label><br><textarea name="description" rows="3">' . e(old('description')) . '</textarea></div><br>';
        $content .= '<button type="submit">Créer</button>';
        $content .= ' <a href="/categories">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function edit(int $id): void {
        AuthMiddleware::check();
        
        if (!can('categories.edit')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            clear_old_input();
        }

        $category = $this->categoryModel->find($id);
        if ($category === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();

            // Anti-double-submit
            $formToken = $_POST['_form_token'] ?? '';
            if (!verify_form_token($formToken)) {
                flash('error', 'Formulaire déjà soumis. Veuillez rafraîchir la page.');
                redirect('/categories/' . $id . '/edit');
            }

            $label = trim($_POST['label'] ?? '');
            $description = trim($_POST['description'] ?? '') ?: null;

            $errors = [];

            if (empty($label)) {
                $errors['label'] = 'Le libellé est obligatoire.';
            }

            if ($this->categoryModel->findByLabelExcludingId($label, $id) !== null) {
                $errors['label'] = 'Ce libellé existe déjà.';
            }

            if (empty($errors)) {
                try {
                    $this->categoryModel->update($id, $label, $description);
                    flash('success', 'Catégorie modifiée avec succès.');
                    redirect('/categories');
                } catch (Exception $e) {
                    log_error('Category update error: ' . $e->getMessage());
                    $errors['general'] = 'Une erreur est survenue.';
                }
            }

            if (!empty($errors)) {
                set_old_input(['label' => $label, 'description' => $description, 'errors' => $errors]);
                flash('error', 'Veuillez corriger les erreurs ci-dessous.');
            }
        }
        
        $content = '<h1>Modifier Catégorie</h1>';
        $content .= '<form method="POST" action="/categories/' . $id . '">';
        $content .= csrf_field();
        $content .= '<input type="hidden" name="_form_token" value="' . form_token() . '">';
        $content .= '<div><label>Libellé:</label><br><input type="text" name="label" value="' . e(old('label') ?: $category['label']) . '" required></div><br>';
        $content .= '<div><label>Description:</label><br><textarea name="description" rows="3">' . e(old('description') ?: $category['description']) . '</textarea></div><br>';
        $content .= '<button type="submit">Modifier</button>';
        $content .= ' <a href="/categories">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function confirmDelete(int $id): void {
        AuthMiddleware::check();
        
        if (!can('categories.delete')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $category = $this->categoryModel->find($id);
        if ($category === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $hasVehicles = $this->categoryModel->hasVehicles($id);
        
        $content = '<h1>Supprimer Catégorie</h1>';
        $content .= '<p>Êtes-vous sûr de vouloir supprimer la catégorie <strong>' . e($category['label']) . '</strong> ?</p>';
        
        if ($hasVehicles) {
            $content .= '<p class="alert alert-error"><strong>Attention:</strong> Des véhicules sont rattachés à cette catégorie. La suppression est refusée.</p>';
            $content .= '<p><a href="/categories">Retour</a></p>';
        } else {
            $content .= '<form method="POST" action="/categories/' . $id . '/delete">';
            $content .= csrf_field();
            $content .= '<button type="submit">Confirmer la suppression</button>';
            $content .= ' <a href="/categories">Annuler</a>';
            $content .= '</form>';
        }
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function destroy(int $id): void {
        AuthMiddleware::check();
        
        if (!can('categories.delete')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        CsrfMiddleware::check();
        
        $category = $this->categoryModel->find($id);
        if ($category === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        if ($this->categoryModel->hasVehicles($id)) {
            flash('error', 'Impossible de supprimer cette catégorie car des véhicules y sont rattachés.');
            redirect('/categories/' . $id . '/delete');
            return;
        }
        
        try {
            $this->categoryModel->delete($id);
            $this->auditLog->logDelete(current_user()['id'], 'category', $id, true);
            flash('success', 'Catégorie supprimée avec succès.');
        } catch (Exception $e) {
            log_error('Category deletion error: ' . $e->getMessage());
            flash('error', 'Une erreur est survenue.');
        }
        
        redirect('/categories');
    }
}
