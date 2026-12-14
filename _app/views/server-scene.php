<svg class="diagnostic server-scene" viewBox="0 0 560 440" width="550" height="432" fill="none" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="sv-top" x2="1" y2=".6">
            <stop stop-color="#ecfffd"/><stop offset=".48" stop-color="#9cf4e6"/><stop offset="1" stop-color="#38c5bf"/>
        </linearGradient>
        <linearGradient id="sv-side" x2=".95" y2=".5">
            <stop stop-color="#0e979a"/><stop offset="1" stop-color="#035361"/>
        </linearGradient>
        <linearGradient id="sv-face" x2=".8" y2="1">
            <stop stop-color="#0b6978"/><stop offset="1" stop-color="#062c3c"/>
        </linearGradient>
        <linearGradient id="sv-disk">
            <stop stop-color="#20bab7"/><stop offset=".25" stop-color="#50daca"/><stop offset=".8" stop-color="#007584"/><stop offset="1" stop-color="#064553"/>
        </linearGradient>
        <radialGradient id="sv-shadow"><stop stop-color="#006b73" stop-opacity=".25"/><stop offset="1" stop-color="#006b73" stop-opacity="0"/></radialGradient>
        <path id="sv-net" pathLength="100" d="M92 295L273 397Q280 401 287 397L461 299M92 295L266 196L461 299M279 325V397M360 242L461 184V143"/>
        <path id="sv-pulse" pathLength="100" d="M19 219L49 202C70 190 59 141 75 132S92 151 107 142 122 73 139 63 154 94 171 85L192 73"/>
        <g id="sv-tray">
            <rect width="108" height="32" rx="4" fill="#041e2a" stroke="#1b8390"/>
            <rect x="2" y="1" width="104" height="28" rx="3" fill="url(#sv-face)"/>
            <path d="M10 10h52m-52 5h52m-52 5h52" stroke="#042c3a" stroke-width="2.8" stroke-linecap="round"/>
            <circle cx="83" cy="15" r="3" fill="#64f9d2"/>
            <circle cx="95" cy="15" r="3" fill="#ffb46b"/>
        </g>
        <g id="sv-layer">
            <path d="M-43 0v19a43 20 0 0 0 86 0V0" fill="url(#sv-disk)"/>
            <ellipse rx="43" ry="20" fill="url(#sv-top)" stroke="#efffff" stroke-width="2"/>
            <path d="M-32 19l9 3" stroke="#e1fff6" stroke-width="3" stroke-linecap="round"/>
        </g>
        <path id="sv-cloud" d="M4 3C-18 4-24-29 1-37C-2-58 17-70 31-63C45-111 100-109 102-63C132-69 138 2 103 3Z"/>
    </defs>
    <ellipse cx="273" cy="308" rx="220" ry="86" fill="url(#sv-shadow)"/>
    <g stroke="#91dcd9" stroke-width="1.5" stroke-linecap="round">
        <use href="#sv-pulse" opacity=".45" x="12" y="7"/>
        <use href="#sv-pulse"/>
        <use href="#sv-pulse" class="trace" stroke="#079893" stroke-width="3.5"/>
        <use href="#sv-net"/>
        <use href="#sv-net" class="packets" stroke="#009993" stroke-width="4"/>
    </g>
    <!-- Isometric rack with independently polled drive bays. -->
    <path d="M147 281L278 208 408 281V294L278 368 147 294Z" fill="url(#sv-side)"/>
    <path d="M147 281L278 208 408 281 278 355Z" fill="url(#sv-top)" stroke="#bafbf3" stroke-width="2"/>
    <path d="M161 275L278 341 394 275V90L161 90Z" fill="url(#sv-side)"/>
    <g transform="matrix(1 .56 0 1 161 90)">
        <rect width="117" height="185" fill="url(#sv-face)"/>
        <?php for ($bay=0; $bay<5; $bay++): ?>
            <g transform="translate(5 <?= 6 + 35 * $bay ?>)">
                <use href="#sv-tray"/>
                <rect class="bay-light" style="--bay: <?= $bay ?>" width="108" height="32" rx="4" stroke="#7fffe8" stroke-width="2" fill="#5cfbd8" fill-opacity=".12"/>
            </g>
        <?php endfor; ?>
    </g>
    <g transform="matrix(1 -.56 0 1 278 155.52)">
        <rect x="10" y="10" width="96" height="164" rx="5" stroke="#51d3cc" stroke-opacity=".6"/>
        <path d="M25 35H90M25 43H90M25 51H90M25 59H90" stroke="#004753" stroke-width="4" stroke-linecap="round"/>
        <path d="M58 84l28 11v17q0 26-28 42-28-16-28-42V95Z" fill="#034452" stroke="#75f7d8" stroke-width="2.5"/>
        <path class="verified" d="M44 117l10 10 18-21" stroke="#9cffe2" stroke-width="5" pathLength="1" stroke-linecap="round" stroke-linejoin="round"/>
    </g>
    <path d="M161 90L277 25 394 90 278 156Z" fill="url(#sv-top)" stroke="#c9fcf2" stroke-width="2"/>
    <g transform="matrix(1 .56 -1 .56 278 47)">
        <rect width="76" height="76" rx="8" fill="#179f9f"/>
        <rect x="5" y="5" width="66" height="66" rx="6" fill="url(#sv-face)" stroke="white"/>
        <path d="M10 40h14l8-21 11 38 7-17h16" stroke="#63ffe0" stroke-width="4" stroke-linejoin="round"/>
    </g>
    <g transform="translate(92 187)">
        <use href="#sv-layer" y="67"/><use href="#sv-layer" y="44"/><use href="#sv-layer" y="21"/>
        <g class="float">
            <use href="#sv-layer"/>
            <ellipse rx="29" ry="12" fill="none" stroke="#088f91" stroke-width="2"/>
            <ellipse rx="12" ry="5" fill="#fff"/>
        </g>
    </g>
    <g transform="translate(461 125) scale(1 .56)">
        <circle r="33" cy="15" fill="url(#sv-side)"/>
        <circle r="33" fill="white" stroke="#a1e2de"/>
        <circle r="25" stroke="#c9f3eb" stroke-width="12"/>
        <circle class="meter" r="25" stroke="#06aaa5" stroke-width="12" pathLength="100" transform="rotate(-90)"/>
    </g>
    <path d="M384 315L478 262 531 291 437 345Z" fill="#d9f9f6" stroke="#72cfc7" stroke-width="2"/>
    <g transform="matrix(.92 -.516 0 1 411 324)">
        <g class="float chip">
            <use href="#sv-cloud" x="-14" y="-13" fill="#86e4dc"/>
            <use href="#sv-cloud" x="-7" y="-6" fill="#19b9b1"/>
            <use href="#sv-cloud" fill="url(#sv-side)" stroke="#65d6cd" stroke-width="1.5"/>
            <path class="upload" d="M56-19V-65m-17 18 17-18 17 18" stroke="white" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
        </g>
    </g>
</svg>
