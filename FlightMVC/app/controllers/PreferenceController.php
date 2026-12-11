<?php
declare(strict_types=1);

class PreferenceController {
    private UserPreference $userPreference;

    public function __construct() {
        $this->userPreference = new UserPreference();
    }

    public function index(): void {
        AuthMiddleware::check();

        $userId = current_user()['id'];
        $pref = $this->userPreference->getOrCreate($userId);

        $content = '<h1>Preferences</h1>';

        $content .= '<form method="POST" action="/preferences">';
        $content .= CsrfMiddleware::input();
        $content .= '<label>Langue:</label> ';
        $content .= '<select name="language">';
        $content .= '<option value="fr"' . ($pref['language'] === 'fr' ? ' selected' : '') . '>Francais</option>';
        $content .= '<option value="en"' . ($pref['language'] === 'en' ? ' selected' : '') . '>English</option>';
        $content .= '</select><br><br>';
        $content .= '<label><input type="checkbox" name="notifications_enabled" value="1"' . ($pref['notifications_enabled'] ? ' checked' : '') . '> Activer les notifications</label><br><br>';
        $content .= '<button type="submit">Enregistrer</button>';
        $content .= '</form>';

        $content .= '<p><a href="/profile">Retour au profil</a></p>';

        require __DIR__ . '/../views/layout.php';
    }

    public function update(): void {
        AuthMiddleware::check();
        CsrfMiddleware::check();

        $userId = current_user()['id'];
        $language = $_POST['language'] ?? 'fr';
        $notificationsEnabled = isset($_POST['notifications_enabled']) && $_POST['notifications_enabled'] === '1';

        if (!in_array($language, ['fr', 'en'], true)) {
            $language = 'fr';
        }

        $this->userPreference->update($userId, $language, $notificationsEnabled);

        flash('success', 'Preferences enregistrees avec succes.');
        redirect('/preferences');
    }
}
