<?php
$content = '
<div class="flex items-center justify-center" style="min-height: calc(100vh - 80px);">
    <div style="text-align: center; max-width: 500px; padding: 48px;">
        <div style="font-size: 120px; font-weight: bold; color: var(--color-warning); line-height: 1;">404</div>
        <h1 style="font-size: 36px; margin: 24px 0 16px;">Page non trouvée</h1>
        <p style="color: var(--color-text-secondary); margin-bottom: 32px;">La page demandée n\'existe pas ou a été déplacée.</p>
        <a href="/" class="btn btn-primary">Retour à l\'accueil</a>
    </div>
</div>
';

require __DIR__ . '/../layout.php';
