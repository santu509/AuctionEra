document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('adminSidebar');
    const closeBtn = document.getElementById('closeSidebarBtn');
    const backdrop = document.getElementById('sidebarBackdrop');

    // ==========================================
    // 1. Sidebar Toggle Logic (Mobile View)
    // ==========================================
    
    // Function to toggle sidebar state
    function toggleSidebarState() {
        if(sidebar) {
            sidebar.classList.toggle('show');
            if(backdrop) {
                backdrop.classList.toggle('show');
            }
        }
    }

    // Function to close sidebar state
    function closeSidebar() {
        if(sidebar) {
            sidebar.classList.remove('show');
            if(backdrop) {
                backdrop.classList.remove('show');
            }
        }
    }

    // Listen for the custom event emitted by the navbar (hamburger button)
    document.addEventListener('toggleSidebar', toggleSidebarState);

    // Close button functionality for mobile
    if(closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }

    // Close when clicking the dark backdrop overlay on mobile
    if(backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    // ==========================================
    // 2. Active Menu Highlight Logic
    // ==========================================
    
    const currentUrl = window.location.href; 
    const navLinks = document.querySelectorAll('.sidebar-menu .nav-link');

    navLinks.forEach(link => {
       
        link.classList.remove('active');

      
        if (link.href === currentUrl) {
            link.classList.add('active');
        }
    });
});