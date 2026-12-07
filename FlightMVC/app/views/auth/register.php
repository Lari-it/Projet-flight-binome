<?php
$content = '
<div class="flex items-center justify-center" style="min-height: calc(100vh - 80px);">
    <div style="width: 100%; max-width: 400px; padding: 48px;">
        <div style="text-align: center; margin-bottom: 48px;">
            <h1 style="font-size: 32px; margin-bottom: 8px;">Inscription</h1>
            <p class="subtitle">Créez votre compte</p>
        </div>
        
        <form method="POST" action="/register" style="background: var(--color-bg-secondary); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--color-bg-tertiary);">
            ' . csrf_field() . '
            <div class="form-group">
                <label for="name">Nom</label>
                <input type="text" id="name" name="name" value="' . e(old('name')) . '" placeholder="Votre nom" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="' . e(old('email')) . '" placeholder="votre@email.com" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
                <small style="color: var(--color-text-secondary); display: block; margin-top: 4px;">Minimum 8 caractères</small>
            </div>
            
            <div class="form-group">
                <label for="password_confirm">Confirmation du mot de passe</label>
                <input type="password" id="password_confirm" name="password_confirm" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">S\'inscrire</button>
        </form>
        
        <div style="text-align: center; margin-top: 24px;">
            <a href="/login" style="color: var(--color-text-secondary); font-size: 14px;">Déjà un compte ? Se connecter</a>
        </div>
    </div>
</div>
';

require __DIR__ . '/../layout.php';
