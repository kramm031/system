(() => {
    // Demo account (for simulated server responses)
    const DEMO_EMAIL = 'user@example.com';
    const DEMO_PASS = 'Password123';

    const commonDomains = ['gmail.com','yahoo.com','hotmail.com','outlook.com','icloud.com','example.com'];

    // util: simple levenshtein distance
    function levenshtein(a, b) {
        const m = a.length, n = b.length;
        const dp = Array.from({length: m+1}, (_,i)=> new Array(n+1).fill(0));
        for (let i=0;i<=m;i++) dp[i][0]=i;
        for (let j=0;j<=n;j++) dp[0][j]=j;
        for (let i=1;i<=m;i++){
            for (let j=1;j<=n;j++){
                dp[i][j] = Math.min(
                    dp[i-1][j] + 1,
                    dp[i][j-1] + 1,
                    dp[i-1][j-1] + (a[i-1] === b[j-1] ? 0 : 1)
                );
            }
        }
        return dp[m][n];
    }

    function suggestDomain(email) {
        if (!email.includes('@')) return null;
        const parts = email.split('@');
        if (parts.length !== 2) return null;
        const domain = parts[1].toLowerCase();
        let best = null;
        for (const d of commonDomains) {
            const dist = levenshtein(domain, d);
            if (dist <= 2 && (best === null || dist < best.dist)) best = {domain: d, dist};
        }
        return best ? `${parts[0]}@${best.domain}` : null;
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function passwordIssues(pw) {
        const issues = [];
        if (pw.length < 8) issues.push('Password should be at least 8 characters.');
        if (!/[0-9]/.test(pw)) issues.push('Add at least one number.');
        if (!/[A-Za-z]/.test(pw)) issues.push('Add at least one letter.');
        return issues;
    }

    // UI helpers
    function makeErrorNode(msg) {
        const el = document.createElement('div');
        el.className = 'field-error';
        el.style.color = '#7c1dff';
        el.style.fontSize = '13px';
        el.style.marginTop = '6px';
        el.textContent = msg;
        return el;
    }
    function clearError(input) {
        const next = input.nextElementSibling;
        if (next && next.classList && next.classList.contains('field-error')) next.remove();
    }
    function showError(input, msg) {
        clearError(input);
        const node = makeErrorNode(msg);
        input.parentNode.insertBefore(node, input.nextSibling);
    }

    // debounce
    function debounce(fn, ms=250) {
        let t;
        return (...args) => {
            clearTimeout(t);
            t = setTimeout(()=> fn(...args), ms);
        };
    }

    // live validation for a form
    function attachSignup(form) {
        const name = form.querySelector('input[name="name"]');
        const email = form.querySelector('input[name="email"]');
        const password = form.querySelector('input[name="password"]');

        const liveValidate = debounce(() => {
            // name
            clearError(name);
            if (name.value.trim().length < 2) showError(name, 'Please enter your full name.');

            // email
            clearError(email);
            if (email.value && !isValidEmail(email.value)) {
                const suggestion = suggestDomain(email.value);
                showError(email, suggestion ? `Did you mean ${suggestion}?` : 'Invalid email format.');
            } else if (email.value && email.value.toLowerCase() === DEMO_EMAIL) {
                showError(email, 'An account with this email already exists. Try logging in.');
            }

            // password
            clearError(password);
            const issues = passwordIssues(password.value);
            if (issues.length) showError(password, issues[0]);
        }, 220);

        [name, email, password].forEach(inp => {
            inp.addEventListener('input', () => {
                clearError(inp);
                liveValidate();
            });
        });

        form.addEventListener('submit', e => {
            e.preventDefault();
            // final validation
            let ok = true;
            clearError(name); clearError(email); clearError(password);

            if (name.value.trim().length < 2) { showError(name,'Please enter your full name.'); ok = false; }
            if (!isValidEmail(email.value)) {
                const s = suggestDomain(email.value);
                showError(email, s ? `Invalid email. Did you mean ${s}?` : 'Invalid email format.');
                ok = false;
            }
            const pwIssues = passwordIssues(password.value);
            if (pwIssues.length) { showError(password, pwIssues[0]); ok = false; }

            if (!ok) return;

            // simulate server: if email matches demo, say account exists
            if (email.value.toLowerCase() === DEMO_EMAIL) {
                showError(email, 'An account already exists with this email. Try logging in instead.');
                return;
            }

            // success
            form.querySelector('button[type="submit"]').textContent = 'Registered ✓';
            setTimeout(()=> {
                // redirect to login if present
                const loginPage = '../html file/login.html';
                try { window.location.href = loginPage; } catch {}
            }, 800);
        });
    }

    function attachLogin(form) {
        const email = form.querySelector('input[name="email"]');
        const password = form.querySelector('input[name="password"]');

        const liveValidate = debounce(() => {
            clearError(email); clearError(password);
            if (email.value && !isValidEmail(email.value)) {
                const suggestion = suggestDomain(email.value);
                showError(email, suggestion ? `Did you mean ${suggestion}?` : 'Invalid email format.');
            }
            if (password.value && password.value.length < 6) {
                showError(password, 'Password looks short.');
            }
        }, 200);

        [email, password].forEach(inp => inp.addEventListener('input', () => {
            clearError(inp);
            liveValidate();
        }));

        form.addEventListener('submit', e => {
            e.preventDefault();
            clearError(email); clearError(password);

            if (!isValidEmail(email.value)) { showError(email,'Invalid email format.'); return; }
            if (!password.value) { showError(password,'Enter your password.'); return; }

            // simulate server check
            if (email.value.toLowerCase() !== DEMO_EMAIL) {
                const suggestion = suggestDomain(email.value);
                showError(email, suggestion ? `No account found. Did you mean ${suggestion}?` : 'No account found with that email.');
                return;
            }
            if (password.value !== DEMO_PASS) {
                showError(password, 'Incorrect password. Forgot password?');
                return;
            }

            // success
            form.querySelector('button[type="submit"]').textContent = 'Logged in ✓';
            setTimeout(()=> {
                // redirect to a dashboard (placeholder)
                try { window.location.href = '../index.html'; } catch {}
            }, 700);
        });
    }

    // Auto attach on pages if forms exist
    document.addEventListener('DOMContentLoaded', () => {
        const signupForm = document.getElementById('signup-form');
        const loginForm = document.getElementById('login-form');
        if (signupForm) attachSignup(signupForm);
        if (loginForm) attachLogin(loginForm);
    });
})();