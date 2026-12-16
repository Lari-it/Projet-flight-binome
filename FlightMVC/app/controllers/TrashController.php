<?php
declare(strict_types=1);

class TrashController {
    private PDO $db;
    private AuditLog $auditLog;

    public function __construct() {
        $this->db = Flight::get('db');
        $this->auditLog = new AuditLog();
    }
    
    public function index(): void {
        AuthMiddleware::check();
        
        if (!can('trash')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        // Get deleted customers
        $stmt = $this->db->query('SELECT * FROM customer WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC');
        $customers = $stmt->fetchAll();
        
        // Get deleted vehicles
        $stmt = $this->db->query('SELECT v.*, c.label as category_label FROM vehicle v JOIN category c ON v.category_id = c.id WHERE v.deleted_at IS NOT NULL ORDER BY v.deleted_at DESC');
        $vehicles = $stmt->fetchAll();
        
        // Get deleted rentals
        $stmt = $this->db->query('SELECT r.*, c.last_name, c.first_name FROM rental r JOIN customer c ON r.customer_id = c.id WHERE r.deleted_at IS NOT NULL ORDER BY r.deleted_at DESC');
        $rentals = $stmt->fetchAll();

        // Get deleted categories
        $stmt = $this->db->query('SELECT * FROM category WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC');
        $categories = $stmt->fetchAll();

        // Get deleted agencies
        $stmt = $this->db->query('SELECT * FROM agency WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC');
        $agencies = $stmt->fetchAll();
        
        $content = '<h1>Corbeille</h1>';
        
        $content .= '<h2>Clients (' . count($customers) . ')</h2>';
        if (empty($customers)) {
            $content .= '<p>Aucun client supprimé.</p>';
        } else {
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th>Nom</th><th>Prénom</th><th>Téléphone</th><th>Supprimé le</th><th>Actions</th></tr>';
            foreach ($customers as $customer) {
                $content .= '<tr>';
                $content .= '<td>' . e($customer['last_name']) . '</td>';
                $content .= '<td>' . e($customer['first_name']) . '</td>';
                $content .= '<td>' . e($customer['phone']) . '</td>';
                $content .= '<td>' . format_date($customer['deleted_at']) . '</td>';
                $content .= '<td>';
                $content .= '<form method="POST" action="/trash/customer/' . $customer['id'] . '/restore" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Restaurer</button></form> ';
                $content .= '<form method="POST" action="/trash/customer/' . $customer['id'] . '/purge" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Supprimer définitivement</button></form>';
                $content .= '</td>';
                $content .= '</tr>';
            }
            $content .= '</table>';
        }
        
        $content .= '<h2>Véhicules (' . count($vehicles) . ')</h2>';
        if (empty($vehicles)) {
            $content .= '<p>Aucun véhicule supprimé.</p>';
        } else {
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th>Plaque</th><th>Marque</th><th>Modèle</th><th>Supprimé le</th><th>Actions</th></tr>';
            foreach ($vehicles as $vehicle) {
                $content .= '<tr>';
                $content .= '<td>' . e($vehicle['plate']) . '</td>';
                $content .= '<td>' . e($vehicle['brand']) . '</td>';
                $content .= '<td>' . e($vehicle['model']) . '</td>';
                $content .= '<td>' . format_date($vehicle['deleted_at']) . '</td>';
                $content .= '<td>';
                $content .= '<form method="POST" action="/trash/vehicle/' . $vehicle['id'] . '/restore" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Restaurer</button></form> ';
                $content .= '<form method="POST" action="/trash/vehicle/' . $vehicle['id'] . '/purge" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Supprimer définitivement</button></form>';
                $content .= '</td>';
                $content .= '</tr>';
            }
            $content .= '</table>';
        }
        
        $content .= '<h2>Contrats (' . count($rentals) . ')</h2>';
        if (empty($rentals)) {
            $content .= '<p>Aucun contrat supprime.</p>';
        } else {
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th>N°</th><th>Client</th><th>Dates</th><th>Supprime le</th><th>Actions</th></tr>';
            foreach ($rentals as $rental) {
                $content .= '<tr>';
                $content .= '<td>' . $rental['id'] . '</td>';
                $content .= '<td>' . e($rental['last_name']) . ' ' . e($rental['first_name']) . '</td>';
                $content .= '<td>' . format_date($rental['start_date']) . ' - ' . format_date($rental['end_date']) . '</td>';
                $content .= '<td>' . format_date($rental['deleted_at']) . '</td>';
                $content .= '<td>';
                $content .= '<form method="POST" action="/trash/rental/' . $rental['id'] . '/restore" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Restaurer</button></form> ';
                $content .= '<form method="POST" action="/trash/rental/' . $rental['id'] . '/purge" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Supprimer définitivement</button></form>';
                $content .= '</td>';
                $content .= '</tr>';
            }
            $content .= '</table>';
        }

        $content .= '<h2>Categories (' . count($categories) . ')</h2>';
        if (empty($categories)) {
            $content .= '<p>Aucune categorie supprimee.</p>';
        } else {
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th>Label</th><th>Description</th><th>Supprime le</th><th>Actions</th></tr>';
            foreach ($categories as $category) {
                $content .= '<tr>';
                $content .= '<td>' . e($category['label']) . '</td>';
                $content .= '<td>' . e($category['description'] ?? '') . '</td>';
                $content .= '<td>' . format_date($category['deleted_at']) . '</td>';
                $content .= '<td>';
                $content .= '<form method="POST" action="/trash/category/' . $category['id'] . '/restore" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Restaurer</button></form> ';
                $content .= '<form method="POST" action="/trash/category/' . $category['id'] . '/purge" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Supprimer définitivement</button></form>';
                $content .= '</td>';
                $content .= '</tr>';
            }
            $content .= '</table>';
        }

        $content .= '<h2>Agences (' . count($agencies) . ')</h2>';
        if (empty($agencies)) {
            $content .= '<p>Aucune agence supprimee.</p>';
        } else {
            $content .= '<table border="1" cellpadding="5">';
            $content .= '<tr><th>Nom</th><th>Ville</th><th>Adresse</th><th>Supprime le</th><th>Actions</th></tr>';
            foreach ($agencies as $agency) {
                $content .= '<tr>';
                $content .= '<td>' . e($agency['name']) . '</td>';
                $content .= '<td>' . e($agency['city']) . '</td>';
                $content .= '<td>' . e($agency['address'] ?? '') . '</td>';
                $content .= '<td>' . format_date($agency['deleted_at']) . '</td>';
                $content .= '<td>';
                $content .= '<form method="POST" action="/trash/agency/' . $agency['id'] . '/restore" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Restaurer</button></form> ';
                $content .= '<form method="POST" action="/trash/agency/' . $agency['id'] . '/purge" class="admin-inline-form">';
                $content .= csrf_field() . '<button type="submit">Supprimer définitivement</button></form>';
                $content .= '</td>';
                $content .= '</tr>';
            }
            $content .= '</table>';
        }
        
        $content .= '<p><a href="/">Retour</a></p>';
        
        require __DIR__ . '/../views/layout.php';
    }
    
    public function restore(string $table, int $id): void {
        AuthMiddleware::check();
        
        if (!can('trash')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        CsrfMiddleware::check();
        
        $allowedTables = ['customer', 'vehicle', 'rental', 'category', 'agency'];
        if (!in_array($table, $allowedTables, true)) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        // Check if item exists and is deleted
        $stmt = $this->db->prepare("SELECT * FROM $table WHERE id = ? AND deleted_at IS NOT NULL");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        
        if ($item === false) {
            flash('error', 'Élément introuvable dans la corbeille.');
            redirect('/trash');
            return;
        }
        
        // For rentals, check if customer exists
        if ($table === 'rental') {
            $stmt = $this->db->prepare('SELECT * FROM customer WHERE id = ? AND deleted_at IS NULL');
            $stmt->execute([$item['customer_id']]);
            if ($stmt->fetch() === false) {
                flash('error', 'Impossible de restaurer ce contrat car le client a été supprimé.');
                redirect('/trash');
                return;
            }
        }

        // For categories, check if vehicles exist
        if ($table === 'category') {
            $stmt = $this->db->prepare('SELECT * FROM vehicle WHERE category_id = ? AND deleted_at IS NULL');
            $stmt->execute([$id]);
            if ($stmt->fetch() !== false) {
                flash('error', 'Impossible de restaurer cette categorie car des vehicules y sont lies.');
                redirect('/trash');
                return;
            }
        }

        // For agencies, check if vehicles exist
        if ($table === 'agency') {
            $stmt = $this->db->prepare('SELECT * FROM vehicle WHERE agency_id = ? AND deleted_at IS NULL');
            $stmt->execute([$id]);
            if ($stmt->fetch() !== false) {
                flash('error', 'Impossible de restaurer cette agence car des vehicules y sont lies.');
                redirect('/trash');
                return;
            }
        }
        
        // Restore
        $stmt = $this->db->prepare("UPDATE $table SET deleted_at = NULL WHERE id = ?");
        $stmt->execute([$id]);
        $this->auditLog->log(current_user()['id'], 'restore', $table, $id, null);

        flash('success', 'Élément restauré avec succès.');
        redirect('/trash');
    }
    
    public function purge(string $table, int $id): void {
        AuthMiddleware::check();
        
        if (!can('trash')) {
            Flight::response()->status(403);
            require __DIR__ . '/../views/errors/403.php';
            return;
        }
        
        CsrfMiddleware::check();
        
        $allowedTables = ['customer', 'vehicle', 'rental', 'category', 'agency'];
        if (!in_array($table, $allowedTables, true)) {
            Flight::response()->status(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        // Check if item exists and is deleted
        $stmt = $this->db->prepare("SELECT * FROM $table WHERE id = ? AND deleted_at IS NOT NULL");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        
        if ($item === false) {
            flash('error', 'Élément introuvable dans la corbeille.');
            redirect('/trash');
            return;
        }
        
        // For rentals, delete lines first
        if ($table === 'rental') {
            $stmt = $this->db->prepare('DELETE FROM rental_line WHERE rental_id = ?');
            $stmt->execute([$id]);
        }

        // For categories, check if vehicles exist
        if ($table === 'category') {
            $stmt = $this->db->prepare('SELECT * FROM vehicle WHERE category_id = ? AND deleted_at IS NULL');
            $stmt->execute([$id]);
            if ($stmt->fetch() !== false) {
                flash('error', 'Impossible de supprimer definitivement cette categorie car des vehicules y sont lies.');
                redirect('/trash');
                return;
            }
        }

        // For agencies, check if vehicles exist
        if ($table === 'agency') {
            $stmt = $this->db->prepare('SELECT * FROM vehicle WHERE agency_id = ? AND deleted_at IS NULL');
            $stmt->execute([$id]);
            if ($stmt->fetch() !== false) {
                flash('error', 'Impossible de supprimer definitivement cette agence car des vehicules y sont lies.');
                redirect('/trash');
                return;
            }
        }
        
        // Permanent delete
        $stmt = $this->db->prepare("DELETE FROM $table WHERE id = ?");
        $stmt->execute([$id]);
        $this->auditLog->logDelete(current_user()['id'], $table, $id, false);

        flash('success', 'Élément supprimé définitivement.');
        redirect('/trash');
    }
}
