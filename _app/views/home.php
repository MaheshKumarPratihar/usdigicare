<section class="hero">
    <?php require APP . '/views/laptop.php'; ?>
    <div class="wrap">
        <h1>Comprehensive<br><span>IT</span><br>Maintenance</h1>
        <p>in Reliable Hands</p>
        <div class="hero-actions">
            <a href="<?= CONTACT ?>" class="button">Contact Us</a>
            <a href="#featured" class="explore">Explore services <span aria-hidden="true">↓</span></a>
        </div>
    </div>
</section>
<section class="featured wrap" id="featured" aria-labelledby="featured-title">
    <div class="featured-heading">
        <h2 id="featured-title">How we can help</h2>
        <a href="#services">All services <span aria-hidden="true">↓</span></a>
    </div>
    <?php
    $highlights = [
        'computer' => ['diagnostic', 'We troubleshoot slow computers, install updates and set up new workstations for your team.'],
        'server' => ['server-scene', 'We check backups, track storage use and schedule updates around your workday.'],
        'network' => ['network-scene', 'We track down Wi-Fi problems and fix connection issues with routers and switches.'],
        'microsoft365' => ['microsoft365-scene', 'We help you choose licenses, move email and files, and set up staff accounts.'],
    ];
    ?>
    <div class="featured-list">
        <?php foreach ($highlights as $service => [$scene, $description]): ?>
            <a class="featured-service" href="<?= serviceLink($service) ?>#plans">
                <?php require APP . "/views/{$scene}.php"; ?>
                <h3><?= escape(SERVICES[$service]) ?></h3>
                <p><?= escape($description) ?></p>
                <span>Compare plans <span aria-hidden="true">→</span></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<section class="home-about" id="about" aria-labelledby="home-about-title">
    <div class="about wrap">
        <?php require APP . '/views/map.php'; ?>
        <div class="about-copy">
            <h2 id="home-about-title">About <?= escape(COMPANY) ?></h2>
            <p>Based in Houston, Texas, we help businesses across the United States and Canada keep their computers running smoothly. Our team monitors workstations, installs updates and troubleshoots issues remotely so your staff can get back to work.</p>
            <a href="<?= ABOUT ?>">More about <?= escape(COMPANY) ?> <span aria-hidden="true">»</span></a>
        </div>
    </div>
</section>
