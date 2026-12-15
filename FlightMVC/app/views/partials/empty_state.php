<?php
// Variables: $title (optionnel), $message (optionnel), $action_url (optionnel), $action_label (optionnel)
$title = $title ?? 'Aucun résultat';
$message = $message ?? 'Aucun élément ne correspond à votre recherche.';
$action_url = $action_url ?? null;
$action_label = $action_label ?? 'Réinitialiser les filtres';
?>
<div class="empty-state">
    <div class="empty-state-icon" aria-hidden="true">📭</div>
    <h3 class="empty-state-title"><?= e($title) ?></h3>
    <p><?= e($message) ?></p>
    <?php if ($action_url): ?>
        <a href="<?= e($action_url) ?>" class="btn btn-primary"><?= e($action_label) ?></a>
    <?php endif; ?>
</div>
