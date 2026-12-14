<?php
declare(strict_types=1);

require __DIR__ . '/../app/config/site.php';
require __DIR__ . '/../app/config/plans.php';
require __DIR__ . '/../app/contact.php';

function check(bool $ok, string $test): void
{
    if (!$ok) {
        throw new RuntimeException("Failed — $test");
    }
}

foreach (MENUS as $group) {
    foreach ($group as $id) {
        check(isset(SERVICES[$id]), "missing service $id");
        check(is_file(__DIR__ . "/../public/assets/img/menu/$id.svg"), "missing menu icon $id");
    }
}
foreach (CARDS as $id) {
    check(isset(SERVICES[$id]), "missing card $id");
}
foreach (FEATURES as $feature => $values) {
    check(count($values) === count(PLANS), "incomplete row $feature");
}

$example = [
    'name' => 'Example', 'email' => 'test@example.org', 'phone' => '+1 555 555 0100',
    'message' => 'Example request', 'plan' => 'Standard', 'privacy' => 'yes', 'cookie' => 'yes',
];
check(validationError(collectFields($example)) === '', 'valid contact');
foreach (['email' => 'invalid', 'name' => '  ', 'phone' => '----123', 'message' => [], 'privacy' => '', 'cookie' => 'no'] as $field => $bad) {
    check(validationError(collectFields([$field => $bad] + $example)) !== '', "reject invalid $field");
}
check(collectFields(['plan' => 'other'])['plan'] === '', 'unrecognised plan');
echo "Menu, service card, plan and contact checks passed.\n";

const APP = __DIR__ . '/../app';
require APP . '/config/policies.php';
require APP . '/reviews.php';
function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

ob_start();
require APP . '/views/services.php';
$grid = ob_get_clean();
ob_start();
require APP . '/views/home.php';
$homepage = ob_get_clean() . $grid;
$sample = ['rating' => '3', 'name' => '<input>', 'review' => '</textarea><script>'];
$reviewForm = reviewFields($sample) + ['token' => 'test', 'error' => '', 'success' => false];
check(!$reviewForm['publish'] && reviewError($reviewForm) === '', 'private by default');
check(reviewFields(['publish' => 'yes'])['publish'], 'publication opt-in');
foreach ([['rating' => '6'], ['rating' => '0'], ['rating' => []], ['review' => ' '], ['review' => str_repeat('x', 1501)], ['name' => str_repeat('x', 61)]] as $bad) {
    check(reviewError(reviewFields($bad + $sample)) !== '', 'invalid review rejected');
}
$reviews = [];
foreach ([
    ['www.example.org', false, false],
    ['127.0.0.1:8123', true, true],
    ['velvety-darkgray-fish-49.hostingersite.com', false, true],
] as [$host, $localPreview, $showSamples]) {
    $_SERVER['HTTP_HOST'] = $host;
    ob_start();
    require APP . '/views/reviews.php';
    $emptyReviews = ob_get_clean();
    check(str_contains($emptyReviews, 'Sample reviews') === $showSamples, "sample heading on $host");
    check(str_contains($emptyReviews, 'fictional names, ratings and reviews') === $showSamples, "sample disclosure on $host");
    check(substr_count($emptyReviews, '<blockquote>') === ($showSamples ? 7 : 0), "sample count on $host");
    check(substr_count($emptyReviews, '· Sample</small>') === ($showSamples ? 7 : 0), "individual sample labels on $host");
    check(!str_contains($emptyReviews, 'Review prompt'), 'no review prompts');
    check(str_contains($emptyReviews, 'class="review-track"') === $showSamples, "carousel on $host");
    check(substr_count($emptyReviews, 'id="reviews-title"') === 1, 'unique review heading');
}
$reviews = [$reviewForm];
ob_start();
require APP . '/views/reviews.php';
require APP . '/views/faqs.php';
$extras = ob_get_clean();
check(!str_contains($extras, 'Nina R.') && !str_contains($extras, 'fictional names') && str_contains($extras, 'Customer reviews') && substr_count($extras, 'class="review-card"') === 1, 'approved reviews replace examples');
check(str_contains($extras, 'id="write-review"') && str_contains($extras, 'href="#write-review"'), 'review form destination');
check(!str_contains($extras, '<script>') && !str_contains($extras, '<input>'), 'review text escaped');
check(substr_count($extras, 'type="radio"') === 5 && str_contains($extras, '3 out of 5 stars'), 'rating controls and display');
check(substr_count($extras, '<summary>') === 7, 'FAQ disclosure controls');
$homepage .= $extras;
preg_match_all('~\bid="([^"]+)"~', $homepage, $ids);
check(count($ids[1]) === count(array_unique($ids[1])), 'unique homepage anchors and illustration IDs');
preg_match_all('~(?:url\(#|href="#)([\w-]+)~', $homepage, $refs);
check(!array_diff($refs[1], $ids[1]), 'homepage anchors and illustration references resolve');
foreach (['computer', 'server', 'network', 'microsoft365'] as $key) {
    check(str_contains($homepage, 'href="' . serviceLink($key) . '#plans"'), "homepage link to $key plans");
}
echo "Homepage navigation and illustrations passed.\n";

