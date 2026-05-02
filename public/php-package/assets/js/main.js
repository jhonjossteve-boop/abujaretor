// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('open');
        });
    }

    // Search box tabs
    const searchTabs = document.querySelectorAll('.search-tab');
    const typeInput = document.getElementById('searchType');
    searchTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            searchTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            if (typeInput) typeInput.value = this.dataset.type;
        });
    });

    // Property detail gallery
    const galleryThumbs = document.querySelectorAll('.gallery-thumb');
    const galleryMain = document.querySelector('.gallery-main img');
    galleryThumbs.forEach(thumb => {
        thumb.addEventListener('click', function() {
            galleryThumbs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            const newSrc = this.querySelector('img').src;
            if (galleryMain) galleryMain.src = newSrc;
        });
    });

    // Smooth scroll for anchors
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Confirm delete actions
    document.querySelectorAll('.confirm-delete').forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
});
