<?php
declare(strict_types=1);

class RentalController {
    private Rental $rentalModel;
    private Customer $customerModel;
    private Vehicle $vehicleModel;
    
    public function __construct() {
        $this->rentalModel = new Rental();
        $this->customerModel = new Customer();
        $this->vehicleModel = new Vehicle();
    }
    
    public function index(): void {
        AuthMiddleware::check();
        
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $sort = $_GET['sort'] ?? 'start_date';
        $dir = $_GET['dir'] ?? 'DESC';
        $q = $_GET['q'] ?? '';
        $status = isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : null;
        $agencyId = isset($_GET['agency_id']) && $_GET['agency_id'] !== '' ? (int) $_GET['agency_id'] : null;
        $from = $_GET['from'] ?? null;
        $to = $_GET['to'] ?? null;
        
        $result = $this->rentalModel->paginate($page, $perPage, $sort, $dir, $q, $status, $agencyId, $from, $to);
        
        $content = '<h1>Contrats de Location</h1>';
        
        // Filters form
        $content .= '<form method="GET" action="/rentals">';
        $content .= '<input type="text" name="q" value="' . e($q) . '" placeholder="Rechercher (N° contrat, client)...">';
        $content .= '<select name="status"><option value="">Tous statuts</option>';
        $content .= '<option value="ongoing"' . ($status === 'ongoing' ? ' selected' : '') . '>En cours</option>';
        $content .= '<option value="finished"' . ($status === 'finished' ? ' selected' : '') . '>Terminé</option>';
        $content .= '<option value="cancelled"' . ($status === 'cancelled' ? ' selected' : '') . '>Annulé</option>';
        $content .= '</select>';
        $content .= '<input type="date" name="from" value="' . e($from ?? '') . '" placeholder="Du">';
        $content .= '<input type="date" name="to" value="' . e($to ?? '') . '" placeholder="Au">';
        $content .= '<button type="submit">Filtrer</button>';
        if ($q !== '' || $status !== null || $agencyId !== null || $from !== null || $to !== null) {
            $content .= ' <a href="/rentals">Effacer</a>';
        }
        $content .= '</form>';
        
        // New rental link
        if (can('rentals.create')) {
            $content .= '<p><a href="/rentals/new">Nouveau contrat</a></p>';
        }
        
        // Empty state
        if (empty($result['items'])) {
            $content .= '<div class="empty-state">';
            $content .= '<div class="empty-state-icon">📋</div>';
            $content .= '<div class="empty-state-title">Aucun contrat trouvé</div>';
            $content .= '<p>';
            if ($q !== '' || $status !== null || $agencyId !== null || $from !== null || $to !== null) {
                $content .= 'Aucun contrat ne correspond à vos filtres. <a href="/rentals">Effacer les filtres</a>';
            } else {
                $content .= 'Commencez par créer votre premier contrat de location.';
                if (can('rentals.create')) {
                    $content .= ' <a href="/rentals/new">Créer un contrat</a>';
                }
            }
            $content .= '</p>';
            $content .= '</div>';
        } else {
            // Table
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th>N°</th><th>Client</th><th>Dates</th><th>Statut</th><th>Total</th><th>Employé</th><th>Actions</th></tr>';
            
            foreach ($result['items'] as $rental) {
                $content .= '<tr>';
                $content .= '<td><a href="/rentals/' . $rental['id'] . '">' . $rental['id'] . '</a></td>';
                $content .= '<td>' . e($rental['last_name']) . ' ' . e($rental['first_name']) . '</td>';
                $content .= '<td>' . format_date($rental['start_date']) . ' - ' . format_date($rental['end_date']) . '</td>';
                $content .= '<td>' . e($rental['status']) . '</td>';
                $content .= '<td>' . format_money($rental['total']) . '</td>';
                $content .= '<td>' . e($rental['user_name']) . '</td>';
                $content .= '<td>';
                $content .= '<a href="/rentals/' . $rental['id'] . '">Voir</a> ';
                if ($rental['status'] === 'ongoing') {
                    if (can('rentals.edit_all') || (can('rentals.edit_own') && $this->rentalModel->isOwner($rental['id'], current_user()['id']))) {
                        $content .= '<a href="/rentals/' . $rental['id'] . '/edit">Modifier</a> ';
                        $content .= '<a href="/rentals/' . $rental['id'] . '/finish">Clôturer</a> ';
                        $content .= '<a href="/rentals/' . $rental['id'] . '/cancel">Annuler</a> ';
                    }
                }
                if (can('rentals.delete')) {
                    $content .= '<a href="/rentals/' . $rental['id'] . '/delete">Supprimer</a>';
                }
                $content .= '</td>';
                $content .= '</tr>';
            }
            
            $content .= '</table>';
            
            // Pagination
            if ($result['pages'] > 1) {
                $content .= '<p>Page ' . $page . ' sur ' . $result['pages'] . ' - Total: ' . $result['total'] . '</p>';
                $content .= '<p>';
                for ($i = 1; $i <= $result['pages']; $i++) {
                    $params = http_build_query(array_filter(['page' => $i, 'sort' => $sort, 'dir' => $dir, 'q' => $q, 'status' => $status, 'agency_id' => $agencyId, 'from' => $from, 'to' => $to]));
                    if ($i === $page) {
                        $content .= $i . ' ';
                    } else {
                        $content .= '<a href="/rentals?' . $params . '">' . $i . '</a> ';
                    }
                }
                $content .= '</p>';
            }
        }
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function show(int $id): void {
        AuthMiddleware::check();
        
        $rental = $this->rentalModel->find($id);
        if ($rental === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        $lines = $this->rentalModel->getLines($id);
        $statusHistory = $this->rentalModel->getStatusHistory($id);
        
        $content = '<h1>Détail Contrat #' . $rental['id'] . '</h1>';
        $content .= '<p><strong>Client:</strong> ' . e($rental['last_name']) . ' ' . e($rental['first_name']) . '</p>';
        $content .= '<p><strong>Téléphone:</strong> ' . e($rental['phone']) . '</p>';
        $content .= '<p><strong>Email:</strong> ' . e($rental['email'] ?? '-') . '</p>';
        $content .= '<p><strong>Dates:</strong> ' . format_date($rental['start_date']) . ' - ' . format_date($rental['end_date']) . '</p>';
        $content .= '<p><strong>Statut:</strong> ' . e($rental['status']) . '</p>';
        $content .= '<p><strong>Total:</strong> ' . format_money($rental['total']) . '</p>';
        $content .= '<p><strong>Employé:</strong> ' . e($rental['user_name']) . '</p>';
        $content .= '<p><a href="/rentals">Retour à la liste</a></p>';
        
        if ($rental['status'] === 'ongoing') {
            if (can('rentals.edit_all') || (can('rentals.edit_own') && $this->rentalModel->isOwner($id, current_user()['id']))) {
                $content .= ' <a href="/rentals/' . $id . '/edit">Modifier</a>';
                $content .= ' <a href="/rentals/' . $id . '/finish">Clôturer</a>';
                $content .= ' <a href="/rentals/' . $id . '/cancel">Annuler</a>';
            }
        }
        
        if (can('rentals.delete')) {
            $content .= ' <a href="/rentals/' . $id . '/delete">Supprimer</a>';
        }
        
        $content .= '<h2>Véhicules</h2>';
        $content .= '<table border="1" cellpadding="5">';
        $content .= '<tr><th>Plaque</th><th>Marque/Modèle</th><th>Jours</th><th>Prix appliqué</th><th>Sous-total</th></tr>';
        
        foreach ($lines as $line) {
            $subtotal = $line['days'] * $line['applied_daily_price'];
            $content .= '<tr>';
            $content .= '<td>' . e($line['plate']) . '</td>';
            $content .= '<td>' . e($line['brand']) . ' ' . e($line['model']) . '</td>';
            $content .= '<td>' . $line['days'] . '</td>';
            $content .= '<td>' . format_money($line['applied_daily_price']) . '</td>';
            $content .= '<td>' . format_money($subtotal) . '</td>';
            $content .= '</tr>';
        }
        
        $content .= '</table>';

        // Status history
        if (!empty($statusHistory)) {
            $content .= '<h2>Historique des changements de statut</h2>';
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th>Date</th><th>Ancien statut</th><th>Nouveau statut</th><th>Utilisateur</th></tr>';

            foreach ($statusHistory as $history) {
                $content .= '<tr>';
                $content .= '<td>' . e($history['changed_at']) . '</td>';
                $content .= '<td>' . e($history['old_status'] ?? '-') . '</td>';
                $content .= '<td>' . e($history['new_status']) . '</td>';
                $content .= '<td>' . e($history['user_name']) . '</td>';
                $content .= '</tr>';
            }

            $content .= '</table>';
        }

        require __DIR__ . '/../views/layout.php';
    }
    
    public function create(): void {
        AuthMiddleware::check();
        
        if (!can('rentals.create')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $customers = $this->customerModel->paginate(1, 1000, 'last_name', 'ASC', '');
        $vehicles = $this->vehicleModel->paginate(1, 1000, 'plate', 'ASC', '', null, null, 'available');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();
            
            // Anti-double-submit
            $formToken = $_POST['_form_token'] ?? '';
            if (!verify_form_token($formToken)) {
                flash('error', 'Formulaire déjà soumis. Veuillez rafraîchir la page.');
                redirect('/rentals/new');
            }
            
            $customerId = (int) ($_POST['customer_id'] ?? 0);
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $vehicleIds = $_POST['vehicle_ids'] ?? [];
            
            $errors = [];
            
            if ($customerId <= 0 || $this->customerModel->find($customerId) === null) {
                $errors[] = 'Le client est invalide.';
            }
            
            if (empty($startDate) || empty($endDate)) {
                $errors[] = 'Les dates sont obligatoires.';
            }
            
            if ($startDate > $endDate) {
                $errors[] = 'La date de fin doit être postérieure à la date de début.';
            }
            
            if (empty($vehicleIds) || !is_array($vehicleIds)) {
                $errors[] = 'Au moins un véhicule est requis.';
            }
            
            // Check overlap for each vehicle
            $overlapErrors = [];
            foreach ($vehicleIds as $vehicleId) {
                $vehicle = $this->vehicleModel->find((int) $vehicleId);
                if ($vehicle === null) {
                    $errors[] = 'Un véhicule sélectionné est invalide.';
                    continue;
                }
                
                if ($vehicle['status'] === 'maintenance') {
                    $errors[] = 'Le véhicule ' . e($vehicle['plate']) . ' est en maintenance.';
                    continue;
                }
                
                $overlap = $this->rentalModel->checkOverlap((int) $vehicleId, $startDate, $endDate);
                if ($overlap !== null) {
                    $overlapErrors[] = 'Le véhicule ' . e($overlap['plate']) . ' (' . e($overlap['brand']) . ' ' . e($overlap['model']) . ') est déjà loué du ' . format_date($overlap['start_date']) . ' au ' . format_date($overlap['end_date']) . '.';
                }
            }
            
            if (!empty($overlapErrors)) {
                $errors = array_merge($errors, $overlapErrors);
            }
            
            if (empty($errors)) {
                try {
                    // Build lines
                    $lines = [];
                    foreach ($vehicleIds as $vehicleId) {
                        $price = $this->rentalModel->getVehiclePrice((int) $vehicleId);
                        if ($price !== null) {
                            $lines[] = [
                                'vehicle_id' => (int) $vehicleId,
                                'applied_daily_price' => $price
                            ];
                        }
                    }
                    
                    $rentalId = $this->rentalModel->create($customerId, current_user()['id'], $startDate, $endDate, $lines);
                    flash('success', 'Contrat créé avec succès.');
                    redirect('/rentals/' . $rentalId);
                } catch (Exception $e) {
                    log_error('Rental creation error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue lors de la création du contrat.';
                }
            }
            
            if (!empty($errors)) {
                set_old_input(['customer_id' => $customerId, 'start_date' => $startDate, 'end_date' => $endDate, 'vehicle_ids' => $vehicleIds]);
                flash('error', implode('<br>', $errors));
            }
        }
        
        clear_old_input();
        
        $content = '<h1>Nouveau Contrat</h1>';
        $content .= '<form method="POST" action="/rentals">';
        $content .= csrf_field();
        $content .= '<input type="hidden" name="_form_token" value="' . form_token() . '">';
        
        $content .= '<div><label>Client:</label><br><select name="customer_id" required>';
        $content .= '<option value="">Sélectionner...</option>';
        foreach ($customers['items'] as $customer) {
            $selected = old('customer_id') == $customer['id'] ? ' selected' : '';
            $content .= '<option value="' . $customer['id'] . '"' . $selected . '>' . e($customer['last_name']) . ' ' . e($customer['first_name']) . ' (' . e($customer['phone']) . ')</option>';
        }
        $content .= '</select></div><br>';
        
        $content .= '<div><label>Date de début:</label><br><input type="date" name="start_date" value="' . e(old('start_date')) . '" required></div><br>';
        $content .= '<div><label>Date de fin:</label><br><input type="date" name="end_date" value="' . e(old('end_date')) . '" required></div><br>';
        
        $content .= '<div><label>Véhicules (disponibles):</label><br>';
        foreach ($vehicles['items'] as $vehicle) {
            $checked = is_array(old('vehicle_ids')) && in_array($vehicle['id'], old('vehicle_ids')) ? ' checked' : '';
            $content .= '<input type="checkbox" name="vehicle_ids[]" value="' . $vehicle['id'] . '"' . $checked . '> ';
            $content .= e($vehicle['plate']) . ' - ' . e($vehicle['brand']) . ' ' . e($vehicle['model']) . ' (' . format_money($vehicle['daily_price']) . '/jour) - ' . e($vehicle['agency_name']) . '<br>';
        }
        $content .= '</div><br>';
        
        $content .= '<button type="submit">Créer le contrat</button>';
        $content .= ' <a href="/rentals">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function edit(int $id): void {
        AuthMiddleware::check();
        
        $rental = $this->rentalModel->find($id);
        if ($rental === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        if ($rental['status'] !== 'ongoing') {
            flash('error', 'Seuls les contrats en cours peuvent être modifiés.');
            redirect('/rentals/' . $id);
            return;
        }
        
        if (!can('rentals.edit_all') && !(can('rentals.edit_own') && $this->rentalModel->isOwner($id, current_user()['id']))) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $customers = $this->customerModel->paginate(1, 1000, 'last_name', 'ASC', '');
        $vehicles = $this->vehicleModel->paginate(1, 1000, 'plate', 'ASC', '', null, null, 'available');
        $lines = $this->rentalModel->getLines($id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();
            
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $vehicleIds = $_POST['vehicle_ids'] ?? [];
            
            $errors = [];
            
            if (empty($startDate) || empty($endDate)) {
                $errors[] = 'Les dates sont obligatoires.';
            }
            
            if ($startDate > $endDate) {
                $errors[] = 'La date de fin doit être postérieure à la date de début.';
            }
            
            if (empty($vehicleIds) || !is_array($vehicleIds)) {
                $errors[] = 'Au moins un véhicule est requis.';
            }
            
            // Check overlap for each vehicle (excluding current rental)
            $overlapErrors = [];
            foreach ($vehicleIds as $vehicleId) {
                $vehicle = $this->vehicleModel->find((int) $vehicleId);
                if ($vehicle === null) {
                    $errors[] = 'Un véhicule sélectionné est invalide.';
                    continue;
                }
                
                if ($vehicle['status'] === 'maintenance') {
                    $errors[] = 'Le véhicule ' . e($vehicle['plate']) . ' est en maintenance.';
                    continue;
                }
                
                $overlap = $this->rentalModel->checkOverlap((int) $vehicleId, $startDate, $endDate, $id);
                if ($overlap !== null) {
                    $overlapErrors[] = 'Le véhicule ' . e($overlap['plate']) . ' (' . e($overlap['brand']) . ' ' . e($overlap['model']) . ') est déjà loué du ' . format_date($overlap['start_date']) . ' au ' . format_date($overlap['end_date']) . '.';
                }
            }
            
            if (!empty($overlapErrors)) {
                $errors = array_merge($errors, $overlapErrors);
            }
            
            if (empty($errors)) {
                try {
                    $lines = [];
                    foreach ($vehicleIds as $vehicleId) {
                        $price = $this->rentalModel->getVehiclePrice((int) $vehicleId);
                        if ($price !== null) {
                            $lines[] = [
                                'vehicle_id' => (int) $vehicleId,
                                'applied_daily_price' => $price
                            ];
                        }
                    }
                    
                    $this->rentalModel->update($id, $startDate, $endDate, $lines);
                    flash('success', 'Contrat modifié avec succès.');
                    redirect('/rentals/' . $id);
                } catch (Exception $e) {
                    log_error('Rental update error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue.';
                }
            }
            
            if (!empty($errors)) {
                set_old_input(['start_date' => $startDate, 'end_date' => $endDate, 'vehicle_ids' => $vehicleIds]);
                flash('error', implode('<br>', $errors));
            }
        }
        
        clear_old_input();
        
        $content = '<h1>Modifier Contrat #' . $rental['id'] . '</h1>';
        $content .= '<form method="POST" action="/rentals/' . $id . '">';
        $content .= csrf_field();
        
        $content .= '<p><strong>Client:</strong> ' . e($rental['last_name']) . ' ' . e($rental['first_name']) . '</p>';
        
        $content .= '<div><label>Date de début:</label><br><input type="date" name="start_date" value="' . e(old('start_date') ?: $rental['start_date']) . '" required></div><br>';
        $content .= '<div><label>Date de fin:</label><br><input type="date" name="end_date" value="' . e(old('end_date') ?: $rental['end_date']) . '" required></div><br>';
        
        $content .= '<div><label>Véhicules:</label><br>';
        foreach ($vehicles['items'] as $vehicle) {
            $isChecked = false;
            foreach ($lines as $line) {
                if ($line['vehicle_id'] == $vehicle['id']) {
                    $isChecked = true;
                    break;
                }
            }
            if (is_array(old('vehicle_ids'))) {
                $isChecked = in_array($vehicle['id'], old('vehicle_ids'));
            }
            $checked = $isChecked ? ' checked' : '';
            $content .= '<input type="checkbox" name="vehicle_ids[]" value="' . $vehicle['id'] . '"' . $checked . '> ';
            $content .= e($vehicle['plate']) . ' - ' . e($vehicle['brand']) . ' ' . e($vehicle['model']) . ' (' . format_money($vehicle['daily_price']) . '/jour)<br>';
        }
        $content .= '</div><br>';
        
        $content .= '<button type="submit">Modifier</button>';
        $content .= ' <a href="/rentals/' . $id . '">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function finish(int $id): void {
        AuthMiddleware::check();
        
        $rental = $this->rentalModel->find($id);
        if ($rental === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        if ($rental['status'] !== 'ongoing') {
            flash('error', 'Ce contrat n\'est pas en cours.');
            redirect('/rentals/' . $id);
            return;
        }
        
        if (!can('rentals.edit_all') && !(can('rentals.edit_own') && $this->rentalModel->isOwner($id, current_user()['id']))) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();
            
            try {
                $result = $this->rentalModel->updateStatus($id, 'finished', current_user()['id']);
                if (!$result) {
                    flash('error', 'Transition de statut non autorisée.');
                } else {
                    flash('success', 'Contrat clôturé avec succès.');
                }
            } catch (Exception $e) {
                log_error('Rental finish error: ' . $e->getMessage());
                flash('error', 'Une erreur est survenue.');
            }
            
            redirect('/rentals/' . $id);
        }
        
        $content = '<h1>Clôturer Contrat #' . $rental['id'] . '</h1>';
        $content .= '<p>Êtes-vous sûr de vouloir clôturer ce contrat ?</p>';
        $content .= '<form method="POST" action="/rentals/' . $id . '/finish">';
        $content .= csrf_field();
        $content .= '<button type="submit">Confirmer</button>';
        $content .= ' <a href="/rentals/' . $id . '">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function cancel(int $id): void {
        AuthMiddleware::check();
        
        $rental = $this->rentalModel->find($id);
        if ($rental === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        if ($rental['status'] !== 'ongoing') {
            flash('error', 'Ce contrat n\'est pas en cours.');
            redirect('/rentals/' . $id);
            return;
        }
        
        if (!can('rentals.edit_all') && !(can('rentals.edit_own') && $this->rentalModel->isOwner($id, current_user()['id']))) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();

            try {
                $result = $this->rentalModel->updateStatus($id, 'cancelled', current_user()['id']);
                if (!$result) {
                    flash('error', 'Transition de statut non autorisée.');
                } else {
                    flash('success', 'Contrat annulé avec succès.');
                }
            } catch (Exception $e) {
                log_error('Rental cancel error: ' . $e->getMessage());
                flash('error', 'Une erreur est survenue.');
            }

            redirect('/rentals/' . $id);
        }
        
        $content = '<h1>Annuler Contrat #' . $rental['id'] . '</h1>';
        $content .= '<p>Êtes-vous sûr de vouloir annuler ce contrat ?</p>';
        $content .= '<form method="POST" action="/rentals/' . $id . '/cancel">';
        $content .= csrf_field();
        $content .= '<button type="submit">Confirmer</button>';
        $content .= ' <a href="/rentals/' . $id . '">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function confirmDelete(int $id): void {
        AuthMiddleware::check();
        
        if (!can('rentals.delete')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $rental = $this->rentalModel->find($id);
        if ($rental === null) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $content = '<h1>Supprimer Contrat #' . $rental['id'] . '</h1>';
        $content .= '<p>Êtes-vous sûr de vouloir supprimer ce contrat ?</p>';
        $content .= '<form method="POST" action="/rentals/' . $id . '/delete">';
        $content .= csrf_field();
        $content .= '<button type="submit">Confirmer la suppression</button>';
        $content .= ' <a href="/rentals/' . $id . '">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function destroy(int $id): void {
        AuthMiddleware::check();
        
        if (!can('rentals.delete')) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        CsrfMiddleware::check();
        
        try {
            $this->rentalModel->delete($id);
            flash('success', 'Contrat supprimé avec succès.');
        } catch (Exception $e) {
            log_error('Rental deletion error: ' . $e->getMessage());
            flash('error', 'Une erreur est survenue.');
        }
        
        redirect('/rentals');
    }
}
