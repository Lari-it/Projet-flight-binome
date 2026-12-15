<?php
// Variables: $page, $pages, $total, $per_page, $base_url
$page = $page ?? 1;
$pages = $pages ?? 1;
$total = $total ?? 0;
$per_page = $per_page ?? 10;
$base_url = $base_url ?? $_SERVER['REQUEST_URI'] ?? '/';

// Conserver les paramètres de query string
$query_params = $_GET ?? [];
unset($query_params['page']);

// Construire l'URL de base avec les paramètres existants
$url_params = http_build_query($query_params);
$base_url_with_params = $base_url . ($url_params ? '?' . $url_params : '');

// Calculer les bornes
$start = ($page - 1) * $per_page + 1;
$end = min($page * $per_page, $total);

if ($pages <= 1):
    return;
endif;
?>
<div class="pagination" role="navigation" aria-label="Pagination">
    <div class="pagination-left">
        <span class="pagination-info">
            Affichage <?= $start ?>-<?= $end ?> sur <?= $total ?> résultats
        </span>
    </div>
    <div class="pagination-links">
        <?php
        $prev_page = $page - 1;
        $prev_url = $base_url . ($url_params ? '?' . $url_params . '&' : '?') . 'page=' . $prev_page;
        ?>
        <a href="<?= $prev_page >= 1 ? e($prev_url) : '#' ?>"
           class="pagination-btn"
           aria-label="Page précédente"
           <?= $prev_page < 1 ? 'disabled' : '' ?>>
            &laquo;
        </a>

        <?php
        // Afficher les pages avec ellipse si nécessaire
        $show_ellipsis = false;
        for ($i = 1; $i <= $pages; $i++):
            if ($i == 1 || $i == $pages || ($i >= $page - 2 && $i <= $page + 2)):
                $page_url = $base_url . ($url_params ? '?' . $url_params . '&' : '?') . 'page=' . $i;
                ?>
                <a href="<?= e($page_url) ?>"
                   class="pagination-page <?= $i == $page ? 'active' : '' ?>"
                   aria-label="<?= $i == $page ? 'Page courante, page ' . $i : 'Aller à la page ' . $i ?>"
                   aria-current="<?= $i == $page ? 'true' : 'false' ?>">
                    <?= $i ?>
                </a>
                <?php
                $show_ellipsis = false;
            elseif (!$show_ellipsis):
                ?>
                <span class="pagination-ellipsis" aria-hidden="true">...</span>
                <?php
                $show_ellipsis = true;
            endif;
        endfor;
        ?>

        <?php
        $next_page = $page + 1;
        $next_url = $base_url . ($url_params ? '?' . $url_params . '&' : '?') . 'page=' . $next_page;
        ?>
        <a href="<?= $next_page <= $pages ? e($next_url) : '#' ?>"
           class="pagination-btn"
           aria-label="Page suivante"
           <?= $next_page > $pages ? 'disabled' : '' ?>>
            &raquo;
        </a>
    </div>
    <div class="pagination-right">
        <div class="pagination-go">
            <label for="page-select">Aller à:</label>
            <select id="page-select" onchange="window.location.href='<?= e($base_url) ?><?= $url_params ? '?' . e($url_params) . '&' : '?' ?>page=' + this.value">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <option value="<?= $i ?>" <?= $i == $page ? 'selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </div>
</div>
