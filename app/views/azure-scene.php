<svg class="diagnostic azure-scene" viewBox="0 0 560 430" width="550" height="422" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    <?php require APP . '/views/scene-platform.php'; ?>
    <defs>
        <path id="az-cloud" d="M56 159C-3 159-9 68 51 65C61-3 151-11 173 51C208 28 246 58 242 87C290 99 278 159 238 159Z"/>
        <g id="az-block">
            <path d="M-25 0V29L0 43 25 29V0" fill="url(#deep)"/>
            <path d="M0 14V43L25 29V0Z" fill="url(#bright)"/>
            <path d="M0-14 25 0 0 14-25 0Z" fill="url(#top-light)" stroke="#ddfffd" stroke-width="1.5"/>
            <path d="M0-7 12 0 0 7-12 0Z" fill="#009b99" opacity=".56"/>
        </g>
        <path id="az-route" d="M84 234V125Q84 102 106 102H450Q470 102 470 122V211" pathLength="100"/>
        <linearGradient id="az-beam" x2="0" y2="1">
            <stop stop-color="#4be7d4" stop-opacity=".85"/><stop offset="1" stop-color="#47e3d3" stop-opacity=".05"/>
        </linearGradient>
    </defs>
    <use href="#az-route" stroke="#81dcd6" stroke-dasharray="4 5"/>
    <use href="#az-route" class="trace" stroke="#009899" stroke-linecap="round" stroke-width="4"/>
    <ellipse cx="273" cy="248" rx="120" ry="40" fill="url(#shadow)"/>
    <ellipse cx="273" cy="248" rx="88" ry="30" fill="#068d8b" stroke="white" stroke-width="2"/>
    <ellipse cx="273" cy="248" rx="67" ry="22" stroke="#69f0dc" stroke-width="2"/>
    <ellipse class="az-wave" cx="273" cy="248" rx="56" ry="19" stroke="#d7fffb" stroke-width="3"/>
    <path d="M226 130H320L339 248Q273 289 207 248Z" fill="url(#az-beam)"/>
    <g class="float">
        <g transform="translate(122 53) skewY(-9)">
            <use href="#az-cloud" fill="url(#top-light)"/>
            <use href="#az-cloud" x="12" y="6" fill="url(#top-light)"/>
            <use href="#az-cloud" x="24" y="12" fill="url(#bright)" stroke="#bcfff9" stroke-width="2"/>
            <g stroke="white" stroke-width="5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M154 65 185 82 154 99 123 82Z M123 82v35l31 17 31-17V82M154 99v35"/>
                <path d="M136 75l31 17v16" opacity=".58"/>
            </g>
        </g>
    </g>
    <g transform="translate(273 222)">
        <g class="az-transfer"><use href="#az-block"/></g>
    </g>
    <!-- Small server, database and a front group of virtual machines. -->
    <?php for ($row = 0; $row < 3; $row++): ?>
        <g transform="translate(84 <?= 249 - $row * 28 ?>)">
            <path d="M-45-24L0 0 45-24V0L0 25-45 0Z" fill="url(#deep)"/>
            <path d="M0 0L45-24V0L0 25Z" fill="url(#bright)"/>
            <path d="M-45-24L0-49 45-24 0 1Z" fill="url(#top-light)" stroke="white"/>
            <path d="M-38-8l20 11" stroke="#003645" stroke-width="4"/>
            <circle class="az-led" style="--row:<?= $row ?>" cx="-9" cy="8" r="3" fill="#ffb46b"/>
        </g>
    <?php endfor; ?>
    <g transform="translate(467 227)">
        <path d="M-37-64H37V0a37 16 0 0 1-74 0Z" fill="url(#edge)"/>
        <ellipse cy="-64" rx="37" ry="16" fill="url(#top-light)" stroke="white" stroke-width="2"/>
        <path d="M-37-43a37 16 0 0 0 74 0M-37-22a37 16 0 0 0 74 0" stroke="#d3fff6" stroke-width="2"/>
        <circle cx="23" cy="-1" r="20" fill="#005963" stroke="white" stroke-width="2"/>
        <path class="verified" d="M13-1l7 7 13-15" pathLength="1" stroke="#ffb46b" stroke-linecap="round" stroke-linejoin="round" stroke-width="5"/>
    </g>
    <g transform="translate(294 340) scale(.8)">
        <use href="#az-block" x="-29"/><use href="#az-block" x="29"/>
        <use href="#az-block" y="32"/><use href="#az-block" y="-32"/>
    </g>
</svg>
