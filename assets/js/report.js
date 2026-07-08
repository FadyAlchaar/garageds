// ============================================================
// GARAGE INSPECTION SYSTEM - SHARED JS
// ============================================================

// Auto-set nav active link
document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('.navbar-menu a');
    links.forEach(link => {
        if (window.location.href.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(#report-alert)');
    alerts.forEach(a => {
        setTimeout(() => {
            a.style.transition = 'opacity 0.5s';
            a.style.opacity = '0';
            setTimeout(() => a.remove(), 500);
        }, 5000);
    });
});
