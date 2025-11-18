// Loads nav.html into any container with data-include-nav and sets the active link.
(function () {
    async function loadNav(container) {
        try {
            // resolve nav.html relative to the current document location
            const navUrl = new URL('nav.html', window.location.href).href;
            const res = await fetch(navUrl, { cache: 'no-store' });
            if (!res.ok) throw new Error('nav.html not found: ' + res.status);
            container.innerHTML = await res.text();

            // determine current filename (e.g. index.html, patient.html)
            const current = window.location.pathname.split('/').pop() || 'index.html';

            // set active class on matching link (by filename)
            const links = container.querySelectorAll('a[href]');
            links.forEach(a => {
                const linkFile = a.getAttribute('href').split('/').pop();
                a.classList.toggle('active', linkFile === current);
            });
        } catch (err) {
            console.warn('include-nav error:', err);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-include-nav]').forEach(loadNav);
    });
})();