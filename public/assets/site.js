'use strict';

const nav = document.querySelector('#navigation');
const toggle = document.querySelector('.toggle');
const wide = matchMedia('(min-width: 1141px)');
const menus = document.querySelectorAll('header details');

function closeMenus(except) {
    for (const menu of menus) {
        if (menu !== except) menu.open = false;
    }
}

function closeNavigation() {
    closeMenus();
    toggle.setAttribute('aria-expanded', 'false');
}

for (const menu of menus) {
    const trigger = menu.querySelector('summary');
    let hovering = false;
    trigger.addEventListener('click', event => {
        closeMenus(menu);
        // Keep a newly hovered menu open on the first mouse click.
        if (hovering && menu.open && event.detail) event.preventDefault();
        hovering = false;
    });
    menu.addEventListener('pointerenter', event => {
        if (!wide.matches || event.pointerType !== 'mouse') return;
        closeMenus(menu);
        hovering = !menu.open;
        menu.open = true;
    });
    menu.addEventListener('pointerleave', event => {
        if (wide.matches && event.pointerType === 'mouse') menu.open = false;
        hovering = false;
    });
    menu.addEventListener('focusout', event => {
        if (!menu.contains(event.relatedTarget) && !menu.matches(':hover')) menu.open = false;
    });
}

toggle.addEventListener('click', () => {
    closeMenus();
    toggle.setAttribute('aria-expanded', String(toggle.getAttribute('aria-expanded') !== 'true'));
});
wide.addEventListener('change', closeNavigation);
document.addEventListener('click', event => {
    if (!event.target.closest('header details, .toggle')) closeNavigation();
});
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const menu = document.querySelector('header details[open]');
    if (menu) {
        menu.open = false;
        menu.querySelector('summary').focus();
    } else if (toggle.getAttribute('aria-expanded') === 'true') {
        closeNavigation();
        toggle.focus();
    }
});

for (const help of document.querySelectorAll('[data-help]')) {
    help.addEventListener('click', event => {
        if (typeof window.openSiteChat === 'function') {
            event.preventDefault();
            window.openSiteChat();
        }
    });
}

// Keep explicit motion settings when moving between services.
const motion = new URLSearchParams(location.search).get('motion');
if (motion === 'full' || motion === 'system') {
    for (const link of document.querySelectorAll('.dropdown a, .card, .about-link')) {
        const url = new URL(link.href);
        if (!url.search && !url.hash) {
            url.searchParams.set('motion', motion);
            link.href = url.href;
        }
    }
}

const quote = document.querySelector('dialog.quote');
if (quote && quote.showModal && window.fetch) {
    const form = quote.querySelector('form');
    const intro = quote.querySelector('#quote-intro');
    const title = quote.querySelector('h2');
    const alert = form.querySelector('[role=alert]');
    const receipt = quote.querySelector('.receipt');
    const submit = form.querySelector('[type=submit]');
    const links = Array.from(document.querySelectorAll('[data-plan]'));
    let activeLink;
    let pending;

    function openQuote(link) {
        activeLink = link;
        title.querySelector('span').textContent = link.dataset.plan;
        form.elements.plan.value = link.dataset.plan;
        quote.showModal();
        title.focus({preventScroll: true});
        quote.scrollTop = 0;
    }

    for (const link of links) {
        link.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            openQuote(link);
        });
    }
    quote.querySelector('.dismiss').onclick = () => quote.close();
    receipt.querySelector('button').onclick = () => quote.close();
    quote.addEventListener('click', event => {
        if (event.target === quote) quote.close();
    });
    quote.addEventListener('close', () => {
        pending?.abort();
        if (form.hidden) {
            form.reset();
            form.hidden = intro.hidden = false;
            receipt.hidden = true;
        }
        alert.hidden = true;
        activeLink.focus({preventScroll: true});
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (submit.disabled) return;
        submit.disabled = true;
        submit.textContent = 'Sending…';
        alert.hidden = true;
        pending = new AbortController();
        const timeout = setTimeout(() => pending.abort(), 20000);
        try {
            const response = await fetch(form.action, {
                method: 'POST', body: new FormData(form), signal: pending.signal
            });
            const result = await response.json();
            for (const token of document.querySelectorAll('.contact input[name=token]')) {
                token.defaultValue = result.token;
            }
            if (!response.ok || !result.success) {
                alert.textContent = result.error || 'Unable to save your request. Please try again.';
            } else {
                form.hidden = intro.hidden = true;
                receipt.hidden = false;
                quote.scrollTop = 0;
                receipt.querySelector('button').focus();
                return;
            }
        } catch {
            alert.textContent = 'We couldn’t confirm delivery. Check your connection and try again.';
        } finally {
            clearTimeout(timeout);
            pending = null;
            submit.disabled = false;
            submit.textContent = 'Request quote';
        }
        if (!quote.open) return;
        alert.hidden = false;
        alert.focus();
    });

    const plan = new URLSearchParams(location.search).get('plan');
    const initial = links.find(link => link.dataset.plan === plan);
    if (initial) {
        const general = document.querySelector('#contact form');
        general.elements.plan.value = general.elements.message.value = '';
        history.replaceState(null, '', location.pathname + '#offers');
        initial.scrollIntoView({block: 'center'});
        openQuote(initial);
    }
}
