<?php
require_once __DIR__ . '/../utils/helpers.php';

$user = current_user();
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$navItems = [
    ['label' => 'Vue d’ensemble', 'href' => '/', 'icon' => '<path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>'],
    ['label' => 'Contrats', 'href' => '/rentals', 'icon' => '<path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h4v4H7z"/>'],
    ['label' => 'Véhicules', 'href' => '/vehicles', 'icon' => '<path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>'],
    ['label' => 'Clients', 'href' => '/clients', 'icon' => '<path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>'],
];

if (has_any_role(['manager', 'admin'])) {
    $navItems[] = ['label' => 'Tableau de bord', 'href' => '/dashboard', 'icon' => '<path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/>'];
    $navItems[] = ['label' => 'Catégories', 'href' => '/categories', 'icon' => '<path d="M3 3h8v8H3V3zm10 0h8v5h-8V3zm0 7h8v11h-8V10zm-10 3h8v8H3v-8z"/>'];
    $navItems[] = ['label' => 'Agences', 'href' => '/agencies', 'icon' => '<path d="M12 2 3 7v2h18V7l-9-5zM5 11v7H3v2h18v-2h-2v-7h-2v7h-3v-7h-2v7H9v-7H7v7H5v-7H5z"/>'];
}

if (has_role('admin')) {
    $navItems[] = ['label' => 'Utilisateurs', 'href' => '/admin/users', 'icon' => '<path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zM8 11c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5C15 14.17 10.33 13 8 13zm8 .17c-.29 0-.62.02-.97.05 1.16.84 1.97 1.94 1.97 3.28V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>'];
    $navItems[] = ['label' => 'Corbeille', 'href' => '/trash', 'icon' => '<path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>'];
    $navItems[] = ['label' => 'Journal d’audit', 'href' => '/admin/audit', 'icon' => '<path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM8 17H7v-2h1v2zm0-4H7v-2h1v2zm0-4H7V7h1v2zm10 8h-8v-2h8v2zm0-4h-8v-2h8v2zm0-4h-8V7h8v2z"/>'];
}

