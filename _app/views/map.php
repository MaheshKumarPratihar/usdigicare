<?php
// Coordinates on the projected map. Named callouts sit outside the coastline.
$nodes = [
    'Vancouver' => [88, 322], 'Edmonton' => [160, 294], 'Winnipeg' => [259, 346],
    'Toronto' => [390, 401], 'Montréal' => [427, 371], 'Halifax' => [499, 355],
    'San Francisco' => [51, 442], 'Los Angeles' => [73, 490], 'Denver' => [194, 453],
    'Houston' => [271, 561], 'Chicago' => [331, 430], 'Atlanta' => [369, 513],
    'New York' => [438, 422], 'Miami' => [422, 589],
];
$callouts = [
    'Vancouver' => [7, 276, '52 284 7 284'],
    'Halifax' => [495, 410, '523 386 585 386'],
    'New York' => [461, 478, '473 451 577 451'],
    'Los Angeles' => [11, 542, '49 515 11 515'],
    'Houston' => [245, 633, '310 606 245 606'],
];
$routes = [
    // Origin, destination and the control point of the connecting arc.
    ['Vancouver', 'Edmonton', 122, 275],
    ['Edmonton', 'Winnipeg', 224, 291],
    ['Winnipeg', 'Toronto', 340, 330],
    ['Toronto', 'Montréal', 401, 374],
    ['Montréal', 'Halifax', 456, 334],
    ['Los Angeles', 'San Francisco', 54, 472],
    ['San Francisco', 'Vancouver', 42, 369],
    ['Vancouver', 'Chicago', 253, 316],
    ['Chicago', 'New York', 388, 389],
    ['New York', 'Atlanta', 384, 454],
    ['Atlanta', 'Miami', 416, 527],
    ['Miami', 'Houston', 366, 529],
    ['Houston', 'Chicago', 319, 496],
    ['Houston', 'Denver', 203, 510],
    ['Denver', 'Los Angeles', 122, 423],
    ['Denver', 'Winnipeg', 181, 383],
];
?>
<svg class="support-map" viewBox="0 0 600 650" role="img" aria-label="Illustration of IT support connections across the United States and Canada">
    <image href="/assets/img/north-america.svg" width="600" height="650"/>
    <g class="connections" fill="none" stroke-linecap="round">
        <?php foreach ($routes as $i => [$from, $to, $cx, $cy]): ?>
            <path id="route-<?= $i ?>" pathLength="100"
                  d="M<?= implode(' ', $nodes[$from]) ?> Q<?= $cx ?> <?= $cy ?> <?= implode(' ', $nodes[$to]) ?>"/>
            <use href="#route-<?= $i ?>" class="packet" style="animation-delay: -<?= ($i * 13 % 34) / 10 ?>s"/>
        <?php endforeach; ?>
    </g>
    <?php foreach ($callouts as $city => [$x, $y, $line]): ?>
        <polyline points="<?= implode(' ', $nodes[$city]) ?> <?= $line ?>" fill="none" stroke="#2959ae" stroke-width="1.7"/>
    <?php endforeach; ?>
    <?php foreach ($nodes as $city => [$x, $y]): ?>
        <g transform="translate(<?= $x ?> <?= $y ?>)">
            <title><?= escape($city) ?></title>
            <?php if (isset($callouts[$city])): ?>
                <circle class="ping" r="8" style="animation-delay: -<?= ($x % 28) / 10 ?>s"/>
                <circle r="8" fill="#ff8247" stroke="white" stroke-width="3"/>
            <?php else: ?>
                <circle r="5" fill="white" stroke="#326ce4" stroke-width="2"/>
            <?php endif; ?>
        </g>
    <?php endforeach; ?>
    <g class="country">
        <text x="202" y="249">CANADA</text>
        <text x="257" y="422">USA</text>
    </g>
    <?php foreach ($callouts as $city => [$x, $y]): ?>
        <text class="city" x="<?= $x ?>" y="<?= $y ?>"><?= escape($city) ?></text>
    <?php endforeach; ?>
</svg>
