/**
 * Car Rental - Main JavaScript
 * Minimalist Design
 */

document.addEventListener('DOMContentLoaded', function() {
    // Créer l'overlay de chargement global
    const loadingOverlay = document.createElement('div');
    loadingOverlay.id = 'loading-overlay';
    loadingOverlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 10, 10, 0.8);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        flex-direction: column;
        gap: 16px;
    `;
    loadingOverlay.innerHTML = `
        <div style="width: 48px; height: 48px; border: 3px solid rgba(255, 107, 53, 0.3); border-top-color: #ff6b35; border-radius: 50%; animation: spin 0.8s linear infinite;"></div>
        <span style="color: #fff; font-size: 14px;">Chargement...</span>
    `;
    document.body.appendChild(loadingOverlay);
    
    // Ajouter l'animation de spin
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
    
    // Anti double envoi sur les formulaires
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Afficher l'overlay de chargement
            loadingOverlay.style.display = 'flex';
            
            const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.classList.add('btn-loading');
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Chargement...';
                submitBtn.dataset.originalText = originalText;
            }
        });
    });

    // Fermeture des alertes
    const alertCloses = document.querySelectorAll('.alert-close');
    alertCloses.forEach(btn => {
        btn.addEventListener('click', function() {
            const alert = this.closest('.alert');
            alert.remove();
        });
        
        btn.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });

    // Menu mobile toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav-bar');
    
    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function() {
            const isOpen = nav.classList.toggle('mobile-open');
            this.setAttribute('aria-expanded', isOpen);
        });
        
        menuToggle.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    }

    // Fermer le menu mobile lors d'un clic sur un lien
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 768 && nav) {
                nav.classList.remove('mobile-open');
                if (menuToggle) {
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
            }
        });
    });
    
    // Close menu on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && nav && nav.classList.contains('mobile-open')) {
            nav.classList.remove('mobile-open');
            if (menuToggle) {
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.focus();
            }
        }
    });

    // Confirmation de suppression
    const deleteForms = document.querySelectorAll('form[data-confirm]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const message = this.dataset.confirm;
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });

    // Recherche avec debounce (300ms)
    const searchInputs = document.querySelectorAll('input[data-search]');
    let debounceTimer;
    
    searchInputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const form = this.closest('form');
                if (form) {
                    form.submit();
                }
            }, 300);
        });
    });

    // Tri des tableaux
    const sortableHeaders = document.querySelectorAll('th.sortable');
    sortableHeaders.forEach(th => {
        th.addEventListener('click', function() {
            const column = this.dataset.sort;
            const currentSort = new URLSearchParams(window.location.search).get('sort');
            const currentDir = new URLSearchParams(window.location.search).get('dir') || 'DESC';
            
            let newDir = 'ASC';
            if (currentSort === column && currentDir === 'ASC') {
                newDir = 'DESC';
            }
            
            const url = new URL(window.location);
            url.searchParams.set('sort', column);
            url.searchParams.set('dir', newDir);
            window.location = url.toString();
        });
    });

    // Calcul du total estimé pour les contrats (formulaire)
    const rentalForm = document.querySelector('form[data-rental-form]');
    if (rentalForm) {
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const vehicleCheckboxes = document.querySelectorAll('input[name="vehicle_ids[]"]');
        const totalDisplay = document.getElementById('estimated_total');
        
        function calculateTotal() {
            if (!startDateInput.value || !endDateInput.value || !totalDisplay) return;
            
            const start = new Date(startDateInput.value);
            const end = new Date(endDateInput.value);
            
            if (end < start) {
                totalDisplay.textContent = 'Dates invalides';
                return;
            }
            
            const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
            let total = 0;
            
            vehicleCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    const price = parseInt(checkbox.dataset.price) || 0;
                    total += price * days;
                }
            });
            
            totalDisplay.textContent = formatMoney(total);
        }
        
        if (startDateInput && endDateInput) {
            startDateInput.addEventListener('change', calculateTotal);
            endDateInput.addEventListener('change', calculateTotal);
        }
        
        vehicleCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', calculateTotal);
        });
    }

    // Formatage de l'argent (Ariary)
    function formatMoney(amount) {
        return new Intl.NumberFormat('fr-MG', {
            style: 'currency',
            currency: 'MGA',
            minimumFractionDigits: 0
        }).format(amount);
    }

    // Auto-hide flash messages après 5 secondes
    const flashMessages = document.querySelectorAll('.alert');
    flashMessages.forEach(msg => {
        setTimeout(() => {
            msg.remove();
        }, 5000);
    });

    // ============================================
    // Gestion de la perte de connexion
    // ============================================

    // Indicateur de connexion (hors ligne / en ligne)
    const onlineIndicator = document.createElement('div');
    onlineIndicator.id = 'online-indicator';
    onlineIndicator.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        padding: 12px 16px;
        background: #28a745;
        color: white;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        z-index: 9998;
        display: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    `;
    onlineIndicator.innerHTML = '✓ Connexion rétablie';
    document.body.appendChild(onlineIndicator);

    // Indicateur hors ligne
    const offlineIndicator = document.createElement('div');
    offlineIndicator.id = 'offline-indicator';
    offlineIndicator.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        padding: 12px 16px;
        background: #dc3545;
        color: white;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        z-index: 9998;
        display: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    `;
    offlineIndicator.innerHTML = '⚠ Hors ligne - Vérifiez votre connexion';
    document.body.appendChild(offlineIndicator);

    // Détection de l'état de connexion
    function updateOnlineStatus() {
        if (navigator.onLine) {
            offlineIndicator.style.display = 'none';
            onlineIndicator.style.display = 'block';
            setTimeout(() => {
                onlineIndicator.style.display = 'none';
            }, 3000);
        } else {
            onlineIndicator.style.display = 'none';
            offlineIndicator.style.display = 'block';
        }
    }

    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    updateOnlineStatus();

    // Conservation de la saisie du formulaire en localStorage
    const formInputs = document.querySelectorAll('form[data-save-form]');
    formInputs.forEach(form => {
        const formId = form.id || form.getAttribute('action') || 'form-' + Math.random().toString(36).substr(2, 9);
        form.dataset.formId = formId;

        // Restaurer les données sauvegardées
        const savedData = localStorage.getItem('form_' + formId);
        if (savedData) {
            try {
                const data = JSON.parse(savedData);
                Object.keys(data).forEach(name => {
                    const input = form.querySelector(`[name="${name}"]`);
                    if (input) {
                        input.value = data[name];
                    }
                });
            } catch (e) {
                console.error('Erreur lors de la restauration du formulaire:', e);
            }
        }

        // Sauvegarder automatiquement les saisies
        form.addEventListener('input', function() {
            const formData = {};
            form.querySelectorAll('input, select, textarea').forEach(input => {
                if (input.name && input.type !== 'password' && input.type !== 'hidden') {
                    formData[input.name] = input.value;
                }
            });
            localStorage.setItem('form_' + formId, JSON.stringify(formData));
        });

        // Nettoyer après soumission réussie
        form.addEventListener('submit', function() {
            setTimeout(() => {
                localStorage.removeItem('form_' + formId);
            }, 2000);
        });
    });

    // Interception des requêtes fetch pour détecter les erreurs réseau
    const originalFetch = window.fetch;
    window.fetch = function(...args) {
        return originalFetch.apply(this, args).catch(error => {
            if (!navigator.onLine || error.message.includes('NetworkError') || error.message.includes('Failed to fetch')) {
                showNetworkError();
            }
            throw error;
        });
    };

    // Afficher une alerte d'erreur réseau avec bouton réessayer
    function showNetworkError() {
        const existingAlert = document.getElementById('network-error-alert');
        if (existingAlert) {
            existingAlert.remove();
        }

        const alert = document.createElement('div');
        alert.id = 'network-error-alert';
        alert.className = 'alert alert-error';
        alert.style.cssText = `
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10000;
            max-width: 500px;
            width: 90%;
        `;
        alert.innerHTML = `
            <span class="alert-close">&times;</span>
            <strong>Erreur de connexion</strong><br>
            Une erreur réseau s'est produite. Vérifiez votre connexion internet et réessayez.
            <br><br>
            <button id="retry-btn" class="btn btn-primary" style="margin-top: 8px;">Réessayer</button>
        `;
        document.body.appendChild(alert);

        // Bouton fermer
        alert.querySelector('.alert-close').addEventListener('click', () => {
            alert.remove();
        });

        // Bouton réessayer
        alert.querySelector('#retry-btn').addEventListener('click', () => {
            alert.remove();
            window.location.reload();
        });

        // Auto-hide après 10 secondes
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 10000);
    }

    // Prévention des doublons : token unique par formulaire
    forms.forEach(form => {
        if (!form.querySelector('input[name="_form_token"]')) {
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_form_token';
            tokenInput.value = Math.random().toString(36).substr(2, 9) + Date.now().toString(36);
            form.appendChild(tokenInput);
        }
    });

    // Graphique de revenus mensuels (Chart.js)
    if (typeof revenueData !== 'undefined' && document.getElementById('revenueChart')) {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const months = revenueData.map(item => item.month);
        const revenues = revenueData.map(item => item.revenue);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Chiffre d\'affaires (Ar)',
                    data: revenues,
                    borderColor: '#55A9C0',
                    backgroundColor: 'rgba(85, 169, 192, 0.2)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#55A9C0',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            color: '#e5e5e5',
                            font: {
                                size: 14,
                                family: 'Poppins'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(2, 12, 16, 0.9)',
                        titleColor: '#55A9C0',
                        bodyColor: '#e5e5e5',
                        borderColor: '#55A9C0',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                const value = context.parsed.y;
                                return 'CA: ' + new Intl.NumberFormat('fr-MG').format(value) + ' Ar';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(85, 169, 192, 0.1)'
                        },
                        ticks: {
                            color: '#a3a3a3',
                            callback: function(value) {
                                return new Intl.NumberFormat('fr-MG', {
                                    notation: 'compact',
                                    compactDisplay: 'short'
                                }).format(value);
                            }
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(85, 169, 192, 0.1)'
                        },
                        ticks: {
                            color: '#a3a3a3'
                        }
                    }
                }
            }
        });
    }
});
