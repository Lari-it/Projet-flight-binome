<?php require_once __DIR__ . '/../utils/helpers.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Car Rental - Service de location de véhicules à Madagascar. Large choix de véhicules, 3 agences à Antananarivo, Nosy Be et Toamasina.">
    <title>Car Rental - Location de Véhicules</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <a href="#main-content" class="skip-to-content">Aller au contenu principal</a>
    
    <header role="banner">
        <a href="/" class="logo">
            <!-- Custom Car Logo SVG -->
            <svg viewBox="0 0 64 64" fill="none" aria-hidden="true" focusable="false">
                <!-- Car body -->
                <rect x="8" y="28" width="48" height="20" rx="4" fill="#dc2626"/>
                <!-- Car roof -->
                <path d="M16 28 L20 16 L44 16 L48 28 Z" fill="#dc2626"/>
                <!-- Windows -->
                <path d="M22 28 L24 18 L32 18 L34 28 Z" fill="#ffffff" opacity="0.3"/>
                <path d="M36 28 L38 18 L42 18 L44 28 Z" fill="#ffffff" opacity="0.3"/>
                <!-- Wheels -->
                <circle cx="18" cy="48" r="6" fill="#1a0a0a" stroke="#dc2626" stroke-width="2"/>
                <circle cx="46" cy="48" r="6" fill="#1a0a0a" stroke="#dc2626" stroke-width="2"/>
                <!-- Headlights -->
                <rect x="52" y="32" width="4" height="8" rx="2" fill="#fca5a5"/>
                <rect x="8" y="32" width="4" height="8" rx="2" fill="#fca5a5"/>
                <!-- Speed lines -->
                <line x1="56" y1="20" x2="60" y2="20" stroke="#dc2626" stroke-width="2" stroke-linecap="round"/>
                <line x1="58" y1="24" x2="60" y2="24" stroke="#dc2626" stroke-width="2" stroke-linecap="round"/>
                <line x1="58" y1="28" x2="60" y2="28" stroke="#dc2626" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span>Car Rental</span>
        </a>
        
        <button class="menu-toggle" aria-label="Menu" aria-expanded="false" aria-controls="primary-navigation">
            <svg viewBox="0 0 24 24" fill="currentColor" width="24" height="24">
                <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/>
            </svg>
        </button>
        
        <nav class="nav-bar" id="primary-navigation" role="navigation" aria-label="Navigation principale">
            <?php if (current_user()): ?>
                <a href="/" class="nav-item <?= $_SERVER['REQUEST_URI'] === '/' ? 'active' : '' ?>" aria-label="Accueil" aria-current="<?= $_SERVER['REQUEST_URI'] === '/' ? 'page' : 'false' ?>">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                    </svg>
                </a>
                <a href="/clients" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/clients') === 0 ? 'active' : '' ?>" aria-label="Clients" aria-current="<?= strpos($_SERVER['REQUEST_URI'], '/clients') === 0 ? 'page' : 'false' ?>">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </a>
                <a href="/vehicles" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/vehicles') === 0 ? 'active' : '' ?>" aria-label="Véhicules" aria-current="<?= strpos($_SERVER['REQUEST_URI'], '/vehicles') === 0 ? 'page' : 'false' ?>">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5,17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                    </svg>
                </a>
                <a href="/rentals" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/rentals') === 0 ? 'active' : '' ?>" aria-label="Contrats" aria-current="<?= strpos($_SERVER['REQUEST_URI'], '/rentals') === 0 ? 'page' : 'false' ?>">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                        <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                    </svg>
                </a>
                <?php if (has_any_role(['manager', 'admin'])): ?>
                    <a href="/dashboard" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/dashboard') === 0 ? 'active' : '' ?>" aria-label="Dashboard" aria-current="<?= strpos($_SERVER['REQUEST_URI'], '/dashboard') === 0 ? 'page' : 'false' ?>">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/>
                        </svg>
                    </a>
                <?php endif; ?>
                <?php if (has_role('admin')): ?>
                    <a href="/admin/users" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/admin') === 0 ? 'active' : '' ?>" aria-label="Admin" aria-current="<?= strpos($_SERVER['REQUEST_URI'], '/admin') === 0 ? 'page' : 'false' ?>">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                        </svg>
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <a href="/" class="nav-item <?= $_SERVER['REQUEST_URI'] === '/' ? 'active' : '' ?>" aria-label="Accueil" aria-current="<?= $_SERVER['REQUEST_URI'] === '/' ? 'page' : 'false' ?>">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                    </svg>
                </a>
                <a href="/login" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/login') === 0 ? 'active' : '' ?>" aria-label="Connexion" aria-current="<?= strpos($_SERVER['REQUEST_URI'], '/login') === 0 ? 'page' : 'false' ?>">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                        <path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/>
                    </svg>
                </a>
                <a href="/register" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/register') === 0 ? 'active' : '' ?>" aria-label="Inscription" aria-current="<?= strpos($_SERVER['REQUEST_URI'], '/register') === 0 ? 'page' : 'false' ?>">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                        <path d="M15 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-9-2V7H4v3H1v2h3v3h2v-3h3v-2H6zm9 4c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </a>
            <?php endif; ?>
        </nav>
        
        <?php if (current_user()): ?>
            <div class="user-info" role="region" aria-label="Informations utilisateur">
                <span><?= e(current_user()['name']) ?> (<?= e(current_user()['role']) ?>)</span>
                <a href="/profile">Profil</a>
                <a href="/preferences">Preferences</a>
                <form method="POST" action="/logout" style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn" style="padding: 8px 16px; font-size: 12px;">Deconnexion</button>
                </form>
            </div>
        <?php endif; ?>
    </header>
    
    <?php $flashes = get_all_flash(); ?>
    <?php if (!empty($flashes)): ?>
        <div role="alert" aria-live="polite" aria-atomic="true" style="padding: 32px 64px 0;">
            <?php foreach ($flashes as $type => $message): ?>
                <div class="alert alert-<?= $type ?>" role="alert">
                    <button class="alert-close" aria-label="Fermer">&times;</button>
                    <?= e($message) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <main>
        <?php
        // Fil d'Ariane
        $breadcrumb = [];
        $uri = $_SERVER['REQUEST_URI'];
        
        if (current_user()) {
            $breadcrumb[] = ['label' => 'Accueil', 'url' => '/'];
            
            if (strpos($uri, '/clients') === 0) {
                $breadcrumb[] = ['label' => 'Clients', 'url' => '/clients'];
                if (preg_match('#^/clients/\d+$#', $uri)) {
                    $breadcrumb[] = ['label' => 'Détail', 'url' => null];
                } elseif (strpos($uri, '/new') !== false || strpos($uri, '/edit') !== false) {
                    $breadcrumb[] = ['label' => 'Formulaire', 'url' => null];
                }
            } elseif (strpos($uri, '/vehicles') === 0) {
                $breadcrumb[] = ['label' => 'Véhicules', 'url' => '/vehicles'];
                if (preg_match('#^/vehicles/\d+$#', $uri)) {
                    $breadcrumb[] = ['label' => 'Détail', 'url' => null];
                } elseif (strpos($uri, '/new') !== false || strpos($uri, '/edit') !== false) {
                    $breadcrumb[] = ['label' => 'Formulaire', 'url' => null];
                }
            } elseif (strpos($uri, '/rentals') === 0) {
                $breadcrumb[] = ['label' => 'Contrats', 'url' => '/rentals'];
                if (preg_match('#^/rentals/\d+$#', $uri)) {
                    $breadcrumb[] = ['label' => 'Détail', 'url' => null];
                } elseif (strpos($uri, '/new') !== false || strpos($uri, '/edit') !== false) {
                    $breadcrumb[] = ['label' => 'Formulaire', 'url' => null];
                }
            } elseif (strpos($uri, '/dashboard') === 0) {
                $breadcrumb[] = ['label' => 'Tableau de bord', 'url' => null];
            } elseif (strpos($uri, '/profile') === 0) {
                $breadcrumb[] = ['label' => 'Mon Profil', 'url' => null];
            } elseif (strpos($uri, '/admin') === 0) {
                $breadcrumb[] = ['label' => 'Administration', 'url' => null];
            }
        }
        
        if (count($breadcrumb) > 1):
        ?>
        <nav class="breadcrumb">
            <?php foreach ($breadcrumb as $i => $item): ?>
                <?php if ($item['url']): ?>
                    <a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a>
                <?php else: ?>
                    <span><?= e($item['label']) ?></span>
                <?php endif; ?>
                <?php if ($i < count($breadcrumb) - 1): ?>
                    <span class="breadcrumb-separator">></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <?php endif; ?>
        
        <?= $content ?? '' ?>
    </main>
    
    <!-- Bottom Tab Bar -->
    <?php if (current_user()): ?>
    <nav class="bottom-tab-bar" role="navigation" aria-label="Navigation principale">
        <a href="/" class="tab-item <?= $_SERVER['REQUEST_URI'] === '/' ? 'active' : '' ?>" aria-label="Accueil">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </a>
        <a href="/rentals" class="tab-item <?= strpos($_SERVER['REQUEST_URI'], '/rentals') === 0 ? 'active' : '' ?>" aria-label="Contrats">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <path d="M9 12l2 2 4-4"/>
            </svg>
        </a>
        <a href="/vehicles" class="tab-item <?= strpos($_SERVER['REQUEST_URI'], '/vehicles') === 0 ? 'active' : '' ?>" aria-label="Véhicules">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </a>
        <a href="/dashboard" class="tab-item <?= strpos($_SERVER['REQUEST_URI'], '/dashboard') === 0 ? 'active' : '' ?>" aria-label="Dashboard">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <circle cx="12" cy="12" r="6"/>
                <circle cx="12" cy="12" r="2"/>
            </svg>
        </a>
    </nav>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="/assets/js/app.js"></script>
</body>
</html>
