<div class="about-heading">
    <div class="wrap">
        <nav aria-label="Breadcrumb"><a href="<?= HOME ?>">Home</a> <span aria-hidden="true">/</span> About us</nav>
        <h1>About <?= escape(COMPANY) ?></h1>
    </div>
</div>

<section class="story" aria-labelledby="story-title">
    <div class="wrap about-grid">
        <div class="story-lead">
            <h2 id="story-title">Our story</h2>
            <p><?= escape(COMPANY) ?> is an independent IT support company based in Houston, Texas. We help businesses across the United States and Canada look after the computers their teams use every day.</p>
        </div>
        <div class="story-body">
            <img src="/assets/img/houston-workbench.webp" width="1774" height="887" fetchpriority="high"
                 alt="A technician working on an open laptop at a workbench overlooking the Houston skyline">
            <p>When someone tells us, “My computer is slow,” our first question is usually, “What were you trying to do?” A bookkeeper waiting for a report to open and a designer waiting for a file to sync might describe the same problem. They need us to look in different places.</p>
            <p>That’s how we approach computer maintenance. We start with the task that’s getting interrupted, trace the issue and explain the options. Once we’ve made a change, we ask you to try that same task again. Opening the report or sending the file is the test that matters.</p>
            <p>We also look for patterns. If several people are losing access to the same folder, it’s time to check the shared system. If an update keeps interrupting the morning rush, we can plan it for a quieter hour. Those small adjustments are a big part of keeping a workday on track.</p>
        </div>
    </div>
</section>

<section id="why-us" class="reasons" aria-labelledby="reasons-title">
    <div class="wrap about-grid">
        <div class="reasons-art">
            <h2 id="reasons-title">Why us?</h2>
            <img src="/assets/img/support-stack.svg<?= !empty($fullMotion) ? '?v=2#full' : '' ?>" alt="" width="360" height="400" loading="lazy">
        </div>
        <div class="reason-list">
            <div class="reason">
                <svg viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M6 7h36v26H21L10 42v-9H6zM14 16h20M14 24h12"/>
                </svg>
                <div>
                    <h3>A clear choice before work starts</h3>
                    <p>When a computer needs a repair, we explain what we found, what it will cost and when replacement might make more sense. You decide how to proceed.</p>
                </div>
            </div>
            <div class="reason">
                <svg viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M24 4 41 10v12c0 11-8 18-17 22C15 40 7 33 7 22V10zM16 23l6 6 11-12"/>
                </svg>
                <div>
                    <h3>Remote support on your terms</h3>
                    <p>We ask before connecting and explain what we need to see. You can follow the work, ask us to pause or end the session at any time.</p>
                    <a href="<?= HOME ?>remote-access-policy">Read our Remote Access Policy</a>
                </div>
            </div>
            <div class="reason">
                <svg viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M9 10h30q3 0 3 3v26q0 3-3 3H9q-3 0-3-3V13q0-3 3-3ZM15 5v10M33 5v10M6 20h36M17 31l5 5 10-10"/>
                </svg>
                <div>
                    <h3>Maintenance that fits your schedule</h3>
                    <p>We ask which hours matter most to your business. Then we plan updates, restarts and equipment changes around those commitments.</p>
                </div>
            </div>
            <div class="reason">
                <svg viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M16 9H8v34h32V9h-8M16 5h16v9H16zM16 23h16M16 31h9"/>
                </svg>
                <div>
                    <h3>A useful record of the fix</h3>
                    <p>After the work, we summarize what changed, what we tested and what still needs attention. If the issue returns, your team has a starting point for the next conversation.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="about-contact wrap" aria-labelledby="about-contact-title">
    <div>
        <h2 id="about-contact-title">What’s slowing your team down?</h2>
        <p>Tell us what you were trying to do and what happened. We’ll take it from there.</p>
    </div>
    <a class="button" href="<?= CONTACT ?>">Contact us</a>
</section>