check(substr_count($grid, 'class="service-symbol"') === count(CARDS), 'one color-changing symbol per card');
foreach (CARDS as $key) {
    check(str_contains($grid, 'href="' . serviceLink($key) . '"'), "card destination $key");
    ob_start();
    require APP . '/views/service-art.php';
    $art = ob_get_clean();
    check(str_contains($art, 'currentColor'), "color-aware icon for $key");
}

foreach (POLICIES as $slug => [$title, $subject]) {
    check(is_file(__DIR__ . "/../app/views/policies/$slug.php"), "missing policy $slug");
    ob_start();
    require __DIR__ . '/../app/views/policy.php';
    $page = ob_get_clean();
    check(str_contains($page, 'aria-current="page">' . $title), "active link for $slug");
    check(str_contains($page, '?topic=' . $slug . '#contact'), "contact link for $slug");
    preg_match_all('~href="/en/([a-z-]+)"~', $page, $links);
    foreach ($links[1] as $link) {
        check(isset(POLICIES[$link]), "unknown policy $link");
    }
}
echo "Policy templates, navigation and inquiry links passed.\n";

$isAbout = true;
$isPolicy = false;
ob_start();
require APP . '/views/header.php';
require APP . '/views/about.php';
require APP . '/views/footer.php';
$about = ob_get_clean();
foreach (['reviews', 'faqs'] as $anchor) {
    check(str_contains($about, HOME . '#' . $anchor) && str_contains($homepage, 'id="' . $anchor . '"'), "footer link to $anchor");
}
check(substr_count($about, 'href="' . ABOUT . '"') === 2, 'About us navigation');
check(substr_count($about, 'role="switch"') === 1, 'one motion switch in the shared header');
check(str_contains($about, 'About ' . COMPANY), 'company name on About us');
check(!preg_match('/\b(?:ISO|GoIT|Lithuania|Baltics)\b/i', $about), 'unrelated company content');
preg_match_all('~src="(/assets/[^"]+)"~', $about, $images);
foreach ($images[1] as $src) {
    check(is_file(__DIR__ . '/../public' . parse_url($src, PHP_URL_PATH)), "missing asset $src");
}
echo "About us content, navigation and images passed.\n";

