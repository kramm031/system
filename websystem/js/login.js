/*
  Page-specific login logic.
  Attach to form with id="login-form".
  Uses window.authCommon helpers.
*/
(function () {
    const DEMO_EMAIL = 'user@example.com';
    const DEMO_PASS = 'Password123';

    function attachLogin(form) {
        const email = form.querySelector('input[name="email"]');
        const password = form.querySelector('input[name="password"]');

        const liveValidate = authCommon.debounce(() => {
            authCommon.clearError(email); authCommon.clearError(password);
            if (email.value && !authCommon.isValidEmail(email.value)) {
                const suggestion = authCommon.suggestDomain(email.value);
                authCommon.showError(email, suggestion ? `Did you mean ${suggestion}?` : 'Invalid email format.');
            }
            if (password.value && password.value.length < 6) {
                authCommon.showError(password, 'Password looks short.');
            }
        }, 180);

        [email, password].forEach(inp => {
            inp.addEventListener('input', () => {
                authCommon.clearError(inp);
                liveValidate();
            });
        });

        form.addEventListener('submit', e => {
            e.preventDefault();
            authCommon.clearError(email); authCommon.clearError(password);

            if (!authCommon.isValidEmail(email.value)) { authCommon.showError(email,'Invalid email format.'); return; }
            if (!password.value) { authCommon.showError(password,'Enter your password.'); return; }

            // simulated server
            if (email.value.toLowerCase() !== DEMO_EMAIL) {
                const suggestion = authCommon.suggestDomain(email.value);
                authCommon.showError(email, suggestion ? `No account found. Did you mean ${suggestion}?` : 'No account found with that email.');
                return;
            }
            if (password.value !== DEMO_PASS) {
                authCommon.showError(password, 'Incorrect password. Forgot password?');
                return;
            }

            form.querySelector('button[type="submit"]').textContent = 'Logged in ✓';
            setTimeout(()=> { window.location.href = '../index.html'; }, 700);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('login-form');
        if (form) attachLogin(form);
    });
})();