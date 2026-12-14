<svg class="diagnostic" viewBox="0 0 560 420" width="550" height="413" fill="none" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="pc-deck">
            <stop stop-color="#cdf6f4"/><stop offset=".38" stop-color="#6ed9d8"/><stop offset="1" stop-color="#16acb6"/>
        </linearGradient>
        <linearGradient id="pc-edge">
            <stop stop-color="#218c99"/><stop offset=".34" stop-color="#6edfe2"/><stop offset=".36" stop-color="#087486"/><stop offset="1" stop-color="#024456"/>
        </linearGradient>
        <linearGradient id="pc-display" x2="1" y2="1">
            <stop stop-color="#036971"/><stop offset=".68" stop-color="#063c4c"/><stop offset="1" stop-color="#082f35"/>
        </linearGradient>
        <linearGradient id="beam" x2="0" y2="1">
            <stop stop-color="#5ce3ca" stop-opacity="0"/><stop offset="1" stop-color="#5ce3ca" stop-opacity=".48"/>
        </linearGradient>
        <radialGradient id="floor">
            <stop stop-color="#016e7d" stop-opacity=".27"/><stop offset="1" stop-color="#016e7d" stop-opacity="0"/>
        </radialGradient>
        <path id="signal" d="M22 215l35-20c23-13 9-91 35-106s20 28 39 17 10-56 34-70 27 30 40 23l24-14" pathLength="100"/>
        <path id="pc-circuit" d="M75 277L284 394Q292 398 300 394L484 316L408 269M75 277L187 214M378 183L466 134L528 169V231L487 254" pathLength="100"/>
        <path id="tile" d="M-40 0Q-40-3-36-5L-7-21Q0-25 7-21L36-5Q44 0 36 5L7 21Q0 25-7 21L-36 5Q-40 3-40 0Z"/>
        <g id="module">
            <use href="#tile" y="12" fill="url(#pc-edge)"/>
            <path d="M-40 0V12L0 33 40 12V0Z" fill="url(#pc-edge)"/>
            <use href="#tile" fill="url(#pc-deck)" stroke="white" stroke-width="1.5"/>
        </g>
        <clipPath id="screen-area"><rect x="7" y="7" width="194" height="122" rx="4"/></clipPath>
        <rect id="key" width="11" height="9" rx="1.6"/>
        <g id="key-row">
            <?php for ($key = 0; $key < 14; $key++): ?>
                <use href="#key" x="<?= $key * 13 ?>"/>
            <?php endfor; ?>
        </g>
    </defs>

    <!-- Signals travel between the three peripherals and the computer. -->
    <ellipse cx="327" cy="293" rx="198" ry="92" fill="url(#floor)"/>
    <g stroke="#99dfde" stroke-width="1.4" stroke-linecap="round">
        <use href="#signal" opacity=".45" x="14" y="9"/>
        <use href="#signal"/>
        <use href="#signal" class="trace" stroke="#0cb7ae" stroke-width="3"/>
        <use href="#pc-circuit"/>
        <use href="#pc-circuit" class="packets" stroke="#099f9d" stroke-width="3"/>
    </g>
    <g transform="translate(466 117)">
        <use href="#tile" y="21" fill="#dbf7f5" stroke="#97ded9"/>
        <g class="float">
            <use href="#module"/>
            <path d="M12 5H-11C-20 5-20-4-12-5C-11-13 6-14 8-6C18-7 21 4 12 5Z" fill="#fff"/>
            <path class="upload" d="M0 9V-6m-5 5 5-5 5 5" stroke="#006f70" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
        </g>
    </g>
    <g transform="translate(75 259)">
        <use href="#tile" y="19" fill="#dbf7f5" stroke="#97ded9"/>
        <g class="float chip">
            <use href="#module"/>
            <g transform="scale(1 .62)" stroke="#006572">
                <g class="gear">
                    <circle r="14" stroke-width="7" stroke-dasharray="6 5"/>
                    <circle r="10" stroke-width="6" fill="white"/>
                </g>
            </g>
        </g>
    </g>
    <g transform="translate(484 306)">
        <ellipse rx="39" ry="23" cy="15" fill="#daf7f5" stroke="#99dfde"/>
        <path d="M-38 0V9a38 22 0 0 0 76 0V0Z" fill="url(#pc-edge)"/>
        <ellipse rx="38" ry="22" fill="#fff" stroke="white" stroke-width="2"/>
        <g transform="scale(1 .58)">
            <circle r="29" stroke="#a8e7e2" stroke-width="17"/>
            <circle class="meter" r="29" stroke="#00979e" stroke-width="17" pathLength="100" transform="rotate(-90)"/>
        </g>
        <path d="M-8 0L-2 4 9-4" stroke="#006f70" stroke-width="3" stroke-linecap="round"/>
    </g>

    <!-- The screen and keyboard share the same hinge and horizontal axis. -->
    <path d="M176 298L384 181L498 245V252L290 369 176 305Z" fill="url(#pc-edge)"/>
    <path d="M176 298L384 181L498 245L290 362Z" fill="#9cdedf" stroke="#fff"/>
    <path d="M190 298L384 189L484 245L290 354Z" fill="#007782"/>
    <g transform="matrix(1 -.56 .18 1 152 140)">
        <rect x="-3" y="-2" width="211" height="138" rx="6" fill="#40c2ca"/>
        <rect width="208" height="136" rx="6" fill="#052c3a"/>
        <rect x="6" y="6" width="196" height="124" rx="4" fill="url(#pc-display)"/>
        <g clip-path="url(#screen-area)">
            <path d="M7 25H201" stroke="#72e4de" opacity=".4"/>
            <circle cx="16" cy="16" r="2.4" fill="var(--orange)"/><circle cx="24" cy="16" r="2.4" fill="#64f4d0"/><circle cx="32" cy="16" r="2.4" fill="#56acb1"/>
            <path d="M157 16h33" stroke="#81cec9" stroke-width="3" stroke-linecap="round"/>
            <g transform="translate(58 76)">
                <circle r="37" fill="#01374e" fill-opacity=".4" stroke="#3b989e" stroke-width="1.5"/>
                <circle class="scan-ring" r="37" pathLength="100" stroke="#61f7cc" stroke-width="4" stroke-linecap="round" transform="rotate(-90)"/>
                <path d="M0-23L19-16V-2Q19 14 0 24Q-19 14-19-2V-16Z" fill="#0ab2a0" stroke="#9dffeb" stroke-width="2"/>
                <path class="verified" d="M-9-1L-2 6 10-7" pathLength="1" stroke="white" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
            <g stroke-linecap="round" stroke-width="4" stroke="#9aeeef">
                <path d="M112 42h24m8 0h9M112 62h11m8 0h26M112 82h17m9 0h5"/>
                <path d="M112 51h76M112 71h76M112 91h76" stroke="#367986"/>
                <path class="load" pathLength="1" d="M112 51h69M112 71h53M112 91h64" stroke="#57ebc9"/>
            </g>
            <path d="M112 113h12l6-9 7 15 8-19 7 13h8l6-8 5 8h19" stroke="#64e3da" stroke-width="2" stroke-linejoin="round"/>
            <g class="sweep">
                <path d="M6 0H202V32H6Z" fill="url(#beam)"/>
                <path d="M6 32H202" stroke="#9fffee" stroke-width="2"/>
            </g>
        </g>
    </g>
    <path d="M176 276L290 340L498 223V229Q498 232 494 234L296 345Q290 349 284 345L180 287Q176 285 176 281Z" fill="url(#pc-edge)"/>
    <g transform="matrix(1 -.56 1 .56 176 276)">
        <rect width="208" height="114" rx="4" fill="url(#pc-deck)" stroke="white" stroke-width="1.2"/>
        <g transform="translate(14 12)" fill="#064157">
            <use href="#key-row"/><use href="#key-row" y="12"/><use href="#key-row" y="24"/><use href="#key-row" y="36"/>
            <use href="#key-row" y="48"/><rect x="52" y="48" width="76" height="9" rx="2"/>
            <use href="#key" x="26" y="24" class="type-key"/>
            <use href="#key" x="117" y="12" class="type-key"/>
            <use href="#key" x="78" y="36" class="type-key"/>
        </g>
        <rect x="71" y="78" width="66" height="28" rx="3" stroke="#178f9e" stroke-width="1.2" fill="white" fill-opacity=".14"/>
    </g>
</svg>
