// Admin Dashboard JavaScript
class AdminDashboard {
    constructor() {
        this.init();
    }

    init() {
        this.initCountAnimation();
        this.initTableInteractions();
        this.initResponsive();
        this.initHoverEffects();
    }

    initCountAnimation() {
        // Animate stat numbers
        const statValues = document.querySelectorAll('.admin-stat-value');
        
        statValues.forEach(stat => {
            const target = parseInt(stat.textContent);
            if (isNaN(target)) return;
            
            const duration = 1500;
            const startTime = Date.now();
            
            const animate = () => {
                const currentTime = Date.now();
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                // Easing function
                const easeOutQuad = (t) => t * (2 - t);
                const easedProgress = easeOutQuad(progress);
                
                const currentValue = Math.floor(target * easedProgress);
                stat.textContent = currentValue;
                
                if (progress < 1) {
                    requestAnimationFrame(animate);
                }
            };
            
            requestAnimationFrame(animate);
        });
    }

    initTableInteractions() {
        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('.admin-table tbody tr');
        
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', () => {
                row.style.transform = 'translateX(4px)';
            });
            
            row.addEventListener('mouseleave', () => {
                row.style.transform = 'translateX(0)';
            });
        });
        
        // Make entire table row clickable for the main action
        tableRows.forEach(row => {
            const viewLink = row.querySelector('.admin-table-action[title*="View"]');
            if (viewLink) {
                row.style.cursor = 'pointer';
                row.addEventListener('click', (e) => {
                    // Don't trigger if clicking on action buttons
                    if (!e.target.closest('.admin-table-action') && 
                        !e.target.closest('.admin-table-actions')) {
                        viewLink.click();
                    }
                });
            }
        });
    }

    initResponsive() {
        // Handle responsive layout changes
        const handleResize = () => {
            const statsGrid = document.querySelector('.admin-dashboard-stats');
            
            if (window.innerWidth <= 768) {
                statsGrid?.classList.add('mobile-view');
            } else {
                statsGrid?.classList.remove('mobile-view');
            }
        };
        
        // Initial check
        handleResize();
        
        // Listen for resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(handleResize, 250);
        });
    }

    initHoverEffects() {
        // Add animation delay to stat cards for staggered animation
        const statCards = document.querySelectorAll('.admin-stat-card');
        
        statCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            
            // Add click effect
            card.addEventListener('click', () => {
                const link = card.querySelector('.admin-stat-link');
                if (link) {
                    link.style.color = '#3730a3';
                    setTimeout(() => {
                        link.style.color = '';
                    }, 300);
                }
            });
        });
        
    }
}

// Initialize dashboard
document.addEventListener('DOMContentLoaded', () => {
    new AdminDashboard();
    
    // Add CSS animation
    const style = document.createElement('style');
    style.textContent = `
        .admin-stat-card {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .admin-table tbody tr {
            transition: all 0.3s ease;
        }
    `;
    document.head.appendChild(style);
});
