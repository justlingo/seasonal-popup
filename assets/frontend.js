(function() {
    'use strict';

    let popupShown = false;

    /**
     * Get or create visitor ID for tracking
     */
    function getVisitorId() {
        const storageKey = 'seasonal_popup_visitor_id';
        let visitorId = localStorage.getItem(storageKey);
        
        if (!visitorId) {
            // Generate a unique visitor ID
            visitorId = 'visitor_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            localStorage.setItem(storageKey, visitorId);
        }
        
        return visitorId;
    }

    /**
     * Check if visitor has exceeded max views
     * 
     * Uses the HIGHER of two tracking systems to determine view count:
     * 1. localStorage (client-side, tied to browser/device)
     * 2. Database via config.currentViews (server-side, tied to IP+UserAgent)
     * 
     * This ensures max views is enforced even if:
     * - User clears browser data (DB count still applies)
     * - User switches devices but same IP (DB count still applies)
     * - User uses VPN/new IP but same browser (localStorage still applies)
     * 
     * @since 1.0.1 Now uses Math.max of both tracking systems
     * @returns {boolean} True if visitor has reached or exceeded max views
     */
    function hasExceededMaxViews() {
        const config = window.seasonalPopupConfig;
        if (!config) return false;

        // Get localStorage view count (client-side tracking)
        const visitorId = getVisitorId();
        const viewCountKey = 'seasonal_popup_views_' + visitorId;
        const localStorageViews = parseInt(localStorage.getItem(viewCountKey) || '0', 10);
        
        // Get database view count passed from PHP (server-side tracking)
        // This is based on IP + User-Agent hash, set in class-frontend.php render_popup()
        const databaseViews = parseInt(config.currentViews, 10) || 0;
        
        // Use the HIGHER of the two counts to prevent bypass attempts
        const effectiveViews = Math.max(localStorageViews, databaseViews);
        
        const maxViews = parseInt(config.maxViews, 10) || 1;

        return effectiveViews >= maxViews;
    }

    /**
     * Record a view in localStorage
     */
    function recordView() {
        const config = window.seasonalPopupConfig;
        if (!config) return;

        const visitorId = getVisitorId();
        const viewCountKey = 'seasonal_popup_views_' + visitorId;
        const currentViews = parseInt(localStorage.getItem(viewCountKey) || '0', 10);
        
        localStorage.setItem(viewCountKey, (currentViews + 1).toString());
    }

    /**
     * Generate recurring falling icons across the full page
     */
    function generateFallingIcons(container, icon, count) {
        container.innerHTML = '';
        const vw = window.innerWidth;
        
        function spawnIcon() {
            const iconEl = document.createElement('div');
            iconEl.className = 'seasonal-popup-icon falling';
            iconEl.textContent = icon;
            
            const startX = Math.random() * 100;
            const duration = 5 + Math.random() * 4;
            const wobbleAmount = 40 + Math.random() * 50;
            const wobbleDirection = Math.random() > 0.5 ? 1 : -1;
            
            iconEl.style.left = startX + 'vw';
            iconEl.style.top = '-100px';
            iconEl.style.setProperty('--wobble', (wobbleAmount * wobbleDirection) + 'px');
            iconEl.style.animationDuration = duration + 's';
            
            container.appendChild(iconEl);
            
            setTimeout(() => {
                if (iconEl.parentNode) {
                    iconEl.remove();
                }
            }, duration * 1000);
        }
        
        for (let i = 0; i < count; i++) {
            setTimeout(() => spawnIcon(), i * (3000 / count));
        }
        
        const spawnInterval = setInterval(() => {
            if (!popupShown) {
                clearInterval(spawnInterval);
                return;
            }
            spawnIcon();
        }, 300);
    }

    /**
     * Generate recurring fade-in icons across the full page
     */
    function generateFadeInIcons(container, icon, count) {
        container.innerHTML = '';
        
        function spawnIcon() {
            const iconEl = document.createElement('div');
            iconEl.className = 'seasonal-popup-icon fade-in';
            iconEl.textContent = icon;
            
            const randomX = Math.random() * 90 + 5;
            const randomY = Math.random() * 80 + 10;
            
            iconEl.style.left = randomX + 'vw';
            iconEl.style.top = randomY + 'vh';
            
            container.appendChild(iconEl);
            
            setTimeout(() => {
                if (iconEl.parentNode) {
                    iconEl.remove();
                }
            }, 1200);
        }
        
        for (let i = 0; i < count; i++) {
            setTimeout(() => spawnIcon(), i * (1200 / count));
        }
        
        const spawnInterval = setInterval(() => {
            if (!popupShown) {
                clearInterval(spawnInterval);
                return;
            }
            spawnIcon();
        }, 1500 / count);
    }

    /**
     * Generate recurring slide-left icons across the full page
     */
    function generateSlideLeftIcons(container, icon, count) {
        container.innerHTML = '';
        
        function spawnIcon() {
            const iconEl = document.createElement('div');
            iconEl.className = 'seasonal-popup-icon slide-left';
            iconEl.textContent = icon;
            
            const randomY = Math.random() * 80 + 10;
            const duration = 0.7 + (Math.random() * 0.4);
            
            iconEl.style.top = randomY + 'vh';
            iconEl.style.right = '-100px';
            iconEl.style.animationDuration = duration + 's';
            
            container.appendChild(iconEl);
            
            setTimeout(() => {
                if (iconEl.parentNode) {
                    iconEl.remove();
                }
            }, duration * 1000);
        }
        
        for (let i = 0; i < count; i++) {
            setTimeout(() => spawnIcon(), i * (1200 / count));
        }
        
        const spawnInterval = setInterval(() => {
            if (!popupShown) {
                clearInterval(spawnInterval);
                return;
            }
            spawnIcon();
        }, 1200 / count);
    }

    /**
     * Generate recurring slide-right icons across the full page
     */
    function generateSlideRightIcons(container, icon, count) {
        container.innerHTML = '';
        
        function spawnIcon() {
            const iconEl = document.createElement('div');
            iconEl.className = 'seasonal-popup-icon slide-right';
            iconEl.textContent = icon;
            
            const randomY = Math.random() * 80 + 10;
            const duration = 0.7 + (Math.random() * 0.4);
            
            iconEl.style.top = randomY + 'vh';
            iconEl.style.left = '-100px';
            iconEl.style.animationDuration = duration + 's';
            
            container.appendChild(iconEl);
            
            setTimeout(() => {
                if (iconEl.parentNode) {
                    iconEl.remove();
                }
            }, duration * 1000);
        }
        
        for (let i = 0; i < count; i++) {
            setTimeout(() => spawnIcon(), i * (1200 / count));
        }
        
        const spawnInterval = setInterval(() => {
            if (!popupShown) {
                clearInterval(spawnInterval);
                return;
            }
            spawnIcon();
        }, 1200 / count);
    }

    /**
     * Generate recurring scale-up icons across the full page
     */
    function generateScaleUpIcons(container, icon, count) {
        container.innerHTML = '';
        
        function spawnIcon() {
            const iconEl = document.createElement('div');
            iconEl.className = 'seasonal-popup-icon scale-up';
            iconEl.textContent = icon;
            
            const randomX = Math.random() * 90 + 5;
            const randomY = Math.random() * 80 + 10;
            
            iconEl.style.left = randomX + 'vw';
            iconEl.style.top = randomY + 'vh';
            
            container.appendChild(iconEl);
            
            setTimeout(() => {
                if (iconEl.parentNode) {
                    iconEl.remove();
                }
            }, 1500);
        }
        
        for (let i = 0; i < count; i++) {
            setTimeout(() => spawnIcon(), i * (1500 / count));
        }
        
        const spawnInterval = setInterval(() => {
            if (!popupShown) {
                clearInterval(spawnInterval);
                return;
            }
            spawnIcon();
        }, 1500 / count);
    }

    /**
     * Initialize popup based on trigger type
     */
    function initializePopup() {
        const animationContainer = document.getElementById('seasonal-popup-full-animation');
        const overlay = document.getElementById('seasonal-popup-overlay');
        
        if (!animationContainer || !overlay) {
            return;
        }

        const config = window.seasonalPopupConfig;
        if (!config) {
            return;
        }

        // Check max views FIRST - if exceeded, don't do anything
        if (hasExceededMaxViews()) {
            return;
        }

        // Handle different trigger types
        switch (config.triggerType) {
            case 'page_load':
                showPopupImmediately();
                break;
            
            case 'after_delay':
                setTimeout(showPopupImmediately, config.delaySeconds * 1000);
                break;
            
            case 'exit_intent':
                document.addEventListener('mouseleave', handleExitIntent);
                break;
        }
    }

    /**
     * Start the animation
     */
    function startAnimation() {
        const container = document.getElementById('seasonal-popup-full-animation');
        if (!container) return;

        const config = window.seasonalPopupConfig;
        if (!config) return;

        const animation = config.animation;
        const icon = config.icon;
        const iconCount = config.iconCount || 15;

        switch (animation) {
            case 'falling':
                generateFallingIcons(container, icon, iconCount);
                break;
            case 'fade_in':
                generateFadeInIcons(container, icon, iconCount);
                break;
            case 'slide_left':
                generateSlideLeftIcons(container, icon, iconCount);
                break;
            case 'slide_right':
                generateSlideRightIcons(container, icon, iconCount);
                break;
            case 'scale_up':
                generateScaleUpIcons(container, icon, iconCount);
                break;
        }
    }

    /**
     * Show popup immediately
     */
    function showPopupImmediately() {
        if (popupShown) return;
        
        const overlay = document.getElementById('seasonal-popup-overlay');
        if (overlay) {
            startAnimation();
            overlay.style.display = 'flex';
            popupShown = true;
            
            // Record view immediately
            recordView();
            logViewToDatabase();
        }
    }

    /**
     * Handle exit intent
     */
    function handleExitIntent(e) {
        if (e.clientY <= 0 && !popupShown) {
            showPopupImmediately();
            document.removeEventListener('mouseleave', handleExitIntent);
        }
    }

    /**
     * Log view to database (for stats/analytics)
     */
    function logViewToDatabase() {
        const config = window.seasonalPopupConfig;
        if (!config) return;

        const formData = new FormData();
        formData.append('action', 'seasonal_popup_log_view');
        formData.append('nonce', config.nonce);

        fetch(config.ajaxUrl, {
            method: 'POST',
            body: formData
        });
    }

    // Global close function
    window.seasonalPopupClose = function() {
        popupShown = false;
        
        const overlay = document.getElementById('seasonal-popup-overlay');
        if (overlay) {
            overlay.style.display = 'none';
        }
        
        const animationContainer = document.getElementById('seasonal-popup-full-animation');
        if (animationContainer) {
            animationContainer.innerHTML = '';
        }
    };

    // Close on overlay click (outside the popup)
    document.addEventListener('click', function(e) {
        const overlay = document.getElementById('seasonal-popup-overlay');
        
        if (overlay && e.target === overlay) {
            window.seasonalPopupClose();
        }
    });

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializePopup);
    } else {
        initializePopup();
    }
})();
