/**
 * JavaScript principal del sitio
 * PremiumNews - Sistema de noticias con suscripciones
 */

(function() {
    'use strict';

    // ============================================
    // VARIABLES GLOBALES
    // ============================================
    
    const CULQI_PUBLIC_KEY = 'pk_test_c1e707b794e10f78'; // Reemplazar con tu clave real

    // ============================================
    // INICIALIZACIÓN
    // ============================================
    
    document.addEventListener('DOMContentLoaded', function() {
        initNavbar();
        initAlerts();
        initTooltips();
        initSearchBar();
        initLazyLoading();
        initReadingTime();
        initShareButtons();
    });

    // ============================================
    // NAVBAR
    // ============================================
    
    function initNavbar() {
        const navbar = document.querySelector('.navbar');
        if (!navbar) return;

        // Cambiar estilo al hacer scroll
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Cerrar menú móvil al hacer clic en un enlace
        const navLinks = document.querySelectorAll('.nav-link');
        const navbarToggler = document.querySelector('.navbar-toggler');
        const navbarCollapse = document.querySelector('.navbar-collapse');

        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992 && navbarCollapse.classList.contains('show')) {
                    navbarToggler.click();
                }
            });
        });
    }

    // ============================================
    // ALERTAS
    // ============================================
    
    function initAlerts() {
        // Auto-cerrar alertas después de 5 segundos
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    }

    // ============================================
    // TOOLTIPS
    // ============================================
    
    function initTooltips() {
        const tooltipTriggerList = [].slice.call(
            document.querySelectorAll('[data-bs-toggle="tooltip"]')
        );
        
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // ============================================
    // BARRA DE BÚSQUEDA
    // ============================================
    
    function initSearchBar() {
        const searchForm = document.querySelector('#searchForm');
        if (!searchForm) return;

        searchForm.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="q"]');
            
            if (!searchInput.value.trim()) {
                e.preventDefault();
                searchInput.classList.add('is-invalid');
                
                setTimeout(() => {
                    searchInput.classList.remove('is-invalid');
                }, 2000);
            }
        });
    }

    // ============================================
    // LAZY LOADING DE IMÁGENES
    // ============================================
    
    function initLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    }

    // ============================================
    // TIEMPO DE LECTURA
    // ============================================
    
    function initReadingTime() {
        const articles = document.querySelectorAll('.article-content');
        
        articles.forEach(article => {
            const text = article.textContent;
            const wordsPerMinute = 200;
            const wordCount = text.trim().split(/\s+/).length;
            const readingTime = Math.ceil(wordCount / wordsPerMinute);
            
            // Crear elemento de tiempo de lectura
            const timeElement = document.createElement('div');
            timeElement.className = 'reading-time text-muted small mb-3';
            timeElement.innerHTML = `<i class="fas fa-clock"></i> ${readingTime} min de lectura`;
            
            // Insertar antes del contenido
            article.parentNode.insertBefore(timeElement, article);
        });
    }

    // ============================================
    // BOTONES DE COMPARTIR
    // ============================================
    
    function initShareButtons() {
        const shareButtons = document.querySelectorAll('.share-btn');
        
        shareButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const url = this.href;
                const width = 600;
                const height = 400;
                const left = (screen.width - width) / 2;
                const top = (screen.height - height) / 2;
                
                window.open(
                    url,
                    'share',
                    `width=${width},height=${height},left=${left},top=${top}`
                );
            });
        });
    }

    // ============================================
    // FORMATO DE NÚMEROS DE TARJETA
    // ============================================
    
    window.formatCardNumber = function(input) {
        let value = input.value.replace(/\s/g, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        input.value = formattedValue;
    };

    // ============================================
    // VALIDACIÓN DE FORMULARIOS
    // ============================================
    
    window.validateForm = function(form) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
            }
        });

        return isValid;
    };

    // ============================================
    // CONFIRMAR ELIMINACIÓN
    // ============================================
    
    window.confirmDelete = function(message) {
        return confirm(message || '¿Estás seguro de eliminar este elemento?');
    };

    // ============================================
    // COPIAR AL PORTAPAPELES
    // ============================================
    
    window.copyToClipboard = function(text) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Copiado al portapapeles', 'success');
        }).catch(err => {
            console.error('Error al copiar:', err);
            showToast('Error al copiar', 'error');
        });
    };

    // ============================================
    // TOAST NOTIFICATIONS
    // ============================================
    
    window.showToast = function(message, type = 'info') {
        const toastContainer = document.querySelector('.toast-container') || createToastContainer();
        
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    };

    function createToastContainer() {
        const container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(container);
        return container;
    }

    // ============================================
    // CONTADOR DE CARACTERES
    // ============================================
    
    window.initCharacterCounter = function(textareaId, counterId, maxLength) {
        const textarea = document.getElementById(textareaId);
        const counter = document.getElementById(counterId);
        
        if (!textarea || !counter) return;

        textarea.addEventListener('input', function() {
            const remaining = maxLength - this.value.length;
            counter.textContent = remaining;
            
            if (remaining < 0) {
                counter.classList.add('text-danger');
            } else if (remaining < 50) {
                counter.classList.add('text-warning');
                counter.classList.remove('text-danger');
            } else {
                counter.classList.remove('text-warning', 'text-danger');
            }
        });
    };

    // ============================================
    // SMOOTH SCROLL
    // ============================================
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // ============================================
    // DETECTAR MODO OSCURO DEL SISTEMA
    // ============================================
    
    function detectDarkMode() {
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.body.classList.add('dark-mode');
        }
    }

    // ============================================
    // PRELOAD DE IMÁGENES
    // ============================================
    
    window.preloadImage = function(url) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = url;
        });
    };

    // ============================================
    // EXPORTAR FUNCIONES GLOBALES
    // ============================================
    
    window.PremiumNews = {
        showToast,
        copyToClipboard,
        confirmDelete,
        validateForm,
        formatCardNumber,
        initCharacterCounter,
        preloadImage
    };

})();
