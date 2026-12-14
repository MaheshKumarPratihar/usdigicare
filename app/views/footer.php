<footer>
    <div class="wrap">
        <div class="footer-columns">
            <div>
                <?php require APP . '/views/brand.php'; ?>
                <p>© <?= date('Y') ?> <?= escape(COMPANY) ?>. All rights reserved.</p>
            </div>
            <nav aria-label="Footer">
                <a href="<?= ABOUT ?>"<?= $isAbout ? ' aria-current="page"' : '' ?>>About us</a>
                <a href="<?= $isPolicy || $isAbout ? HOME : '' ?>#services">Our services</a>
                <a href="<?= HOME ?>#reviews">Reviews</a>
                <a href="<?= HOME ?>#faqs">FAQs</a>
                <a href="<?= $contactUrl ?? CONTACT ?>">Contact us</a>
            </nav>
            <div>
                <h3>Office address</h3>
                <address id="address"><?= escape(ADDRESS) ?></address>
            </div>
        </div>
        <nav class="policy-links" aria-label="Policies and agreements">
            <?php foreach (POLICIES as $key => [$name]): ?>
                <a href="<?= HOME . $key ?>"><?= escape($name) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</footer>
<a class="call" href="<?= $contactUrl ?? CONTACT ?>" aria-label="Contact <?= escape(COMPANY) ?>" data-help><img src="/assets/img/ui/chat-white.svg" alt=""></a>
