<?php
declare(strict_types=1);

function __(string $key, string $lang = null): string {
    if ($lang === null) {
        $lang = 'fr';
        if (isset($_SESSION['user_id'])) {
            $pref = (new UserPreference())->getByUserId($_SESSION['user_id']);
            if ($pref !== null) {
                $lang = $pref['language'];
            }
        }
    }

    $langFile = __DIR__ . '/lang/' . $lang . '.php';
    if (!file_exists($langFile)) {
        $lang = 'fr';
        $langFile = __DIR__ . '/lang/fr.php';
    }

    $translations = require $langFile;
    return $translations[$key] ?? $key;
}
