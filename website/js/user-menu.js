// js/user-menu.js
// Script pour gérer le menu déroulant utilisateur

document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('userMenuToggle');
    const dropdown = document.getElementById('userDropdown');
    
    if (!menuToggle || !dropdown) {
        return; // Pas de menu utilisateur sur cette page
    }
    
    // Toggle du menu au clic
    menuToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const isOpen = dropdown.classList.contains('show');
        
        if (isOpen) {
            closeDropdown();
        } else {
            openDropdown();
        }
    });
    
    // Fermer le menu si on clique ailleurs
    document.addEventListener('click', function(e) {
        if (!menuToggle.contains(e.target) && !dropdown.contains(e.target)) {
            closeDropdown();
        }
    });
    
    // Fermer le menu avec Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDropdown();
        }
    });
    
    // Empêcher la fermeture si on clique dans le dropdown
    dropdown.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    
    function openDropdown() {
        dropdown.classList.add('show');
        menuToggle.setAttribute('aria-expanded', 'true');
        
        // Animer la flèche avec la classe CSS
        const arrow = menuToggle.querySelector('.dropdown-arrow');
        if (arrow) {
            arrow.classList.add('rotated');
        }
    }
    
    function closeDropdown() {
        dropdown.classList.remove('show');
        menuToggle.setAttribute('aria-expanded', 'false');
        
        // Animer la flèche avec la classe CSS
        const arrow = menuToggle.querySelector('.dropdown-arrow');
        if (arrow) {
            arrow.classList.remove('rotated');
        }
    }
    
    // Gestion des liens de déconnexion avec confirmation
    const logoutLinks = dropdown.querySelectorAll('.logout');
    logoutLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                e.preventDefault();
            }
        });
    });
});