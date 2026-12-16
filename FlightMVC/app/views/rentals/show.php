<div class="rental-detail-page">
    <div class="rental-toolbar no-print">
        <a href="/rentals" class="rental-back-link">← Retour aux contrats</a>
        <div class="rental-toolbar-actions">
            <button type="button" class="btn btn-primary" onclick="window.print()">Imprimer le contrat</button>
            <?php if ($canManageRental): ?>
                <a href="/rentals/<?= (int) $rental['id'] ?>/edit">Modifier</a>
                <a href="/rentals/<?= (int) $rental['id'] ?>/finish">Clôturer</a>
                <a href="/rentals/<?= (int) $rental['id'] ?>/cancel">Annuler</a>
            <?php endif; ?>
            <?php if (can('rentals.delete')): ?>
                <a href="/rentals/<?= (int) $rental['id'] ?>/delete">Supprimer</a>
            <?php endif; ?>
        </div>
    </div>

    <?php
    $contractYear = (new DateTimeImmutable($rental['created_at'] ?? $rental['start_date']))->format('Y');
    $contractNumber = 'LOC-' . $contractYear . '-' . str_pad((string) $rental['id'], 6, '0', STR_PAD_LEFT);
    $employeeRole = $roleLabels[$rental['user_role'] ?? ''] ?? 'Personnel';
    ?>
    <p class="contract-preparation-note no-print">Avant signature, complétez les informations légales de l’entreprise et les conditions propres au véhicule (assurance, franchise, dépôt de garantie et état des lieux), puis faites valider le modèle selon la réglementation applicable à Madagascar.</p>
    <article class="rental-contract">
        <header class="contract-heading">
            <div class="contract-brand">
                <span class="contract-brand-mark" aria-hidden="true">CR</span>
                <span><strong>Car Rental</strong><small>LOCATION DE VÉHICULES</small></span>
            </div>
            <div class="contract-reference">
                <span>CONTRAT N°</span>
                <strong><?= e($contractNumber) ?></strong>
                <span class="contract-status"><?= e($statusLabels[$rental['status']] ?? $rental['status']) ?></span>
            </div>
            <h1>Contrat de location de véhicule</h1>
            <p>Le présent document récapitule les informations enregistrées pour cette location.</p>
        </header>

        <section class="contract-parties">
            <div class="contract-panel">
                <span class="contract-section-label">LE LOCATAIRE</span>
                <h2><?= e($rental['first_name'] . ' ' . $rental['last_name']) ?></h2>
                <dl>
                    <div><dt>Téléphone</dt><dd><?= e($rental['phone']) ?></dd></div>
                    <div><dt>E-mail</dt><dd><?= e($rental['email'] ?: 'Non renseigné') ?></dd></div>
                    <div><dt>Permis de conduire</dt><dd><?= e($rental['license_number'] ?? 'Non renseigné') ?></dd></div>
                </dl>
            </div>
            <div class="contract-panel">
                <span class="contract-section-label">LE LOUEUR</span>
                <h2>Car Rental</h2>
                <div class="contract-agency">
                    <span>Raison sociale : ______________________________</span>
                    <span>NIF / STAT : _________________________________</span>
                </div>
                <?php
                $agencyNames = [];
                foreach ($lines as $line) {
                    $agencyKey = $line['agency_name'] . '|' . $line['agency_city'];
                    $agencyNames[$agencyKey] = $line;
                }
                ?>
                <?php foreach ($agencyNames as $agency): ?>
                    <div class="contract-agency">
                        <strong><?= e($agency['agency_name']) ?></strong>
                        <span><?= e($agency['agency_city']) ?></span>
                        <?php if (!empty($agency['agency_address'])): ?><span><?= e($agency['agency_address']) ?></span><?php endif; ?>
                        <?php if (!empty($agency['agency_phone'])): ?><span><?= e($agency['agency_phone']) ?></span><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="contract-section">
            <div class="contract-section-title">
                <span>01</span>
                <div><h2>Durée de la location</h2><p>Période convenue entre les parties.</p></div>
            </div>
            <div class="contract-date-grid">
                <div><span>Départ</span><strong><?= e(format_date($rental['start_date'])) ?></strong></div>
                <div><span>Retour prévu</span><strong><?= e(format_date($rental['end_date'])) ?></strong></div>
                <div><span>Établi le</span><strong><?= e(format_date(substr((string) ($rental['created_at'] ?? $rental['start_date']), 0, 10))) ?></strong></div>
            </div>
        </section>

        <section class="contract-section">
            <div class="contract-section-title">
                <span>02</span>
                <div><h2>Véhicule(s) et tarif(s)</h2><p>Détail des véhicules remis au locataire.</p></div>
            </div>
            <div class="contract-table-wrap">
                <table class="contract-vehicle-table">
                    <thead><tr><th>Véhicule</th><th>Immatriculation</th><th>Durée</th><th>Tarif / jour</th><th>Sous-total</th></tr></thead>
                    <tbody>
                    <?php foreach ($lines as $line): ?>
                        <tr>
                            <td><strong><?= e($line['brand'] . ' ' . $line['model']) ?></strong></td>
                            <td><?= e($line['plate']) ?></td>
                            <td><?= (int) $line['days'] ?> jour<?= (int) $line['days'] === 1 ? '' : 's' ?></td>
                            <td><?= e(format_money($line['applied_daily_price'])) ?></td>
                            <td><strong><?= e(format_money((int) $line['days'] * (int) $line['applied_daily_price'])) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot><tr><th colspan="4">Total enregistré</th><th><?= e(format_money($rental['total'])) ?></th></tr></tfoot>
                </table>
            </div>
        </section>

        <section class="contract-section">
            <div class="contract-section-title">
                <span>03</span>
                <div><h2>Engagements des parties</h2><p>Conditions générales de prise en charge et de restitution.</p></div>
            </div>
            <ol class="contract-terms">
                <li>Le locataire reconnaît prendre en charge le ou les véhicules identifiés au présent contrat pour la période indiquée.</li>
                <li>Le locataire s’engage à utiliser le véhicule conformément au code de la route, à ne pas le sous-louer et à le restituer à l’agence convenue à la date prévue.</li>
                <li>En cas de panne, d’accident, de vol ou de dommage, le locataire s’engage à prévenir sans délai l’agence et à effectuer les démarches nécessaires auprès des autorités compétentes.</li>
                <li>Les états des lieux de départ et de retour, le kilométrage, le niveau de carburant, les assurances, franchises et éventuels dépôts de garantie doivent être renseignés dans les documents complémentaires remis aux parties.</li>
                <li>Les éventuels frais supplémentaires doivent être justifiés et portés à la connaissance du locataire avant la signature des documents concernés.</li>
            </ol>
        </section>

        <section class="contract-section contract-condition-report">
            <div class="contract-section-title">
                <span>04</span>
                <div><h2>État des lieux et éléments à compléter</h2><p>À renseigner avec le locataire lors de la remise et du retour.</p></div>
            </div>
            <div class="contract-fill-grid">
                <div><span>Heure de départ</span><i></i></div>
                <div><span>Heure de retour</span><i></i></div>
                <div><span>Kilométrage au départ</span><i></i></div>
                <div><span>Kilométrage au retour</span><i></i></div>
                <div><span>Niveau de carburant au départ</span><i></i></div>
                <div><span>Niveau de carburant au retour</span><i></i></div>
                <div><span>Dépôt de garantie (montant et modalités)</span><i></i></div>
                <div><span>Assurance / franchise</span><i></i></div>
            </div>
            <p class="contract-condition-note">Joindre un état des lieux contradictoire décrivant l’état du véhicule et ses équipements.</p>
        </section>

        <footer class="contract-signatures">
            <p>Fait en deux exemplaires. Chaque partie reconnaît avoir pris connaissance du présent contrat et des documents complémentaires qui y sont annexés.</p>
            <p class="contract-date-place">Fait à ______________________________ le ______ / ______ / __________</p>
            <div class="contract-signature-grid">
                <div><strong>Le locataire</strong><span><?= e($rental['first_name'] . ' ' . $rental['last_name']) ?></span><small>Précédé de la mention « Lu et approuvé »</small><i></i><small>Date et signature</small></div>
                <div><strong>Pour l’agence</strong><span><?= e($rental['user_name']) ?> · <?= e($employeeRole) ?></span><small>Représentant ayant établi le contrat</small><i></i><small>Date et signature</small></div>
            </div>
        </footer>
    </article>

    <?php if (!empty($statusHistory)): ?>
        <section class="rental-history-card no-print">
            <h2>Historique des changements de statut</h2>
            <div class="contract-table-wrap">
                <table>
                    <thead><tr><th>Date</th><th>Ancien statut</th><th>Nouveau statut</th><th>Utilisateur</th></tr></thead>
                    <tbody>
                    <?php foreach ($statusHistory as $history): ?>
                        <tr>
                            <td><?= e($history['changed_at']) ?></td>
                            <td><?= e($statusLabels[$history['old_status'] ?? ''] ?? $history['old_status'] ?? '—') ?></td>
                            <td><?= e($statusLabels[$history['new_status']] ?? $history['new_status']) ?></td>
                            <td><?= e($history['user_name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>
</div>
