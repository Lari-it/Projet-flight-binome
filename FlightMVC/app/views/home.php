<?php
if (!current_user()) {
    require __DIR__ . '/home-public.php';
    return;
}

$user = current_user();
ob_start();
?>
<div class="home-page dashboard-home">
    <span class="landing-kicker">ESPACE DE GESTION</span>
    <h1>Bonjour, <?= e($user['name']) ?></h1>
    <p>Vous êtes connecté en tant que <strong><?= e($user['role']) ?></strong>. Que souhaitez-vous faire aujourd’hui ?</p>

    <div class="dashboard-shortcuts">
        <a href="/clients" class="dashboard-shortcut card">
            <span class="landing-step-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z"/></svg>
            </span>
            <span><strong>Clients</strong><small>Gérer les dossiers clients</small></span>
            <span class="dashboard-shortcut-arrow" aria-hidden="true">→</span>
        </a>
        <a href="/vehicles" class="dashboard-shortcut card">
            <span class="landing-step-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M18.92 6.01A2 2 0 0 0 17 5H7a2 2 0 0 0-1.92 1.01L3 12v7a2 2 0 0 0 2 2h1v-2h12v2h1a2 2 0 0 0 2-2v-7l-2.08-5.99ZM7 7h10l1.5 4.5h-13L7 7Zm-.5 10a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm11 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/></svg>
            </span>
            <span><strong>Véhicules</strong><small>Consulter le parc automobile</small></span>
            <span class="dashboard-shortcut-arrow" aria-hidden="true">→</span>
        </a>
        <a href="/rentals" class="dashboard-shortcut card">
            <span class="landing-step-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 16H5V9h14v11ZM7 11h4v4H7z"/></svg>
            </span>
            <span><strong>Contrats</strong><small>Suivre les locations</small></span>
            <span class="dashboard-shortcut-arrow" aria-hidden="true">→</span>
        </a>
    </div>

    <?php if (has_any_role(['manager', 'admin'])): ?>
        <a href="/dashboard" class="btn btn-primary dashboard-report-link">Ouvrir le tableau de bord <span aria-hidden="true">→</span></a>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
