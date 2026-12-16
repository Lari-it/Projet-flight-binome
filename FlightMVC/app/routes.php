<?php
declare(strict_types=1);

// Home
Flight::route('GET /', function() {
    require __DIR__ . '/views/home.php';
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
    EmailVerifiedMiddleware::check();
    (new ClientController())->index();
});
Flight::route('GET /clients/new', function() {
    EmailVerifiedMiddleware::check();
    (new ClientController())->create();
});
Flight::route('POST /clients', function() {
    EmailVerifiedMiddleware::check();
    (new ClientController())->create();
});
Flight::route('GET /clients/@id', function($id) {
    EmailVerifiedMiddleware::check();
    (new ClientController())->show((int) $id);
});
Flight::route('GET /clients/@id/edit', function($id) {
    EmailVerifiedMiddleware::check();
    (new ClientController())->edit((int) $id);
});
Flight::route('POST /clients/@id', function($id) {
    EmailVerifiedMiddleware::check();
    (new ClientController())->edit((int) $id);
});
Flight::route('GET /clients/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new ClientController())->confirmDelete((int) $id);
});
Flight::route('POST /clients/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new ClientController())->destroy((int) $id);
});

// Categories
Flight::route('GET /categories', function() {
    EmailVerifiedMiddleware::check();
    (new CategoryController())->index();
});
Flight::route('GET /categories/new', function() {
    EmailVerifiedMiddleware::check();
    (new CategoryController())->create();
});
Flight::route('POST /categories', function() {
    EmailVerifiedMiddleware::check();
    (new CategoryController())->create();
});
Flight::route('GET /categories/@id/edit', function($id) {
    EmailVerifiedMiddleware::check();
    (new CategoryController())->edit((int) $id);
});
Flight::route('POST /categories/@id', function($id) {
    EmailVerifiedMiddleware::check();
    (new CategoryController())->edit((int) $id);
});
Flight::route('GET /categories/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new CategoryController())->confirmDelete((int) $id);
});
Flight::route('POST /categories/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new CategoryController())->destroy((int) $id);
});

// Agencies
Flight::route('GET /agencies', function() {
    EmailVerifiedMiddleware::check();
    (new AgencyController())->index();
});
Flight::route('GET /agencies/new', function() {
    EmailVerifiedMiddleware::check();
    (new AgencyController())->create();
});
Flight::route('POST /agencies', function() {
    EmailVerifiedMiddleware::check();
    (new AgencyController())->create();
});
Flight::route('GET /agencies/@id/edit', function($id) {
    EmailVerifiedMiddleware::check();
    (new AgencyController())->edit((int) $id);
});
Flight::route('POST /agencies/@id', function($id) {
    EmailVerifiedMiddleware::check();
    (new AgencyController())->edit((int) $id);
});
Flight::route('GET /agencies/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new AgencyController())->confirmDelete((int) $id);
});
Flight::route('POST /agencies/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new AgencyController())->destroy((int) $id);
});

// Vehicles
Flight::route('GET /vehicles', function() {
    EmailVerifiedMiddleware::check();
    (new VehicleController())->index();
});
Flight::route('GET /vehicles/new', function() {
    EmailVerifiedMiddleware::check();
    (new VehicleController())->create();
});
Flight::route('POST /vehicles', function() {
    EmailVerifiedMiddleware::check();
    (new VehicleController())->create();
});
Flight::route('GET /vehicles/@id', function($id) {
    EmailVerifiedMiddleware::check();
    (new VehicleController())->show((int) $id);
});
Flight::route('GET /vehicles/@id/edit', function($id) {
    EmailVerifiedMiddleware::check();
    (new VehicleController())->edit((int) $id);
});
Flight::route('POST /vehicles/@id', function($id) {
    EmailVerifiedMiddleware::check();
    (new VehicleController())->edit((int) $id);
});
Flight::route('GET /vehicles/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new VehicleController())->confirmDelete((int) $id);
});
Flight::route('POST /vehicles/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new VehicleController())->destroy((int) $id);
});

// Rentals
Flight::route('GET /rentals', function() {
    EmailVerifiedMiddleware::check();
    (new RentalController())->index();
});
Flight::route('GET /rentals/new', function() {
    EmailVerifiedMiddleware::check();
    (new RentalController())->create();
});
Flight::route('POST /rentals', function() {
    EmailVerifiedMiddleware::check();
    (new RentalController())->create();
});
Flight::route('GET /rentals/@id', function($id) {
    EmailVerifiedMiddleware::check();
    (new RentalController())->show((int) $id);
});
Flight::route('GET /rentals/@id/edit', function($id) {
    EmailVerifiedMiddleware::check();
    (new RentalController())->edit((int) $id);
});
Flight::route('POST /rentals/@id', function($id) {
    EmailVerifiedMiddleware::check();
    (new RentalController())->edit((int) $id);
});
Flight::route('GET /rentals/@id/finish', function($id) {
    EmailVerifiedMiddleware::check();
    (new RentalController())->finish((int) $id);
});
Flight::route('POST /rentals/@id/finish', function($id) {
    EmailVerifiedMiddleware::check();
    (new RentalController())->finish((int) $id);
});
Flight::route('GET /rentals/@id/cancel', function($id) {
    EmailVerifiedMiddleware::check();
    (new RentalController())->cancel((int) $id);
});
Flight::route('POST /rentals/@id/cancel', function($id) {
    EmailVerifiedMiddleware::check();
    (new RentalController())->cancel((int) $id);
});
Flight::route('GET /rentals/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new RentalController())->confirmDelete((int) $id);
});
Flight::route('POST /rentals/@id/delete', function($id) {
    EmailVerifiedMiddleware::check();
    (new RentalController())->destroy((int) $id);
});

// Dashboard
Flight::route('GET /dashboard', function() {
    EmailVerifiedMiddleware::check();
    (new DashboardController())->index();
});

// Profile
Flight::route('GET /profile', function() {
    (new ProfileController())->index();
});
Flight::route('POST /profile', function() {
    (new ProfileController())->index();
});
Flight::route('POST /profile/photo', function() {
    (new ProfileController())->updatePhoto();
});
Flight::route('POST /profile/password', function() {
    (new ProfileController())->updatePassword();
});

// Preferences
Flight::route('GET /preferences', function() {
    (new PreferenceController())->index();
});
Flight::route('POST /preferences', function() {
    (new PreferenceController())->update();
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
Flight::route('GET /admin/journal', function() {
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

// Email Verification
Flight::route('GET /verify-email/@token', function($token) {
    (new EmailVerificationController())->verify($token);
});
Flight::route('POST /resend-verification', function() {
    (new EmailVerificationController())->resend();
});

// Email Change Confirmation
Flight::route('GET /confirm-email-change/@token', function($token) {
    (new ProfileController())->confirmEmailChange($token);
});

// API Routes
require_once __DIR__ . '/api/routes.php';

// 404 handler
Flight::map('notFound', function() {
    $url = Flight::request()->url;
    if (str_starts_with($url, '/api')) {
        Flight::json(['erreur' => 'Route introuvable'], 404);
    } else {
        ob_start();
        require __DIR__ . '/views/errors/404.php';
        Flight::halt(404, (string) ob_get_clean());
    }
});
