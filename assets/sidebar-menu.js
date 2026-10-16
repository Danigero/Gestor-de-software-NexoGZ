const sidebar = document.getElementById('app-sidebar');
const toggle = document.querySelector('[data-sidebar-toggle]');
const backdrop = document.querySelector('[data-sidebar-close]');
const mobileViewport = window.matchMedia('(max-width: 900px)');

if (sidebar && toggle && backdrop) {
    const closeMenu = (restoreFocus = false) => {
        document.body.classList.remove('sidebar-open');
        toggle.setAttribute('aria-expanded', 'false');
        backdrop.hidden = true;

        if (mobileViewport.matches) {
            sidebar.inert = true;
            sidebar.setAttribute('aria-hidden', 'true');
        }

        if (restoreFocus) {
            toggle.focus();
        }
    };

    const openMenu = () => {
        sidebar.inert = false;
        sidebar.setAttribute('aria-hidden', 'false');
        backdrop.hidden = false;
        document.body.classList.add('sidebar-open');
        toggle.setAttribute('aria-expanded', 'true');
        sidebar.querySelector('.nav-item')?.focus();
    };

    const updateViewport = () => {
        if (mobileViewport.matches) {
            closeMenu();
        } else {
            document.body.classList.remove('sidebar-open');
            sidebar.inert = false;
            sidebar.setAttribute('aria-hidden', 'false');
            backdrop.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
        }
    };

    toggle.addEventListener('click', () => {
        if (document.body.classList.contains('sidebar-open')) {
            closeMenu(true);
        } else {
            openMenu();
        }
    });

    backdrop.addEventListener('click', () => closeMenu(true));
    sidebar.addEventListener('click', (event) => {
        if (event.target.closest('a') && mobileViewport.matches) {
            closeMenu();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && document.body.classList.contains('sidebar-open')) {
            closeMenu(true);
        }
    });
    mobileViewport.addEventListener('change', updateViewport);
    updateViewport();
}
