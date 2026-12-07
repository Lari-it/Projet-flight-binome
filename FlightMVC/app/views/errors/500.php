<?php
$content = '
<div class="flex items-center justify-center" style="min-height: calc(100vh - 80px);">
    <div style="text-align: center; max-width: 500px; padding: 48px;">
        <div style="font-size: 120px; font-weight: bold; color: var(--color-error); line-height: 1;">500</div>
        <h1 style="font-size: 36px; margin: 24px 0 16px;">Erreur serveur</h1>
        <p style="color: var(--color-text-secondary); margin-bottom: 32px;">Une erreur est survenue sur le serveur. Veuillez réessayer plus tard.</p>
        <a href="/" class="btn btn-primary">Retour à l\'accueil</a>
    </div>
</div>
';

require __DIR__ . '/../layout.php';
