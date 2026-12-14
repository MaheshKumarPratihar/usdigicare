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

function bindEnquiry(form, onSuccess) {
    const submit = form.querySelector('[type=submit]');
    const label = submit.textContent;
    const alert = form.querySelector('[role=alert]');
    const dialog = form.closest('dialog');
    let pending;
    dialog?.addEventListener('close', () => pending?.abort());

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (submit.disabled) return;
        const data = new FormData(form);
        for (const field of form.elements) field.disabled = true;
        submit.textContent = 'Sending…';
        form.setAttribute('aria-busy', 'true');
        alert.hidden = true;
        pending = new AbortController();
        const timeout = setTimeout(() => pending.abort(), 20000);
        // Keep feedback visible for fast saves without delaying the POST.
        const minimum = new Promise(resolve => setTimeout(resolve, 900));
        try {
            const response = await fetch(form.action, {
                method: 'POST', headers: {Accept: 'application/json'},
                body: data, signal: pending.signal
            });
            const result = await response.json();
            clearTimeout(timeout);
            for (const token of document.querySelectorAll('.contact input[name=token]')) {
                token.defaultValue = result.token;
            }
            await minimum;
            if (pending.signal.aborted) return;
            if (response.ok && result.success) {
                onSuccess();
                return;
            }
            alert.textContent = result.error || 'Unable to save your request. Please try again.';
        } catch {
            alert.textContent = 'We couldn’t confirm delivery. Check your connection and try again.';
        } finally {
            clearTimeout(timeout);
            pending = null;
            form.removeAttribute('aria-busy');
            for (const field of form.elements) field.disabled = false;
            submit.textContent = label;
        }
        if (dialog && !dialog.open) return;
        alert.hidden = false;
        alert.focus();
    });
}

const general = document.querySelector('#contact form');
if (general && window.fetch) {
    const confirmation = document.querySelector('.contact-confirmation');
    general.addEventListener('input', () => { confirmation.hidden = true; });
    bindEnquiry(general, () => {
        general.reset();
        general.elements.plan.value = general.elements.message.value = '';
        confirmation.hidden = false;
        confirmation.focus({preventScroll: true});
        document.getElementById('contact').scrollIntoView();
    });
}

const quote = document.querySelector('dialog.quote');
if (quote && quote.showModal && window.fetch) {
    const form = quote.querySelector('form');
    const intro = quote.querySelector('#quote-intro');
    const title = quote.querySelector('h2');
    const alert = form.querySelector('[role=alert]');
    const receipt = quote.querySelector('.receipt');
    const links = Array.from(document.querySelectorAll('[data-plan]'));
    let activeLink;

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
        if (form.hidden) {
            form.reset();
            form.hidden = intro.hidden = false;
            receipt.hidden = true;
        }
        alert.hidden = true;
        activeLink.focus({preventScroll: true});
    });

    bindEnquiry(form, () => {
        form.hidden = intro.hidden = true;
        receipt.hidden = false;
        quote.scrollTop = 0;
        receipt.querySelector('button').focus();
    });

    const plan = new URLSearchParams(location.search).get('plan');
    const initial = links.find(link => link.dataset.plan === plan);
    if (initial) {
        general.elements.plan.value = general.elements.message.value = '';
        history.replaceState(null, '', location.pathname + '#offers');
        initial.scrollIntoView({block: 'center'});
        openQuote(initial);
    }
}
