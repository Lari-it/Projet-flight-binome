<?php
$content = '
<div class="flex items-center justify-center" style="min-height: calc(100vh - 80px); background: linear-gradient(135deg, var(--color-bg-primary) 0%, #1a1a2e 100%);">
    <div style="width: 100%; max-width: 420px; padding: 48px;">
        <div style="text-align: center; margin-bottom: 48px;">
            <div style="width: 80px; height: 80px; margin: 0 auto 24px; background: var(--color-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <svg viewBox="0 0 24 24" fill="white" style="width: 40px; height: 40px;">
                    <path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/>
                </svg>
            </div>
            <h1 style="font-size: 32px; margin-bottom: 8px;">Bienvenue</h1>
            <p class="subtitle">Connectez-vous à votre espace</p>
        </div>
        
        <form method="POST" action="/login" style="background: rgba(26, 26, 26, 0.9); backdrop-filter: blur(10px); padding: 40px; border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.1);">
            ' . csrf_field() . '
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="' . e(old('email')) . '" placeholder="votre@email.com" required style="background: rgba(42, 42, 42, 0.8);">
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required style="background: rgba(42, 42, 42, 0.8);">
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; margin: 0; cursor: pointer;">
                    <input type="checkbox" style="width: auto; margin: 0;">
                    <span style="font-size: 14px;">Se souvenir de moi</span>
                </label>
                <a href="/forgot-password" style="color: var(--color-accent); font-size: 14px;">Mot de passe oublié ?</a>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 16px; border-radius: 12px;">Se connecter</button>
        </form>
        
        <div style="text-align: center; margin-top: 32px;">
            <span style="color: var(--color-text-secondary); font-size: 14px;">Pas encore de compte ? </span>
            <a href="/register" style="color: var(--color-accent); font-size: 14px; font-weight: 600;">S\'inscrire</a>
        </div>
    </div>
</div>
';

require __DIR__ . '/../layout.php';
