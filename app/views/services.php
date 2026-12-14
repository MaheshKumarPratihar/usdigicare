<section class="services" id="services" aria-labelledby="services-title">
    <h2 id="services-title">Our services</h2>
    <svg width="0" height="0" aria-hidden="true" style="position:absolute">
        <defs>
            <linearGradient id="service-shine" x2="1" y2=".6">
                <stop stop-color="white" stop-opacity=".85"/><stop offset="1" stop-color="white" stop-opacity=".1"/>
            </linearGradient>
            <linearGradient id="service-panel" x2="1" y2="1">
                <stop stop-color="var(--blue)"/><stop offset="1" stop-color="var(--navy)"/>
            </linearGradient>
            <radialGradient id="service-shadow">
                <stop stop-color="var(--blue)" stop-opacity=".24"/><stop offset="1" stop-color="var(--blue)" stop-opacity="0"/>
            </radialGradient>
            <g id="service-cube">
                <ellipse fill="url(#service-shadow)" cx="87" cy="139" rx="60" ry="31"/>
                <path d="M22 51L90 13 158 51 157 133 90 172 23 133ZM23 133L90 94 157 133M90 13V94" stroke="var(--blue)" opacity=".24" stroke-width="1.3"/>
                <path d="M69 40L124 69V132L69 103Z" fill="var(--blue)" opacity=".8"/>
                <path d="M69 40L124 69V132L69 103Z" fill="url(#service-shine)" opacity=".45"/>
                <path d="M55 47L110 77V140L55 110Z" fill="url(#service-panel)"/>
            </g>
            <g id="service-dot">
                <circle r="4.5" fill="var(--blue)" opacity=".19"/><circle cx="-1" cy="-1" r="3" fill="white"/>
            </g>
            <g id="service-glass">
                <path d="M22 51L90 90 158 51M90 90V172" stroke="white" stroke-width="1.4" opacity=".78"/>
                <use href="#service-dot" x="90" y="13"/><use href="#service-dot" x="22" y="51"/><use href="#service-dot" x="158" y="51"/>
                <use href="#service-dot" x="90" y="90"/><use href="#service-dot" x="23" y="133"/><use href="#service-dot" x="157" y="133"/><use href="#service-dot" x="90" y="172"/>
            </g>
        </defs>
    </svg>
    <div class="wrap cards">
        <?php foreach (CARDS as $key): ?>
            <a class="card" href="<?= serviceLink($key) ?>">
                <?php require APP . '/views/service-art.php'; ?>
                <?= escape(SERVICES[$key]) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
