import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import Chart, { chartColors } from './charts.js';
import './dashboard.js';

window.Chart = Chart;
window.LpvChartColors = chartColors;

document.addEventListener('DOMContentLoaded', () => {
    const shell = document.querySelector('.app-shell');
    const sidebar = document.getElementById('app-sidebar');
    const menuButton = document.querySelector('[data-sidebar-open]');
    const closeButton = document.querySelector('[data-sidebar-close]');
    const scrim = document.querySelector('[data-sidebar-scrim]');
    const mobileQuery = window.matchMedia('(max-width: 991.98px)');
    let returnFocus = null;

    if (sidebar) {
        sidebar.inert = mobileQuery.matches;
        sidebar.setAttribute('aria-hidden', mobileQuery.matches ? 'true' : 'false');
    }

    const focusableInSidebar = () => sidebar?.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
    ) ?? [];

    const closeSidebar = () => {
        if (!shell?.classList.contains('is-nav-open')) {
            return;
        }

        shell.classList.remove('is-nav-open');
        menuButton?.setAttribute('aria-expanded', 'false');
        if (sidebar && mobileQuery.matches) {
            sidebar.inert = true;
            sidebar.setAttribute('aria-hidden', 'true');
        }
        document.body.classList.remove('nav-locked');
        returnFocus?.focus();
    };

    const openSidebar = () => {
        if (!shell || !mobileQuery.matches) {
            return;
        }

        returnFocus = document.activeElement;
        shell.classList.add('is-nav-open');
        if (sidebar) {
            sidebar.inert = false;
            sidebar.setAttribute('aria-hidden', 'false');
        }
        menuButton?.setAttribute('aria-expanded', 'true');
        document.body.classList.add('nav-locked');
        closeButton?.focus();
    };

    menuButton?.addEventListener('click', openSidebar);
    closeButton?.addEventListener('click', closeSidebar);
    scrim?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (event) => {
        if (!shell?.classList.contains('is-nav-open')) {
            return;
        }

        if (event.key === 'Escape') {
            closeSidebar();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = Array.from(focusableInSidebar()).filter((element) => element.offsetParent !== null);
        if (focusable.length === 0) {
            event.preventDefault();
            closeButton?.focus();
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    mobileQuery.addEventListener('change', (event) => {
        shell?.classList.remove('is-nav-open');
        document.body.classList.remove('nav-locked');
        menuButton?.setAttribute('aria-expanded', 'false');
        if (sidebar) {
            sidebar.inert = event.matches;
            sidebar.setAttribute('aria-hidden', event.matches ? 'true' : 'false');
        }
    });

    const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';
    document.querySelectorAll('.sidebar-link[href]').forEach((link) => {
        const linkPath = new URL(link.href, window.location.origin).pathname.replace(/\/+$/, '') || '/';
        const matches = linkPath === '/'
            ? currentPath === '/'
            : currentPath === linkPath || currentPath.startsWith(`${linkPath}/`);

        if (matches) {
            link.setAttribute('aria-current', 'page');
        }
    });

    document.querySelectorAll('[data-alert]').forEach((alert) => {
        const dismiss = alert.querySelector('[data-alert-dismiss]');
        dismiss?.addEventListener('click', () => alert.remove());
        window.setTimeout(() => alert.remove(), 5000);
    });
});