$isActive = static function (string $href) use ($requestPath): bool {
    return $href === '/'
        ? $requestPath === '/'
        : ($requestPath === $href || strpos($requestPath, $href . '/') === 0);
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Car Rental - Service de location de véhicules à Madagascar. Large choix de véhicules, 3 agences à Antananarivo, Nosy Be et Toamasina.">
    <meta name="theme-color" content="#f7f9fa">
    <title>Car Rental - Location de Véhicules</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="<?= $user ? 'has-sidebar' : 'public-site' ?>">
    <a href="#main-content" class="skip-to-content">Aller au contenu principal</a>

    <?php if ($user): ?>
        <div class="app-shell">
            <aside class="app-sidebar" id="primary-navigation" aria-label="Navigation principale">
                <a href="/" class="logo sidebar-brand">
                    <span class="brand-mark" aria-hidden="true">CR</span>
                    <span>Car<span class="brand-light">Rental</span><small>GESTION DE FLOTTE</small></span>
                </a>

                <div class="sidebar-section-label">ESPACE DE TRAVAIL</div>
                <nav class="nav-bar" aria-label="Navigation principale">
                    <?php foreach ($navItems as $item): ?>
                        <?php $active = $isActive($item['href']); ?>
                        <a href="<?= e($item['href']) ?>" class="nav-item <?= $active ? 'active' : '' ?>" <?= $active ? 'aria-current="page"' : '' ?>>
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><?= $item['icon'] ?></svg>
                            <span class="nav-label"><?= e($item['label']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <div class="sidebar-spacer"></div>
                <div class="sidebar-section-label">VOTRE COMPTE</div>
                <a href="/profile" class="nav-item <?= $isActive('/profile') ? 'active' : '' ?>" <?= $isActive('/profile') ? 'aria-current="page"' : '' ?>>
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    <span class="nav-label">Mon profil</span>
                </a>
                <a href="/preferences" class="nav-item <?= $isActive('/preferences') ? 'active' : '' ?>" <?= $isActive('/preferences') ? 'aria-current="page"' : '' ?>>
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.14 12.94a7.5 7.5 0 0 0 .05-.94c0-.32-.02-.63-.06-.94l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.61-.22l-2.39.96a7.2 7.2 0 0 0-1.63-.95l-.36-2.54a.48.48 0 0 0-.49-.41h-3.84a.48.48 0 0 0-.49.41l-.36 2.54c-.6.24-1.15.56-1.63.95l-2.39-.96a.48.48 0 0 0-.61.22L2.64 8.84a.5.5 0 0 0 .12.64l2.03 1.58a7.5 7.5 0 0 0-.05.94c0 .32.02.63.06.94l-2.03 1.58a.5.5 0 0 0-.12.64l1.92 3.32c.12.2.37.29.61.22l2.39-.96c.49.39 1.04.71 1.63.95l.36 2.54c.04.24.24.41.49.41h3.84c.25 0 .45-.17.49-.41l.36-2.54c.6-.24 1.15-.56 1.63-.95l2.39.96c.23.09.49 0 .61-.22l1.92-3.32a.5.5 0 0 0-.12-.64l-2.03-1.58zM12 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7z"/></svg>
                    <span class="nav-label">Préférences</span>
                </a>

                <div class="sidebar-user">
                    <span class="user-avatar">
                        <?php if (($photoUrl = profile_photo_url($user)) !== null): ?>
                            <img src="<?= e($photoUrl) ?>" alt="">
                        <?php else: ?>
                            <?= e(strtoupper(substr($user['name'], 0, 1))) ?>
                        <?php endif; ?>
                    </span>
                    <span class="sidebar-user-copy">
                        <strong><?= e($user['name']) ?></strong>
                        <small><?= e(ucfirst($user['role'])) ?></small>
                    </span>
                    <form method="POST" action="/logout">
                        <?= csrf_field() ?>
                        <button class="sidebar-logout" type="submit" aria-label="Déconnexion" title="Déconnexion">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10.09 15.59 11.5 17l5-5-5-5-1.41 1.41L12.67 11H3v2h9.67l-2.58 2.59zM19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"/></svg>
                        </button>
                    </form>
                </div>
            </aside>

            <button type="button" class="sidebar-backdrop" aria-label="Fermer le menu"></button>
            <div class="app-main">
                <header class="app-topbar" role="banner">
                    <button class="menu-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="primary-navigation">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="24" height="24" aria-hidden="true"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
                    </button>
                    <div class="topbar-context">
                        <span class="topbar-eyebrow">CAR RENTAL <span aria-hidden="true">/</span> ESPACE DE GESTION</span>
                        <strong>Bonjour, <?= e(explode(' ', trim($user['name']))[0]) ?></strong>
                    </div>
                    <a class="topbar-profile" href="/profile" aria-label="Ouvrir mon profil">
                        <span class="user-avatar">
                            <?php if (($photoUrl = profile_photo_url($user)) !== null): ?>
                                <img src="<?= e($photoUrl) ?>" alt="">
                            <?php else: ?>
                                <?= e(strtoupper(substr($user['name'], 0, 1))) ?>
                            <?php endif; ?>
                        </span>
                    </a>
                </header>

                <?php $flashes = get_all_flash(); ?>
                <?php if (!empty($flashes)): ?>
                    <div class="flash-stack" role="status" aria-live="polite">
                        <?php foreach ($flashes as $type => $message): ?>
                            <div class="alert alert-<?= e($type) ?>" role="alert">
                                <button class="alert-close" aria-label="Fermer">&times;</button>
                                <?= e($message) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <main id="main-content" class="workspace-main">
                    <?php require __DIR__ . '/partials/breadcrumb.php'; ?>
                    <?= $content ?? '' ?>
                </main>
            </div>
        </div>
    <?php else: ?>
        <header class="public-topbar" role="banner">
            <a href="/" class="logo">
                <span class="brand-mark" aria-hidden="true">CR</span>
                <span>Car<span class="brand-light">Rental</span></span>
            </a>
            <button class="menu-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="public-navigation">
                <svg viewBox="0 0 24 24" fill="currentColor" width="24" height="24" aria-hidden="true"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
            </button>
            <nav class="nav-bar public-nav" id="public-navigation" aria-label="Navigation principale">
                <a href="/" class="<?= $isActive('/') ? 'active' : '' ?>" <?= $isActive('/') ? 'aria-current="page"' : '' ?>>Accueil</a>
                <a href="/login" class="<?= $isActive('/login') ? 'active' : '' ?>" <?= $isActive('/login') ? 'aria-current="page"' : '' ?>>Connexion</a>
                <a href="/register" class="btn btn-primary <?= $isActive('/register') ? 'active' : '' ?>" <?= $isActive('/register') ? 'aria-current="page"' : '' ?>>Créer un compte</a>
            </nav>
        </header>

        <?php $flashes = get_all_flash(); ?>
        <?php if (!empty($flashes)): ?>
            <div class="flash-stack public-flash-stack" role="status" aria-live="polite">
                <?php foreach ($flashes as $type => $message): ?>
                    <div class="alert alert-<?= e($type) ?>" role="alert">
                        <button class="alert-close" aria-label="Fermer">&times;</button>
                        <?= e($message) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <main id="main-content" class="public-main">
            <?= $content ?? '' ?>
        </main>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="/assets/js/app.js"></script>
</body>
</html>
