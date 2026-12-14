<form method="post" action="<?= $contactUrl ?? CONTACT ?>">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <input type="hidden" name="plan" value="<?= escape($values['plan']) ?>">
    <?php if ($quote): ?><input type="hidden" name="kind" value="quote"><?php endif; ?>
    <div class="fields">
        <?php foreach (['name' => ['Name', 'text', 120], 'email' => ['Email address', 'email', 254], 'phone' => ['Phone number', 'tel', 32]] as $field => [$label, $type, $limit]): ?>
            <label><?= $label ?><em aria-hidden="true">*</em>
                <input type="<?= $type ?>" name="<?= $field ?>" autocomplete="<?= $field === 'phone' ? 'tel' : $field ?>" value="<?= escape($values[$field]) ?>" maxlength="<?= $limit ?>" required>
            </label>
        <?php endforeach; ?>
        <?php if ($quote): ?>
            <label>Number of <?= $countLabel ?> <small>(optional)</small>
                <select name="<?= $countField ?>">
                    <option value="">Select a range</option>
                    <?php foreach (COUNT_RANGES[$serviceKey] as $range): ?>
                        <option><?= escape($range) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
    </div>
    <div class="message">
        <label><?= $quote ? 'What do you need help with?' : 'Message' ?><em aria-hidden="true">*</em>
            <textarea name="message" maxlength="5000" required<?php if ($quote): ?> placeholder="<?= escape($quoteExample) ?>" aria-describedby="quote-hint"<?php endif; ?>><?= escape($values['message']) ?></textarea>
        </label>
        <?php if ($quote): ?><p id="quote-hint">Leave out passwords, access codes and payment details.</p><?php endif; ?>
        <?php foreach (['privacy' => 'Privacy Policy', 'cookie' => 'Cookie notice'] as $name => $policy): ?>
            <label class="agreement">
                <input type="checkbox" name="<?= $name ?>" value="yes" required <?= $values[$name] ? 'checked' : '' ?>>
                <span>I have read the <a target="_blank" rel="noopener" href="<?= HOME ?>privacy-policy<?= $name === 'cookie' ? '#cookies' : '' ?>"><?= $policy ?></a></span>
            </label>
        <?php endforeach; ?>
        <?php $error = $quote ? '' : $form['error']; ?>
        <p role="alert" tabindex="-1"<?= $error ? '' : ' hidden' ?>><?= escape($error) ?></p>
        <button class="button" type="submit" aria-live="polite"><?= $quote ? 'Request quote' : 'Send' ?></button>
    </div>
</form>
