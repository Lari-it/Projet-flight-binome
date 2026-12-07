<?php
$content = '
<h1>Connexion</h1>
<form method="POST" action="/login">
    ' . csrf_field() . '
    <div>
        <label>Email :</label><br>
        <input type="email" name="email" value="' . e(old('email')) . '" required>
    </div>
    <br>
    <div>
        <label>Mot de passe :</label><br>
        <input type="password" name="password" required>
    </div>
    <br>
    <button type="submit">Se connecter</button>
</form>
<p><a href="/register">Pas encore de compte ? S\'inscrire</a></p>
';

require __DIR__ . '/../layout.php';
