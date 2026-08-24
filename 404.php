<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/service-data.php';

// A missing URL must stay a real 404 even if the database is unavailable.
http_response_code(404);
header('X-Robots-Tag: noindex, follow', true);
$meta = [
  'title' => "Page Not Found | CopyLume",
  'description' => "The page you requested could not be found on CopyLume.",
  'keywords' => "CopyLume 404",
  'url' => SITE_URL . "/404",
  'canonical' => SITE_URL . "/404",
  'robots' => 'noindex,follow'
];

include 'includes/header.php';
?>

<section class="cl-page-hero"><div class="cl-container cl-hero-centered"><span class="cl-eyebrow">404</span><h1>Page not found</h1><p>The page may have moved, or the URL may be incorrect.</p><div class="cl-actions"><a class="cl-btn cl-btn-primary" href="<?= copylume_url() ?>">Go Home</a><a class="cl-btn cl-btn-secondary" href="<?= copylume_url('services') ?>">View Services</a></div></div></section>
<?php include 'includes/footer.php'; ?>
