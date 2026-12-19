// Reload the ticket list every few seconds so worker and scheduler progress shows up.
if (document.querySelector('[data-auto-refresh]')) {
    setTimeout(() => window.location.reload(), 5000);
}
