<?php
declare(strict_types=1);

use flight\Engine;

// Home
Flight::route('GET /', function() {
    $content = '<h1>Bienvenue - Location de Véhicules</h1>';
    if (current_user()) {
        $content .= '<p>Bienvenue, ' . e(current_user()['name']) . '!</p>';
        $content .= '<p><a href="/clients">Gérer les clients</a> | <a href="/vehicles">Gérer les véhicules</a> | <a href="/rentals">Gérer les contrats</a></p>';
    } else {
        $content .= '<p><a href="/login">Se connecter</a> | <a href="/register">S\'inscrire</a></p>';
    }
    require __DIR__ . '/views/layout.php';
});

// Authentication
Flight::route('GET /register', function() {
    (new AuthController())->register();
});
Flight::route('POST /register', function() {
    (new AuthController())->register();
});

Flight::route('GET /login', function() {
    (new AuthController())->login();
});
Flight::route('POST /login', function() {
    (new AuthController())->login();
});

Flight::route('POST /logout', function() {
    (new AuthController())->logout();
});

// Clients
Flight::route('GET /clients', function() {
    (new ClientController())->index();
});
Flight::route('GET /clients/new', function() {
    (new ClientController())->create();
});
Flight::route('POST /clients', function() {
    (new ClientController())->create();
});
Flight::route('GET /clients/@id', function($id) {
    (new ClientController())->show((int) $id);
});
Flight::route('GET /clients/@id/edit', function($id) {
    (new ClientController())->edit((int) $id);
});
Flight::route('POST /clients/@id', function($id) {
    (new ClientController())->edit((int) $id);
});
Flight::route('GET /clients/@id/delete', function($id) {
    (new ClientController())->confirmDelete((int) $id);
});
Flight::route('POST /clients/@id/delete', function($id) {
    (new ClientController())->destroy((int) $id);
});

// Categories
Flight::route('GET /categories', function() {
    (new CategoryController())->index();
});
Flight::route('GET /categories/new', function() {
    (new CategoryController())->create();
});
Flight::route('POST /categories', function() {
    (new CategoryController())->create();
});
Flight::route('GET /categories/@id/edit', function($id) {
    (new CategoryController())->edit((int) $id);
});
Flight::route('POST /categories/@id', function($id) {
    (new CategoryController())->edit((int) $id);
});
Flight::route('GET /categories/@id/delete', function($id) {
    (new CategoryController())->confirmDelete((int) $id);
});
Flight::route('POST /categories/@id/delete', function($id) {
    (new CategoryController())->destroy((int) $id);
});

// Agencies
Flight::route('GET /agencies', function() {
    (new AgencyController())->index();
});
Flight::route('GET /agencies/new', function() {
    (new AgencyController())->create();
});
Flight::route('POST /agencies', function() {
    (new AgencyController())->create();
});
Flight::route('GET /agencies/@id/edit', function($id) {
    (new AgencyController())->edit((int) $id);
});
Flight::route('POST /agencies/@id', function($id) {
    (new AgencyController())->edit((int) $id);
});
Flight::route('GET /agencies/@id/delete', function($id) {
    (new AgencyController())->confirmDelete((int) $id);
});
Flight::route('POST /agencies/@id/delete', function($id) {
    (new AgencyController())->destroy((int) $id);
});

// Vehicles
Flight::route('GET /vehicles', function() {
    (new VehicleController())->index();
});
Flight::route('GET /vehicles/new', function() {
    (new VehicleController())->create();
});
Flight::route('POST /vehicles', function() {
    (new VehicleController())->create();
});
Flight::route('GET /vehicles/@id', function($id) {
    (new VehicleController())->show((int) $id);
});
Flight::route('GET /vehicles/@id/edit', function($id) {
    (new VehicleController())->edit((int) $id);
});
Flight::route('POST /vehicles/@id', function($id) {
    (new VehicleController())->edit((int) $id);
});
Flight::route('GET /vehicles/@id/delete', function($id) {
    (new VehicleController())->confirmDelete((int) $id);
});
Flight::route('POST /vehicles/@id/delete', function($id) {
    (new VehicleController())->destroy((int) $id);
});

// Rentals
Flight::route('GET /rentals', function() {
    (new RentalController())->index();
});
Flight::route('GET /rentals/new', function() {
    (new RentalController())->create();
});
Flight::route('POST /rentals', function() {
    (new RentalController())->create();
});
Flight::route('GET /rentals/@id', function($id) {
    (new RentalController())->show((int) $id);
});
Flight::route('GET /rentals/@id/edit', function($id) {
    (new RentalController())->edit((int) $id);
});
Flight::route('POST /rentals/@id', function($id) {
    (new RentalController())->edit((int) $id);
});
Flight::route('GET /rentals/@id/finish', function($id) {
    (new RentalController())->finish((int) $id);
});
Flight::route('POST /rentals/@id/finish', function($id) {
    (new RentalController())->finish((int) $id);
});
Flight::route('GET /rentals/@id/cancel', function($id) {
    (new RentalController())->cancel((int) $id);
});
Flight::route('POST /rentals/@id/cancel', function($id) {
    (new RentalController())->cancel((int) $id);
});
Flight::route('GET /rentals/@id/delete', function($id) {
    (new RentalController())->confirmDelete((int) $id);
});
Flight::route('POST /rentals/@id/delete', function($id) {
    (new RentalController())->destroy((int) $id);
});

// Dashboard
Flight::route('GET /dashboard', function() {
    (new DashboardController())->index();
});

// Profile
Flight::route('GET /profile', function() {
    (new ProfileController())->index();
});
Flight::route('POST /profile', function() {
    (new ProfileController())->index();
});
Flight::route('POST /profile/password', function() {
    (new ProfileController())->updatePassword();
});

// Admin
Flight::route('GET /admin/users', function() {
    (new AdminController())->users();
});
Flight::route('POST /admin/users/@id/role', function($id) {
    (new AdminController())->updateRole((int) $id);
});
Flight::route('POST /admin/users/@id/toggle', function($id) {
    (new AdminController())->toggleActive((int) $id);
});

// Trash (Admin only)
Flight::route('GET /trash', function() {
    (new TrashController())->index();
});
Flight::route('POST /trash/@table/@id/restore', function($table, $id) {
    (new TrashController())->restore($table, (int) $id);
});
Flight::route('POST /trash/@table/@id/purge', function($table, $id) {
    (new TrashController())->purge($table, (int) $id);
});

// Audit Log (Admin only)
Flight::route('GET /admin/audit', function() {
    (new AuditController())->index();
});

// Password Reset
Flight::route('GET /forgot-password', function() {
    (new PasswordResetController())->request();
});
Flight::route('POST /forgot-password', function() {
    (new PasswordResetController())->request();
});
Flight::route('GET /reset-password/@token', function($token) {
    (new PasswordResetController())->reset($token);
});
Flight::route('POST /reset-password/@token', function($token) {
    (new PasswordResetController())->reset($token);
});

// 404 handler
Flight::map('notFound', function() {
    http_response_code(404);
    require __DIR__ . '/views/errors/404.php';
});
