<section id="reviews" aria-labelledby="reviews-title">
    <div class="wrap home-split">
        <div class="review-intro">
            <h2 id="reviews-title">Customer reviews</h2>
            <p>How did your support visit go? Tell us what we helped with, what changed and what we could do better.</p>
            <svg class="review-art" viewBox="0 0 220 132" fill="none" aria-hidden="true">
                <path d="M92 49h99a15 15 0 0 1 15 15v31a15 15 0 0 1-15 15h-9v17l-26-17H92a15 15 0 0 1-15-15V64a15 15 0 0 1 15-15Z" fill="var(--orange)"/>
                <path d="m151 80 10 10 21-23" stroke="var(--navy)" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M24 7h94a19 19 0 0 1 19 19v41a19 19 0 0 1-19 19H60l-33 23V86h-3A19 19 0 0 1 5 67V26A19 19 0 0 1 24 7Z" fill="var(--blue)" stroke="var(--pale)" stroke-width="6"/>
                <g fill="white"><circle cx="45" cy="47" r="6"/><circle cx="71" cy="47" r="6"/><circle cx="97" cy="47" r="6"/></g>
            </svg>
        </div>
        <div class="review-panel">
            <?php if ($reviewForm['success']): ?>
                <p role="status"><strong>Thank you for sharing your experience.</strong> We’ve received your feedback. We’ll only publish a review with your permission.</p>
            <?php else: ?>
                <form action="<?= HOME ?>#reviews" method="post">
                    <input type="hidden" name="token" value="<?= escape($reviewForm['token']) ?>">
                    <?php if ($reviewForm['error']): ?>
                        <p role="alert"><?= escape($reviewForm['error']) ?></p>
                    <?php endif; ?>
                    <div class="review-fields">
                        <fieldset>
                            <legend>Your rating</legend>
                            <div class="rating">
                                <?php for ($star = 1; $star <= 5; $star++): ?>
                                    <label>
                                        <input type="radio" name="rating" value="<?= $star ?>" aria-label="<?= $star === 1 ? '1 star' : "$star stars" ?>" required <?= $reviewForm['rating'] === (string) $star ? 'checked' : '' ?>>
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 3.1 6.4 7 1-5.1 5 1.2 7-6.2-3.3-6.2 3.3 1.2-7-5.1-5 7-1Z"/></svg>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </fieldset>
                        <label>Display name <small>(optional)</small>
                            <input type="text" name="name" maxlength="60" placeholder="First name or initials" value="<?= escape($reviewForm['name']) ?>">
                        </label>
                    </div>
                    <label>Your review
                        <textarea name="review" rows="3" maxlength="1500" required placeholder="What was your experience with US Digi Care?" aria-describedby="review-hint"><?= escape($reviewForm['review']) ?></textarea>
                    </label>
                    <p id="review-hint">Leave out contact details, passwords and other private information.</p>
                    <label class="review-consent">
                        <input type="checkbox" name="publish" value="yes" <?= $reviewForm['publish'] ? 'checked' : '' ?>>
                        You may publish my rating, review and display name on this site.
                    </label>
                    <div class="review-send">
                        <a href="<?= HOME ?>privacy-policy" target="_blank" rel="noopener">Privacy Policy</a>
                        <button class="button" type="submit">Submit review</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
        <?php if ($reviews): ?>
            <div class="published-reviews">
                <?php foreach ($reviews as $entry): ?>
                    <figure>
                        <span role="img" aria-label="<?= (int) $entry['rating'] ?> out of 5 stars"><?= str_repeat('★', (int) $entry['rating']) . str_repeat('☆', 5 - (int) $entry['rating']) ?></span>
                        <blockquote><?= escape($entry['review']) ?></blockquote>
                        <figcaption><?= escape($entry['name'] ?: 'Anonymous') ?></figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
