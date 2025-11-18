/*
  Shared utilities used by page-specific auth scripts.
  Exposes `window.authCommon` with helpers for validation and UI.
*/
(function () {
    const commonDomains = ['gmail.com','yahoo.com','hotmail.com','outlook.com','icloud.com','example.com'];

    function levenshtein(a, b) {
        const m = a.length, n = b.length;
        const dp = Array.from({length: m+1}, () => new Array(n+1).fill(0));
        for (let i=0;i<=m;i++) dp[i]=dp[i]||[], dp[i][0]=i;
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
        if (!email || !email.includes('@')) return null;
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
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email || '');
    }

    function passwordIssues(pw) {
        const issues = [];
        if (!pw || pw.length < 8) issues.push('Password should be at least 8 characters.');
        if (pw && !/[0-9]/.test(pw)) issues.push('Add at least one number.');
        if (pw && !/[A-Za-z]/.test(pw)) issues.push('Add at least one letter.');
        return issues;
    }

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
        if (!input) return;
        const next = input.nextElementSibling;
        if (next && next.classList && next.classList.contains('field-error')) next.remove();
    }
    function showError(input, msg) {
        if (!input) return;
        clearError(input);
        const node = makeErrorNode(msg);
        input.parentNode.insertBefore(node, input.nextSibling);
    }

    function debounce(fn, ms=250) {
        let t;
        return (...args) => {
            clearTimeout(t);
            t = setTimeout(()=> fn(...args), ms);
        };
    }

    window.authCommon = {
        suggestDomain,
        isValidEmail,
        passwordIssues,
        showError,
        clearError,
        debounce
    };
})();