<svg class="diagnostic cloud-scene" viewBox="0 0 560 430" width="550" height="422" fill="none" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <?php require APP . '/views/scene-platform.php'; ?>
    <defs>
        <path id="cloud-body" d="M62 186C-9 186-15 80 46 72C58-18 177-29 195 61C274 36 300 186 216 186Z"/>
    </defs>
    <ellipse cx="273" cy="252" rx="116" ry="47" fill="url(#shadow)"/>
    <g class="float">
        <g transform="translate(122 102) skewY(-14)">
            <use href="#cloud-body" fill="url(#top-light)"/>
            <use href="#cloud-body" x="14" y="7" fill="url(#top-light)"/>
            <use href="#cloud-body" x="27" y="14" fill="url(#bright)" stroke="#bffff6" stroke-width="2"/>
            <g transform="translate(160 121)">
                <g class="sync-ring" stroke="#fff" stroke-width="10" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M-44-8A45 45 0 0 1 38-23l-1-20M38-23l-21 2"/>
                    <path d="M44 8A45 45 0 0 1-38 23l1 20M-38 23l21-2" stroke="#a9fff1"/>
                </g>
            </g>
        </g>
    </g>
    <g transform="translate(32 175) skewY(28)">
        <g class="mail-rise">
            <rect x="6" y="-4" width="97" height="66" rx="6" fill="url(#deep)"/>
            <rect width="97" height="66" rx="6" fill="url(#bright)"/>
            <path d="M2 62l46-39 47 39q0 4-6 4H8q-6 0-6-4" fill="url(#top-light)"/>
            <path d="M0 5Q0 0 6 0H91Q97 0 97 5L53 40Q48 44 43 40Z" fill="url(#glass)" stroke="#7aded4"/>
        </g>
    </g>
    <g transform="translate(420 152) skewY(-29)">
        <g class="file-rise">
            <rect x="-8" y="-14" width="75" height="106" rx="6" fill="url(#bright)"/>
            <path d="M2 2H50L76 28V106H2Z" fill="url(#glass)" stroke="#06969a" stroke-width="2"/>
            <path d="M50 2V28H76" fill="url(#top-light)" stroke="#06969a" stroke-width="2"/>
            <path d="M15 43H61M15 54H48" stroke="#3fa8ab" stroke-width="4" stroke-linecap="round"/>
            <path d="M19 93V76M38 93V66M57 93V71" stroke="#038180" stroke-width="10"/>
        </g>
    </g>
    <use href="#pad" transform="translate(293 365) scale(.81)"/>
    <g transform="translate(257 292) skewY(25)">
        <rect x="6" y="-4" width="76" height="64" rx="6" fill="#055369"/>
        <rect width="76" height="64" rx="6" fill="url(#glass)" stroke="#00a0a4"/>
        <path d="M0 18V6Q0 0 6 0H70Q76 0 76 6V18" fill="#ffb46b"/>
        <path d="M16-5V8M60-5V8" stroke="#00546b" stroke-width="6" stroke-linecap="round"/>
        <path d="M12 33H66M12 48H47" stroke="#45b9b5" stroke-width="8" stroke-dasharray="10 10"/>
        <path d="M52 47l6 6 10-13" class="verified" pathLength="1" stroke="#007370" stroke-width="4" stroke-linecap="round"/>
    </g>
</svg>
