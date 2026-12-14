<svg class="diagnostic network-scene" viewBox="0 0 560 430" width="550" height="422" fill="none" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="net-cap" x2="1" y2=".6">
            <stop stop-color="#f0fffd"/><stop offset=".48" stop-color="#92eee2"/><stop offset="1" stop-color="#27b6b9"/>
        </linearGradient>
        <linearGradient id="net-face" x2=".95" y2=".3">
            <stop stop-color="#087e87"/><stop offset="1" stop-color="#033948"/>
        </linearGradient>
        <linearGradient id="net-side" x2="1" y2=".4">
            <stop stop-color="#085868"/><stop offset="1" stop-color="#0ea8aa"/>
        </linearGradient>
        <linearGradient id="net-metal">
            <stop stop-color="#248e9a"/><stop offset=".48" stop-color="#73ded8"/>
            <stop offset=".51" stop-color="#026172"/><stop offset="1" stop-color="#00abaa"/>
        </linearGradient>
        <radialGradient id="net-shade">
            <stop stop-color="#036971" stop-opacity=".29"/><stop offset="1" stop-color="#089e9f" stop-opacity="0"/>
        </radialGradient>
        <path id="net-tracks" pathLength="100" d="M75 241L264 135Q280 126 296 135L485 241Q497 248 485 255L295 362Q279 371 265 363L75 256Q63 249 75 241Z"/>
        <path id="net-links" pathLength="100" d="M84 240L148 276L270 207L390 275L476 227M280 383L211 344L319 283M416 149L334 195"/>
        <path id="net-wave" pathLength="100" d="M26 160L56 143C73 133 65 91 80 82S97 112 112 104 131 54 144 47 157 74 164 70L185 58"/>
        <g id="net-base">
            <ellipse cy="17" rx="72" ry="33" fill="url(#net-shade)"/>
            <path d="M-55 0V10Q-55 14-50 17L-6 42Q0 45 6 42L50 17Q55 14 55 10V0Z" fill="url(#net-metal)"/>
            <path d="M-50-6L-7-30Q0-34 7-30L50-6Q60 0 50 6L7 30Q0 34-7 30L-50 6Q-60 0-50-6Z" fill="url(#net-cap)" stroke="#fff" stroke-width="1.5"/>
        </g>
        <g id="net-unit">
            <path d="M-104 0V29L0 87V58Z" fill="url(#net-face)"/>
            <path d="M104 0V29L0 87V58Z" fill="url(#net-side)"/>
            <path d="M-104 0L0-58 104 0 0 58Z" fill="url(#net-cap)" stroke="#cffffb" stroke-width="1.5"/>
            <g transform="matrix(1 .558 0 1 -104 0)">
                <?php for ($port = 0; $port < 6; $port++): ?>
                    <rect x="<?= 8 + $port * 14 ?>" y="10" width="10" height="11" rx="1" fill="#021e2c" stroke="#52bcbf"/>
                    <path d="M<?= 11 + $port * 14 ?> 18h4" stroke="#a1d7d1" stroke-width="1.4"/>
                <?php endfor; ?>
                <circle cx="96" cy="14" r="2.7" fill="#ffb46b"/>
            </g>
            <path d="M16 62l69-39M16 68l69-39" stroke="#03485b" stroke-width="2.5" stroke-linecap="round"/>
        </g>
    </defs>
    <!-- Independent paths keep the links visible between the devices. -->
    <ellipse cx="273" cy="269" rx="189" ry="87" fill="url(#net-shade)"/>
    <g stroke="#86d8d6" stroke-width="1.6" stroke-linecap="round">
        <use href="#net-wave" x="10" y="7" opacity=".47"/>
        <use href="#net-wave"/>
        <use href="#net-wave" class="trace" stroke="#01a29e" stroke-width="3"/>
        <use href="#net-tracks" opacity=".7"/>
        <use href="#net-links"/>
        <use href="#net-tracks" class="packets" stroke="#009998" stroke-width="4"/>
        <use href="#net-links" class="packets reverse" stroke="#05b8ac" stroke-width="4"/>
    </g>
    <!-- The remote office and two endpoint devices. -->
    <g transform="translate(417 142)">
        <use href="#net-base"/>
        <?php for ($level = 0; $level < 5; $level++): ?>
            <g transform="translate(0 <?= -7 - 17 * $level ?>) scale(.75)">
                <use href="#net-base"/>
                <path d="M10 31l9-5" stroke="#93ffe8" stroke-width="3" stroke-linecap="round"/>
            </g>
        <?php endfor; ?>
        <path d="M-20-75L0-86 20-75 0-64Z" fill="#098d98"/>
    </g>
    <g transform="translate(81 228)">
        <use href="#net-base"/>
        <g class="float">
            <path d="M-40-7L10-35 42-17-8 12Z" fill="url(#net-metal)"/>
            <path d="M-40-11L10-39 42-21-8 8Z" fill="#e1fffc"/>
            <path d="M-32-11L9-34 26-24-15-1Z" fill="#0898a2"/>
            <g transform="matrix(1 -.56 .14 1 -46 -54)">
                <rect width="50" height="43" rx="3" fill="#063e4d"/>
                <rect x="3" y="3" width="44" height="36" rx="2" fill="url(#net-side)"/>
                <path d="M7 22h7l4-9 7 16 6-12 3 5h8" stroke="#91ffdf" stroke-width="2.3" stroke-linejoin="round"/>
            </g>
        </g>
    </g>
    <g transform="translate(473 247)">
        <use href="#net-base"/>
        <g class="float chip">
            <g transform="skewY(-20)">
                <path d="M-7-77L24-65V-39Q24-16-7-3Q-38-16-38-39V-65Z" fill="#036171"/>
                <path d="M1-72L32-60V-34Q32-11 1 2Q-30-11-30-34V-60Z" fill="url(#net-cap)" stroke="#008787" stroke-width="2"/>
                <path class="verified" d="M-12-36L-3-26 15-46" pathLength="1" stroke="#02515f" stroke-linecap="round" stroke-linejoin="round" stroke-width="5"/>
            </g>
        </g>
    </g>
    <!-- Three switches share the same port geometry. -->
    <g transform="translate(272 216)">
        <?php for ($layer = 0; $layer < 3; $layer++): ?>
            <g transform="translate(0 <?= -39 * $layer ?>)">
                <use href="#net-unit"/>
                <g transform="matrix(1 .558 0 1 -104 0)">
                    <?php for ($led = 0; $led < 6; $led++): ?>
                        <circle class="port-light" style="--port: <?= ($layer * 2 + $led) % 6 ?>" cx="<?= 13 + 14 * $led ?>" cy="5.5" r="2.1" fill="#8bffce"/>
                    <?php endfor; ?>
                </g>
            </g>
        <?php endfor; ?>
        <path d="M-60-78L0-112 60-78 0-44Z" fill="url(#net-face)" stroke="white" stroke-width="1.8"/>
        <ellipse cy="-78" rx="26" ry="14" fill="#05b9ac"/>
        <ellipse cy="-78" rx="14" ry="7" fill="#aaffed"/>
        <ellipse class="net-ping" cy="-78" rx="28" ry="15" stroke="#75fbe1" stroke-width="2"/>
    </g>
    <g transform="translate(272 111)" stroke="url(#net-side)" stroke-width="10" stroke-linecap="round">
        <circle r="7" fill="#007782" stroke="none"/>
        <path class="radio" d="M-17-18Q0-33 17-18"/>
        <path class="radio" d="M-34-35Q0-64 34-35"/>
        <path class="radio" d="M-51-52Q0-95 51-52"/>
    </g>
    <g transform="translate(282 362)">
        <use href="#net-base"/>
        <g transform="matrix(1 .56 -1 .56 0 0)">
            <rect x="-28" y="-19" width="56" height="38" rx="5" fill="#054b5c"/>
            <rect x="-24" y="-15" width="42" height="30" rx="2" fill="#1bbab0"/>
            <path d="M-17 0l8 7L8-8" stroke="white" stroke-width="3" stroke-linecap="round"/>
            <circle cx="23" cy="0" r="2" fill="#69efda"/>
        </g>
    </g>
</svg>
