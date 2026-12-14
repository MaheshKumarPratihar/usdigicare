<?php
// Preview the layout with writing prompts, never with feedback from the private inbox.
$illustration = !$reviews && !empty($localPreview);
$slides = $reviews;
if ($illustration) {
    $prompts = [
        ['Computer maintenance', 'When you sat down at your desk the next morning, how long did it take to start your computer and open the apps you use every day?'],
        ['Remote support', 'Before the technician connected, did you know what they could see and how to end the session? What made you feel comfortable or unsure?'],
        ['Network maintenance', 'Think about your last video call in the room where the Wi-Fi used to drop. How did the connection hold up?'],
        ['Microsoft 365', 'On your first day after the move, could you find your old messages, shared calendars and team files? What took a little getting used to?'],
        ['Server maintenance', 'How did the timing of the server update work for your team? Was there anything you wish you’d known before the restart?'],
        ['Backup support', 'If you needed to get a missing file back tomorrow, would you know where to start? Which part of the walkthrough helped most?'],
        ['IT inventory', 'What did you learn about the devices your team uses? Did the report help you decide what to keep, repair or replace?'],
    ];
    foreach ($prompts as $i => [$label, $prompt]) {
        $slides[] = ['name' => $label, 'review' => $prompt, 'rating' => $i % 3 === 1 ? 4 : 5];
    }
}
?>
<?php if ($slides): ?>
    <div class="review-carousel wrap" role="group" aria-roledescription="carousel" aria-labelledby="reviews-title">
        <h2 id="reviews-title">Customer reviews</h2>
        <?php if ($illustration): ?>
            <p class="review-caption">Local preview · Sample ratings and writing prompts only</p>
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
                    <?php if ($illustration): ?>
                        <p><?= escape($entry['review']) ?></p>
                    <?php else: ?>
                        <blockquote>“<?= escape($entry['review']) ?>”</blockquote>
                    <?php endif; ?>
                    <figcaption>
                        <span class="review-avatar" aria-hidden="true"><?= escape($initials) ?></span>
                        <span><?= escape($name) ?><?php if ($illustration): ?><small>Review prompt</small><?php endif; ?></span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <div class="review-controls" hidden>
            <button type="button" class="review-prev" aria-label="Previous review"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg></button>
            <div class="review-dots"></div>
            <button type="button" class="review-next" aria-label="Next review"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
            <button type="button" class="review-pause" aria-label="Pause automatic sliding">Pause</button>
        </div>
        <a class="review-jump" href="#write-review">Write a review <span aria-hidden="true">↓</span></a>
    </div>
<?php endif; ?>
