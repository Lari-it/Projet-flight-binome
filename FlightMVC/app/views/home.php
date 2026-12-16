<?php
if (!current_user()) {
    $content = '
<div class="home-page" style="min-height: calc(100vh - 80px); position: relative; overflow: hidden;">
    <!-- Dynamic Background Pattern -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: 
        radial-gradient(circle at 20% 30%, rgba(0, 104, 116, 0.15) 0%, transparent 40%),
        radial-gradient(circle at 80% 70%, rgba(0, 104, 116, 0.1) 0%, transparent 40%),
        radial-gradient(circle at 50% 50%, rgba(0, 104, 116, 0.08) 0%, transparent 50%),
        linear-gradient(45deg, rgba(0, 104, 116, 0.03) 25%, transparent 25%),
        linear-gradient(-45deg, rgba(0, 104, 116, 0.03) 25%, transparent 25%);
        background-size: 100% 100%, 100% 100%, 100% 100%, 60px 60px, 60px 60px;
        z-index: 0;"></div>
    
    <!-- Geometric Illustrations -->
    <div style="position: absolute; top: 15%; right: 8%; width: 120px; height: 120px; border: 3px solid rgba(0, 104, 116, 0.2); transform: rotate(45deg); z-index: 0; animation: float 4s ease-in-out infinite;"></div>
    <div style="position: absolute; bottom: 25%; left: 8%; width: 100px; height: 100px; border: 3px solid rgba(0, 104, 116, 0.15); border-radius: 50%; z-index: 0; animation: pulse 3s ease-in-out infinite;"></div>
    <div style="position: absolute; top: 60%; right: 15%; width: 80px; height: 80px; background: rgba(0, 104, 116, 0.1); border-radius: 50%; z-index: 0;"></div>
    
    <div class="home-layout flex items-center" style="min-height: calc(100vh - 80px); padding: 80px 64px; gap: 80px; position: relative; z-index: 1;">
        <div class="home-intro" style="flex: 1; padding-right: 64px;">
            <h1 style="font-size: 64px; line-height: 1.1; margin-bottom: 32px; color: var(--color-text-primary);">Car Rental</h1>
            <p style="color: var(--color-text-secondary); font-size: 20px; margin-bottom: 24px; line-height: 1.7;">
                Bienvenue chez Car Rental, votre partenaire de confiance pour la location de véhicules. 
                Que vous ayez besoin d\'une voiture pour un voyage d\'affaires, des vacances ou simplement pour vous déplacer, 
                nous avons la solution idéale pour vous.
            </p>
            <p style="color: var(--color-text-secondary); font-size: 20px; margin-bottom: 40px; line-height: 1.7;">
                Notre flotte comprend des véhicules de toutes catégories : citadines économiques, berlines confortables, 
                4x4 pour les aventures off-road, et minibus pour les groupes. Tous nos véhicules sont entretenus 
                régulièrement et disponibles dans nos agences à Antananarivo, Nosy Be et Toamasina.
            </p>
            
            <div class="flex gap-6" style="margin-bottom: 48px;">
                <a href="/register" class="btn btn-primary" style="padding: 18px 40px; font-size: 18px;">S\'inscrire</a>
                <a href="/login" class="btn" style="padding: 18px 40px; font-size: 18px;">Se connecter</a>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid grid-3" style="gap: 24px; margin-top: 48px;">
                <div class="card" style="text-align: center; padding: 32px;">
                    <div class="card-illustration" style="height: 120px; margin-bottom: 16px;">
                        <svg viewBox="0 0 24 24" fill="currentColor" style="width: 48px; height: 48px;">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5,17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                        </svg>
                    </div>
                    <div style="font-size: 48px; font-weight: var(--font-weight-extrabold); color: var(--color-text-red); margin-bottom: 8px;">50+</div>
                    <div style="font-size: 14px; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.05em; font-weight: var(--font-weight-semibold);">Véhicules</div>
                </div>
                <div class="card" style="text-align: center; padding: 32px;">
                    <div class="card-illustration" style="height: 120px; margin-bottom: 16px;">
                        <svg viewBox="0 0 24 24" fill="currentColor" style="width: 48px; height: 48px;">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                    </div>
                    <div style="font-size: 48px; font-weight: var(--font-weight-extrabold); color: var(--color-text-red); margin-bottom: 8px;">3</div>
                    <div style="font-size: 14px; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.05em; font-weight: var(--font-weight-semibold);">Agences</div>
                </div>
                <div class="card" style="text-align: center; padding: 32px;">
                    <div class="card-illustration" style="height: 120px; margin-bottom: 16px;">
                        <svg viewBox="0 0 24 24" fill="currentColor" style="width: 48px; height: 48px;">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                        </svg>
                    </div>
                    <div style="font-size: 48px; font-weight: var(--font-weight-extrabold); color: var(--color-text-red); margin-bottom: 8px;">24/7</div>
                    <div style="font-size: 14px; color: var(--color-text-secondary); text-transform: uppercase; letter-spacing: 0.05em; font-weight: var(--font-weight-semibold);">Support</div>
                </div>
            </div>
        </div>
        
        <div class="home-aside" style="flex: 1; display: flex; align-items: center; justify-content: center;">
            <div class="card" style="width: 100%; max-width: 480px; padding: 48px; text-align: center;">
                <div class="card-illustration" style="height: 200px; margin-bottom: 32px;">
                    <svg viewBox="0 0 24 24" fill="currentColor" style="width: 100px; height: 100px;">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5,17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                    </svg>
                </div>
                <h3 style="font-size: 28px; margin-bottom: 16px; color: var(--color-text-red); font-weight: var(--font-weight-extrabold);">Location Simple</h3>
                <p style="color: var(--color-text-secondary); font-size: 16px; margin-bottom: 32px; line-height: 1.6;">Réservez en ligne, récupérez en agence. Service rapide et efficace.</p>
                
                <div class="promo-offer" style="background: var(--red-gradient); padding: 32px; border-radius: var(--radius-md); margin-bottom: 24px; box-shadow: var(--shadow-red);">
                    <div style="font-size: 56px; font-weight: var(--font-weight-extrabold); color: var(--md-sys-color-on-primary);">-25%</div>
                    <div style="font-size: 16px; color: var(--md-sys-color-on-primary); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 8px;">Sur votre première location</div>
                </div>
                
                <div style="color: var(--color-text-secondary); font-size: 16px;">
                    <div style="font-size: 24px; font-weight: var(--font-weight-bold); color: var(--color-text-red); margin-bottom: 8px;">034 12 345 67</div>
                    <div style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.05em;">Appelez-nous pour une réservation</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Features Section with Cards -->
    <div class="illustrated-section" style="padding: 100px 64px;">
        <div style="max-width: 1200px; margin: 0 auto; position: relative; z-index: 1;">
            <h2 style="font-size: 48px; text-align: center; margin-bottom: 64px; color: var(--color-text-primary); font-weight: var(--font-weight-extrabold);">Pourquoi nous choisir ?</h2>
            <div class="home-features grid grid-3" style="gap: 32px;">
                <div class="card">
                    <div class="card-illustration">
                        <svg viewBox="0 0 24 24" fill="currentColor" style="width: 64px; height: 64px;">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5,17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                        </svg>
                    </div>
                    <h3 style="font-size: 24px; margin-bottom: 16px; color: var(--color-text-red); font-weight: var(--font-weight-bold);">Large Gamme</h3>
                    <p style="color: var(--color-text-secondary); font-size: 16px; line-height: 1.7;">Plus de 50 véhicules disponibles : citadines, berlines, SUV, utilitaires et minibus pour tous vos besoins.</p>
                </div>
                <div class="card">
                    <div class="card-illustration">
                        <svg viewBox="0 0 24 24" fill="currentColor" style="width: 64px; height: 64px;">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                    </div>
                    <h3 style="font-size: 24px; margin-bottom: 16px; color: var(--color-text-red); font-weight: var(--font-weight-bold);">3 Agences</h3>
                    <p style="color: var(--color-text-secondary); font-size: 16px; line-height: 1.7;">Présentes à Antananarivo, Nosy Be et Toamasina pour vous servir où que vous soyez à Madagascar.</p>
                </div>
                <div class="card">
                    <div class="card-illustration">
                        <svg viewBox="0 0 24 24" fill="currentColor" style="width: 64px; height: 64px;">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                        </svg>
                    </div>
                    <h3 style="font-size: 24px; margin-bottom: 16px; color: var(--color-text-red); font-weight: var(--font-weight-bold);">Qualité Garantie</h3>
                    <p style="color: var(--color-text-secondary); font-size: 16px; line-height: 1.7;">Véhicules entretenus régulièrement, assurance incluse et assistance routière 24h/24 et 7j/7.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- CTA Section -->
    <div class="home-cta illustrated-section" style="padding: 100px 64px; text-align: center;">
        <div style="position: relative; z-index: 1;">
            <h2 style="font-size: 48px; margin-bottom: 24px; color: var(--color-text-primary); font-weight: var(--font-weight-extrabold);">Prêt à partir ?</h2>
            <p style="color: var(--color-text-secondary); font-size: 20px; margin-bottom: 48px; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.7;">
                Inscrivez-vous maintenant et bénéficiez de -25% sur votre première location.
            </p>
            <a href="/register" class="btn btn-primary" style="padding: 20px 56px; font-size: 20px;">Créer un compte</a>
        </div>
    </div>
</div>
';
} else {
    $content = '
<div class="home-page dashboard-home" style="padding: 64px;">
    <h1 style="font-size: 48px; margin-bottom: 24px; color: var(--color-text-primary); font-weight: var(--font-weight-extrabold);">Bienvenue, ' . e(current_user()['name']) . '</h1>
    <p style="color: var(--color-text-secondary); font-size: 20px; margin-bottom: 48px;">Vous êtes connecté en tant que <strong style="color: var(--color-text-red);">' . e(current_user()['role']) . '</strong></p>
    
    <div class="grid grid-3" style="gap: 32px; margin-bottom: 64px;">
        <a href="/clients" class="card" style="text-decoration: none; display: block;">
            <div class="card-illustration">
                <svg viewBox="0 0 24 24" fill="currentColor" style="width: 64px; height: 64px;">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
            <h3 style="font-size: 24px; margin-bottom: 12px; color: var(--color-text-red); font-weight: var(--font-weight-bold);">Clients</h3>
            <p style="color: var(--color-text-secondary); font-size: 16px;">Gérer les clients</p>
        </a>
        <a href="/vehicles" class="card" style="text-decoration: none; display: block;">
            <div class="card-illustration">
                <svg viewBox="0 0 24 24" fill="currentColor" style="width: 64px; height: 64px;">
                    <path d="M18.92 6.01C18.72 5.42 18.16 5,17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                </svg>
            </div>
            <h3 style="font-size: 24px; margin-bottom: 12px; color: var(--color-text-red); font-weight: var(--font-weight-bold);">Véhicules</h3>
            <p style="color: var(--color-text-secondary); font-size: 16px;">Gérer le parc</p>
        </a>
        <a href="/rentals" class="card" style="text-decoration: none; display: block;">
            <div class="card-illustration">
                <svg viewBox="0 0 24 24" fill="currentColor" style="width: 64px; height: 64px;">
                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
            </div>
            <h3 style="font-size: 24px; margin-bottom: 12px; color: var(--color-text-red); font-weight: var(--font-weight-bold);">Contrats</h3>
            <p style="color: var(--color-text-secondary); font-size: 16px;">Gérer les locations</p>
        </a>
    </div>
    
    ' . (has_any_role(['manager', 'admin']) ? '
    <a href="/dashboard" class="btn btn-primary" style="padding: 18px 40px; font-size: 18px;">Voir le Dashboard</a>
    ' : '') . '
</div>
';
}

require __DIR__ . '/layout.php';