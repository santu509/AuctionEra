document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('mobileSidebarToggle');
    
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            // Dispatches a custom event so the sidebar component can listen for it
            // This keeps the navbar and sidebar completely independent!
            document.dispatchEvent(new CustomEvent('toggleSidebar'));
        });
    }
});