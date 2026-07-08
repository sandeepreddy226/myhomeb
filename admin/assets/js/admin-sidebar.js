// Admin Sidebar JavaScript
class AdminSidebar {
    constructor() {
        this.sidebar = document.getElementById('adminSidebar');
        this.toggleBtn = document.getElementById('sidebarToggle');
        this.chevronLeft = this.toggleBtn?.querySelector('.fa-chevron-left');
        this.chevronRight = this.toggleBtn?.querySelector('.fa-chevron-right');
        this.isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        this.isMobile = window.innerWidth <= 991;
        this.init();
    }

    init() {
        this.setupInitialState();
        this.setupEventListeners();
        this.setupResponsive();
    }

    setupInitialState() {
        if (this.isCollapsed && !this.isMobile) {
            this.sidebar.classList.add('collapsed');
            document.body.classList.add('admin-sidebar-collapsed');
            this.updateToggleIcon();
        }
    }

    setupEventListeners() {
        // Toggle button inside sidebar
        if (this.toggleBtn) {
            this.toggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.toggleSidebar();
            });
        }

        // Listen for toggle event from navbar
        document.addEventListener('toggleSidebar', () => {
            this.toggleSidebar();
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (this.isMobile && this.sidebar.classList.contains('mobile-open')) {
                if (!this.sidebar.contains(e.target) && 
                    !e.target.closest('.admin-navbar-toggle')) {
                    this.closeMobileSidebar();
                }
            }
        });
    }

    setupResponsive() {
        window.addEventListener('resize', () => {
            const wasMobile = this.isMobile;
            this.isMobile = window.innerWidth <= 991;
            
            if (wasMobile !== this.isMobile) {
                this.handleResponsiveChange();
            }
        });
    }

    handleResponsiveChange() {
        if (this.isMobile) {
            // On mobile, ensure sidebar is hidden
            this.sidebar.classList.remove('collapsed', 'mobile-open');
            document.body.classList.remove('admin-sidebar-collapsed');
            
            // Remove overlay if exists
            const overlay = document.querySelector('.admin-sidebar-overlay');
            if (overlay) overlay.remove();
            document.body.style.overflow = '';
            
            // Reset toggle icon
            this.updateToggleIcon();
        } else {
            // On desktop, restore collapsed state
            this.sidebar.classList.remove('mobile-open');
            if (this.isCollapsed) {
                this.sidebar.classList.add('collapsed');
                document.body.classList.add('admin-sidebar-collapsed');
            } else {
                this.sidebar.classList.remove('collapsed');
                document.body.classList.remove('admin-sidebar-collapsed');
            }
            this.updateToggleIcon();
        }
    }

    toggleSidebar() {
        if (this.isMobile) {
            this.toggleMobileSidebar();
        } else {
            this.toggleDesktopSidebar();
        }
    }

    toggleDesktopSidebar() {
        this.isCollapsed = !this.isCollapsed;
        localStorage.setItem('sidebarCollapsed', this.isCollapsed);
        
        if (this.isCollapsed) {
            this.sidebar.classList.add('collapsed');
            document.body.classList.add('admin-sidebar-collapsed');
        } else {
            this.sidebar.classList.remove('collapsed');
            document.body.classList.remove('admin-sidebar-collapsed');
        }
        
        this.updateToggleIcon();
    }

    toggleMobileSidebar() {
        this.sidebar.classList.toggle('mobile-open');
        
        // Create or toggle overlay
        let overlay = document.querySelector('.admin-sidebar-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'admin-sidebar-overlay';
            document.body.appendChild(overlay);
            
            overlay.addEventListener('click', () => {
                this.closeMobileSidebar();
            });
        }
        
        overlay.classList.toggle('active');
        document.body.style.overflow = this.sidebar.classList.contains('mobile-open') ? 'hidden' : '';
    }

    closeMobileSidebar() {
        this.sidebar.classList.remove('mobile-open');
        
        const overlay = document.querySelector('.admin-sidebar-overlay');
        if (overlay) {
            overlay.classList.remove('active');
        }
        
        document.body.style.overflow = '';
    }

    updateToggleIcon() {
        if (!this.chevronLeft || !this.chevronRight) return;
        
        if (this.sidebar.classList.contains('collapsed')) {
            this.chevronLeft.style.display = 'none';
            this.chevronRight.style.display = 'block';
        } else {
            this.chevronLeft.style.display = 'block';
            this.chevronRight.style.display = 'none';
        }
    }
}

// Initialize sidebar
document.addEventListener('DOMContentLoaded', () => {
    new AdminSidebar();
});