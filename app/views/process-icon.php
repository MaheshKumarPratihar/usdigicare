<svg viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    <?php if ($index === 0): ?>
        <path d="M56 8H25q-4 0-4 4v56q0 4 4 4h39q4 0 4-4V20L56 8v9q0 3 3 3h9M29 17h17M48 33h12M48 40h12M48 47h8"/>
        <g class="search-lens">
            <path d="M37 54l15 15q3 3 6 0t0-6L43 49" fill="var(--pale)"/>
            <circle cx="27" cy="40" r="19" fill="var(--pale)"/>
            <circle cx="27" cy="40" r="15"/>
            <circle cx="27" cy="36" r="5"/>
            <path d="M17 51q1-8 10-8t10 8"/>
        </g>
    <?php elseif ($index === 1): ?>
        <rect x="14" y="12" width="48" height="60" rx="4"/>
        <path d="M53 19h3v47H20V19h3M27 12h6a5 5 0 0 1 10 0h6v9H27Z" fill="var(--pale)"/>
        <rect x="26" y="28" width="12" height="12" rx="2"/>
        <path d="M43 30h7m-7 6h7M26 47h24M26 53h18M26 59h12"/>
        <g class="approval">
            <circle cx="59" cy="59" r="12" fill="var(--pale)"/>
            <path class="write" d="M53 59l4 4 8-9" pathLength="1" stroke-width="2.8"/>
        </g>
    <?php elseif ($serviceKey === 'inventory' && $index === 2): ?>
        <rect x="10" y="13" width="60" height="42" rx="4"/>
        <path d="M32 55v10h16V55m-25 10h34M20 24h9m-9 0v7m40-7h-9m9 0v7M20 45h9m-9 0v-7m40 7h-9m9 0v-7"/>
        <path d="M28 29v11m5-11v11m6-11v11m4-11v11m7-11v11" stroke-width="3"/>
        <g class="conversation"><path d="M16 35h48" stroke="var(--orange)" stroke-width="3"/></g>
    <?php elseif ($serviceKey === 'inventory' && $index === 3): ?>
        <rect x="10" y="12" width="60" height="56" rx="5"/>
        <path d="M10 24h60M17 18h1m6 0h1m6 0h1M34 36h26M34 47h26M34 58h17"/>
        <path class="write" pathLength="1" d="M18 36l3 3 6-7m-9 15 3 3 6-7m-9 15 3 3 6-7" stroke-width="2.8"/>
    <?php elseif ($serviceKey === 'inventory'): ?>
        <rect x="18" y="7" width="46" height="66" rx="4"/>
        <path d="M12 19h11m-11 13h11m-11 13h11m-11 13h11M31 19h24M31 26h16M31 59h14M31 65h20"/>
        <g class="search-lens">
            <path d="M46 51l14 14 4-4-14-14Z" fill="var(--pale)"/>
            <circle cx="39" cy="40" r="15" fill="var(--pale)"/>
            <path d="M32 40l5 5 9-10" stroke-width="3"/>
        </g>
    <?php elseif ($index === 2): ?>
        <path d="M15 61V32q0-4 4-4h3m25 0h15q4 0 4 4v29M7 61h66l-3 6q-1 2-4 2H14q-3 0-4-2ZM35 61v3h10v-3"/>
        <path d="M20 61V51q0-5 5-7l6-3v-4m9 0v4l6 3q5 2 5 7v10M27 61v-8m17 0v8M29 42l6 6 7-6M35 48v12"/>
        <rect x="26" y="17" width="19" height="22" rx="9"/>
        <path d="M26 26q6 0 9-5 3 5 10 5m-19 0h-2v5h2m19-5h2v5h-2"/>
        <g class="conversation">
            <path d="M55 8h16q3 0 3 3v9q0 3-3 3h-8l-6 6v-6h-2q-3 0-3-3v-9q0-3 3-3Z" fill="var(--pale)"/>
            <path d="M58 16h.1m5 0h.1m5 0h.1" stroke-width="3"/>
        </g>
    <?php elseif ($index === 3): ?>
        <path d="M27 9H58q4 0 4 4v54q0 4-4 4H17q-4 0-4-4V23L27 9v11q0 3-3 3H13"/>
        <circle cx="47" cy="22" r="8"/>
        <path d="M43 28q4-6 8 0M22 35h5v5h-5zM22 46h5v5h-5zM33 37h19M33 48h14"/>
        <circle cx="47" cy="20" r="2.4"/>
        <path class="write" d="M22 62q12-19 9-4t8 0q1 7 11 2" pathLength="1"/>
        <g class="pen">
            <path d="M50 61l1-10 17-28q2-3 5-1l2 1q2 1 0 5L58 56Z" fill="var(--pale)"/>
            <path d="M51 51l7 5M65 28l7 5M63 32l7 5"/>
        </g>
    <?php else: ?>
        <g class="shake">
            <path d="M3 31l17-10 8 13-9 16-16-9ZM77 31L60 21l-8 13 9 16 16-9Z" fill="var(--pale)"/>
            <path d="M26 31q7-3 14 0m14 0-10-2q-4-1-8 3l-6 6q3 6 9 1l3-2 16 12q4 4-2 6l-12-8m10 7q1 6-5 5l-10-7m8 6q0 6-6 4l-8-5m6 4q-1 5-6 2l-13-15m38 0 2-2"/>
            <g fill="var(--pale)">
                <rect x="23" y="43" width="6" height="10" rx="3" transform="rotate(35 23 43)"/>
                <rect x="28" y="47" width="6" height="11" rx="3" transform="rotate(35 28 47)"/>
                <rect x="33" y="51" width="6" height="10" rx="3" transform="rotate(35 33 51)"/>
                <rect x="38" y="55" width="6" height="9" rx="3" transform="rotate(35 38 55)"/>
            </g>
        </g>
        <path class="rays" d="M40 17V8m-8 11-5-7m21 7 5-7" stroke="var(--orange)" stroke-width="3"/>
    <?php endif; ?>
</svg>
