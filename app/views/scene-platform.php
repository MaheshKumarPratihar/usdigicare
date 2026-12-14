<defs>
    <linearGradient id="top-light" x2=".95" y2=".6">
        <stop stop-color="#f8ffff"/><stop offset=".46" stop-color="#a1f2e7"/><stop offset="1" stop-color="#28b7b6"/>
    </linearGradient>
    <linearGradient id="glass" x2=".81" y2="1">
        <stop stop-color="#faffff"/><stop offset="1" stop-color="#c1f1ed"/>
    </linearGradient>
    <linearGradient id="deep" x2=".95" y2=".25">
        <stop stop-color="#058a91"/><stop offset="1" stop-color="#033949"/>
    </linearGradient>
    <linearGradient id="bright" x2=".87" y2=".63">
        <stop stop-color="#39e0ce"/><stop offset=".54" stop-color="#0aa4a8"/><stop offset="1" stop-color="#006078"/>
    </linearGradient>
    <linearGradient id="edge">
        <stop stop-color="#0b707d"/><stop offset=".47" stop-color="#47bdbf"/><stop offset=".5" stop-color="#026072"/><stop offset="1" stop-color="#0fa6aa"/>
    </linearGradient>
    <radialGradient id="shadow">
        <stop stop-color="#04646c" stop-opacity=".28"/><stop offset="1" stop-color="#036971" stop-opacity="0"/>
    </radialGradient>
    <g id="pad">
        <ellipse cy="23" rx="96" ry="45" fill="url(#shadow)"/>
        <path d="M-65 0V12Q-65 16-59 19L-8 47Q0 51 8 47L59 19Q65 16 65 12V0Z" fill="url(#edge)"/>
        <path d="M-59-7L-8-35Q0-39 8-35L59-7Q71 0 59 7L8 35Q0 39-8 35L-59 7Q-71 0-59-7Z" fill="url(#top-light)" stroke="white" stroke-width="1.5"/>
    </g>
    <path id="circuit" pathLength="100" d="M57 259L253 149Q267 141 281 149L498 269Q510 276 498 283L307 392Q293 400 279 392L57 272Q46 265 57 259Z"/>
    <path id="cables" pathLength="100" d="M85 274l79 44 108-60 92 50 98-55M292 383l-68-38 87-48"/>
</defs>
<g stroke="#86d5d4" stroke-width="1.3">
    <use href="#circuit"/><use href="#cables"/>
    <use href="#circuit" class="packets" stroke="#009899" stroke-width="4"/>
    <use href="#cables" class="trace" stroke="#05898c" stroke-width="3"/>
</g>
<use href="#pad" transform="translate(274 258) scale(2.06)"/>
<use href="#pad" transform="translate(274 248) scale(1.86)"/>
<use href="#pad" transform="translate(84 268) scale(.91)"/>
<use href="#pad" transform="translate(467 250) scale(.94)"/>
