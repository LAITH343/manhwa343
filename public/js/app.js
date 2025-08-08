let toastCounter = 0;

function showMessage(type, message, title = null, duration = 5000) {
    const container = document.getElementById('messageContainer');
    const toastId = `toast-${++toastCounter}`;
    
    const typeMap = {
        'success': { 
            class: 'toast-success', 
            icon: '✅', 
            title: title || 'Success',
            iconClass: 'text-success'
        },
        'error': { 
            class: 'toast-error', 
            icon: '❌', 
            title: title || 'Error',
            iconClass: 'text-danger'
        },
        'fail': { 
            class: 'toast-warning', 
            icon: '⚠️', 
            title: title || 'Failed',
            iconClass: 'text-warning'
        },
        'warning': { 
            class: 'toast-warning', 
            icon: '⚠️', 
            title: title || 'Warning',
            iconClass: 'text-warning'
        },
        'info': { 
            class: 'toast-info', 
            icon: 'ℹ️', 
            title: title || 'Information',
            iconClass: 'text-info'
        },
        'loading': { 
            class: 'toast-info', 
            icon: '🔄', 
            title: title || 'Loading',
            iconClass: 'text-primary loading'
        },
        'notification': { 
            class: 'toast-notification', 
            icon: '🔔', 
            title: title || 'Notification',
            iconClass: 'text-secondary'
        }
    };
    
    const config = typeMap[type] || typeMap['info'];
    
    const toastDiv = document.createElement('div');
    toastDiv.id = toastId;
    toastDiv.className = `toast ${config.class}`;
    toastDiv.setAttribute('role', 'alert');
    toastDiv.setAttribute('aria-live', 'assertive');
    toastDiv.setAttribute('aria-atomic', 'true');
    
    toastDiv.innerHTML = `
        <div class="toast-header">
            <span class="toast-icon ${config.iconClass}">${config.icon}</span>
            <strong class="toast-title me-auto">${config.title}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            ${message}
        </div>
    `;
    
    container.appendChild(toastDiv);
    
    const toast = new bootstrap.Toast(toastDiv, {
        autohide: duration > 0,
        delay: duration
    });
    
    toast.show();
    
    toastDiv.addEventListener('hidden.bs.toast', () => {
        if (toastDiv.parentNode) {
            toastDiv.parentNode.removeChild(toastDiv);
        }
    });
    
    return toast;
}

function showLoading(message, loadingId = null) {
    const id = loadingId || `loading-${Date.now()}`;
    showMessage('loading', message, 'Processing...', 0);
    return id;
}

function updateLoadingToSuccess(message, title = 'Complete') {
    showMessage('success', message, title);
}

function updateLoadingToError(message, title = 'Error') {
    showMessage('error', message, title);
}

export { showMessage, showLoading, updateLoadingToSuccess, updateLoadingToError }