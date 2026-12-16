<?php
declare(strict_types=1);

class VehicleController {
    private Vehicle $vehicleModel;
    private Category $categoryModel;
    private Agency $agencyModel;
    private AuditLog $auditLog;

    public function __construct() {
        $this->vehicleModel = new Vehicle();
        $this->categoryModel = new Category();
        $this->agencyModel = new Agency();
        $this->auditLog = new AuditLog();
    }
    
    public function index(): void {
        AuthMiddleware::check();
        
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 18;
        $sort = $_GET['sort'] ?? 'plate';
        $dir = $_GET['dir'] ?? 'ASC';
        $q = $_GET['q'] ?? '';
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int) $_GET['category_id'] : null;
        $agencyId = isset($_GET['agency_id']) && $_GET['agency_id'] !== '' ? (int) $_GET['agency_id'] : null;
        $status = isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : null;
        
        $result = $this->vehicleModel->paginate($page, $perPage, $sort, $dir, $q, $categoryId, $agencyId, $status);
        $categories = $this->categoryModel->all();
        $agencies = $this->agencyModel->all();
        
        $content = '<div class="vehicle-page">';
        $content .= '<div class="vehicle-page-heading"><div><span class="vehicle-eyebrow">LE PARC AUTOMOBILE</span><h1>Nos véhicules</h1><p>' . (int) $result['total'] . ' véhicule' . ($result['total'] === 1 ? '' : 's') . ' dans votre flotte</p></div>';
        if (can('vehicles.create')) {
            $content .= '<a class="btn btn-primary" href="/vehicles/new">+ Nouveau véhicule</a>';
        }
        $content .= '</div>';
        $content .= '<p class="vehicle-image-note">Les photos sont des illustrations ; elles peuvent ne pas représenter exactement le véhicule présenté. <a href="/assets/images/vehicles/credits.html">Crédits et licences</a></p>';

        $content .= '<form class="vehicle-filters" method="GET" action="/vehicles">';
        $content .= '<input type="search" name="q" value="' . e($q) . '" placeholder="Rechercher une plaque, marque ou modèle..." aria-label="Rechercher un véhicule">';
        $content .= '<select name="category_id" aria-label="Filtrer par catégorie"><option value="">Toutes catégories</option>';
        foreach ($categories as $cat) {
            $selected = $categoryId === (int) $cat['id'] ? ' selected' : '';
            $content .= '<option value="' . $cat['id'] . '"' . $selected . '>' . e($cat['label']) . '</option>';
        }
        $content .= '</select>';
        $content .= '<select name="agency_id" aria-label="Filtrer par agence"><option value="">Toutes agences</option>';
        foreach ($agencies as $agency) {
            $selected = $agencyId === (int) $agency['id'] ? ' selected' : '';
            $content .= '<option value="' . $agency['id'] . '"' . $selected . '>' . e($agency['name']) . ' (' . e($agency['city']) . ')</option>';
        }
        $content .= '</select>';
        $content .= '<select name="status" aria-label="Filtrer par statut"><option value="">Tous statuts</option>';
        $content .= '<option value="available"' . ($status === 'available' ? ' selected' : '') . '>Disponible</option>';
        $content .= '<option value="rented"' . ($status === 'rented' ? ' selected' : '') . '>Loué</option>';
        $content .= '<option value="maintenance"' . ($status === 'maintenance' ? ' selected' : '') . '>Maintenance</option>';
        $content .= '</select>';
        $content .= '<select name="sort" aria-label="Trier par">';
        foreach (['plate' => 'Plaque', 'brand' => 'Marque', 'daily_price' => 'Prix/jour', 'status' => 'Statut'] as $sortKey => $sortLabel) {
            $selected = $sort === $sortKey ? ' selected' : '';
            $content .= '<option value="' . $sortKey . '"' . $selected . '>Trier : ' . $sortLabel . '</option>';
        }
        $content .= '</select>';
        $content .= '<select name="dir" aria-label="Ordre de tri"><option value="ASC"' . ($dir === 'ASC' ? ' selected' : '') . '>Croissant</option><option value="DESC"' . ($dir === 'DESC' ? ' selected' : '') . '>Décroissant</option></select>';
        $content .= '<button class="btn btn-primary" type="submit">Filtrer</button>';
        if ($q !== '' || $categoryId !== null || $agencyId !== null || $status !== null) {
            $content .= ' <a href="/vehicles">Effacer</a>';
        }
        $content .= '</form>';
        
