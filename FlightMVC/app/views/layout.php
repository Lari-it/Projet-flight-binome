<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location de Véhicules</title>
</head>
<body>
    <?php $flashes = get_all_flash(); ?>
    <?php foreach ($flashes as $type => $message): ?>
        <div style="padding: 10px; margin: 10px 0; background: <?= $type === 'success' ? '#d4edda' : '#f8d7da' ?>; color: <?= $type === 'success' ? '#155724' : '#721c24' ?>; border: 1px solid <?= $type === 'success' ? '#c3e6cb' : '#f5c6cb' ?>;">
            <?= e($message) ?>
        </div>
    <?php endforeach; ?>
    
    <?php if (current_user()): ?>
        <nav>
            <a href="/">Accueil</a> |
            <a href="/clients">Clients</a> |
            <a href="/vehicles">Véhicules</a> |
            <a href="/rentals">Contrats</a> |
            <?php if (has_any_role(['manager', 'admin'])): ?>
                <a href="/dashboard">Tableau de bord</a> |
            <?php endif; ?>
            <?php if (has_role('admin')): ?>
                <a href="/admin/users">Administration</a> |
                <a href="/admin/audit">Audit</a> |
                <a href="/trash">Corbeille</a> |
            <?php endif; ?>
            <a href="/profile">Profil</a> |
            <a href="/logout">Déconnexion</a>
        </nav>
    <?php else: ?>
        <nav>
            <a href="/">Accueil</a> |
            <a href="/login">Connexion</a> |
            <a href="/register">Inscription</a>
        </nav>
    <?php endif; ?>
    
    <hr>
    
    <main>
        <?= $content ?? '' ?>
    </main>
</body>
</html>
