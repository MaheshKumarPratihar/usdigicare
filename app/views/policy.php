<div class="policy-heading">
    <div class="wrap">
        <nav aria-label="Breadcrumb"><a href="<?= HOME ?>">Home</a> <span aria-hidden="true">/</span> Policies and agreements</nav>
        <h1><?= escape($title) ?></h1>
        <p><?= escape(POLICY_STATUS) ?> &nbsp;·&nbsp; <?= escape(POLICY_VERSION) ?></p>
    </div>
</div>
<div class="wrap policy-layout">
    <nav class="policy-nav" aria-label="Browse policies">
        <?php foreach (POLICIES as $key => [$name]): ?>
            <a href="<?= HOME . $key ?>" <?= $slug === $key ? 'aria-current="page"' : '' ?>><?= escape($name) ?></a>
        <?php endforeach; ?>
    </nav>
    <article class="policy-text" aria-label="<?= escape($title) ?>">
        <?php require APP . '/views/policies/' . $slug . '.php'; ?>
        <section class="policy-contact" id="contact-options">
            <h2>Contact <?= escape(COMPANY) ?></h2>
            <p>Use the <a href="<?= MAINTENANCE ?>?topic=<?= $slug ?>#contact">contact form</a> or write to us at the address below. Include only the details needed to identify your request.</p>
            <address><?= escape(COMPANY) ?><br><?= escape(ADDRESS) ?></address>
        </section>
    </article>
</div>
