<?php
declare(strict_types=1);

class AgencyController {
    private Agency $agencyModel;
    private AuditLog $auditLog;

    public function __construct() {
        $this->agencyModel = new Agency();
        $this->auditLog = new AuditLog();
    }
    
    public function index(): void {
        AuthMiddleware::check();
        
        $agencies = $this->agencyModel->all();
        
        $content = '<h1>Agences</h1>';
        
        if (can('agencies.create')) {
            $content .= '<p><a href="/agencies/new">Nouvelle agence</a></p>';
        }
        
        $content .= '<table border="1" cellpadding="5">';
        $content .= '<tr><th>Nom</th><th>Ville</th><th>Adresse</th><th>Téléphone</th><th>Actions</th></tr>';
        
        foreach ($agencies as $agency) {
            $content .= '<tr>';
            $content .= '<td>' . e($agency['name']) . '</td>';
            $content .= '<td>' . e($agency['city']) . '</td>';
            $content .= '<td>' . e($agency['address'] ?? '-') . '</td>';
            $content .= '<td>' . e($agency['phone'] ?? '-') . '</td>';
            $content .= '<td>';
            if (can('agencies.edit')) {
                $content .= '<a href="/agencies/' . $agency['id'] . '/edit">Modifier</a> ';
            }
            if (can('agencies.delete')) {
                $content .= '<a href="/agencies/' . $agency['id'] . '/delete">Supprimer</a>';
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
        
        if (!can('agencies.create')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();
            
            $name = trim($_POST['name'] ?? '');
            $city = trim($_POST['city'] ?? '');
            $address = trim($_POST['address'] ?? '') ?: null;
            $phone = trim($_POST['phone'] ?? '') ?: null;
            
            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Le nom est obligatoire.';
            }
            
            if (empty($city)) {
                $errors[] = 'La ville est obligatoire.';
            }
            
            if (empty($errors)) {
                try {
                    $this->agencyModel->create($name, $city, $address, $phone);
                    flash('success', 'Agence créée avec succès.');
                    redirect('/agencies');
                } catch (Exception $e) {
                    log_error('Agency creation error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue.';
                }
            }
            
            if (!empty($errors)) {
                set_old_input(['name' => $name, 'city' => $city, 'address' => $address, 'phone' => $phone]);
                flash('error', implode('<br>', $errors));
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            clear_old_input();
        }
        
        $content = '<h1>Nouvelle Agence</h1>';
        $content .= '<form method="POST" action="/agencies">';
        $content .= csrf_field();
        $content .= '<div><label>Nom:</label><br><input type="text" name="name" value="' . e(old('name')) . '" required></div><br>';
        $content .= '<div><label>Ville:</label><br><input type="text" name="city" value="' . e(old('city')) . '" required></div><br>';
        $content .= '<div><label>Adresse:</label><br><input type="text" name="address" value="' . e(old('address')) . '"></div><br>';
        $content .= '<div><label>Téléphone:</label><br><input type="text" name="phone" value="' . e(old('phone')) . '"></div><br>';
        $content .= '<button type="submit">Créer</button>';
        $content .= ' <a href="/agencies">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function edit(int $id): void {
        AuthMiddleware::check();
        
        if (!can('agencies.edit')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $agency = $this->agencyModel->find($id);
        if ($agency === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();
            
            $name = trim($_POST['name'] ?? '');
            $city = trim($_POST['city'] ?? '');
            $address = trim($_POST['address'] ?? '') ?: null;
            $phone = trim($_POST['phone'] ?? '') ?: null;
            
            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Le nom est obligatoire.';
            }
            
            if (empty($city)) {
                $errors[] = 'La ville est obligatoire.';
            }
            
            if (empty($errors)) {
                try {
                    $this->agencyModel->update($id, $name, $city, $address, $phone);
                    flash('success', 'Agence modifiée avec succès.');
                    redirect('/agencies');
                } catch (Exception $e) {
                    log_error('Agency update error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue.';
                }
            }
            
            if (!empty($errors)) {
                set_old_input(['name' => $name, 'city' => $city, 'address' => $address, 'phone' => $phone]);
                flash('error', implode('<br>', $errors));
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            clear_old_input();
        }
        
        $content = '<h1>Modifier Agence</h1>';
        $content .= '<form method="POST" action="/agencies/' . $id . '">';
        $content .= csrf_field();
        $content .= '<div><label>Nom:</label><br><input type="text" name="name" value="' . e(old('name') ?: $agency['name']) . '" required></div><br>';
        $content .= '<div><label>Ville:</label><br><input type="text" name="city" value="' . e(old('city') ?: $agency['city']) . '" required></div><br>';
        $content .= '<div><label>Adresse:</label><br><input type="text" name="address" value="' . e(old('address') ?: $agency['address']) . '"></div><br>';
        $content .= '<div><label>Téléphone:</label><br><input type="text" name="phone" value="' . e(old('phone') ?: $agency['phone']) . '"></div><br>';
        $content .= '<button type="submit">Modifier</button>';
        $content .= ' <a href="/agencies">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function confirmDelete(int $id): void {
        AuthMiddleware::check();
        
        if (!can('agencies.delete')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $agency = $this->agencyModel->find($id);
        if ($agency === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $hasVehicles = $this->agencyModel->hasVehicles($id);
        
        $content = '<h1>Supprimer Agence</h1>';
        $content .= '<p>Êtes-vous sûr de vouloir supprimer l\'agence <strong>' . e($agency['name']) . '</strong> (' . e($agency['city']) . ') ?</p>';
        
        if ($hasVehicles) {
            $content .= '<p class="alert alert-error"><strong>Attention:</strong> Des véhicules sont rattachés à cette agence. La suppression est refusée.</p>';
            $content .= '<p><a href="/agencies">Retour</a></p>';
        } else {
            $content .= '<form method="POST" action="/agencies/' . $id . '/delete">';
            $content .= csrf_field();
            $content .= '<button type="submit">Confirmer la suppression</button>';
            $content .= ' <a href="/agencies">Annuler</a>';
            $content .= '</form>';
        }
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function destroy(int $id): void {
        AuthMiddleware::check();
        
        if (!can('agencies.delete')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        CsrfMiddleware::check();
        
        $agency = $this->agencyModel->find($id);
        if ($agency === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        if ($this->agencyModel->hasVehicles($id)) {
            flash('error', 'Impossible de supprimer cette agence car des véhicules y sont rattachés.');
            redirect('/agencies/' . $id . '/delete');
            return;
        }
        
        try {
            $this->agencyModel->delete($id);
            $this->auditLog->logDelete(current_user()['id'], 'agency', $id, true);
            flash('success', 'Agence supprimée avec succès.');
        } catch (Exception $e) {
            log_error('Agency deletion error: ' . $e->getMessage());
            flash('error', 'Une erreur est survenue.');
        }
        
        redirect('/agencies');
    }
}
