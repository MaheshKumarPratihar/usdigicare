<svg class="service-art" width="180" height="188" viewBox="0 0 180 188" fill="none" aria-hidden="true" focusable="false">
    <use href="#service-cube"/>
    <g class="service-symbol" transform="matrix(1 .54 0 1 77 91)">
        <linearGradient id="shine-<?= $key ?>" x2=".95" y2=".6">
            <stop stop-color="color-mix(in srgb, currentColor 32%, white)"/>
            <stop offset="1" stop-color="currentColor"/>
        </linearGradient>
        <?php if ($key === 'support'): ?>
            <rect x="-18" y="-25" width="44" height="38" rx="2" fill="currentColor"/>
            <rect x="-20" y="-23" width="44" height="37" rx="2" fill="url(#shine-<?= $key ?>)"/>
            <path d="M-20 13H24L-1 40H-45Z" fill="currentColor"/>
            <path d="M-20 12H24L-1 38H-45Z" fill="url(#shine-<?= $key ?>)"/>
            <path d="M-20 16H16M-23 20H13M-27 24H9" stroke="var(--service-ink)" stroke-width="2.8" stroke-dasharray="3 1"/>
            <path d="M-20 28h12l-6 7h-12Z" fill="var(--service-ink)" opacity=".55"/>
        <?php elseif ($key === 'cloud'): ?>
            <path d="M-16 17C-29 17-28-4-16-5C-13-24 8-24 12-10C20-12 24-5 24 0C35 1 35 14 26 17Z" transform="translate(3 -6)" fill="url(#shine-<?= $key ?>)"/>
            <path d="M-17 18C-30 18-30-3-18-4C-14-23 6-23 10-9C18-11 22-4 22 1C33 2 33 15 24 18Z" fill="url(#shine-<?= $key ?>)" stroke="currentColor"/>
        <?php elseif ($key === 'security'): ?>
            <path d="M-12-5V-14a13 13 0 0 1 26 0v9" stroke="currentColor" stroke-width="6"/>
            <path d="M-9-5V-16a13 13 0 0 1 26 0v9" stroke="white" opacity=".55" stroke-width="3"/>
            <path d="M-19-6l7-7h36v34l-7 7Z" fill="url(#shine-<?= $key ?>)"/>
            <rect x="-19" y="-6" width="36" height="34" rx="2" fill="currentColor" stroke="white"/>
            <circle cy="7" r="3" fill="var(--service-ink)"/>
            <path d="M0 7v10" stroke="var(--service-ink)" stroke-width="3"/>
        <?php elseif ($key === 'inventory'): ?>
            <g stroke="currentColor" stroke-width="7" stroke-linecap="round">
                <path d="M9 5l15 22"/>
                <circle cx="-3" cy="-10" r="16" fill="url(#shine-<?= $key ?>)" fill-opacity=".72"/>
            </g>
            <circle cx="-5" cy="-9" r="16" stroke="white" stroke-width="1.5"/>
            <path d="M-14-9l7 6 11-14" stroke="white" stroke-width="3"/>
        <?php elseif ($key === 'equipment'): ?>
            <path d="M-5 13h12v10l8 3-5 5h-27l5-5h7Z" fill="url(#shine-<?= $key ?>)"/>
            <rect x="-20" y="-24" width="47" height="39" rx="2" fill="currentColor"/>
            <rect x="-23" y="-21" width="47" height="39" rx="2" fill="url(#shine-<?= $key ?>)" stroke="white"/>
            <path d="M-20-18H21V10H-20Z" fill="var(--service-ink)" opacity=".65"/>
            <path d="M-20-18H21L-20 10Z" fill="white" opacity=".27"/>
        <?php elseif ($key === 'server'): ?>
            <?php foreach ([-22, -5, 12] as $y): ?>
                <g transform="translate(0 <?= $y ?>)">
                    <path d="M-21 0l6-6h42V8l-6 6Z" fill="url(#shine-<?= $key ?>)"/>
                    <rect x="-21" width="42" height="14" rx="2" fill="currentColor"/>
                    <circle cx="13" cy="7" r="2" fill="var(--service-ink)"/>
                    <path d="M-16 5h16m-16 4h16" stroke="var(--service-ink)" stroke-width="1.5"/>
                </g>
            <?php endforeach; ?>
        <?php elseif ($key === 'backups'): ?>
            <path d="M-20-10h40V15a20 9 0 0 1-40 0Z" fill="currentColor"/>
            <ellipse cy="-10" rx="20" ry="9" fill="url(#shine-<?= $key ?>)"/>
            <path d="M-20 1a20 9 0 0 0 40 0M-20 12a20 9 0 0 0 40 0" stroke="white" stroke-width="2"/>
            <circle cx="14" cy="16" r="13" fill="var(--service-ink)" stroke="white" stroke-width="2"/>
            <path d="M8 16l4 4 8-9" stroke="white" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
        <?php elseif ($key === 'projects'): ?>
            <path d="M-16-22l8-8h32v49l-8 8Z" fill="url(#shine-<?= $key ?>)"/>
            <path d="M-12-26h32v49" stroke="var(--service-ink)" stroke-width="1.4"/>
            <path d="M-16-22h32v49h-32Z" fill="currentColor" stroke="white"/>
            <path d="M-11-15H7M-11-7H11m-22 5h22M-11 3H4m-15 9H8m-19 5H1" stroke="var(--service-ink)" stroke-width="1.7"/>
        <?php endif; ?>
    </g>
    <use href="#service-glass"/>
</svg>
