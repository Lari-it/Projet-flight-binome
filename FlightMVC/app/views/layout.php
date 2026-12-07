<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental - Location de Véhicules</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <header>
        <div class="logo">
            <svg viewBox="0 0 24 24" fill="white">
                <path d="M18.92 6.01C18.72 5.42 18.16 5,17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
            </svg>
            Car Rental
        </div>
        
        <button class="menu-toggle" aria-label="Menu">☰</button>
        
        <nav>
            <?php if (current_user()): ?>
                <a href="/">Accueil</a>
                <a href="/clients">Clients</a>
                <a href="/vehicles">Véhicules</a>
                <a href="/rentals">Contrats</a>
                <?php if (has_any_role(['manager', 'admin'])): ?>
                    <a href="/dashboard">Dashboard</a>
                <?php endif; ?>
                <?php if (has_role('admin')): ?>
                    <a href="/admin/users">Admin</a>
                    <a href="/admin/audit">Audit</a>
                    <a href="/trash">Corbeille</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="/">Accueil</a>
                <a href="/login">Connexion</a>
                <a href="/register">Inscription</a>
            <?php endif; ?>
        </nav>
        
        <?php if (current_user()): ?>
            <div class="user-info">
                <span><?= e(current_user()['name']) ?> (<?= e(current_user()['role']) ?>)</span>
                <a href="/profile">Profil</a>
                <form method="POST" action="/logout" style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-secondary" style="padding: 4px 12px; font-size: 12px;">Déconnexion</button>
                </form>
            </div>
        <?php endif; ?>
    </header>
    
    <?php $flashes = get_all_flash(); ?>
    <?php if (!empty($flashes)): ?>
        <div style="padding: 24px 48px 0;">
            <?php foreach ($flashes as $type => $message): ?>
                <div class="alert alert-<?= $type ?>">
                    <span class="alert-close">&times;</span>
                    <?= e($message) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <main>
        <?= $content ?? '' ?>
    </main>
    
    <script src="/assets/js/app.js"></script>
</body>
</html>
