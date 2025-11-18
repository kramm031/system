/*
  Page-specific signup logic.
  Attach to form with id="signup-form".
  Uses window.authCommon helpers.
*/
(function () {
    const DEMO_EMAIL = 'user@example.com';

    function attachSignup(form) {
        const name = form.querySelector('input[name="name"]');
        const email = form.querySelector('input[name="email"]');
        const password = form.querySelector('input[name="password"]');

        const liveValidate = authCommon.debounce(() => {
            authCommon.clearError(name); authCommon.clearError(email); authCommon.clearError(password);

            if (name.value.trim().length < 2) authCommon.showError(name, 'Please enter your full name.');

            if (email.value && !authCommon.isValidEmail(email.value)) {
                const suggestion = authCommon.suggestDomain(email.value);
                authCommon.showError(email, suggestion ? `Did you mean ${suggestion}?` : 'Invalid email format.');
            } else if (email.value && email.value.toLowerCase() === DEMO_EMAIL) {
                authCommon.showError(email, 'An account with this email already exists. Try logging in.');
            }

            const issues = authCommon.passwordIssues(password.value);
            if (issues.length) authCommon.showError(password, issues[0]);
        }, 220);

        [name, email, password].forEach(inp => {
            inp.addEventListener('input', () => {
                authCommon.clearError(inp);
                liveValidate();
            });
        });

        form.addEventListener('submit', e => {
            e.preventDefault();
            authCommon.clearError(name); authCommon.clearError(email); authCommon.clearError(password);

            let ok = true;
            if (name.value.trim().length < 2) { authCommon.showError(name,'Please enter your full name.'); ok = false; }
            if (!authCommon.isValidEmail(email.value)) {
                const s = authCommon.suggestDomain(email.value);
                authCommon.showError(email, s ? `Invalid email. Did you mean ${s}?` : 'Invalid email format.');
                ok = false;
            }
            const pwIssues = authCommon.passwordIssues(password.value);
            if (pwIssues.length) { authCommon.showError(password, pwIssues[0]); ok = false; }
            if (!ok) return;

            // simulate server: existing user
            if (email.value.toLowerCase() === DEMO_EMAIL) {
                authCommon.showError(email, 'An account already exists with this email. Try logging in instead.');
                return;
            }

            form.querySelector('button[type="submit"]').textContent = 'Registered ✓';
            setTimeout(()=> { window.location.href = 'login.html'; }, 800);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('signup-form');
        if (form) attachSignup(form);
    });
})();