'use strict';

// Each illustration runs automatically while it is visible.
if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            entry.target.classList.toggle('away', !entry.isIntersecting);
        }
    });
    document.querySelectorAll('.hero, .support-map, .diagnostic, .process ol').forEach(scene => observer.observe(scene));
}
