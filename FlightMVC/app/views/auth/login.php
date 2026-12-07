<?php
$content = '
<div class="flex items-center justify-center" style="min-height: calc(100vh - 80px);">
    <div style="width: 100%; max-width: 400px; padding: 48px;">
        <div style="text-align: center; margin-bottom: 48px;">
            <h1 style="font-size: 32px; margin-bottom: 8px;">Connexion</h1>
            <p class="subtitle">Accédez à votre espace</p>
        </div>
        
        <form method="POST" action="/login" style="background: var(--color-bg-secondary); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--color-bg-tertiary);">
            ' . csrf_field() . '
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="' . e(old('email')) . '" placeholder="votre@email.com" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Se connecter</button>
        </form>
        
        <div style="text-align: center; margin-top: 24px;">
            <a href="/forgot-password" style="color: var(--color-text-secondary); font-size: 14px;">Mot de passe oublié ?</a>
            <br><br>
            <a href="/register" style="color: var(--color-text-secondary); font-size: 14px;">Pas encore de compte ? S\'inscrire</a>
        </div>
    </div>
</div>
';

require __DIR__ . '/../layout.php';
