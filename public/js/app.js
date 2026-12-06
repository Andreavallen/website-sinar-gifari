// Fallback JavaScript for Development
console.log('App.js loaded');

// Basic utility functions
window.showMessage = function(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    document.body.insertBefore(alertDiv, document.body.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
};

// Confirm delete action
window.confirmDelete = function(message = 'Apakah Anda yakin?') {
    return confirm(message);
};

// Format currency
window.formatCurrency = function(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};
