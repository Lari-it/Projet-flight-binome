/**
 * Car Rental - Main JavaScript
 * Tour 5 - Design System
 */

document.addEventListener('DOMContentLoaded', function() {
    // Anti double envoi sur les formulaires
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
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
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        });
    });

    // Menu mobile toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('nav');
    
    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function() {
            nav.classList.toggle('mobile-open');
        });
    }

    // Fermer le menu mobile lors d'un clic sur un lien
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 768) {
                nav.classList.remove('mobile-open');
            }
        });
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
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 300);
        }, 5000);
    });
});
