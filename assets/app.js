/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './project-search.js';
import './sidebar-menu.js';
document.querySelectorAll('[data-deferred-stylesheet]').forEach((stylesheet) => {
    stylesheet.rel = 'stylesheet';
    stylesheet.removeAttribute('as');
    stylesheet.removeAttribute('data-deferred-stylesheet');
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

if (document.querySelector('[data-learning-slide]')) {
    import('./login-showcase.js');
}
