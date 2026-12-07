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

// 404 handler
Flight::map('notFound', function() {
    http_response_code(404);
    require __DIR__ . '/views/errors/404.php';
});
