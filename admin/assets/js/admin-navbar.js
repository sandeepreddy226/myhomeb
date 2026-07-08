// Admin Navbar JavaScript
class AdminNavbar {
    constructor() {
        this.sidebarToggle = document.getElementById('sidebarToggleBtn');
        this.searchInput = document.getElementById('adminGlobalSearch');
        this.searchClear = document.getElementById('adminGlobalSearchClear');
        this.searchTargets = [];
        this.init();
    }

    init() {
        this.initSidebarToggle();
        this.initGlobalSearch();
    }

    initSidebarToggle() {
        if (!this.sidebarToggle) {
            return;
        }

        this.sidebarToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            document.dispatchEvent(new CustomEvent('toggleSidebar'));
        });
    }

    initGlobalSearch() {
        if (!this.searchInput) {
            return;
        }

        this.searchTargets = this.getSearchTargets();

        if (!this.searchTargets.length) {
            this.searchInput.disabled = true;
            this.searchInput.placeholder = 'Nothing to search on this screen';
            return;
        }

        const applySearch = () => {
            const searchTerm = this.searchInput.value.trim().toLowerCase();

            this.searchTargets.forEach((target) => {
                const matches = !searchTerm || target.text.includes(searchTerm);
                target.element.classList.toggle('admin-search-hidden', !matches);
            });

            if (this.searchClear) {
                this.searchClear.classList.toggle('visible', searchTerm.length > 0);
            }
        };

        this.searchInput.addEventListener('input', applySearch);
        this.searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.searchInput.value = '';
                applySearch();
                this.searchInput.blur();
            }
        });

        this.searchClear?.addEventListener('click', () => {
            this.searchInput.value = '';
            applySearch();
            this.searchInput.focus();
        });
    }

    getSearchTargets() {
        const selectors = [
            '.admin-module-table tbody tr',
            '.admin-table tbody tr',
            '.admin-dashboard .admin-stat-card',
            '.admin-dashboard .admin-table-card',
            '.admin-module-form .card'
        ];

        return Array.from(document.querySelectorAll(selectors.join(',')))
            .filter((element) => !this.isSearchPlaceholder(element))
            .map((element) => ({
                element,
                text: element.textContent.toLowerCase().replace(/\s+/g, ' ').trim()
            }));
    }

    isSearchPlaceholder(element) {
        return Boolean(
            element.querySelector('.module-empty-state') ||
            element.classList.contains('module-empty-state') ||
            element.querySelector('.admin-table-empty') ||
            element.classList.contains('admin-table-empty')
        );
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new AdminNavbar();
});
