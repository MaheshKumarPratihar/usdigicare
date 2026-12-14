<?php
// The screen and computer base share a hinge at (298,270). The keyboard
// and all component positions use the same 420 × 260 top-down coordinates.
$keys = [
    [24,24,24,24,24,24,24,24,24,24,24,24,24,44],
    [36,24,24,24,24,24,24,24,24,24,24,24,24,32],
    [42,24,24,24,24,24,24,24,24,24,24,24,24,26],
    [49,24,24,24,24,24,24,24,24,24,24,24,47],
    [60,24,24,24,24,24,24,24,24,24,24,64],
    [27,27,27,27,130,27,27,27,27,27],
];
$circuits = [
    'M-130 422H19L71 390H144', 'M-90 464H39L102 425H202', 'M-40 500H115L188 455H354',
    'M28 310H125L171 337H316', 'M-60 291H135L186 322H302', 'M-60 284H138L170 302H208',
    'M586 417H760L813 386H1010', 'M478 451H718L756 474H980','M610 367H855L896 343H1030',
    'M420 470H639L695 504H964', 'M582 444H731L769 467H944', 'M94 520H216L272 487H420',
];
$tracks = [
    'M169 66H124L102 44H55','M168 73H118L96 51H48','M165 81H116L94 59H34',
    'M167 90H101L83 108H32','M167 98H111L90 119H44', 'M169 106H119L95 130H62',
    'M178 117V124L150 152H127','M188 120V134L156 166H98',
    'M199 117V147L174 172H104','M208 117V161L189 180H137',
    'M187 58V38L169 20H80','M195 58V34L175 14H73','M205 58V11',
];
?>
<div class="workbench" aria-hidden="true">
<svg viewBox="0 0 880 540" xmlns="http://www.w3.org/2000/svg" fill="none" stroke-linejoin="round" stroke-linecap="round">
    <defs>
        <linearGradient id="frame" x2=".28" y2="1">
            <stop stop-color="#f8ffff"/><stop offset=".04" stop-color="#8ff1ff"/>
            <stop offset=".25" stop-color="#618dec"/><stop offset=".51" stop-color="#2441a4"/>
            <stop offset=".86" stop-color="#122466"/><stop offset="1" stop-color="#6fbaff"/>
        </linearGradient>
        <linearGradient id="hero-edge">
            <stop stop-color="#5172cc"/><stop offset=".015" stop-color="#cafaff"/>
            <stop offset=".08" stop-color="#527edc"/><stop offset=".39" stop-color="#203e99"/>
            <stop offset=".64" stop-color="#6097ff"/><stop offset=".68" stop-color="#e7feff"/>
            <stop offset=".7" stop-color="#345fca"/><stop offset=".78" stop-color="#122053"/>
            <stop offset=".985" stop-color="#244bb2"/><stop offset="1" stop-color="#88f7ff"/>
        </linearGradient>
        <linearGradient id="display" x2="1" y2=".76">
            <stop stop-color="#1148a5"/><stop offset=".45" stop-color="#081d59"/>
            <stop offset="1" stop-color="#18114d"/>
        </linearGradient>
        <linearGradient id="board" x2=".8" y2=".92">
            <stop stop-color="#266bca"/><stop offset=".22" stop-color="#103888"/>
            <stop offset=".65" stop-color="#071e54"/><stop offset="1" stop-color="#220f61"/>
        </linearGradient>
        <linearGradient id="deck" x2=".7" y2="1">
            <stop stop-color="#82ddff"/><stop offset=".4" stop-color="#6096f9"/>
            <stop offset=".82" stop-color="#4263d8"/><stop offset="1" stop-color="#272891"/>
        </linearGradient>
        <linearGradient id="tool" x1="0" x2="0" y2="1">
            <stop stop-color="#8ecaff"/><stop offset=".18" stop-color="#ffffff"/>
            <stop offset=".32" stop-color="#b5ecff"/><stop offset=".56" stop-color="#5992eb"/>
            <stop offset=".8" stop-color="#2841a4"/><stop offset="1" stop-color="#0d1d60"/>
        </linearGradient>
        <linearGradient id="handle" x1="0" x2="0" y2="1">
            <stop stop-color="#ffd9a8"/><stop offset=".22" stop-color="#ffab51"/>
            <stop offset=".56" stop-color="#ff713c"/><stop offset=".88" stop-color="#c03945"/>
            <stop offset="1" stop-color="#691b53"/>
        </linearGradient>
        <linearGradient id="hero-glass" x2=".77" y2="1">
            <stop stop-color="#dfffff"/><stop offset=".21" stop-color="#47edff"/>
            <stop offset=".6" stop-color="#0092ff"/><stop offset="1" stop-color="#6752ff"/>
        </linearGradient>
        <linearGradient id="wand">
            <stop stop-color="#1bffff" stop-opacity="0"/><stop offset="1" stop-color="#6effff" stop-opacity=".85"/>
        </linearGradient>
        <radialGradient id="aura">
            <stop stop-color="#00daff" stop-opacity=".95"/><stop offset=".39" stop-color="#0576ff" stop-opacity=".55"/>
            <stop offset="1" stop-color="#2447ff" stop-opacity="0"/>
        </radialGradient>
        <radialGradient id="violet">
            <stop stop-color="#cdbbff"/><stop offset=".15" stop-color="#925dff"/>
            <stop offset="1" stop-color="#4224fa" stop-opacity="0"/>
        </radialGradient>
        <pattern id="grid" width="21" height="21" patternUnits="userSpaceOnUse">
            <path d="M21 0H0V21" stroke="#77caff" stroke-width=".6" opacity=".23"/>
            <circle r="1.3" fill="#87eaff" opacity=".35"/>
        </pattern>
        <pattern id="pins" width="6" height="7" patternUnits="userSpaceOnUse">
            <path d="M1 0V7" stroke="#ffe0a2" stroke-width="2.8"/>
        </pattern>
        <pattern id="vents" width="5" height="7" patternUnits="userSpaceOnUse">
            <path d="M1 0v7" stroke="#00092f" stroke-width="2.8"/>
        </pattern>
        <filter id="soft" x="-80%" y="-80%" width="260%" height="260%" color-interpolation-filters="sRGB">
            <feGaussianBlur stdDeviation="4"/>
        </filter>
        <g id="cooler">
            <circle r="47" fill="#030f33" stroke="#437dd8" stroke-width="2"/>
            <circle r="43" stroke="#36c8ff" stroke-opacity=".5" stroke-dasharray="2 3"/>
            <circle r="40" fill="url(#aura)"/>
            <g class="turbine">
                <?php for ($blade = 0; $blade < 20; $blade++): ?>
                    <path transform="rotate(<?= $blade * 18 ?>)" d="M-3-10Q-4-25 12-38L2-40Q-11-28-5-9Z" fill="url(#frame)" stroke="#59c6ff" stroke-width=".55"/>
                <?php endfor; ?>
            </g>
            <circle r="11" fill="url(#tool)" stroke="#9ef7ff"/>
            <circle r="6" fill="#112557" stroke="#277ddd"/>
            <circle r="2" fill="#7fffff"/>
        </g>
        <g id="trace">
            <?php foreach ($tracks as $track): ?>
                <path d="<?= $track ?>" stroke="#378ff1" stroke-width="1.4"/>
            <?php endforeach; ?>
            <path class="current" d="<?= implode(' ', $tracks) ?>" stroke="#80ffff" stroke-width="2" stroke-dasharray="18 141"/>
        </g>
        <g id="ram">
            <rect width="124" height="31" rx="4" fill="#15648c" stroke="#39cce5"/>
            <rect x="7" y="26" width="110" height="5" fill="url(#pins)"/>
            <?php for ($i = 0; $i < 6; $i++): ?>
                <rect x="<?= 8 + 18 * $i ?>" y="5" width="16" height="17" rx="2" fill="#040f39" stroke="#4aaaea"/>
            <?php endfor; ?>
        </g>
        <path id="shield" d="M0-46Q19-33 42-31V-4Q42 29 0 51Q-42 29-42-4V-31Q-18-33 0-46Z"/>
        <path id="pulse" d="M0 0h18l6-9 7 28 9-45 8 26h12l6-5 5 5h14"/>
        <path id="spanner" fill-rule="evenodd" d="M-16-3a17 17 0 0 1 32-5l94-4q14-21 36-10l-23 13v18l23 13q-22 11-36-10L16 8A17 17 0 0 1-16-3ZM-10 0l5 8H5l5-8-5-8H-5Z"/>
        <clipPath id="restore">
            <rect class="wipe" x="-422" y="-2" width="422" height="264"/>
        </clipPath>
    </defs>

    <!-- Light trails are deliberately wider than the view box. -->
    <ellipse cx="451" cy="320" rx="530" ry="260" fill="url(#aura)" opacity=".42"/>
    <g stroke="#4097ff" stroke-width="1.2" opacity=".6">
        <?php foreach ($circuits as $wire): ?>
            <path d="<?= $wire ?>"/>
        <?php endforeach; ?>
    </g>
    <g class="signals" stroke="#80f6ff" stroke-width="2" stroke-dasharray="35 380">
        <path d="<?= implode(' ', $circuits) ?>"/>
    </g>
    <?php foreach ([[19,422],[142,366],[125,310],[208,302],[115,500],[788,386],[756,474],[639,470],[731,444],[855,367],[94,520],[132,426]] as [$x, $y]): ?>
        <g transform="translate(<?= $x ?> <?= $y ?>)">
            <ellipse rx="25" ry="12" fill="url(#aura)"/>
            <ellipse rx="5" ry="2.6" fill="#bcfcff" stroke="#38dfff"/>
        </g>
    <?php endforeach; ?>
    <ellipse cx="406" cy="415" rx="340" ry="72" fill="#01082b" opacity=".8" filter="url(#soft)"/>
    <ellipse cx="478" cy="483" rx="191" ry="54" fill="url(#violet)" opacity=".58"/>
    <ellipse cx="280" cy="432" rx="266" ry="52" fill="url(#aura)" opacity=".57" transform="rotate(12 280 432)"/>

    <!-- Anodised display frame, camera and health monitor -->
    <g transform="matrix(1 .214 -.16 1 338 20)">
        <rect x="5" y="-3" width="423" height="252" rx="14" fill="url(#frame)" stroke="#7abaff"/>
        <rect width="420" height="250" rx="13" fill="#040c31" stroke="#bce9ff" stroke-width="2"/>
        <rect x="10" y="12" width="400" height="223" rx="6" fill="url(#display)" stroke="#2978db"/>
        <rect x="10" y="12" width="400" height="223" rx="6" fill="url(#grid)"/>
        <circle cx="210" cy="6" r="2.2" fill="#4766a0"/>
        <circle cx="210" cy="6" r=".9" fill="#98edff"/>
        <g transform="translate(210 122)">
            <circle r="112" fill="url(#aura)" opacity=".72"/>
            <circle r="96" stroke="#3988fe" stroke-dasharray="1 5" stroke-width="3"/>
            <circle r="86" stroke="#407ded" stroke-width="1.2"/>
            <circle r="80" stroke="#12399c" stroke-width="6"/>
            <circle class="gauge" r="80" stroke="#61f7ff" stroke-width="3.2" stroke-dasharray="75 14 9 10 5 13"/>
            <circle class="gauge reverse" r="69" stroke="#73bfff" stroke-dasharray="33 19 3 10" opacity=".85"/>
            <circle r="62" fill="#041744" opacity=".56"/>
            <use href="#shield" fill="#09ceff" filter="url(#soft)"/>
            <use href="#shield" fill="url(#hero-glass)" stroke="#ccffff" stroke-width="2.2"/>
            <use href="#shield" transform="scale(.86)" stroke="#e0fcff" opacity=".65"/>
            <path d="M0-43Q18-31 40-29V-4Q40 28 0 49Z" fill="#1e3cc5" opacity=".23"/>
            <g class="diagnosing" stroke="white" stroke-width="5">
                <circle cx="-4" cy="-6" r="13"/>
                <path d="M6 4l12 12"/>
            </g>
            <path class="tick" d="M-19-1-5 13 21-15" stroke="#fff" stroke-width="8" pathLength="1"/>
        </g>
        <g transform="translate(25 92)">
            <use href="#pulse" stroke="#39c2ff" stroke-width="1.2"/>
            <use href="#pulse" class="signals" stroke="#befdff" stroke-dasharray="33 157" stroke-width="3"/>
            <?php foreach ([.7,.42,.83] as $i => $length): ?>
                <g transform="translate(4 <?= 47 + 18 * $i ?>)">
                    <circle r="2.8" fill="#42e8ff"/>
                    <rect x="9" y="-2" width="59" height="4" rx="2" fill="#1a51a7"/>
                    <rect class="meter" x="9" y="-2" width="<?= $length * 59 ?>" height="4" rx="2" fill="#73e8ff" style="animation-delay:-<?= $i ?>s"/>
                </g>
            <?php endforeach; ?>
        </g>
        <g transform="translate(319 82)">
            <path d="M0 35H70M0 15H70M0-5H70" stroke="#4b8aff" opacity=".4"/>
            <?php foreach ([14, 21, 33, 25, 41, 28, 19, 38, 46, 34] as $i => $height): ?>
                <rect class="bar" x="<?= 7 * $i ?>" y="<?= 35 - $height ?>" width="4" height="<?= $height ?>" rx="2" fill="url(#hero-glass)" style="animation-delay:-<?= .43 * $i ?>s"/>
            <?php endforeach; ?>
            <path d="M3 62H68M3 72H27m7 0h22M3 82H50m6 0h12M3 92h29" stroke="#70baff" stroke-width="3" opacity=".72"/>
        </g>
        <g stroke="#58adff" stroke-width="1.5">
            <path d="M25 42V28H42M377 28h17v14M25 206v14H42m335 0h17v-14"/>
        </g>
        <path d="M16 13h210L70 234H11V19Z" fill="#bceaff" opacity=".045"/>
        <path d="M27 243H393" stroke="#3054a1" stroke-width="2"/>
    </g>

    <!-- Machined chassis, including its front bevel, sockets and hinges -->
    <path d="m85 387 213-126 420 90v19q0 6-7 10L517 496q-10 6-21 4L97 414q-12-3-12-12Z" fill="url(#hero-edge)" stroke="#75beff" stroke-width="1.3"/>
    <path d="m538 467 45-27v7l-45 27zm56-34 25-15v7l-25 15zm49-30 20-12v5l-20 12z" fill="#020928"/>
    <path d="m599 433 16-10" stroke="#54afff" stroke-width="2"/>
    <path d="m107 411 390 84" stroke="#6bdeff" stroke-width=".7"/>
    <g transform="matrix(1 .214 -.82 .48 298 270)">
        <rect width="420" height="260" rx="11" fill="url(#deck)" stroke="#d1fbff" stroke-width="2"/>
        <rect x="6" y="6" width="408" height="248" rx="9" fill="url(#board)" stroke="#0b225f" stroke-width="3"/>
        <rect x="11" y="11" width="398" height="238" rx="7" fill="url(#grid)"/>
        <use href="#trace"/><use href="#trace" transform="translate(420) scale(-1 1)"/>
        <use href="#cooler" x="73" y="69"/><use href="#cooler" x="347" y="69"/>
        <g fill="url(#tool)" stroke="#071a51" stroke-width="1.6">
            <circle cx="24" cy="102" r="7"/><circle cx="396" cy="102" r="7"/>
            <path d="M20 102h8m-4-4v8m368-4h8m-4-4v8"/>
        </g>
        <use href="#ram" x="25" y="137"/><use href="#ram" x="271" y="137"/>
        <rect x="21" y="184" width="378" height="57" rx="6" fill="#05122d" stroke="#5b97ff" stroke-width="1.7"/>
        <?php for ($cell = 0; $cell < 5; $cell++): ?>
            <g transform="translate(<?= 28 + $cell * 74 ?> 189)">
                <rect width="68" height="47" rx="5" fill="url(#display)" stroke="#155ad0"/>
                <rect x="6" y="5" width="50" height="4" rx="2" fill="#316ed7"/>
                <path d="M6 39H30M6 34h15" stroke="#58a7f8" stroke-width="2"/>
            </g>
        <?php endfor; ?>
        <path d="m210 196-15 17h12l-4 14 18-21h-13z" fill="#74ebff"/>
        <?php foreach ([[132,22],[265,22],[126,100],[282,100],[226,146],[164,146]] as [$x, $y]): ?>
            <g transform="translate(<?= $x ?> <?= $y ?>)">
                <rect x="-2" y="-3" width="17" height="25" fill="url(#pins)"/>
                <rect width="16" height="19" rx="2" fill="#061237" stroke="#538de1"/>
            </g>
        <?php endforeach; ?>
        <g transform="translate(210 84)">
            <circle r="92" fill="url(#aura)"/>
            <rect x="-43" y="-43" width="86" height="86" rx="5" fill="#071446" stroke="#88ecff" stroke-width="2"/>
            <?php foreach ([0, 90, 180, 270] as $angle): ?>
                <rect transform="rotate(<?= $angle ?>)" x="-36" y="-49" width="72" height="14" fill="url(#pins)"/>
            <?php endforeach; ?>
            <rect class="chip-glow" x="-37" y="-37" width="74" height="74" rx="4" fill="#15e6ff" filter="url(#soft)"/>
            <rect x="-33" y="-33" width="66" height="66" rx="4" fill="url(#hero-glass)" stroke="#c6ffff" stroke-width="2.5"/>
            <rect x="-26" y="-26" width="52" height="52" rx="2" fill="url(#board)"/>
            <path d="M-13 12V-12M-4-12H16M6-12v24" stroke="white" stroke-width="5"/>
        </g>
        <g clip-path="url(#restore)">
            <rect width="420" height="260" rx="12" fill="url(#deck)" stroke="#bbfaff" stroke-width="2"/>
            <rect x="18" y="20" width="384" height="147" rx="6" fill="#102567" stroke="#8fd5ff" stroke-width="1.5"/>
            <?php foreach ($keys as $row => $widths):
                $x = (420 - array_sum($widths)) / 2;
                foreach ($widths as $width): ?>
                    <rect x="<?= $x ?>" y="<?= 25 + $row * 23 ?>" width="<?= $width - 3 ?>" height="20" rx="3" fill="url(#display)" stroke="#7bcdff"/>
                    <?php $x += $width;
                endforeach;
            endforeach; ?>
            <rect x="146" y="176" width="128" height="72" rx="5" fill="#2450bd" fill-opacity=".26" stroke="#b2d8ff" stroke-width="1.6"/>
            <rect x="6" y="35" width="8" height="112" fill="url(#vents)"/>
            <rect x="407" y="35" width="8" height="112" fill="url(#vents)"/>
        </g>
        <g class="wipe laser">
            <rect x="-41" y="1" width="41" height="258" fill="url(#wand)"/>
            <rect x="-6" width="12" height="260" fill="cyan" filter="url(#soft)"/>
            <path d="M0 0V260" stroke="#fff" stroke-width="3.6"/>
        </g>
        <path d="M28 4h100m164 0h100" stroke="#0c2054" stroke-width="10"/>
        <path d="M28 1h100m164 0h100" stroke="#6ebfff" stroke-width="3"/>
    </g>
    <path d="m107 400 390 84q10 2 17-2l192-113" stroke="#bcfaff" stroke-width="1.6"/>

    <!-- The tools sit on separate animation pivots. -->
    <g transform="translate(235 266)">
        <g class="driver">
            <g transform="rotate(47)">
                <path d="M-111-6h89L-6-4 8 0-6 4l-16 2h-89z" fill="url(#tool)" stroke="#87d5ff"/>
                <path d="M-20 0H7" stroke="#163273" stroke-width="2"/>
                <rect x="-221" y="-20" width="121" height="40" rx="17" fill="url(#handle)" stroke="#ffbc9b"/>
                <path d="M-207-19v38M-128-19v38" stroke="#5f2646" stroke-width="3" opacity=".5"/>
                <path d="M-191-8h50m-50 13h50" stroke="#7a2242" stroke-width="6" opacity=".5"/>
                <path d="M-191-11h50m-50 13h50" stroke="#ffcb8c" stroke-width="1.6"/>
                <rect x="-115" y="-18" width="14" height="36" rx="3" fill="url(#tool)"/>
                <rect x="-101" y="-10" width="10" height="20" rx="2" fill="url(#tool)"/>
            </g>
        </g>
    </g>
    <g transform="translate(741 386)">
        <g class="wrench">
            <g transform="rotate(-57)">
                <use href="#spanner" x="-5" y="4" fill="#3653b7" stroke="#537be8"/>
                <use href="#spanner" fill="url(#frame)" stroke="#c7f6ff" stroke-width="1.4"/>
                <path d="M25 0h78" stroke="#24499f" stroke-width="8"/>
                <path d="M25 3h78" stroke="#83e6ff" stroke-width="1.6"/>
            </g>
        </g>
    </g>
</svg>
</div>
