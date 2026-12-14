<?php
declare(strict_types=1);

function reviewFields(array $input): array
{
    $fields = [];
    foreach (['name', 'rating', 'review'] as $key) {
        $fields[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    }
    $fields['publish'] = ($input['publish'] ?? '') === 'yes';
    return $fields;
}

function reviewError(array $fields): string
{
    if (!in_array($fields['rating'], ['1', '2', '3', '4', '5'], true)) {
        return 'Please choose a rating from 1 to 5 stars.';
    }
    if (!preg_match('/^.{0,60}$/Du', $fields['name'])) {
        return 'Please keep your display name to 60 characters or fewer.';
    }
    if (!preg_match('/^.{1,1500}$/Dsu', $fields['review'])) {
        return 'Please write a review of 1 to 1,500 characters.';
    }
    return '';
}

// Read only the separate, manually curated public list. Never render the inbox.
function publishedReviews(): array
{
    $file = __DIR__ . '/../storage/published-reviews.jsonl';
    $reviews = [];
    if (is_readable($file)) {
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            $entry = json_decode($line, true);
            if (!is_array($entry) || ($entry['publish'] ?? false) !== true) {
                continue;
            }
            $review = reviewFields($entry);
            if (reviewError($review) === '') {
                $reviews[] = $review;
            }
        }
    }
    return $reviews;
}

function handleReview(): array
{
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    $_SESSION['review_token'] ??= bin2hex(random_bytes(32));
    $posting = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    $fields = reviewFields($posting ? $_POST : []);
    $form = $fields + ['error' => '', 'success' => false, 'token' => $_SESSION['review_token']];
    if (!$posting) {
        $form['success'] = $_SESSION['review_received'] ?? false;
        unset($_SESSION['review_received']);
        return $form;
    }

    if (!is_string($_POST['token'] ?? null) || !hash_equals($form['token'], $_POST['token'])) {
        http_response_code(403);
        $form['error'] = 'Your form has expired. Please submit it again.';
    } elseif (time() - ($_SESSION['last_review'] ?? 0) < 30) {
        http_response_code(429);
        $form['error'] = 'Please wait 30 seconds before sending another review.';
    } elseif (($form['error'] = reviewError($fields)) !== '') {
        http_response_code(422);
    } else {
        $line = json_encode(['received' => gmdate('c')] + $fields, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) . "\n";
        $saved = @file_put_contents(__DIR__ . '/../storage/reviews.jsonl', $line, FILE_APPEND | LOCK_EX);
        if ($saved === strlen($line)) {
            $_SESSION['last_review'] = time();
            $_SESSION['review_received'] = true;
            unset($_SESSION['review_token']);
            header('Location: ' . HOME . '#write-review', true, 303);
            exit;
        }
        http_response_code(503);
        $form['error'] = 'We couldn’t save your review. Please try again later.';
    }
    return $form;
}
