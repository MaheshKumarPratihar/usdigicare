<svg class="diagnostic inventory-scene" viewBox="0 0 560 430" width="550" height="422" fill="none" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <?php require APP . '/views/scene-platform.php'; ?>
    <!-- Workstation and storage appliances -->
    <g transform="translate(82 258) skewY(29)">
        <path d="M-24 0H24L15-9H-15Z" fill="#087783"/>
        <path d="M-8-30H8V-6H-8Z" fill="url(#glass)"/>
        <rect x="-45" y="-89" width="90" height="67" rx="5" fill="#014858"/>
        <rect x="-49" y="-86" width="90" height="67" rx="5" fill="url(#glass)" stroke="#0f99a1"/>
        <path d="M-44-81H36V-30H-44Z" fill="url(#deep)"/>
        <path d="M-33-45v-13m14 13v-24m14 24v-17m14 17v-23m14 23v-30" pathLength="1" class="load" stroke="#69f0dc" stroke-width="7"/>
    </g>
    <?php for ($n=0; $n<3; ++$n): ?>
        <g transform="translate(466 <?= 232 - 29*$n ?>)">
            <path d="M-46-24L0 0 46-24V0L0 25-46 0Z" fill="url(#deep)"/>
            <path d="M0 0L46-24V0L0 25Z" fill="url(#bright)"/>
            <path d="M-46-24L0-49 46-24 0 1Z" fill="url(#top-light)" stroke="white"/>
            <path d="M-40-9l22 12" stroke="#032f39" stroke-width="4"/>
            <circle cx="-9" cy="8" r="3" fill="#ffb46b"/>
        </g>
    <?php endfor; ?>
    <!-- A tilted asset register with sequential check marks -->
    <g transform="matrix(.95 .39 -.08 1 199 29)">
        <rect x="11" y="-8" width="172" height="220" rx="13" fill="url(#bright)"/>
        <rect width="172" height="220" rx="13" fill="url(#deep)" stroke="#4bc8ce" stroke-width="2"/>
        <rect x="12" y="12" width="148" height="196" rx="5" fill="url(#glass)"/>
        <path d="M52 3H73a13 13 0 0 1 26 0H120V24H52Z" fill="url(#top-light)" stroke="#059494" stroke-width="2"/>
        <circle cx="86" cy="2" r="5" fill="#074654"/>
        <?php for ($n=0; $n<3; ++$n): ?>
        <g transform="translate(28 <?= 42+$n*40 ?>)">
            <rect width="24" height="24" rx="5" stroke="#49bdb6" stroke-width="2"/>
            <path d="M5 11l6 6L23 2" class="asset-check" style="--row:<?= $n ?>" stroke="#007674" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" pathLength="1"/>
            <path d="M38 5H112M38 16H86" stroke="#63b3b4" stroke-width="5" stroke-linecap="round"/>
        </g>
        <?php endfor; ?>
        <path d="M28 166h115" stroke="#7ababc"/>
        <path d="M28 184h110" stroke="#075968" stroke-width="17" stroke-dasharray="2 2 4 3 1 2 3 1 1 4"/>
    </g>
    <g class="asset-lens">
        <path d="M368 259l57 56" stroke="#034556" stroke-width="26" stroke-linecap="round"/>
        <path d="M367 256l57 56" stroke="url(#bright)" stroke-width="18" stroke-linecap="round"/>
        <circle cx="333" cy="221" r="56" fill="#85ffee" fill-opacity=".29" stroke="#034455" stroke-width="14"/>
        <circle cx="338" cy="218" r="56" stroke="url(#top-light)" stroke-width="10"/>
        <path d="M303 214q1-21 25-30" stroke="white" stroke-opacity=".86" stroke-width="6" stroke-linecap="round"/>
    </g>
</svg>
