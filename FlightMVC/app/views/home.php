<?php
if (!current_user()) {
    $content = '
<div style="min-height: calc(100vh - 80px); background: linear-gradient(135deg, var(--color-bg-primary) 0%, #1a1a2e 100%);">
    <div class="flex items-center" style="min-height: calc(100vh - 80px); padding: 48px; gap: 48px;">
        <div style="flex: 1; padding-right: 48px;">
            <h1 style="font-size: 64px; line-height: 1.1; margin-bottom: 24px; color: var(--color-text-primary);">DRIVE WITH CARE</h1>
            <p style="color: var(--color-text-secondary); font-size: 18px; margin-bottom: 32px; line-height: 1.6;">
                Bienvenue sur <strong>Car Rental</strong>, votre partenaire de confiance pour la location de véhicules. 
                Que vous ayez besoin d\'une voiture pour un voyage d\'affaires, des vacances ou simplement pour vous déplacer, 
                nous avons la solution idéale pour vous.
            </p>
            <p style="color: var(--color-text-secondary); font-size: 18px; margin-bottom: 32px; line-height: 1.6;">
                Notre flotte comprend des véhicules de toutes catégories : citadines économiques, berlines confortables, 
                4x4 pour les aventures off-road, et minibus pour les groupes. Tous nos véhicules sont entretenus 
                régulièrement et disponibles dans nos agences à Antananarivo, Nosy Be et Toamasina.
            </p>
            
            <div class="flex gap-4" style="margin-bottom: 48px;">
                <a href="/register" class="btn btn-primary" style="padding: 16px 32px; font-size: 16px; border-radius: 12px;">S\'inscrire maintenant</a>
                <a href="/login" class="btn btn-secondary" style="padding: 16px 32px; font-size: 16px; border-radius: 12px;">Se connecter</a>
            </div>
            
            <div class="flex gap-4" style="align-items: center; color: var(--color-text-secondary); font-size: 14px;">
                <span>🚗 Large choix de véhicules</span>
                <span>•</span>
                <span>⭐ Service client 24/7</span>
                <span>•</span>
                <span>💰 Meilleurs tarifs</span>
            </div>
        </div>
        
        <div style="flex: 1; display: flex; align-items: center; justify-content: center;">
            <div style="position: relative; width: 400px; height: 500px; border-radius: 24px; overflow: hidden; background: var(--color-bg-secondary); border: 1px solid var(--color-bg-tertiary);">
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--color-bg-tertiary) 0%, var(--color-bg-secondary) 100%);">
                    <div style="text-align: center; padding: 32px;">
                        <svg viewBox="0 0 24 24" fill="var(--color-accent)" style="width: 120px; height: 120px; margin-bottom: 24px;">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5,17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                        </svg>
                        <h3 style="font-size: 24px; margin-bottom: 16px; color: var(--color-text-primary);">Location Simple</h3>
                        <p style="color: var(--color-text-secondary); font-size: 14px; margin-bottom: 24px;">Réservez en ligne, récupérez en agence</p>
                        
                        <div style="background: var(--color-accent); padding: 16px 24px; border-radius: 12px; margin-bottom: 16px;">
                            <div style="font-size: 24px; font-weight: bold; color: var(--color-text-primary);">-25%</div>
                            <div style="font-size: 12px; color: var(--color-text-primary);">Sur votre première location</div>
                        </div>
                        
                        <div style="color: var(--color-text-secondary); font-size: 14px;">
                            <div style="font-size: 18px; font-weight: bold; color: var(--color-text-primary); margin-bottom: 4px;">034 12 345 67</div>
                            <div>Appelez-nous pour une réservation</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Features Section -->
    <div style="padding: 80px 48px; background: var(--color-bg-secondary);">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="font-size: 36px; text-align: center; margin-bottom: 48px; color: var(--color-text-primary);">Pourquoi nous choisir ?</h2>
            <div class="grid grid-3" style="gap: 32px;">
                <div style="background: var(--color-bg-tertiary); padding: 32px; border-radius: 16px; border: 1px solid var(--color-bg-primary);">
                    <div style="font-size: 48px; margin-bottom: 16px;">🚙</div>
                    <h3 style="font-size: 20px; margin-bottom: 12px; color: var(--color-text-primary);">Large Gamme</h3>
                    <p style="color: var(--color-text-secondary); font-size: 14px; line-height: 1.6;">Plus de 50 véhicules disponibles : citadines, berlines, SUV, utilitaires et minibus pour tous vos besoins.</p>
                </div>
                <div style="background: var(--color-bg-tertiary); padding: 32px; border-radius: 16px; border: 1px solid var(--color-bg-primary);">
                    <div style="font-size: 48px; margin-bottom: 16px;">📍</div>
                    <h3 style="font-size: 20px; margin-bottom: 12px; color: var(--color-text-primary);">3 Agences</h3>
                    <p style="color: var(--color-text-secondary); font-size: 14px; line-height: 1.6;">Présentes à Antananarivo, Nosy Be et Toamasina pour vous servir où que vous soyez à Madagascar.</p>
                </div>
                <div style="background: var(--color-bg-tertiary); padding: 32px; border-radius: 16px; border: 1px solid var(--color-bg-primary);">
                    <div style="font-size: 48px; margin-bottom: 16px;">💎</div>
                    <h3 style="font-size: 20px; margin-bottom: 12px; color: var(--color-text-primary);">Qualité Garantie</h3>
                    <p style="color: var(--color-text-secondary); font-size: 14px; line-height: 1.6;">Véhicules entretenus régulièrement, assurance incluse et assistance routière 24h/24 et 7j/7.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- CTA Section -->
    <div style="padding: 80px 48px; text-align: center;">
        <h2 style="font-size: 36px; margin-bottom: 16px; color: var(--color-text-primary);">Prêt à partir ?</h2>
        <p style="color: var(--color-text-secondary); font-size: 18px; margin-bottom: 32px; max-width: 600px; margin-left: auto; margin-right: auto;">
            Inscrivez-vous maintenant et bénéficiez de -25% sur votre première location !
        </p>
        <a href="/register" class="btn btn-primary" style="padding: 16px 48px; font-size: 18px; border-radius: 12px;">Créer un compte gratuit</a>
    </div>
