/**
 * Morocco Trip Finder — Main Script
 * Version: 0.1.0
 */

(function () {
    'use strict';

    // Smooth scroll for anchor links.
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Mobile menu toggle placeholder.
    console.log('Morocco Trip Finder — theme loaded.');
})();
