// script.js

class CharlesCMS {
    constructor() {
        this.init();
    }

    init() {
        this.addFadeInAnimations();
        this.addSmoothScrolling();
        this.addLoadingStates();
        this.addInteractiveElements();
        this.addRealTimeUpdates();
    }

    // Add fade-in animations to elements
    addFadeInAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        });

        document.querySelectorAll('.card, .hero-content h1, .hero-content p').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    }

    // Smooth scrolling for anchor links
    addSmoothScrolling() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    // Add loading states to buttons and forms
    addLoadingStates() {
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', (e) => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<div class="spinner" style="width: 20px; height: 20px; margin: 0 auto;"></div>';
                    submitBtn.disabled = true;

                    // Revert after 3 seconds if still loading (fallback)
                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }, 3000);
                }
            });
        });
    }

    // Add interactive elements
    addInteractiveElements() {
        // Card hover effects
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-5px) scale(1.02)';
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Real-time character counter for forms
        document.querySelectorAll('textarea').forEach(textarea => {
            const counter = document.createElement('div');
            counter.className = 'text-muted small mt-1';
            counter.style.textAlign = 'right';
            textarea.parentNode.appendChild(counter);

            const updateCounter = () => {
                const count = textarea.value.length;
                counter.textContent = `${count} characters`;
                
                if (count > 1000) {
                    counter.style.color = '#ef4444';
                } else if (count > 500) {
                    counter.style.color = '#f59e0b';
                } else {
                    counter.style.color = '#64748b';
                }
            };

            textarea.addEventListener('input', updateCounter);
            updateCounter();
        });
    }

    // Simulate real-time updates
    addRealTimeUpdates() {
        // Update relative time
        this.updateRelativeTime();
        setInterval(() => this.updateRelativeTime(), 60000);

        // Add live visitor count (simulated)
        this.simulateLiveStats();
    }

    updateRelativeTime() {
        document.querySelectorAll('.relative-time').forEach(element => {
            const timestamp = element.getAttribute('data-timestamp');
            if (timestamp) {
                element.textContent = this.getRelativeTime(new Date(timestamp * 1000));
            }
        });
    }

    getRelativeTime(date) {
        const now = new Date();
        const diffInSeconds = Math.floor((now - date) / 1000);

        if (diffInSeconds < 60) return 'Just now';
        if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)}m ago`;
        if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)}h ago`;
        if (diffInSeconds < 2592000) return `${Math.floor(diffInSeconds / 86400)}d ago`;
        return date.toLocaleDateString();
    }

    simulateLiveStats() {
        const statsElement = document.getElementById('live-stats');
        if (statsElement) {
            let count = Math.floor(Math.random() * 50) + 10;
            setInterval(() => {
                count += Math.random() > 0.5 ? 1 : -1;
                count = Math.max(5, count);
                statsElement.textContent = `${count} active users`;
            }, 5000);
        }
    }

    // Utility function to show notifications
    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: var(--shadow-lg);
        `;
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 5000);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.charlesCMS = new CharlesCMS();
});

// Utility functions for AJAX
const CMSUtils = {
    async fetchData(url, options = {}) {
        try {
            const response = await fetch(url, {
                headers: {
                    'Content-Type': 'application/json',
                    ...options.headers
                },
                ...options
            });
            return await response.json();
        } catch (error) {
            console.error('Fetch error:', error);
            throw error;
        }
    },

    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
};