        if (empty($result['items'])) {
            $content .= '<div class="empty-state vehicle-empty-state">';
            $content .= '<div class="empty-state-icon">🚗</div>';
            $content .= '<div class="empty-state-title">Aucun véhicule trouvé</div>';
            $content .= '<p>';
            if ($q !== '' || $categoryId !== null || $agencyId !== null || $status !== null) {
                $content .= 'Aucun véhicule ne correspond à vos filtres. <a href="/vehicles">Effacer les filtres</a>';
            } else {
                $content .= 'Commencez par ajouter votre premier véhicule.';
                if (can('vehicles.create')) {
                    $content .= ' <a href="/vehicles/new">Créer un véhicule</a>';
                }
            }
            $content .= '</p>';
            $content .= '</div>';
        } else {
            $content .= '<div class="vehicle-card-grid">';
            foreach ($result['items'] as $vehicle) {
                $id = (int) $vehicle['id'];
                $statusInfo = [
                    'available' => ['Disponible', 'available'],
                    'rented' => ['En location', 'rented'],
                    'maintenance' => ['En maintenance', 'maintenance'],
                ][$vehicle['status']] ?? ['Statut inconnu', 'unknown'];

                $content .= '<article class="vehicle-card">';
                $content .= '<div class="vehicle-card-image"><img src="' . e($this->photoFor($vehicle)) . '" alt="Photo illustrative pour ' . e($vehicle['brand'] . ' ' . $vehicle['model']) . '" loading="lazy" decoding="async">';
                $content .= '<span class="vehicle-status vehicle-status-' . e($statusInfo[1]) . '">' . e($statusInfo[0]) . '</span></div>';
                $content .= '<div class="vehicle-card-body">';
                $content .= '<div class="vehicle-card-title"><div><span class="vehicle-category">' . e($vehicle['category_label']) . '</span><h2>' . e($vehicle['brand']) . ' ' . e($vehicle['model']) . '</h2></div><span class="vehicle-year">' . e($vehicle['year'] ?? '—') . '</span></div>';
                $content .= '<div class="vehicle-card-details"><span><small>Agence</small><strong>' . e($vehicle['agency_city']) . '</strong></span><span><small>Immatriculation</small><strong>' . e($vehicle['plate']) . '</strong></span></div>';
                $content .= '<div class="vehicle-card-footer"><p class="vehicle-price"><strong>' . e(format_money($vehicle['daily_price'])) . '</strong><span> / jour</span></p>';
                $content .= '<div class="vehicle-card-actions"><a class="vehicle-details-link" href="/vehicles/' . $id . '">Détails <span aria-hidden="true">→</span></a>';
                if (can('vehicles.edit')) {
                    $content .= '<a class="vehicle-edit-link" href="/vehicles/' . $id . '/edit">Modifier</a>';
                }
                if (can('vehicles.delete')) {
                    $content .= '<a class="vehicle-edit-link" href="/vehicles/' . $id . '/delete">Supprimer</a>';
                }
                $content .= '</div></div></div></article>';
            }
            $content .= '</div>';

            $params = array_filter(['sort' => $sort, 'dir' => $dir, 'q' => $q, 'category_id' => $categoryId, 'agency_id' => $agencyId, 'status' => $status]);
            $content .= render_pagination($page, $result['pages'], $result['total'], '/vehicles', $params);
        }
        $content .= '</div>';

