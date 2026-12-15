<?php
// Fil d'Ariane
$breadcrumb = [];
$uri = $_SERVER['REQUEST_URI'] ?? '/';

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
    } elseif (strpos($uri, '/trash') === 0) {
        $breadcrumb[] = ['label' => 'Corbeille', 'url' => null];
    }
}

if (count($breadcrumb) > 1):
?>
<nav class="breadcrumb" aria-label="Fil d'Ariane">
    <?php foreach ($breadcrumb as $i => $item): ?>
        <?php if ($item['url']): ?>
            <a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a>
        <?php else: ?>
            <span><?= e($item['label']) ?></span>
        <?php endif; ?>
        <?php if ($i < count($breadcrumb) - 1): ?>
            <span class="breadcrumb-separator" aria-hidden="true">></span>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
<?php endif; ?>
