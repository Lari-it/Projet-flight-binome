<?php
declare(strict_types=1);

class ClientController {
    private Customer $customerModel;
    private AuditLog $auditLog;

    public function __construct() {
        $this->customerModel = new Customer();
        $this->auditLog = new AuditLog();
    }
    
    public function index(): void {
        AuthMiddleware::check();
        
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $sort = $_GET['sort'] ?? 'last_name';
        $dir = $_GET['dir'] ?? 'ASC';
        $q = $_GET['q'] ?? '';
        
        $result = $this->customerModel->paginate($page, $perPage, $sort, $dir, $q);
        
        $content = '<h1>Clients</h1>';
        
        // Search form
        $content .= '<form method="GET" action="/clients">';
        $content .= '<input type="text" name="q" value="' . e($q) . '" placeholder="Rechercher...">';
        $content .= '<button type="submit">Rechercher</button>';
        if ($q !== '') {
            $content .= ' <a href="/clients">Effacer</a>';
        }
        $content .= '</form>';
        
        // New client link
        if (can('clients.create')) {
            $content .= '<p><a href="/clients/new">Nouveau client</a></p>';
        }
        
        // Table
        if (empty($result['items'])) {
            $content .= '<p>Aucun client ne correspond aux critères de recherche.</p>';
        } else {
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th><a href="/clients?sort=last_name&dir=' . ($sort === 'last_name' && $dir === 'ASC' ? 'DESC' : 'ASC') . '">Nom</a></th>';
            $content .= '<th><a href="/clients?sort=first_name&dir=' . ($sort === 'first_name' && $dir === 'ASC' ? 'DESC' : 'ASC') . '">Prénom</a></th>';
            $content .= '<th>Téléphone</th><th>Email</th><th>Permis</th><th>Actions</th></tr>';

            foreach ($result['items'] as $customer) {
            $content .= '<tr>';
            $content .= '<td>' . e($customer['last_name']) . '</td>';
            $content .= '<td>' . e($customer['first_name']) . '</td>';
            $content .= '<td>' . e($customer['phone']) . '</td>';
            $content .= '<td>' . e($customer['email'] ?? '-') . '</td>';
            $content .= '<td>' . e($customer['license_number']) . '</td>';
            $content .= '<td>';
            $content .= '<a href="/clients/' . $customer['id'] . '">Voir</a> ';
            if (can('clients.edit')) {
                $content .= '<a href="/clients/' . $customer['id'] . '/edit">Modifier</a> ';
            }
            if (can('clients.delete')) {
                $content .= '<a href="/clients/' . $customer['id'] . '/delete">Supprimer</a>';
            }
                $content .= '</td>';
                $content .= '</tr>';
            }

            $content .= '</table>';
        }
        
        // Pagination
        if ($result['pages'] > 1) {
            $content .= '<p>Page ' . $page . ' sur ' . $result['pages'] . ' - Total: ' . $result['total'] . '</p>';
        // Empty state
        if (empty($result['items'])) {
            $content .= '<div class="empty-state">';
            $content .= '<div class="empty-state-icon">👥</div>';
            $content .= '<div class="empty-state-title">Aucun client trouvé</div>';
            $content .= '<p>';
            if ($q !== '') {
                $content .= 'Aucun client ne correspond à votre recherche. <a href="/clients">Effacer les filtres</a>';
            } else {
                $content .= 'Commencez par ajouter votre premier client.';
                if (can('clients.create')) {
                    $content .= ' <a href="/clients/new">Créer un client</a>';
                }
            }
            $content .= '</p>';
            $content .= '</div>';
        } else {
            // Table
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th><a href="/clients?sort=last_name&dir=' . ($sort === 'last_name' && $dir === 'ASC' ? 'DESC' : 'ASC') . '">Nom</a></th>';
            $content .= '<th><a href="/clients?sort=first_name&dir=' . ($sort === 'first_name' && $dir === 'ASC' ? 'DESC' : 'ASC') . '">Prénom</a></th>';
            $content .= '<th>Téléphone</th><th>Email</th><th>Permis</th><th>Actions</th></tr>';
            
            foreach ($result['items'] as $customer) {
                $content .= '<tr>';
                $content .= '<td>' . e($customer['last_name']) . '</td>';
                $content .= '<td>' . e($customer['first_name']) . '</td>';
                $content .= '<td>' . e($customer['phone']) . '</td>';
                $content .= '<td>' . e($customer['email'] ?? '-') . '</td>';
                $content .= '<td>' . e($customer['license_number']) . '</td>';
                $content .= '<td>';
                $content .= '<a href="/clients/' . $customer['id'] . '">Voir</a> ';
                if (can('clients.edit')) {
                    $content .= '<a href="/clients/' . $customer['id'] . '/edit">Modifier</a> ';
                }
                if (can('clients.delete')) {
                    $content .= '<a href="/clients/' . $customer['id'] . '/delete">Supprimer</a>';
                }
                $content .= '</td>';
                $content .= '</tr>';
            }
            
            $content .= '</table>';
            
            // Pagination
            $params = array_filter(['sort' => $sort, 'dir' => $dir, 'q' => $q]);
            $content .= render_pagination($page, $result['pages'], $result['total'], '/clients', $params);
        }
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function show(int $id): void {
        AuthMiddleware::check();
        
        $customer = $this->customerModel->find($id);
        if ($customer === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $rentals = $this->customerModel->getRentals($id);
        
        $content = '<h1>Détail Client</h1>';
        $content .= '<p><strong>Nom:</strong> ' . e($customer['last_name']) . '</p>';
        $content .= '<p><strong>Prénom:</strong> ' . e($customer['first_name']) . '</p>';
        $content .= '<p><strong>Téléphone:</strong> ' . e($customer['phone']) . '</p>';
        $content .= '<p><strong>Email:</strong> ' . e($customer['email'] ?? '-') . '</p>';
        $content .= '<p><strong>N° de permis:</strong> ' . e($customer['license_number']) . '</p>';
        $content .= '<p><a href="/clients">Retour à la liste</a></p>';
        
        if (can('clients.edit')) {
            $content .= ' <a href="/clients/' . $id . '/edit">Modifier</a>';
        }
        
        $content .= '<h2>Contrats de location</h2>';
        if (empty($rentals)) {
            $content .= '<p>Aucun contrat.</p>';
        } else {
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th>ID</th><th>Dates</th><th>Statut</th><th>Total</th><th>Employé</th></tr>';
            foreach ($rentals as $rental) {
                $content .= '<tr>';
                $content .= '<td><a href="/rentals/' . $rental['id'] . '">' . $rental['id'] . '</a></td>';
                $content .= '<td>' . format_date($rental['start_date']) . ' - ' . format_date($rental['end_date']) . '</td>';
                $content .= '<td>' . e($rental['status']) . '</td>';
                $content .= '<td>' . format_money($rental['total']) . '</td>';
                $content .= '<td>' . e($rental['user_name']) . '</td>';
                $content .= '</tr>';
            }
            $content .= '</table>';
        }
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function create(): void {
        AuthMiddleware::check();
        
        if (!can('clients.create')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();

            // Anti-double-submit
            $formToken = $_POST['_form_token'] ?? '';
            if (!verify_form_token($formToken)) {
                flash('error', 'Formulaire déjà soumis. Veuillez rafraîchir la page.');
                redirect('/clients/new');
            }

            $lastName = trim($_POST['last_name'] ?? '');
            $firstName = trim($_POST['first_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '') ?: null;
            $licenseNumber = trim($_POST['license_number'] ?? '');
            
            // Validation
            $errors = [];
            
            if (empty($lastName) || strlen($lastName) > 80) {
                $errors[] = 'Le nom est obligatoire et doit faire moins de 80 caractères.';
            }
            
            if (empty($firstName) || strlen($firstName) > 80) {
                $errors[] = 'Le prénom est obligatoire et doit faire moins de 80 caractères.';
            }
            
            if (empty($phone)) {
                $errors[] = 'Le téléphone est obligatoire.';
            }
            
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'L\'email est invalide.';
            }
            
            if (empty($licenseNumber)) {
                $errors[] = 'Le numéro de permis est obligatoire.';
            }
            
            if ($this->customerModel->findByLicenseNumber($licenseNumber) !== null) {
                $errors[] = 'Ce numéro de permis est déjà utilisé.';
            }
            
            if (empty($errors)) {
                try {
                    $this->customerModel->create($lastName, $firstName, $phone, $email, $licenseNumber);
                    flash('success', 'Client créé avec succès.');
                    redirect('/clients');
                } catch (Exception $e) {
                    log_error('Customer creation error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue lors de la création du client.';
                }
            }
            
            if (!empty($errors)) {
                set_old_input(['last_name' => $lastName, 'first_name' => $firstName, 'phone' => $phone, 'email' => $email, 'license_number' => $licenseNumber]);
                flash('error', implode('<br>', $errors));
            }
        }
        
        clear_old_input();
        
        $content = '<h1>Nouveau Client</h1>';
        $content .= '<form method="POST" action="/clients">';
        $content .= csrf_field();
        $content .= '<input type="hidden" name="_form_token" value="' . form_token() . '">';
        $content .= '<div><label>Nom:</label><br><input type="text" name="last_name" value="' . e(old('last_name')) . '" required maxlength="80"></div><br>';
        $content .= '<div><label>Prénom:</label><br><input type="text" name="first_name" value="' . e(old('first_name')) . '" required maxlength="80"></div><br>';
        $content .= '<div><label>Téléphone:</label><br><input type="text" name="phone" value="' . e(old('phone')) . '" required></div><br>';
        $content .= '<div><label>Email:</label><br><input type="email" name="email" value="' . e(old('email')) . '"></div><br>';
        $content .= '<div><label>N° de permis:</label><br><input type="text" name="license_number" value="' . e(old('license_number')) . '" required></div><br>';
        $content .= '<button type="submit">Créer</button>';
        $content .= ' <a href="/clients">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function edit(int $id): void {
        AuthMiddleware::check();
        
        if (!can('clients.edit')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $customer = $this->customerModel->find($id);
        if ($customer === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();

            // Anti-double-submit
            $formToken = $_POST['_form_token'] ?? '';
            if (!verify_form_token($formToken)) {
                flash('error', 'Formulaire déjà soumis. Veuillez rafraîchir la page.');
                redirect('/clients/' . $id . '/edit');
            }

            $lastName = trim($_POST['last_name'] ?? '');
            $firstName = trim($_POST['first_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '') ?: null;
            $licenseNumber = trim($_POST['license_number'] ?? '');
            
            // Validation
            $errors = [];
            
            if (empty($lastName) || strlen($lastName) > 80) {
                $errors[] = 'Le nom est obligatoire et doit faire moins de 80 caractères.';
            }
            
            if (empty($firstName) || strlen($firstName) > 80) {
                $errors[] = 'Le prénom est obligatoire et doit faire moins de 80 caractères.';
            }
            
            if (empty($phone)) {
                $errors[] = 'Le téléphone est obligatoire.';
            }
            
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'L\'email est invalide.';
            }
            
            if (empty($licenseNumber)) {
                $errors[] = 'Le numéro de permis est obligatoire.';
            }
            
            if ($this->customerModel->findByLicenseNumberExcludingId($licenseNumber, $id) !== null) {
                $errors[] = 'Ce numéro de permis est déjà utilisé.';
            }
            
            if (empty($errors)) {
                try {
                    $this->customerModel->update($id, $lastName, $firstName, $phone, $email, $licenseNumber);
                    flash('success', 'Client modifié avec succès.');
                    redirect('/clients/' . $id);
                } catch (Exception $e) {
                    log_error('Customer update error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue lors de la modification du client.';
                }
            }
            
            if (!empty($errors)) {
                set_old_input(['last_name' => $lastName, 'first_name' => $firstName, 'phone' => $phone, 'email' => $email, 'license_number' => $licenseNumber]);
                flash('error', implode('<br>', $errors));
            }
        }
        
        clear_old_input();
        
        $content = '<h1>Modifier Client</h1>';
        $content .= '<form method="POST" action="/clients/' . $id . '" data-save-form>';
        $content .= csrf_field();
        $content .= '<input type="hidden" name="_form_token" value="' . form_token() . '">';
        $content .= '<div><label>Nom:</label><br><input type="text" name="last_name" value="' . e(old('last_name') ?: $customer['last_name']) . '" required maxlength="80"></div><br>';
        $content .= '<div><label>Prénom:</label><br><input type="text" name="first_name" value="' . e(old('first_name') ?: $customer['first_name']) . '" required maxlength="80"></div><br>';
        $content .= '<div><label>Téléphone:</label><br><input type="text" name="phone" value="' . e(old('phone') ?: $customer['phone']) . '" required></div><br>';
        $content .= '<div><label>Email:</label><br><input type="email" name="email" value="' . e(old('email') ?: $customer['email']) . '"></div><br>';
        $content .= '<div><label>N° de permis:</label><br><input type="text" name="license_number" value="' . e(old('license_number') ?: $customer['license_number']) . '" required></div><br>';
        $content .= '<button type="submit">Modifier</button>';
        $content .= ' <a href="/clients/' . $id . '">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function confirmDelete(int $id): void {
        AuthMiddleware::check();
        
        if (!can('clients.delete')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $customer = $this->customerModel->find($id);
        if ($customer === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $hasRentals = $this->customerModel->hasRentals($id);
        
        $content = '<h1>Supprimer Client</h1>';
        $content .= '<p>Êtes-vous sûr de vouloir supprimer le client <strong>' . e($customer['last_name']) . ' ' . e($customer['first_name']) . '</strong> ?</p>';
        
        if ($hasRentals) {
            $content .= '<p style="color: red;"><strong>Attention:</strong> Ce client a des contrats de location. La suppression est refusée.</p>';
            $content .= '<p><a href="/clients/' . $id . '">Retour</a></p>';
        } else {
            $content .= '<form method="POST" action="/clients/' . $id . '/delete">';
            $content .= csrf_field();
            $content .= '<button type="submit">Confirmer la suppression</button>';
            $content .= ' <a href="/clients/' . $id . '">Annuler</a>';
            $content .= '</form>';
        }
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function destroy(int $id): void {
        AuthMiddleware::check();
        
        if (!can('clients.delete')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        CsrfMiddleware::check();
        
        $customer = $this->customerModel->find($id);
        if ($customer === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        if ($this->customerModel->hasRentals($id)) {
            flash('error', 'Impossible de supprimer ce client car il a des contrats de location.');
            redirect('/clients/' . $id . '/delete');
            return;
        }
        
        try {
            $this->customerModel->delete($id);
            $this->auditLog->logDelete(current_user()['id'], 'customer', $id, true);
            flash('success', 'Client supprimé avec succès.');
        } catch (Exception $e) {
            log_error('Customer deletion error: ' . $e->getMessage());
            flash('error', 'Une erreur est survenue lors de la suppression du client.');
        }
        
        redirect('/clients');
    }
}
