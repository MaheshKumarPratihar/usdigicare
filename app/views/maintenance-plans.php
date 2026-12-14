<?php
$features = MAINTENANCE_FEATURES[$serviceKey];
$quoteOnly = $serviceKey !== 'computer';
?>
<section class="plans wrap" id="plans" aria-label="Service plans">
    <?php if ($quoteOnly): ?>
        <p class="plan-note">We’ll confirm monthly pricing, support hours and response times in your written proposal.</p>
    <?php endif; ?>
    <div class="table-scroll" tabindex="0" role="region" aria-label="Compare service plans">
        <table>
            <thead>
                <tr>
                    <th scope="col"><h2>Service plans</h2></th>
                    <?php foreach ($plans as $plan): ?>
                        <th scope="col">
                            <?= escape($plan) ?>
                            <?php if ($isServer): ?>
                                <a class="plan-quote" href="?plan=<?= $plan ?>#contact" aria-haspopup="dialog" data-plan="<?= $plan ?>" aria-label="Request a quote for <?= $plan ?> server maintenance">Request a quote</a>
                            <?php endif; ?>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($features as $feature => $values): ?>
                    <tr>
                        <th scope="row">
                            <?php if ($isServer): ?>
                                <strong><?= escape($feature) ?></strong>
                                <span class="feature-detail"><?= escape(array_shift($values)) ?></span>
                            <?php else: ?>
                                <?= escape($feature) ?>
                            <?php endif; ?>
                        </th>
                        <?php foreach ($values as $index => $value): ?>
                            <td>
                                <?php if (is_bool($value)):
                                    $mark = $value ? ($index === array_key_last($plans) ? 'check-orange' : 'check-blue') : 'x-red'; ?>
                                    <img src="/assets/img/ui/<?= $mark ?>.svg" alt="<?= $value ? 'Included' : 'Not included' ?>">
                                <?php else: ?>
                                    <?= escape($value) ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot id="offers">
                <tr>
                    <td></td>
                    <?php foreach ($plans as $plan): ?>
                        <td><a class="button blue" href="?plan=<?= $plan ?>#contact" aria-haspopup="dialog" data-plan="<?= $plan ?>" aria-label="<?= $quoteOnly ? "Request a quote for $plan $serviceKey maintenance" : "Get a $plan offer" ?>"><?= $quoteOnly ? 'Request a quote' : 'Get an offer' ?></a></td>
                    <?php endforeach; ?>
                </tr>
            </tfoot>
        </table>
    </div>
</section>
