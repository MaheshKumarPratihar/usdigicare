<?php
$plans = QUOTE_OPTIONS[$serviceKey];
$category = in_array($serviceKey, MENUS['Cloud services'], true) ? 'Cloud services' : 'IT infrastructure support';
$steps = match ($serviceKey) {
    'azure' => ['Identify your needs', 'Estimate costs', 'Plan the rollout', 'Approve the work', 'Test together'],
    'inventory' => ['Set your goals', 'Agree on scope', 'Record assets', 'Check the findings', 'Review the report'],
    'microsoft365' => ['Review your setup', 'Compare licenses', 'Plan the move', 'Approve changes', 'Get your team started'],
    default => [
        'Finding out your needs', 'Preparing a proposal', 'Agreeing on the scope of services',
        'Signing the contract', 'Collaboration',
    ],
};
?>
<section class="page-title">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="<?= HOME ?>">Homepage</a>
            <a href="<?= HOME ?>#services"><?= escape($category) ?></a>
            <span aria-current="page"><?= escape($title) ?></span>
        </nav>
        <h1><?= escape($title) ?></h1>
    </div>
</section>
<section class="intro wrap" aria-label="<?= escape($title) ?> overview">
    <?php require APP . "/views/{$serviceKey}-intro.php"; ?>
</section>
<section class="process">
    <div class="wrap">
        <h2>How does it<br> work?</h2>
        <ol>
            <?php foreach ($steps as $index => $step): ?>
                <li style="--step: <?= $index ?>">
                    <div class="step-art"><?php require APP . '/views/process-icon.php'; ?></div>
                    <span><?= escape($step) ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php
require APP . '/views/' . match ($serviceKey) {
    'inventory' => 'inventory-scope.php',
    'azure' => 'azure-solutions.php',
    'microsoft365' => 'microsoft365-plans.php',
    default => 'maintenance-plans.php',
};
require APP . '/views/contact.php';
?>
