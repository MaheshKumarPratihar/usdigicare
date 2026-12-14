<?php
declare(strict_types=1);

// The Hostinger branch has a single document root. Keep submissions one level above it.
define('APP', is_dir(__DIR__ . '/_app') ? __DIR__ . '/_app' : __DIR__ . '/../app');
const STORAGE = __DIR__ . '/../storage';
require APP . '/config/site.php';
require APP . '/config/policies.php';
require APP . '/Integrations.php';

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$path = rtrim(explode('?', $_SERVER['REQUEST_URI'], 2)[0], '/');
$serviceKey = array_search($path, SERVICE_PAGES, true);
$isService = $serviceKey !== false;
$isServer = $serviceKey === 'server';
$contactUrl = $isService ? $path . '#contact' : CONTACT;
$isAbout = in_array($path, [ABOUT, '/about-us'], true);
$isHome = in_array($path, ['', '/index.php', rtrim(HOME, '/')], true);
$slug = str_starts_with($path, HOME) ? substr($path, strlen(HOME)) : '';
$isPolicy = isset(POLICIES[$slug]);
if (!$isHome && !$isService && !$isPolicy && !$isAbout) {
    http_response_code(404);
    exit('Page not found. <a href="/">Return home</a>');
}

if (($isHome || $isService) && !is_dir(STORAGE)) {
    // The form handlers already report a failed write if hosting permissions prevent creation.
    @mkdir(STORAGE, 0700);
}
if ($isHome) {
    require APP . '/reviews.php';
    $reviewForm = handleReview();
    $reviews = publishedReviews();
} elseif ($isService) {
    require APP . '/config/plans.php';
    require APP . '/contact.php';
    $json = $_SERVER['REQUEST_METHOD'] === 'POST'
        && (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json' || ($_POST['kind'] ?? '') === 'quote');
    $form = handleContact($serviceKey, $json);
    if ($json) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => $form['success'], 'error' => $form['error'], 'token' => $_SESSION['token']]);
        exit;
    }
}
// The local PHP preview shows the animation even in reduced-motion browsers.
$localPreview = PHP_SAPI === 'cli-server'
    && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$fullMotion = ($isHome || $isService || $isAbout)
    && ($_GET['motion'] ?? ($localPreview ? 'full' : 'system')) === 'full';

[$title, $stylesheet] = match (true) {
    $isPolicy => [POLICIES[$slug][0], 'policies'],
    $isService => [SERVICES[$serviceKey], 'maintenance'],
    $isAbout => ['About us', 'about'],
    default => ['Homepage', 'home'],
};
?>
<!doctype html>
<html lang="en-US" data-palette="<?= escape(PALETTE) ?>"<?= $fullMotion ? ' data-motion="full"' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> - <?= escape(COMPANY) ?></title>
    <link rel="icon" href="/assets/img/usdigicare.svg">
    <link rel="preload" href="/assets/fonts/montserrat-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/poppins-latin-600-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/site.css">
    <link rel="stylesheet" href="/assets/<?= $stylesheet ?>.css">
    <script defer src="/assets/site.js"></script>
    <?php if ($isHome || $isService): ?>
        <link rel="stylesheet" href="/assets/maintenance-motion.css">
        <script defer src="/assets/scenes.js"></script>
    <?php endif; ?>
    <?php if ($isHome): ?>
        <link rel="stylesheet" href="/assets/laptop.css">
        <link rel="stylesheet" href="/assets/map.css">
        <script defer src="/assets/review-carousel.js"></script>
    <?php endif; ?>
    <link rel="stylesheet" href="/assets/palettes.css">
    <?php Integrations::advertising('head'); ?>
</head>
<body>
<?php require APP . '/views/header.php'; ?>
<main id="main">
    <?php
    if ($isPolicy) {
        require APP . '/views/policy.php';
    } elseif ($isAbout) {
        require APP . '/views/about.php';
    } else {
        require APP . ($isService ? '/views/maintenance.php' : '/views/home.php');
        Integrations::advertising('before-services');
        require APP . '/views/services.php';
        if ($isHome) {
            require APP . '/views/reviews.php';
            require APP . '/views/faqs.php';
        }
    }
    ?>
</main>
<?php
require APP . '/views/footer.php';
Integrations::chat();
?>
</body>
</html>
