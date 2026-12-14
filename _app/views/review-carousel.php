<?php
// Keep fictional layout examples separate from published customer submissions.
$temporarySite = strtolower($_SERVER['HTTP_HOST'] ?? '') === 'velvety-darkgray-fish-49.hostingersite.com';
$demo = !$reviews && (!empty($localPreview) || $temporarySite);
$slides = $reviews;
if ($demo) {
    $slides = [
        [
            'name' => 'Nina R.', 'rating' => 5, 'service' => 'Computer maintenance',
            'review' => 'I used to turn on my laptop and go make coffee while it started up. Now I can open my email before the coffee’s ready. They also showed me which apps were slowing it down.',
        ],
        [
            'name' => 'Marcus L.', 'rating' => 5, 'service' => 'Remote support',
            'review' => 'I was nervous about sharing my screen. The technician waited while I closed a few files, then talked me through the fix. I did most of the clicking myself.',
        ],
        [
            'name' => 'Elena M.', 'rating' => 4, 'service' => 'Network maintenance',
            'review' => 'Our video calls kept freezing in the back conference room. It took a second visit to sort it out, but we finally got through our Monday meeting without moving everyone into the hallway.',
        ],
        [
            'name' => 'Devon T.', 'rating' => 5, 'service' => 'Microsoft 365',
            'review' => 'My biggest worry was losing years of old email when we switched over. They had me look up an invoice from 2019 and check the shared calendar before we wrapped up.',
        ],
        [
            'name' => 'Priya S.', 'rating' => 5, 'service' => 'Server maintenance',
            'review' => 'We do payroll on Thursdays, so I asked them to wait until Friday to restart the server. They called me afterward and stayed on the line while I opened the files we use every week.',
        ],
        [
            'name' => 'Owen B.', 'rating' => 4, 'service' => 'Backup support',
            'review' => 'I knew we had backups. I just had no idea how to get a file back. We restored a copy of a spreadsheet together, and I’ve kept the instructions next to my desk.',
        ],
        [
            'name' => 'Leah K.', 'rating' => 5, 'service' => 'IT inventory',
            'review' => 'We had three laptops in a cupboard and nobody could remember why. The inventory helped us figure out which two we could set up for new hires and which one had a bad drive.',
        ],
    ];
}
?>
<?php if ($slides): ?>
    <div class="review-carousel wrap" role="group" aria-roledescription="carousel" aria-labelledby="reviews-title">
        <h2 id="reviews-title"><?= $demo ? 'Sample reviews' : 'Customer reviews' ?></h2>
        <?php if ($demo): ?>
            <p class="review-caption">These seven examples use fictional names, ratings and reviews to illustrate our services.</p>
        <?php else: ?>
            <p class="review-caption">Customers share their experiences with <?= escape(COMPANY) ?>.</p>
        <?php endif; ?>
        <div class="review-track" tabindex="0" role="group" aria-label="Review cards">
            <?php foreach ($slides as $index => $entry):
                $name = $entry['name'] !== '' ? $entry['name'] : 'Anonymous';
                $words = preg_split('/\s+/u', $name);
                preg_match('/^\X/u', $words[0], $first);
                preg_match('/^\X/u', count($words) > 1 ? end($words) : '', $last);
                $initials = ($first[0] ?? '') . ($last[0] ?? '');
                $rating = (int) $entry['rating'];
            ?>
                <figure class="review-card" aria-label="<?= $index + 1 ?> of <?= count($slides) ?>">
                    <span class="review-stars" role="img" aria-label="<?= $rating ?> out of 5 stars"><?= str_repeat('★', $rating) . str_repeat('☆', 5 - $rating) ?></span>
                    <blockquote>“<?= escape($entry['review']) ?>”</blockquote>
                    <figcaption>
                        <span class="review-avatar" aria-hidden="true"><?= escape($initials) ?></span>
                        <span>
                            <?= escape($name) ?>
                            <?php if ($demo): ?><small><?= escape($entry['service']) ?> · Sample</small><?php endif; ?>
                        </span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <div class="review-controls" hidden>
            <button type="button" class="review-prev" aria-label="Previous review"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg></button>
            <div class="review-dots"></div>
            <button type="button" class="review-next" aria-label="Next review"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
        </div>
        <a class="review-jump" href="#write-review">Write a review <span aria-hidden="true">↓</span></a>
    </div>
<?php endif; ?>
