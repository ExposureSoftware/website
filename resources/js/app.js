/*
 * Livewire ships Alpine (with the intersect plugin), so the interactive bits
 * live inline in the Blade views. This file only handles the scroll-triggered
 * entrance animations, which apply to plain markup across the page. Elements
 * start revealing just before they scroll into view, so fast scrolling
 * doesn't land on blank space.
 */

window.revealStarted = true;

const reveal = (root = document) => {
    const targets = root.querySelectorAll('[data-reveal]:not(.is-revealed)');

    if (!('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px 10% 0px' });

    targets.forEach((el) => observer.observe(el));
};

document.addEventListener('DOMContentLoaded', () => reveal());
document.addEventListener('livewire:navigated', () => reveal());
