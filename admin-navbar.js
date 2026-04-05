document.addEventListener('DOMContentLoaded', function() {
    // Toggle du menu mobile (si nécessaire)
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            // Ajouter ici la logique pour un menu mobile si nécessaire
            console.log('Menu toggle clicked');
        });
    }
    
    // Gestion du dropdown utilisateur
    const userDropdown = document.querySelector('.user-dropdown');
    if (userDropdown) {
        userDropdown.addEventListener('click', function() {
            // Implémenter la logique du dropdown ici
            console.log('User dropdown clicked');
        });
    }
    
    // Highlight des liens actifs
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            navLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Gestion de la recherche
    const searchInput = document.querySelector('.search-bar input');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                console.log('Recherche:', this.value);
                // Implémenter la logique de recherche ici
            }
        });
    }
    
    // Notifications
    const notificationIcon = document.querySelector('.header-icon .fa-bell');
    if (notificationIcon) {
        notificationIcon.addEventListener('click', function() {
            console.log('Notifications clicked');
            // Implémenter la logique des notifications ici
        });
    }
});