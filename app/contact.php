<?php
declare(strict_types=1);

const COMPUTER_RANGES = ['1–5', '6–20', '21–50', '51–100', '101+', 'Not sure yet'];

const USER_RANGES = ['1–5', '6–20', '21–50', '51–100', '101–300', '301+', 'Not sure yet'];
const COUNT_RANGES = [
    'inventory' => ['1–10', '11–50', '51–100', '101–250', '251+', 'Not sure yet'],
    'microsoft365' => USER_RANGES,
    'azure' => USER_RANGES,
    'computer' => COMPUTER_RANGES,
    'server' => ['1', '2–5', '6–10', '11–25', '26+', 'Not sure yet'],
    'network' => ['1–5', '6–10', '11–25', '26–50', '51+', 'Not sure yet'],
];
const COUNT_FIELDS = [
    'computer' => 'computers', 'server' => 'servers', 'network' => 'network_devices',
    'inventory' => 'devices', 'microsoft365' => 'users', 'azure' => 'users',
];

function collectFields(array $input, string $serviceKey = 'computer'): array
{
    $fields = ['service' => $serviceKey];
    foreach (['name', 'email', 'phone', 'message', 'plan'] as $key) {
        $fields[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    }
    foreach (['privacy', 'cookie'] as $policy) {
        $fields[$policy] = ($input[$policy] ?? '') === 'yes';
    }
    if (!in_array($fields['plan'], QUOTE_OPTIONS[$serviceKey], true)) {
        $fields['plan'] = '';
    }
    if (($input['kind'] ?? '') === 'quote') {
        $fields['kind'] = 'quote';
        $countKey = COUNT_FIELDS[$serviceKey];
        $fields[$countKey] = $input[$countKey] ?? '';
    }
    return $fields;
}

function validationError(array $fields): string
{
    if (isset($fields['kind'])) {
        if (!$fields['plan']) {
            return 'Please reopen the quote form for your chosen service.';
        }
        $serviceKey = $fields['service'];
        $count = $fields[COUNT_FIELDS[$serviceKey]];
        if ($count !== '' && !in_array($count, COUNT_RANGES[$serviceKey], true)) {
            return 'Please choose a range from the list.';
        }
    }
    if ($fields['name'] === '' || strlen($fields['name']) > 480) {
        return 'Please enter your name.';
    }
    if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid e-mail address.';
    }
    if (!preg_match('/^[+0-9(). -]{6,32}$/D', $fields['phone']) || strlen(preg_replace('/\D/', '', $fields['phone'])) < 6) {
        return 'Please enter a valid phone number.';
    }
    if ($fields['message'] === '' || strlen($fields['message']) > 20000) {
        return 'Please enter a message of up to 5,000 characters.';
    }
    if (!$fields['privacy'] || !$fields['cookie']) {
        return 'Please acknowledge both notices to submit your enquiry.';
    }
    return '';
}

function storeEnquiry(array $fields): bool
{
    $file = dirname(__DIR__) . '/storage/enquiries.jsonl';
    $line = json_encode(['received' => gmdate('c')] + $fields, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE) . "\n";
    return @file_put_contents($file, $line, FILE_APPEND | LOCK_EX) === strlen($line);
}

function handleContact(string $serviceKey, bool $json = false): array
{
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    $_SESSION['token'] ??= bin2hex(random_bytes(32));
    $posting = $_SERVER['REQUEST_METHOD'] === 'POST';
    $fields = collectFields($posting ? $_POST : ['plan' => $_GET['plan'] ?? null], $serviceKey);
    $form = $fields;
    $form['success'] = $_SESSION['received'] ?? false;
    unset($_SESSION['received']);
    $form['error'] = '';

    if (!$posting) {
        $service = $_GET['service'] ?? '';
        $topic = $_GET['topic'] ?? '';
        if ($form['plan']) {
            $subject = match ($serviceKey) {
                'inventory' => 'an IT infrastructure inventory',
                'azure' => 'Microsoft Azure services',
                'microsoft365' => "Microsoft 365 {$form['plan']} support",
                default => "the {$form['plan']} $serviceKey maintenance plan",
            };
            $form['message'] = "I would like a quote for $subject.";
        } elseif (is_string($topic) && isset(POLICIES[$topic])) {
            $form['message'] = POLICIES[$topic][1] . "\n";
        } elseif (is_string($service) && isset(SERVICES[$service])) {
            $form['message'] = 'I would like to know more about ' . SERVICES[$service] . '.';
        }
        return $form;
    }

    $form['success'] = false;
    if (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['token'], $_POST['token'])) {
        http_response_code(403);
        $form['error'] = 'Your form has expired. Please submit it again.';
    } elseif (time() - ($_SESSION['last_submission'] ?? 0) < 15) {
        http_response_code(429);
        $form['error'] = 'Please wait 15 seconds before sending another enquiry.';
    } elseif (($form['error'] = validationError($form)) !== '') {
        http_response_code(422);
    } elseif (!storeEnquiry($fields)) {
        http_response_code(503);
        $form['error'] = 'Unable to save your enquiry. Please try again later.';
    } else {
        $_SESSION['last_submission'] = time();
        if ($json) {
            $_SESSION['token'] = bin2hex(random_bytes(32));
            $form['success'] = true;
            return $form;
        }
        $_SESSION['received'] = true;
        unset($_SESSION['token']);
        header('Location: ' . SERVICE_PAGES[$serviceKey] . '#contact', true, 303);
        exit;
    }
    return $form;
}
