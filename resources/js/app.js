/*
 * Livewire ships Alpine (with the intersect plugin), so the interactive bits
 * live inline in the Blade views. This file only handles the scroll-triggered
 * entrance animations, which apply to plain markup across the page.
 */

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
    }, { threshold: 0.1 });

    targets.forEach((el) => observer.observe(el));
};

document.addEventListener('DOMContentLoaded', () => reveal());
document.addEventListener('livewire:navigated', () => reveal());
