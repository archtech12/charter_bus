// Main Javascript for Charter Bus Booking System

document.addEventListener('DOMContentLoaded', function() {
    // Enable Bootstrap tooltips if any
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Auto-hide alerts after 5 seconds
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            var bsAlert = new bootstrap.Alert(alert);
            // check if alert is still there before closing
            if (alert.parentNode) {
               // bootstrap alert close doesn't always work with refresh so we animate
               alert.style.opacity = '0';
               alert.style.transition = 'opacity 0.5s ease-out';
               setTimeout(() => alert.remove(), 500);
            }
        }, 5000);
    });
});
