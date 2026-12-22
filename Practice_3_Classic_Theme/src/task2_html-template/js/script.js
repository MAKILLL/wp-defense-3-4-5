// Static HTML Template JavaScript
document.addEventListener('DOMContentLoaded', function() {
    console.log('GameClub Frontend Template Initialized.');

    // Кнопка быстрого скролла наверх
    const scrollBtn = document.getElementById('scrollTopBtn');
    if (scrollBtn) {
        scrollBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
