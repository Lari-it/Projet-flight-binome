<?php
ob_start();
?>
<div class="home-page public-landing">
    <section class="landing-hero">
        <div class="landing-copy">
            <span class="landing-eyebrow">
                <span aria-hidden="true"></span>
                LOCATION DE VOITURE À MADAGASCAR
            </span>
            <h1>La route vous attend.</h1>
            <p class="landing-lead">
                Une escapade, un déplacement ou un grand départ : trouvez le véhicule
                qui vous accompagne et prenez la route à votre rythme.
            </p>
            <div class="landing-actions">
                <a class="btn btn-primary" href="/register">
                    Créer mon compte
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
                <a class="landing-secondary-link" href="/login">J’ai déjà un compte</a>
            </div>
            <div class="landing-locations" aria-label="Nos agences">
                <span class="landing-pin" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 22s8-7.58 8-13a8 8 0 1 0-16 0c0 5.42 8 13 8 13Zm0-10a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/></svg>
                </span>
                <span>Antananarivo</span><i></i><span>Nosy Be</span><i></i><span>Toamasina</span>
            </div>
        </div>

        <div class="landing-visual">
            <img class="landing-photo-main" src="/assets/images/madagascar-road.jpg" alt="Route qui traverse un paysage rocheux" fetchpriority="high">
            <div class="landing-photo-note">
                <span class="landing-note-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M18.92 6.01A2 2 0 0 0 17 5H7a2 2 0 0 0-1.92 1.01L3 12v7a2 2 0 0 0 2 2h1v-2h12v2h1a2 2 0 0 0 2-2v-7l-2.08-5.99ZM7 7h10l1.5 4.5h-13L7 7Zm-.5 10a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm11 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/></svg>
                </span>
                <span><strong>Votre prochain voyage</strong><small>Commence au volant</small></span>
            </div>
            <div class="landing-photo-inset">
                <img src="/assets/images/city-car.jpg" alt="Berline prête à prendre la route" loading="lazy" decoding="async">
            </div>
            <span class="landing-spark landing-spark-one" aria-hidden="true">✳</span>
            <span class="landing-spark landing-spark-two" aria-hidden="true">✳</span>
        </div>
    </section>

    <section class="landing-section landing-steps" aria-labelledby="landing-steps-title">
        <div class="landing-section-heading">
            <span class="landing-kicker">SIMPLE COMME BONJOUR</span>
            <h2 id="landing-steps-title">En route, en trois étapes.</h2>
            <p>Tout ce qu’il faut pour organiser votre location, sans complication.</p>
        </div>
        <div class="landing-card-grid">
            <article class="landing-step-card">
                <span class="landing-step-number">01</span>
                <span class="landing-step-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 10a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/></svg>
                </span>
                <h3>Choisissez</h3>
                <p>Parcourez les véhicules et trouvez celui qui convient à votre trajet.</p>
            </article>
            <article class="landing-step-card">
                <span class="landing-step-number">02</span>
                <span class="landing-step-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 16H5V9h14v11ZM7 11h4v4H7z"/></svg>
                </span>
                <h3>Organisez</h3>
                <p>Créez votre compte et préparez votre demande de location en quelques instants.</p>
            </article>
            <article class="landing-step-card">
                <span class="landing-step-number">03</span>
                <span class="landing-step-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m3 11 2-6h14l2 6v8a2 2 0 0 1-2 2h-1v-2H6v2H5a2 2 0 0 1-2-2v-8Zm3.5 5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm11 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3ZM6 10h12l-1.2-3H7.2L6 10Z"/></svg>
                </span>
                <h3>Partez</h3>
                <p>Retrouvez votre agence et profitez de la route, en toute liberté.</p>
            </article>
        </div>
    </section>

    <section class="landing-journeys" aria-labelledby="landing-journeys-title">
        <div class="landing-journeys-copy">
            <span class="landing-kicker">À CHACUN SON VOYAGE</span>
            <h2 id="landing-journeys-title">La bonne route commence par le bon véhicule.</h2>
            <p>Pour les trajets du quotidien comme pour les envies d’ailleurs.</p>
            <a class="landing-text-link" href="/register">Découvrir le service <span aria-hidden="true">→</span></a>
        </div>
        <div class="landing-journey-photo">
            <img src="/assets/images/road-trip-car.jpg" alt="Voiture sur la route au coucher du soleil" loading="lazy" decoding="async">
            <span class="landing-photo-caption">Un peu plus loin, un peu plus libre.</span>
        </div>
    </section>

    <section class="landing-cta" aria-labelledby="landing-cta-title">
        <div>
            <span class="landing-kicker">PRÊT À PARTIR ?</span>
            <h2 id="landing-cta-title">Votre prochaine histoire commence ici.</h2>
        </div>
        <a class="btn btn-primary" href="/register">Créer mon compte <span aria-hidden="true">→</span></a>
    </section>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