        require __DIR__ . '/../views/layout.php';
    }

    private function photoFor(array $vehicle): string
    {
        $imagePath = '/assets/images/vehicles/fleet-' . str_pad((string) $vehicle['id'], 2, '0', STR_PAD_LEFT) . '.jpg';
        if (is_file(__DIR__ . '/../../public' . $imagePath)) {
            return $imagePath;
        }

        $categoryImages = [
            'citadine' => 'fleet-01.jpg',
            'berline' => 'fleet-03.jpg',
            '4x4' => 'fleet-06.jpg',
            'minibus' => 'fleet-07.jpg',
        ];
        $category = strtolower((string) ($vehicle['category_label'] ?? ''));
        return '/assets/images/vehicles/' . ($categoryImages[$category] ?? 'fleet-01.jpg');
    }
    
    public function show(int $id): void {
        AuthMiddleware::check();
        
        $vehicle = $this->vehicleModel->find($id);
        if ($vehicle === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $history = $this->vehicleModel->getRentalHistory($id);
        $statusInfo = [
            'available' => ['Disponible', 'available'],
            'rented' => ['En location', 'rented'],
            'maintenance' => ['En maintenance', 'maintenance'],
        ][$vehicle['status']] ?? ['Statut inconnu', 'unknown'];

        $content = '<div class="vehicle-detail-page"><p class="vehicle-image-note">Photo illustrative : elle peut ne pas représenter exactement ce véhicule.</p>';
        $content .= '<section class="vehicle-detail-hero"><div class="vehicle-detail-image"><img src="' . e($this->photoFor($vehicle)) . '" alt="Photo illustrative pour ' . e($vehicle['brand'] . ' ' . $vehicle['model']) . '"></div>';
        $content .= '<div class="vehicle-detail-copy"><span class="vehicle-category">' . e($vehicle['category_label']) . '</span><h1>' . e($vehicle['brand']) . ' ' . e($vehicle['model']) . '</h1>';
        $content .= '<span class="vehicle-status vehicle-status-' . e($statusInfo[1]) . '">' . e($statusInfo[0]) . '</span>';
        $content .= '<p class="vehicle-price vehicle-detail-price"><strong>' . e(format_money($vehicle['daily_price'])) . '</strong><span> / jour</span></p>';
        $content .= '<dl class="vehicle-detail-facts"><div><dt>Année</dt><dd>' . e($vehicle['year'] ?? '—') . '</dd></div><div><dt>Immatriculation</dt><dd>' . e($vehicle['plate']) . '</dd></div><div><dt>Agence</dt><dd>' . e($vehicle['agency_name']) . ' (' . e($vehicle['agency_city']) . ')</dd></div></dl>';
        $content .= '<div class="vehicle-detail-actions"><a class="vehicle-details-link" href="/vehicles">← Retour aux véhicules</a>';
        if (can('vehicles.edit')) {
            $content .= '<a class="btn btn-primary" href="/vehicles/' . $id . '/edit">Modifier le véhicule</a>';
        }
        $content .= '</div></div></section>';

        $content .= '<section class="vehicle-rental-history"><h2>Historique de location</h2>';
        if (empty($history)) {
            $content .= '<p>Aucune location.</p>';
        } else {
            $content .= '<table class="vehicle-detail-table">';
            $content .= '<tr><th>Contrat</th><th>Dates</th><th>Client</th><th>Employé</th><th>Statut</th></tr>';
            foreach ($history as $rental) {
                $content .= '<tr>';
                $content .= '<td><a href="/rentals/' . $rental['id'] . '">' . $rental['id'] . '</a></td>';
                $content .= '<td>' . format_date($rental['start_date']) . ' - ' . format_date($rental['end_date']) . '</td>';
                $content .= '<td>' . e($rental['last_name']) . ' ' . e($rental['first_name']) . '</td>';
                $content .= '<td>' . e($rental['user_name']) . '</td>';
                $content .= '<td>' . e($rental['status']) . '</td>';
                $content .= '</tr>';
            }
            $content .= '</table>';
        }
        $content .= '</section></div>';

        require __DIR__ . '/../views/layout.php';
    }
    
    public function create(): void {
        AuthMiddleware::check();
        
        if (!can('vehicles.create')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $categories = $this->categoryModel->all();
        $agencies = $this->agencyModel->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();

            // Anti-double-submit
            $formToken = $_POST['_form_token'] ?? '';
            if (!verify_form_token($formToken)) {
                flash('error', 'Formulaire déjà soumis. Veuillez rafraîchir la page.');
                redirect('/vehicles/new');
            }

            $plate = trim($_POST['plate'] ?? '');
            $brand = trim($_POST['brand'] ?? '');
            $model = trim($_POST['model'] ?? '');
            $year = (int) ($_POST['year'] ?? 0);
            $dailyPrice = (int) ($_POST['daily_price'] ?? 0);
            $status = $_POST['status'] ?? 'available';
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $agencyId = (int) ($_POST['agency_id'] ?? 0);
            
            $errors = [];
            
            if (empty($plate)) {
                $errors[] = 'La plaque est obligatoire.';
            }
            
            if ($this->vehicleModel->findByPlate($plate) !== null) {
                $errors[] = 'Cette plaque existe déjà.';
            }
            
            if (empty($brand)) {
                $errors[] = 'La marque est obligatoire.';
            }
            
            if (empty($model)) {
                $errors[] = 'Le modèle est obligatoire.';
            }
            
            if ($year < 1990 || $year > 2100) {
                $errors[] = 'L\'année doit être entre 1990 et 2100.';
            }
            
            if ($dailyPrice <= 0) {
                $errors[] = 'Le prix journalier doit être supérieur à 0.';
            }
            
            if (!in_array($status, ['available', 'rented', 'maintenance'], true)) {
                $errors[] = 'Le statut est invalide.';
            }
            
            if ($categoryId <= 0 || $this->categoryModel->find($categoryId) === null) {
                $errors[] = 'La catégorie est invalide.';
            }
            
            if ($agencyId <= 0 || $this->agencyModel->find($agencyId) === null) {
                $errors[] = 'L\'agence est invalide.';
            }
            
            if (empty($errors)) {
                try {
                    $this->vehicleModel->create($plate, $brand, $model, $year, $dailyPrice, $status, $categoryId, $agencyId);
                    flash('success', 'Véhicule créé avec succès.');
                    redirect('/vehicles');
                } catch (Exception $e) {
                    log_error('Vehicle creation error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue.';
                }
            }
            
            if (!empty($errors)) {
                set_old_input(['plate' => $plate, 'brand' => $brand, 'model' => $model, 'year' => $year, 'daily_price' => $dailyPrice, 'status' => $status, 'category_id' => $categoryId, 'agency_id' => $agencyId]);
                flash('error', implode('<br>', $errors));
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            clear_old_input();
        }
        
        $content = '<h1>Nouveau Véhicule</h1>';
        $content .= '<form method="POST" action="/vehicles" data-save-form>';
        $content .= csrf_field();
        $content .= '<input type="hidden" name="_form_token" value="' . form_token() . '">';
        $content .= '<div><label>Plaque:</label><br><input type="text" name="plate" value="' . e(old('plate')) . '" required></div><br>';
        $content .= '<div><label>Marque:</label><br><input type="text" name="brand" value="' . e(old('brand')) . '" required></div><br>';
        $content .= '<div><label>Modèle:</label><br><input type="text" name="model" value="' . e(old('model')) . '" required></div><br>';
        $content .= '<div><label>Année:</label><br><input type="number" name="year" value="' . e(old('year') ?: '2020') . '" min="1990" max="2100" required></div><br>';
        $content .= '<div><label>Prix journalier (Ar):</label><br><input type="number" name="daily_price" value="' . e(old('daily_price')) . '" min="1" required></div><br>';
        $content .= '<div><label>Statut:</label><br>';
        $content .= '<select name="status">';
        $content .= '<option value="available"' . (old('status') === 'available' ? ' selected' : '') . '>Disponible</option>';
        $content .= '<option value="rented"' . (old('status') === 'rented' ? ' selected' : '') . '>Loué</option>';
        $content .= '<option value="maintenance"' . (old('status') === 'maintenance' ? ' selected' : '') . '>Maintenance</option>';
        $content .= '</select></div><br>';
        $content .= '<div><label>Catégorie:</label><br><select name="category_id" required>';
        $content .= '<option value="">Sélectionner...</option>';
        foreach ($categories as $cat) {
            $selected = old('category_id') == $cat['id'] ? ' selected' : '';
            $content .= '<option value="' . $cat['id'] . '"' . $selected . '>' . e($cat['label']) . '</option>';
        }
        $content .= '</select></div><br>';
        $content .= '<div><label>Agence:</label><br><select name="agency_id" required>';
        $content .= '<option value="">Sélectionner...</option>';
        foreach ($agencies as $agency) {
            $selected = old('agency_id') == $agency['id'] ? ' selected' : '';
            $content .= '<option value="' . $agency['id'] . '"' . $selected . '>' . e($agency['name']) . ' (' . e($agency['city']) . ')</option>';
        }
        $content .= '</select></div><br>';
        $content .= '<button type="submit">Créer</button>';
        $content .= ' <a href="/vehicles">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function edit(int $id): void {
        AuthMiddleware::check();
        
        if (!can('vehicles.edit')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $vehicle = $this->vehicleModel->find($id);
        if ($vehicle === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }

        $categories = $this->categoryModel->all();
        $agencies = $this->agencyModel->all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CsrfMiddleware::check();

            // Anti-double-submit
            $formToken = $_POST['_form_token'] ?? '';
            if (!verify_form_token($formToken)) {
                flash('error', 'Formulaire déjà soumis. Veuillez rafraîchir la page.');
                redirect('/vehicles/' . $id . '/edit');
            }

            $plate = trim($_POST['plate'] ?? '');
            $brand = trim($_POST['brand'] ?? '');
            $model = trim($_POST['model'] ?? '');
            $year = (int) ($_POST['year'] ?? 0);
            $dailyPrice = (int) ($_POST['daily_price'] ?? 0);
            $status = $_POST['status'] ?? 'available';
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            $agencyId = (int) ($_POST['agency_id'] ?? 0);
            
            $errors = [];
            
            if (empty($plate)) {
                $errors[] = 'La plaque est obligatoire.';
            }
            
            if ($this->vehicleModel->findByPlateExcludingId($plate, $id) !== null) {
                $errors[] = 'Cette plaque existe déjà.';
            }
            
            if (empty($brand)) {
                $errors[] = 'La marque est obligatoire.';
            }
            
            if (empty($model)) {
                $errors[] = 'Le modèle est obligatoire.';
            }
            
            if ($year < 1990 || $year > 2100) {
                $errors[] = 'L\'année doit être entre 1990 et 2100.';
            }
            
            if ($dailyPrice <= 0) {
                $errors[] = 'Le prix journalier doit être supérieur à 0.';
            }
            
            if (!in_array($status, ['available', 'rented', 'maintenance'], true)) {
                $errors[] = 'Le statut est invalide.';
            }
            
            if ($categoryId <= 0 || $this->categoryModel->find($categoryId) === null) {
                $errors[] = 'La catégorie est invalide.';
            }
            
            if ($agencyId <= 0 || $this->agencyModel->find($agencyId) === null) {
                $errors[] = 'L\'agence est invalide.';
            }
            
            if (empty($errors)) {
                try {
                    $this->vehicleModel->update($id, $plate, $brand, $model, $year, $dailyPrice, $status, $categoryId, $agencyId);
                    flash('success', 'Véhicule modifié avec succès.');
                    redirect('/vehicles/' . $id);
                } catch (Exception $e) {
                    log_error('Vehicle update error: ' . $e->getMessage());
                    $errors[] = 'Une erreur est survenue.';
                }
            }
            
            if (!empty($errors)) {
                set_old_input(['plate' => $plate, 'brand' => $brand, 'model' => $model, 'year' => $year, 'daily_price' => $dailyPrice, 'status' => $status, 'category_id' => $categoryId, 'agency_id' => $agencyId]);
                flash('error', implode('<br>', $errors));
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            clear_old_input();
        }
        
        $content = '<h1>Modifier Véhicule</h1>';
        $content .= '<form method="POST" action="/vehicles/' . $id . '" data-save-form>';
        $content .= csrf_field();
        $content .= '<input type="hidden" name="_form_token" value="' . form_token() . '">';
        $content .= '<div><label>Plaque:</label><br><input type="text" name="plate" value="' . e(old('plate') ?: $vehicle['plate']) . '" required></div><br>';
        $content .= '<div><label>Marque:</label><br><input type="text" name="brand" value="' . e(old('brand') ?: $vehicle['brand']) . '" required></div><br>';
        $content .= '<div><label>Modèle:</label><br><input type="text" name="model" value="' . e(old('model') ?: $vehicle['model']) . '" required></div><br>';
        $content .= '<div><label>Année:</label><br><input type="number" name="year" value="' . e(old('year') ?: $vehicle['year']) . '" min="1990" max="2100" required></div><br>';
        $content .= '<div><label>Prix journalier (Ar):</label><br><input type="number" name="daily_price" value="' . e(old('daily_price') ?: $vehicle['daily_price']) . '" min="1" required></div><br>';
        $content .= '<div><label>Statut:</label><br>';
        $content .= '<select name="status">';
        $content .= '<option value="available"' . ((old('status') ?: $vehicle['status']) === 'available' ? ' selected' : '') . '>Disponible</option>';
        $content .= '<option value="rented"' . ((old('status') ?: $vehicle['status']) === 'rented' ? ' selected' : '') . '>Loué</option>';
        $content .= '<option value="maintenance"' . ((old('status') ?: $vehicle['status']) === 'maintenance' ? ' selected' : '') . '>Maintenance</option>';
        $content .= '</select></div><br>';
        $content .= '<div><label>Catégorie:</label><br><select name="category_id" required>';
        $content .= '<option value="">Sélectionner...</option>';
        foreach ($categories as $cat) {
            $selected = (old('category_id') ?: $vehicle['category_id']) == $cat['id'] ? ' selected' : '';
            $content .= '<option value="' . $cat['id'] . '"' . $selected . '>' . e($cat['label']) . '</option>';
        }
        $content .= '</select></div><br>';
        $content .= '<div><label>Agence:</label><br><select name="agency_id" required>';
        $content .= '<option value="">Sélectionner...</option>';
        foreach ($agencies as $agency) {
            $selected = (old('agency_id') ?: $vehicle['agency_id']) == $agency['id'] ? ' selected' : '';
            $content .= '<option value="' . $agency['id'] . '"' . $selected . '>' . e($agency['name']) . ' (' . e($agency['city']) . ')</option>';
        }
        $content .= '</select></div><br>';
        $content .= '<button type="submit">Modifier</button>';
        $content .= ' <a href="/vehicles/' . $id . '">Annuler</a>';
        $content .= '</form>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function confirmDelete(int $id): void {
        AuthMiddleware::check();
        
        if (!can('vehicles.delete')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        $vehicle = $this->vehicleModel->find($id);
        if ($vehicle === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $hasRentals = $this->vehicleModel->hasRentals($id);
        
        $content = '<h1>Supprimer Véhicule</h1>';
        $content .= '<p>Êtes-vous sûr de vouloir supprimer le véhicule <strong>' . e($vehicle['brand']) . ' ' . e($vehicle['model']) . '</strong> (' . e($vehicle['plate']) . ') ?</p>';
        
        if ($hasRentals) {
            $content .= '<p class="alert alert-error"><strong>Attention:</strong> Ce véhicule apparaît dans des contrats de location. La suppression est refusée.</p>';
            $content .= '<p><a href="/vehicles/' . $id . '">Retour</a></p>';
        } else {
            $content .= '<form method="POST" action="/vehicles/' . $id . '/delete">';
            $content .= csrf_field();
            $content .= '<button type="submit">Confirmer la suppression</button>';
            $content .= ' <a href="/vehicles/' . $id . '">Annuler</a>';
            $content .= '</form>';
        }
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function destroy(int $id): void {
        AuthMiddleware::check();
        
        if (!can('vehicles.delete')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        CsrfMiddleware::check();
        
        $vehicle = $this->vehicleModel->find($id);
        if ($vehicle === null) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        if ($this->vehicleModel->hasRentals($id)) {
            flash('error', 'Impossible de supprimer ce véhicule car il apparaît dans des contrats de location.');
            redirect('/vehicles/' . $id . '/delete');
            return;
        }
        
        try {
            $this->vehicleModel->delete($id);
            $this->auditLog->logDelete(current_user()['id'], 'vehicle', $id, true);
            flash('success', 'Véhicule supprimé avec succès.');
        } catch (Exception $e) {
            log_error('Vehicle deletion error: ' . $e->getMessage());
            flash('error', 'Une erreur est survenue.');
        }
        
        redirect('/vehicles');
    }
}
