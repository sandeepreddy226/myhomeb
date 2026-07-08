// Admin Modules JavaScript
class AdminModules {
    constructor() {
        this.init();
    }

    init() {
        this.initDataTable();
        this.initImagePreview();
        this.initDeleteConfirmation();
        this.initFormValidation();
        this.initStatusToggle();
    }

    initDataTable() {
        // Initialize table sorting and filtering
        const tables = document.querySelectorAll('.admin-module-table');
        
        tables.forEach(table => {
            const headers = table.querySelectorAll('th[data-sort]');
            
            headers.forEach(header => {
                header.style.cursor = 'pointer';
                header.addEventListener('click', () => {
                    this.sortTable(table, header);
                });
            });
        });
    }

    sortTable(table, header) {
        const columnIndex = Array.from(header.parentNode.children).indexOf(header);
        const rows = Array.from(table.querySelectorAll('tbody tr'));
        const isAscending = header.getAttribute('data-sort') === 'asc';
        
        rows.sort((a, b) => {
            const aValue = a.children[columnIndex].textContent.trim();
            const bValue = b.children[columnIndex].textContent.trim();
            
            if (isNaN(aValue) || isNaN(bValue)) {
                return isAscending ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
            } else {
                return isAscending ? aValue - bValue : bValue - aValue;
            }
        });
        
        // Update table rows
        const tbody = table.querySelector('tbody');
        rows.forEach(row => tbody.appendChild(row));
        
        // Update sort direction
        header.setAttribute('data-sort', isAscending ? 'desc' : 'asc');
        
        // Update sort indicators
        const headers = table.querySelectorAll('th[data-sort]');
        headers.forEach(h => h.classList.remove('sorted'));
        header.classList.add('sorted');
    }

    initImagePreview() {
        // Image preview for file inputs
        const imageInputs = document.querySelectorAll('input[type="file"][data-preview]');
        
        imageInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                const file = e.target.files[0];
                const previewId = input.getAttribute('data-preview');
                const preview = document.getElementById(previewId);
                
                if (file && preview) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    }

    initDeleteConfirmation() {
        // Confirmation for delete actions
        const deleteButtons = document.querySelectorAll('.btn-action-delete, [data-confirm="delete"]');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            });
        });
    }

    initFormValidation() {
        // Basic form validation
        const forms = document.querySelectorAll('.admin-module-form');
        
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('error');
                        
                        // Add error message
                        if (!field.nextElementSibling?.classList.contains('error-message')) {
                            const errorMsg = document.createElement('div');
                            errorMsg.className = 'error-message';
                            errorMsg.textContent = 'This field is required';
                            errorMsg.style.color = '#ef4444';
                            errorMsg.style.fontSize = '0.75rem';
                            errorMsg.style.marginTop = '0.25rem';
                            field.parentNode.appendChild(errorMsg);
                        }
                    } else {
                        field.classList.remove('error');
                        const errorMsg = field.parentNode.querySelector('.error-message');
                        if (errorMsg) errorMsg.remove();
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    
                    // Show alert
                    this.showAlert('Please fill in all required fields.', 'error');
                }
            });
        });
    }

    initStatusToggle() {
        // Status toggle buttons
        const statusToggles = document.querySelectorAll('[data-status-toggle]');
        
        statusToggles.forEach(toggle => {
            toggle.addEventListener('click', async (e) => {
                e.preventDefault();
                
                const itemId = toggle.getAttribute('data-id');
                const currentStatus = toggle.getAttribute('data-status');
                const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
                const endpoint = toggle.getAttribute('data-endpoint');
                
                try {
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: itemId,
                            status: newStatus
                        })
                    });
                    
                    if (response.ok) {
                        // Update toggle
                        toggle.setAttribute('data-status', newStatus);
                        toggle.classList.remove(`module-status-${currentStatus}`);
                        toggle.classList.add(`module-status-${newStatus}`);
                        toggle.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                        
                        this.showAlert(`Status updated to ${newStatus}`, 'success');
                    }
                } catch (error) {
                    this.showAlert('Failed to update status', 'error');
                }
            });
        });
    }

    showAlert(message, type = 'info') {
        // Create alert element
        const alert = document.createElement('div');
        alert.className = `module-alert module-alert-${type}`;
        alert.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span>${message}</span>
                <button class="close-alert" style="background: none; border: none; color: inherit; cursor: pointer;">&times;</button>
            </div>
        `;
        
        // Add to page
        const container = document.querySelector('.admin-module-container') || document.querySelector('.admin-module-form');
        container?.prepend(alert);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            alert.remove();
        }, 5000);
        
        // Close button
        const closeBtn = alert.querySelector('.close-alert');
        closeBtn?.addEventListener('click', () => alert.remove());
    }

    // Utility function to format date
    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    // Utility function to truncate text
    truncateText(text, maxLength = 100) {
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength) + '...';
    }
}

// Initialize modules
document.addEventListener('DOMContentLoaded', () => {
    window.adminModules = new AdminModules();
});