</div>
';
} else {
    $content = '
<div style="padding: 48px;">
    <h1 style="font-size: 36px; margin-bottom: 16px;">Bienvenue, ' . e(current_user()['name']) . ' !</h1>
    <p style="color: var(--color-text-secondary); font-size: 18px; margin-bottom: 32px;">Vous êtes connecté en tant que <strong>' . e(current_user()['role']) . '</strong></p>
    
    <div class="grid grid-3" style="gap: 24px; margin-bottom: 48px;">
        <a href="/clients" class="card" style="text-decoration: none; display: block; transition: transform 0.3s;">
            <div style="font-size: 48px; margin-bottom: 16px;">👥</div>
            <h3 style="font-size: 20px; margin-bottom: 8px; color: var(--color-text-primary);">Clients</h3>
            <p style="color: var(--color-text-secondary); font-size: 14px;">Gérer les clients</p>
        </a>
        <a href="/vehicles" class="card" style="text-decoration: none; display: block; transition: transform 0.3s;">
            <div style="font-size: 48px; margin-bottom: 16px;">🚗</div>
            <h3 style="font-size: 20px; margin-bottom: 8px; color: var(--color-text-primary);">Véhicules</h3>
            <p style="color: var(--color-text-secondary); font-size: 14px;">Gérer le parc</p>
        </a>
        <a href="/rentals" class="card" style="text-decoration: none; display: block; transition: transform 0.3s;">
            <div style="font-size: 48px; margin-bottom: 16px;">📋</div>
            <h3 style="font-size: 20px; margin-bottom: 8px; color: var(--color-text-primary);">Contrats</h3>
            <p style="color: var(--color-text-secondary); font-size: 14px;">Gérer les locations</p>
        </a>
    </div>
    
    ' . (has_any_role(['manager', 'admin']) ? '
    <a href="/dashboard" class="btn btn-primary" style="padding: 16px 32px; border-radius: 12px;">Voir le Dashboard</a>
    ' : '') . '
</div>
';
}

require __DIR__ . '/layout.php';
