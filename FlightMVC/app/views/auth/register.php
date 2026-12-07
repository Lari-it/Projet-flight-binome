<?php
$content = '
<h1>Inscription</h1>
<form method="POST" action="/register">
    ' . csrf_field() . '
    <div>
        <label>Nom :</label><br>
        <input type="text" name="name" value="' . e(old('name')) . '" required>
    </div>
    <br>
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
    <div>
        <label>Confirmation du mot de passe :</label><br>
        <input type="password" name="password_confirm" required>
    </div>
    <br>
    <button type="submit">S\'inscrire</button>
</form>
<p><a href="/login">Déjà un compte ? Se connecter</a></p>
';

require __DIR__ . '/../layout.php';