foreach (PLANS as $plan) {
    $request = ['kind' => 'quote', 'plan' => $plan] + $example;
    check(validationError(collectFields($request)) === '', "optional device count for $plan");
    foreach (COMPUTER_RANGES as $count) {
        $fields = collectFields(['computers' => $count] + $request);
        check(validationError($fields) === '' && $fields['plan'] === $plan && $fields['computers'] === $count, "quote for $plan");
    }
}
foreach (['plan' => 'Other', 'computers' => 'invalid'] as $field => $bad) {
    check(validationError(collectFields([$field => $bad] + $request)) !== '', "reject invalid quote $field");
}
echo "Quote plans, computer counts and validation passed.\n";

check(serviceLink('server') === SERVER_MAINTENANCE, 'server maintenance menu route');
check(serviceLink('computer') === MAINTENANCE, 'computer maintenance menu route');
foreach (SERVER_FEATURES as $feature => $row) {
    check(count($row) === 1 + count(SERVER_PLANS) && is_string($row[0]), "invalid server row $feature");
}
foreach (SERVER_PLANS as $plan) {
    $request = ['kind' => 'quote', 'plan' => $plan, 'servers' => '2–5'] + $example;
    $fields = collectFields($request, 'server');
    check(validationError($fields) === '' && $fields['service'] === 'server' && $fields['servers'] === '2–5' && !isset($fields['computers']), "server quote for $plan");
}
check(validationError(collectFields(['plan' => 'Standard'] + $request, 'server')) !== '', 'reject computer plan for server quote');
check(validationError(collectFields(['plan' => 'Extended'] + $request, 'computer')) !== '', 'reject server plan for computer quote');
check(validationError(collectFields(['servers' => []] + $request, 'server')) !== '', 'reject invalid server count');
check(serviceLink('network') === NETWORK_MAINTENANCE, 'network menu route');
check(NETWORK_PLANS === ['Standard', 'Professional'], 'network plans');
check(array_values(NETWORK_FEATURES) === [
    [true, true], [true, true], [false, true], [false, true], [false, true],
], 'network plan coverage');
foreach (NETWORK_PLANS as $plan) {
    $request = ['kind' => 'quote', 'plan' => $plan, 'network_devices' => '6–10'] + $example;
    $fields = collectFields($request, 'network');
    check(validationError($fields) === '' && $fields['service'] === 'network' && $fields['network_devices'] === '6–10', "network quote for $plan");
}
foreach (['plan' => 'Basic', 'network_devices' => 'invalid'] as $key => $value) {
    check(validationError(collectFields([$key => $value] + $request, 'network')) !== '', "reject invalid network $key");
}
check(serviceLink('inventory') === INVENTORY && serviceLink('microsoft365') === MICROSOFT_365, 'inventory and cloud menu links');
check(serviceLink('cloud') === MICROSOFT_365, 'cloud card');
check(count(MICROSOFT_PLANS) === 4, 'four Microsoft 365 options');
check(in_array('azure', MENUS['Cloud services'], true) && serviceLink('azure') === MICROSOFT_AZURE, 'Azure menu link');
check(QUOTE_OPTIONS['azure'] === ['Microsoft Azure'], 'Azure quote option');
foreach (['inventory' => 'devices', 'microsoft365' => 'users', 'azure' => 'users'] as $service => $field) {
    foreach (QUOTE_OPTIONS[$service] as $choice) {
        $quoteRequest = ['kind' => 'quote', 'plan' => $choice] + $example;
        foreach (array_merge([''], COUNT_RANGES[$service]) as $range) {
            $data = collectFields([$field => $range, 'computers' => '1–5'] + $quoteRequest, $service);
            check(validationError($data) === '' && $data['service'] === $service && $data[$field] === $range
                && $data['plan'] === $choice && !isset($data['computers']), "correct quote for $choice");
        }
        check(validationError(collectFields([$field => 'bad'] + $quoteRequest, $service)) !== '', "reject invalid count for $service");
        check(validationError(collectFields(['plan' => 'Professional'] + $quoteRequest, $service)) !== '', "reject unrelated plan for $service");
    }
}
foreach (SERVICE_PAGES as $serviceKey => $url) {
    $isServer = $serviceKey === 'server';
    $title = SERVICES[$serviceKey];
    $contactUrl = $url . '#contact';
    $_SESSION['token'] = 'example';
    $form = collectFields([], $serviceKey) + ['success' => false, 'error' => ''];
    ob_start();
    require APP . '/views/maintenance.php';
    $html = ob_get_clean();
    check(str_contains($html, "<h1>$title</h1>"), "page heading for $serviceKey");
    check(str_contains($html, 'id="plans"'), "plans anchor for $serviceKey");
    check(substr_count($html, 'action="' . $contactUrl . '"') === 2, "both $serviceKey forms use correct endpoint");
    check(str_contains($html, 'name="' . COUNT_FIELDS[$serviceKey] . '"'), "correct count field for $serviceKey");
    check(substr_count($html, 'within the next 24 hours') === 2, "contact and quote response time for $serviceKey");
    check(str_contains($html, 'class="contact-confirmation" role="status" tabindex="-1" hidden'), "no initial confirmation for $serviceKey");
    check(!str_contains($html, '€'), 'no imported prices');
    check(substr_count($html, 'class="step-art"') === 5, "five steps for $serviceKey");
    if ($serviceKey === 'inventory') {
        check(substr_count($html, '<dt>') === 6 && str_contains($html, 'asset-lens'), 'inventory coverage and animated register');
    } elseif ($serviceKey === 'azure') {
        check(str_contains($html, '>Cloud services</a>') && str_contains($html, 'azure-scene'), 'Azure category and illustration');
        check(substr_count($html, '<dt>') === 4 && str_contains($html, 'Microsoft Entra ID'), 'Azure solutions');
        check(str_contains($html, 'href="https://azure.microsoft.com/en-us/pricing/calculator/"'), 'Azure calculator link');
        check(str_contains($html, '?plan=Microsoft%20Azure#contact'), 'Azure quote fallback');
    } elseif ($serviceKey === 'microsoft365') {
        check(substr_count($html, '<article>') === 4 && str_contains($html, 'sync-ring'), 'cloud comparison and sync illustration');
        check(str_contains($html, '>Cloud services</a>'), 'cloud breadcrumb');
        preg_match_all('~<article>(.*?)</article>~s', $html, $cards);
        foreach ($cards[1] as $i => $card) {
            $plan = $plans[$i];
            preg_match_all('~src="(/assets/img/microsoft365/[^"]+)"~', $card, $icons);
            foreach ($icons[1] as $asset) {
                check(is_file(APP . '/../public' . $asset), "missing product icon $asset");
            }
            check(count($icons[1]) === [10, 7, 11, 11][$i], "product count for $plan");
            check(str_contains($card, '/access.svg') === ($plan !== 'Business Basic'), "Access for $plan");
            check(str_contains($card, '/exchange.svg') === ($plan !== 'Apps for business'), "email hosting for $plan");
            check(str_contains($card, '1 TB of file storage per user'), "OneDrive storage for $plan");
            check(str_contains($card, '100 GB Exchange mailbox') === ($plan !== 'Apps for business'), "mailbox for $plan");
            check(str_contains($card, '<strong>Bookings</strong>') === ($plan !== 'Apps for business'), "Bookings for $plan");
            check(str_contains($card, '<strong>Intune</strong>') === ($plan === 'Business Premium'), "device management for $plan");
            check(str_contains($card, '1.5 TB') === ($plan === 'Business Premium'), "auto-expanding archive for $plan");
            check(substr_count($card, '<strong>') + substr_count($card, 'class="unavailable"') === count($features), "aligned feature rows for $plan");
        }
    }
    foreach (QUOTE_OPTIONS[$serviceKey] as $plan) {
        check(str_contains($html, 'data-plan="' . $plan . '"'), "quote button for $serviceKey $plan");
    }
}
echo "All service routes, templates, plan separation and quote fields passed.\n";
