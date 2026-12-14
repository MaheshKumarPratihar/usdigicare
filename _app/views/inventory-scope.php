<?php
$scope = [
    'Computers and users' => 'Match laptops and desktops to their assigned users, locations and operating systems. Flag devices that have no recorded owner.',
    'Servers and applications' => 'Record what each server runs, which teams depend on it and who maintains it.',
    'Network equipment and printers' => 'List routers, switches, wireless access points and shared printers by location. Note equipment missing from your records.',
    'Software and licenses' => 'Compare installed software and assigned subscriptions with your purchase records. Identify unused seats and renewals worth reviewing.',
    'Access, security and backups' => 'Review available records for account access, encryption, device protection and backups. Flag missing information, including the date of the last documented recovery test.',
    'Report and recommendations' => 'Review the asset list together and rank follow-up work by business impact. Each recommendation includes the reason for it and a suggested next step.',
];
?>
<section class="wrap scope" id="plans" aria-labelledby="scope-heading">
    <h2 id="scope-heading">Scope of service</h2>
    <div class="scope-panel">
        <dl>
            <?php foreach ($scope as $area => $detail): ?>
                <div><dt><?= escape($area) ?></dt><dd><?= escape($detail) ?></dd></div>
            <?php endforeach; ?>
        </dl>
        <div class="scope-footer" id="offers">
            <p>We’ll confirm the locations, equipment, timeline and price in your proposal.</p>
            <a class="button" href="?plan=<?= rawurlencode($plans[0]) ?>#contact" data-plan="<?= escape($plans[0]) ?>" aria-haspopup="dialog" aria-label="Request a quote for an IT infrastructure inventory">Request a quote</a>
        </div>
    </div>
</section>
