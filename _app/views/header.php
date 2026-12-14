<a class="skip" href="#main">Skip to content</a>
<header>
    <div class="top">
        <div class="wrap top-inner">
            <a class="address-link" href="#address">
                <img src="/assets/img/ui/location-blue.png" alt="" width="15" height="15">
                <span><?= escape(ADDRESS) ?></span><span>Houston, TX</span>
            </a>
            <button type="button" class="motion-switch" role="switch" aria-checked="true" hidden>
                Motion <span aria-hidden="true"></span>
            </button>
            <a class="about-link" href="<?= ABOUT ?>"<?= $isAbout ? ' aria-current="page"' : '' ?>>About us</a>
            <a href="<?= $contactUrl ?? CONTACT ?>">Contact us</a>
        </div>
    </div>
    <div class="wrap masthead">
        <?php require APP . '/views/brand.php'; ?>
        <button class="toggle" type="button" aria-expanded="false" aria-controls="navigation" aria-label="Menu"><span></span></button>
        <nav id="navigation" aria-label="Services">
            <?php foreach (MENUS as $group => $items): ?>
                <details class="menu">
                    <summary><?= escape($group) ?></summary>
                    <div class="dropdown">
                        <?php foreach ($items as $item): ?>
                            <a href="<?= serviceLink($item) ?>"><span><?= escape(SERVICES[$item]) ?></span><img src="/assets/img/menu/<?= $item ?>.svg" alt=""></a>
                        <?php endforeach; ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </nav>
        <a class="button help" href="<?= $contactUrl ?? CONTACT ?>" data-help><img src="/assets/img/ui/chat-white.svg" alt="">Help</a>
    </div>
</header>
