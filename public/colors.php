<?php
declare(strict_types=1);
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../app/config/site.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Color preview · US Digi Care</title>
<link rel="stylesheet" href="/assets/palettes.css">
<style>
* { box-sizing: border-box }
body { margin: 0; height: 100vh; height: 100dvh; display: flex; flex-direction: column; font: 14px/1.4 system-ui, sans-serif; color: #202734 }
header { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 12px 24px; padding: 14px; border-bottom: 1px solid #d6dce1 }
nav { display: flex; gap: 6px }
button, select { background: white; font: inherit; color: inherit; border: 1px solid #d6dce1; border-radius: 9px; padding: 9px 13px; cursor: pointer }
button { display: flex; align-items: center; gap: 9px; font-weight: 500 }
button:hover { background: #f5f6f7 }
button[aria-pressed=true] { border-color: var(--blue); box-shadow: inset 0 0 0 1px var(--blue); background: var(--pale); color: var(--navy) }
button::before { content:''; width: 44px; height: 18px; border-radius: 6px; background: linear-gradient(90deg, var(--navy) 33%, var(--blue) 33% 66%, var(--orange) 66%) }
[data-palette=classic] { --navy: #161b31; --blue: #3872e4; --orange: #f47f50; --pale: #f1f5ff }
iframe { flex: 1; min-height: 0; width: 100%; border: none }
@media (max-width: 860px) {
    header { padding: 8px; gap: 8px; justify-content: space-between }
    nav { width: 100%; order: 1 }
    button { flex: 1; font-size: 12px; flex-direction: column; padding: 6px 1px; gap: 4px }
    select { font-size: 13px; padding: 5px 8px }
}
</style>
</head>
<body>
<header>
    <strong>Color preview</strong>
    <nav aria-label="Palette">
        <button data-palette="gulf" aria-pressed="true">Gulf Teal</button>
        <button data-palette="plum" aria-pressed="false">Plum</button>
        <button data-palette="midnight" aria-pressed="false">Midnight</button>
        <button data-palette="classic" aria-pressed="false">Original</button>
    </nav>
    <select aria-label="Preview page">
        <option value="<?= MAINTENANCE ?>?plan=Basic">Quote form</option>
        <option value="<?= HOME ?>">Homepage</option>
        <option value="<?= MAINTENANCE ?>">Computer maintenance</option>
        <option value="<?= SERVER_MAINTENANCE ?>">Server maintenance</option>
        <option value="<?= SERVER_MAINTENANCE ?>?plan=Basic">Server quote</option>
        <option value="<?= SERVER_MAINTENANCE ?>#offers">Server offers</option>
        <option value="<?= NETWORK_MAINTENANCE ?>">Network maintenance</option>
        <option value="<?= NETWORK_MAINTENANCE ?>?plan=Standard">Network quote</option>
        <option value="<?= NETWORK_MAINTENANCE ?>#offers">Network offers</option>
        <option value="<?= INVENTORY ?>">IT infrastructure inventory</option>
        <option value="<?= INVENTORY ?>?plan=IT infrastructure inventory">Inventory quote</option>
        <option value="<?= INVENTORY ?>#offers">Inventory scope</option>
        <option value="<?= MICROSOFT_AZURE ?>">Microsoft Azure</option>
        <option value="<?= MICROSOFT_AZURE ?>?plan=Microsoft Azure">Azure quote</option>
        <option value="<?= MICROSOFT_AZURE ?>#offers">Azure solutions</option>
        <option value="<?= MICROSOFT_365 ?>">Microsoft 365</option>
        <option value="<?= MICROSOFT_365 ?>?plan=Business Basic">Microsoft 365 quote</option>
        <option value="<?= MICROSOFT_365 ?>#offers">Microsoft 365 plans</option>
        <option value="<?= MAINTENANCE ?>#offers">Plan offers</option>
        <option value="<?= ABOUT ?>">About us</option>
        <option value="<?= HOME ?>privacy-policy">Privacy Policy</option>
    </select>
</header>
<iframe title="US Digi Care website preview"></iframe>
<script>
const preview = document.querySelector('iframe');
const page = document.querySelector('select');
const choices = document.querySelectorAll('button');
function choose(palette) {
    for (const button of choices) {
        button.setAttribute('aria-pressed', button.dataset.palette === palette);
    }
    preview.contentDocument.documentElement.dataset.palette = palette;
    history.replaceState(null, '', '#' + palette);
}
for (const button of choices) button.onclick = () => choose(button.dataset.palette);
preview.onload = () => {
    const modal = preview.contentDocument.querySelector('dialog.quote');
    if (modal) {
        const sync = () => {
            const firstPlan = preview.contentDocument.querySelector('[data-plan]').dataset.plan;
            page.value = preview.contentWindow.location.pathname + (modal.open ? '?plan=' + firstPlan : '#offers');
        };
        modal.addEventListener('close', sync);
        modal.addEventListener('toggle', sync);
    }
    const current = Array.from(choices).find(button => button.dataset.palette === location.hash.slice(1));
    choose(current ? current.dataset.palette : 'gulf');
};
page.onchange = () => preview.src = page.value;
preview.src = page.value;
</script>
</body>
</html>
