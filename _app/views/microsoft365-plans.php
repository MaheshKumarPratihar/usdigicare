<?php
$profiles = [
    'Business Basic' => 'For teams that work in a browser and need business email.',
    'Apps for business' => 'For teams that want installed apps and already have email hosting.',
    'Business Standard' => 'For teams that need installed apps and business email together.',
    'Business Premium' => 'For teams that also need to manage devices and protect business data.',
];
$businessPlans = ['Business Basic', 'Business Standard', 'Business Premium'];
$businessFeature = static fn(string $text): array => array_fill_keys($businessPlans, $text);
$features = [
    'Business email' => $businessFeature('100 GB Exchange mailbox with calendar and contacts')
        + ['Apps for business' => 'Use Outlook with your existing provider. Email hosting is separate.'],
    'OneDrive' => array_fill_keys($plans, '1 TB of file storage per user'),
    'SharePoint' => $businessFeature('Share documents on team sites'),
    'Teams²' => $businessFeature('Chat, meet and work together in channels'),
    'Viva Engage' => $businessFeature('Post company news and join employee communities'),
    'Planner' => $businessFeature('Assign tasks and track deadlines'),
    'Forms' => $businessFeature('Create surveys and collect responses'),
    'Bookings' => $businessFeature('Let clients book appointments online'),
    'Shifts in Teams²' => $businessFeature('Publish work schedules and manage shift swaps'),
    'Purview' => ['Business Premium' => 'Apply data loss prevention rules to email and files'],
    'Defender for Office 365' => ['Business Premium' => 'Check links and scan attachments with Plan 1']
        + $businessFeature('Check links when users click them'),
    'Defender for Business' => ['Business Premium' => 'Detect and respond to threats on work devices'],
    'Intune' => ['Business Premium' => 'Manage work devices and apps'],
    'Exchange archive' => ['Business Premium' => 'Up to 1.5 TB per user with auto-expanding archiving enabled']
        + $businessFeature('50 GB per user'),
];
$webApps = ['outlook' => 'Outlook', 'word' => 'Word', 'excel' => 'Excel', 'powerpoint' => 'PowerPoint', 'onenote' => 'OneNote'];
$installedApps = $webApps + ['access' => 'Access¹'];
$cloudServices = ['exchange' => 'Exchange', 'onedrive' => 'OneDrive', 'sharepoint' => 'SharePoint', 'teams' => 'Teams²', 'yammer' => 'Viva Engage'];
?>
<section class="wrap subscriptions" id="plans" aria-labelledby="licenses">
    <h2 id="licenses">Microsoft 365 business plans</h2>
    <div class="license-grid" id="offers" style="--feature-count: <?= count($features) ?>">
        <?php foreach ($plans as $plan):
            $basic = $plan === 'Business Basic';
            $groups = [
                ($basic ? 'Web and mobile apps' : 'Desktop, web and mobile apps') => $basic ? $webApps : $installedApps,
                'Cloud services' => $plan === 'Apps for business' ? ['onedrive' => 'OneDrive'] : $cloudServices,
            ]; ?>
            <article>
                <h3><?= escape($plan) ?>
                    <span class="suite-name">Microsoft 365</span>
                </h3>
                <p><?= escape($profiles[$plan]) ?></p>
                <?php foreach ($groups as $heading => $products): ?>
                    <div>
                        <h4><?= escape($heading) ?></h4>
                        <ul class="product-icons">
                            <?php foreach ($products as $icon => $label): ?>
                                <li>
                                    <img src="/assets/img/microsoft365/<?= escape($icon) ?>.svg" width="48" height="48" alt="">
                                    <?= escape($label) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
                <ul class="plan-features"<?= $plan === 'Business Basic' ? ' id="plan-features"' : '' ?> aria-label="<?= escape($plan) ?> features">
                    <?php foreach ($features as $name => $coverage): ?>
                        <?php if (isset($coverage[$plan])): ?>
                            <li><strong><?= escape($name) ?></strong> <?= escape($coverage[$plan]) ?></li>
                        <?php else: ?>
                            <li class="unavailable">
                                <span aria-hidden="true">—</span>
                                <span class="feature-note"><?= escape($name) ?> is not included</span>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
                <a class="button blue" href="?plan=<?= rawurlencode($plan) ?>#contact" data-plan="<?= escape($plan) ?>" aria-haspopup="dialog" aria-label="Request a quote for Microsoft 365 <?= escape($plan) ?>">Request a quote</a>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="terms">¹ Access is available on Windows PCs only.<br>
        ² Teams and Shifts require a plan with Teams. Business Basic, Standard and Premium also come without Teams.<br>
        Your quote will show the subscription term, billing schedule and license costs separately from US Digi Care’s service fees.</p>
</section>
<section class="wrap admin" aria-labelledby="admin-heading">
    <h2 id="admin-heading">Microsoft 365 setup and support</h2>
    <div>
        <ul>
            <li>Set up user accounts and shared mailboxes</li>
            <li>Assign licenses and review unused seats</li>
            <li>Move mail, calendars and files</li>
            <li>Manage groups and sharing permissions</li>
            <li>Troubleshoot sign-in and sync issues</li>
        </ul>
        <div>
            <h3>When someone joins your team</h3>
            <p>Tell us which tools and shared folders they’ll need. We’ll set up their account, assign the agreed license and help them check email and open team files from their device.</p>
            <h3>When someone leaves</h3>
            <p>We’ll work with an authorized manager to decide who should receive the person’s files and email. We’ll then follow the approved handover plan and review access before releasing the license.</p>
        </div>
    </div>
</section>
