// Admin Notifications System
class AdminNotifications {
    constructor() {
        this.init();
    }

    init() {
        // Show success notification after page creation
        this.showPageCreatedNotification();
        
        // Auto-refresh navigation preview
        this.refreshNavigationPreview();
    }

    showPageCreatedNotification() {
        // Check if there's a success message
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            // Add animation
            successAlert.style.animation = 'slideInRight 0.5s ease-out';
            
            // Auto scroll to notification
            successAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Highlight new page in table
            const newPageRow = document.querySelector('.table-success');
            if (newPageRow) {
                newPageRow.style.animation = 'pulse 2s infinite';
                
                // Stop animation after 10 seconds
                setTimeout(() => {
                    newPageRow.style.animation = 'none';
                }, 10000);
            }
        }
    }

    refreshNavigationPreview() {
        // Update navigation menu preview in dashboard
        const navPreview = document.querySelector('.nav-preview');
        if (navPreview) {
            // Add visual indicator for new items
            const newItems = navPreview.querySelectorAll('.nav-item-new');
            newItems.forEach(item => {
                item.style.background = '#d4edda';
                item.style.border = '2px solid #28a745';
                item.style.borderRadius = '5px';
                item.style.padding = '5px';
                item.style.animation = 'fadeIn 1s ease-in';
            });
        }
    }

    // Show toast notification
    static showToast(title, message, type = 'success') {
        const toastContainer = document.getElementById('toast-container') || this.createToastContainer();
        
        const toastId = 'toast-' + Date.now();
        const iconClass = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        const bgClass = type === 'success' ? 'bg-success' : 'bg-warning';
        
        const toastHTML = `
            <div class="toast" id="${toastId}" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header ${bgClass} text-white">
                    <i class="${iconClass} me-2"></i>
                    <strong class="me-auto">${title}</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;
        
        toastContainer.insertAdjacentHTML('beforeend', toastHTML);
        
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
        
        // Remove toast element after it's hidden
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    static createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'position-fixed top-0 end-0 p-3';
        container.style.zIndex = '1050';
        document.body.appendChild(container);
        return container;
    }
}

// Initialize notifications when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    new AdminNotifications();
});

// CSS Animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes pulse {
        0% { background-color: #d4edda; }
        50% { background-color: #c3e6cb; }
        100% { background-color: #d4edda; }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .table-success {
        background-color: #d4edda !important;
        border: 2px solid #28a745;
    }
`;
document.head.appendChild(style);