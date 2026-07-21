<style>
/* ===== TOAST ===== */
.toast-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #1A2980;
    color: #fff;
    padding: 14px 22px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    box-shadow: 0 6px 24px rgba(0,0,0,0.2);
    z-index: 9999;
    display: none;
    animation: toastIn 0.3s ease;
}

@keyframes toastIn {
    from { transform: translateY(-16px); opacity: 0; }
    to   { transform: translateY(0); opacity: 1; }
}

.toast-container-custom {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.toast-item {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 300px;
    max-width: 400px;
    transform: translateX(120%);
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s;
}

@media (max-width: 480px) {
    .toast-container-custom {
        bottom: 16px;
        right: 16px;
        left: 16px;
        align-items: center;
    }
    .toast-item {
        min-width: 0;
        width: 100%;
        max-width: 100%;
    }
}
.toast-item.show {
    transform: translateX(0);
}
.toast-item.hiding {
    transform: translateX(120%);
    opacity: 0;
}
.toast-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    color: #fff;
    flex-shrink: 0;
}
.toast-item.success .toast-icon { background: #3CE683; }
.toast-item.error .toast-icon { background: #E43134; }
.toast-msg {
    flex: 1;
    font-size: 14px;
    color: #333;
    font-weight: 600;
    line-height: 1.4;
}
.toast-close {
    background: none;
    border: none;
    font-size: 20px;
    color: #999;
    cursor: pointer;
    padding: 4px;
    transition: color 0.15s;
}
.toast-close:hover { color: #333; }
</style>

<div class="toast-container-custom" id="toastContainer"></div>

<script>
function showToast(type, message) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    
    const toast = document.createElement('div');
    toast.className = `toast-item ${type}`;
    
    const iconClass = type === 'success' ? 'bi-check-lg' : 'bi-exclamation-lg';
    
    toast.innerHTML = `
        <div class="toast-icon"><i class="bi ${iconClass}"></i></div>
        <div class="toast-msg">${message}</div>
        <button class="toast-close" onclick="this.parentElement.classList.add('hiding'); setTimeout(() => this.parentElement.remove(), 300);"><i class="bi bi-x"></i></button>
    `;
    
    container.appendChild(toast);
    
    // Animate in
    requestAnimationFrame(() => {
        toast.classList.add('show');
    });
    
    // Auto remove
    setTimeout(() => {
        if (toast.parentElement) {
            toast.classList.add('hiding');
            setTimeout(() => {
                if (toast.parentElement) toast.remove();
            }, 300);
        }
    }, 4000);
}

document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
        showToast('success', "{{ session('success') }}");
    @endif
    @if(session('error'))
        showToast('error', "{{ session('error') }}");
    @endif
});
</script>
