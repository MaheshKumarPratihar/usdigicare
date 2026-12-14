<?php
$countField = COUNT_FIELDS[$serviceKey];
$countLabel = str_replace('_', ' ', $countField);
$quoteIntro = match ($serviceKey) {
    'azure' => 'Tell us what you want to run, connect or back up in Azure. We’ll use your description to scope the work. This request won’t create resources or start billing.',
    'inventory' => 'Tell us how many locations you have and what you want the inventory to help you decide. Please leave out device identifiers.',
    'microsoft365' => 'Tell us how many people need access and what you’d like us to set up or move. A quote request won’t purchase licenses.',
    default => "Tell us about the $countLabel you need help with. Requesting a quote won’t start a subscription.",
};
$quoteExample = match ($serviceKey) {
    'azure' => 'For example, we need to move our scheduling software to Azure and connect two offices.',
    'inventory' => 'For example, we’re moving two offices and need to know which devices to keep or replace.',
    'microsoft365' => 'For example, we need to move 12 mailboxes and set up a shared calendar.',
    'network' => 'For example, our Wi-Fi drops during video calls in two conference rooms.',
    'server' => 'For example, we need backup checks and scheduled updates for two file servers.',
    'computer' => 'For example, our Windows laptops run slowly after updates.',
};
?>
<section class="wrap contact" id="contact">
    <h2>Contact Us</h2>
    <div class="contact-confirmation" role="status" tabindex="-1"<?= $form['success'] ? '' : ' hidden' ?>>
        <svg width="36" height="36" viewBox="0 0 36 36" aria-hidden="true">
            <circle cx="18" cy="18" r="18" fill="currentColor"/>
            <path d="m10 18 5 5 11-11" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <p><strong>Thank you! We’ve received your query.</strong> We’ll contact you within the next 24 hours.</p>
    </div>
    <?php
    $quote = false;
    $values = $form;
    require APP . '/views/enquiry.php';
    ?>
</section>

<dialog class="quote" aria-labelledby="quote-title" aria-describedby="quote-intro">
    <div class="contact">
        <button type="button" class="dismiss" aria-label="Close quote form">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 4l12 12M4 16L16 4"/></svg>
        </button>
        <div class="quote-brand"><img src="/assets/img/usdigicare.svg" width="28" height="28" alt=""><?= escape(COMPANY) ?></div>
        <h2 id="quote-title" tabindex="-1"><?= $serviceKey === 'microsoft365' ? 'Microsoft 365 ' : '' ?><span></span><?= match ($serviceKey) {
            'inventory', 'microsoft365', 'azure' => ' quote',
            'computer' => ' plan quote',
            default => " $serviceKey plan quote",
        } ?></h2>
        <p id="quote-intro"><?= escape($quoteIntro) ?></p>
        <?php
        $quote = true;
        $values = collectFields([], $serviceKey);
        require APP . '/views/enquiry.php';
        ?>
        <div class="receipt" role="status" hidden>
            <p>Thank you! We’ve received your quote request. We’ll contact you within the next 24 hours.</p>
            <button type="button" class="button">Done</button>
        </div>
    </div>
</dialog>
