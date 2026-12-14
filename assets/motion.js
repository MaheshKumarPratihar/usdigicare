'use strict';

(() => {
    const key = 'usdigicare-motion';
    const root = document.documentElement;

    function preference() {
        const preview = new URLSearchParams(location.search).get('motion');
        if (preview === 'full' || preview === 'off') return preview;
        if (preview === 'system') return matchMedia('(prefers-reduced-motion: reduce)').matches ? 'off' : 'full';
        try {
            return localStorage.getItem(key) === 'off' ? 'off' : 'full';
        } catch {
            return 'full';
        }
    }

    root.dataset.motion = preference();
    document.addEventListener('DOMContentLoaded', () => {
        const button = document.querySelector('.motion-switch');
        const shield = document.querySelector('.reasons-art img');

        function apply(mode) {
            const on = mode === 'full';
            root.dataset.motion = mode;
            button.setAttribute('aria-checked', String(on));
            button.title = on ? 'Turn off animations' : 'Turn on animations';
            // The external SVG has its own document and starts still.
            if (shield) shield.src = '/assets/img/support-stack.svg?v=3' + (on ? '#full' : '');
            document.dispatchEvent(new Event('motionchange'));
        }

        apply(root.dataset.motion);
        button.hidden = false;
        button.addEventListener('click', () => {
            const next = root.dataset.motion === 'full' ? 'off' : 'full';
            const url = new URL(location.href);
            if (url.searchParams.has('motion')) {
                url.searchParams.delete('motion');
                history.replaceState(history.state, '', url);
            }
            apply(next);
            try {
                localStorage.setItem(key, next);
            } catch {
                // Storage may be blocked. Keep the current page usable.
            }
        });

        window.addEventListener('pageshow', event => {
            if (event.persisted) apply(preference());
        });
        window.addEventListener('storage', event => {
            if (event.key === key || event.key === null) apply(preference());
        });
    });
})();
