<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Canonical XML sitemap
|--------------------------------------------------------------------------
|
| Only approved public and indexable URLs are listed here. All URLs use
| HTTPS, the non-www host and no trailing slash except on the homepage.
|
| Static pages intentionally omit <lastmod>. File upload times are not a
| reliable signal of meaningful content updates. Database blog posts currently use
| content_modified_at for blog <lastmod>, with safe publication/creation fallbacks.
|
*/

ini_set('display_errors', '0');
error_reporting(E_ALL);
ob_start();

require_once __DIR__ . '/config/config.php';

if (ob_get_length() > 0) {
    ob_clean();
}

header('Content-Type: application/xml; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=3600');

/* Keep the sitemap host fixed to the preferred canonical domain. */
$baseUrl = 'https://copylume.com';
$addedUrls = [];

/**
 * Open the database without allowing a temporary DB failure to break the
 * static part of the sitemap.
 */
$pdo = null;

try {
    $dsn = 'mysql:host=' . DB_HOST
        . ';dbname=' . DB_NAME
        . ';charset=' . DB_CHARSET;

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (Throwable $e) {
    error_log('Sitemap database connection error: ' . $e->getMessage());
}

function xmlEscape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_XML1 | ENT_QUOTES,
        'UTF-8'
    );
}

/**
 * Return an ISO date only when the source contains a valid date.
 */
function sitemapDate(?string $date): ?string
{
    if ($date === null || trim($date) === '') {
        return null;
    }

    $timestamp = strtotime($date);

    return $timestamp === false
        ? null
        : gmdate('Y-m-d', $timestamp);
}

/**
 * Add one preferred canonical URL and prevent duplicates.
 */
function addUrl(string $url, ?string $lastmod = null): void
{
    global $addedUrls, $baseUrl;

    $url = trim($url);

    if ($url === '') {
        return;
    }

    $canonicalBase = rtrim($baseUrl, '/');
    $url = rtrim($url, '/');

    if ($url === $canonicalBase) {
        $url = $canonicalBase . '/';
    }

    /* Do not allow accidental off-domain URLs into the sitemap. */
    if ($url !== $canonicalBase . '/'
        && strpos($url, $canonicalBase . '/') !== 0) {
        return;
    }

    if (isset($addedUrls[$url])) {
        return;
    }

    $addedUrls[$url] = true;

    echo "  <url>\n";
    echo '    <loc>' . xmlEscape($url) . "</loc>\n";

    if ($lastmod !== null) {
        echo '    <lastmod>' . xmlEscape($lastmod) . "</lastmod>\n";
    }

    echo "  </url>\n";
}

/**
 * Add a static route only when its source PHP file exists.
 * Static routes intentionally do not use filemtime() as <lastmod>.
 */
function addFilePage(string $path, string $sourceFile): void
{
    global $baseUrl;

    if (!is_file($sourceFile)) {
        return;
    }

    addUrl($baseUrl . '/' . trim($path, '/'));
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

/* Homepage */
if (is_file(__DIR__ . '/index.php')) {
    addUrl($baseUrl);
}

/* Approved root pages only. */
$rootPages = [
    'about' => 'about.php',
    'career' => 'career.php',
    'case-studies' => 'case-studies.php',
    'contact' => 'contact.php',
    'disclaimer' => 'disclaimer.php',
    'faq' => 'faq.php',
    'pricing' => 'pricing.php',
    'privacy-policy' => 'privacy-policy.php',
    'decodes-framework' => 'decodes-framework.php',
    'satisfied-clients' => 'satisfied-clients.php',
    'terms-and-conditions' => 'terms-and-conditions.php',
];

foreach ($rootPages as $path => $file) {
    addFilePage($path, __DIR__ . '/' . $file);
}

/* Clean public hubs. */
addFilePage('services', __DIR__ . '/services/index.php');
addFilePage('industries', __DIR__ . '/industries.php');
addFilePage('topics', __DIR__ . '/topics.php');
addFilePage('tools', __DIR__ . '/tools/index.php');
addFilePage('blog', __DIR__ . '/blog.php');
addFilePage('statistics', __DIR__ . '/statistics/index.php');

/* Stable topical silo hubs. */
foreach (['seo', 'aeo', 'geo', 'b2b-content'] as $topicSlug) {
    if (is_file(__DIR__ . '/topic.php')) {
        addUrl($baseUrl . '/topics/' . $topicSlug);
    }
}

/*
 * Approved public statistics pages.
 * Keep this explicit so only finished, indexable research pages enter the
 * sitemap. Each page lives at /statistics/{slug}/index.php.
 */
$statisticsSlugs = [
    'content-writing-statistics',
    'content-writing-industry-statistics',
    'b2b-content-statistics',
    'seo-content-statistics',
    'blogging-statistics',
    'website-content-length-statistics',
    'content-writing-cost-pricing-statistics',
    // Temporarily excluded until /statistics/ai-content-writing-statistics
    // has its own correct canonical/meta instead of pointing at the general
    // content-writing-statistics page.
    'ai-search-aeo-geo-statistics',
    'content-writer-career-statistics',
];

foreach ($statisticsSlugs as $slug) {
    addFilePage(
        'statistics/' . $slug,
        __DIR__ . '/statistics/' . $slug . '/index.php'
    );
}

/* Current author page. */
addFilePage(
    'author/md-shakil-ahamed',
    __DIR__ . '/author/md-shakil-ahamed.php'
);

/*
 * Approved public service pages.
 * This explicit whitelist prevents helper or template files from entering the
 * sitemap merely because their filename happens to end in "-services.php".
 */
$serviceSlugs = [
    'accounting-content-writing-services',
    'addiction-treatment-content-writing-services',
    'adult-content-writing-services',
    'ai-content-writing-services',
    'assignment-writing-services',
    'automotive-content-writing-services',
    'blog-writing-services',
    'business-consulting-content-writing-services',
    'cannabis-content-writing-services',
    'case-study-writing-services',
    'chiropractic-content-writing-services',
    'cleaning-company-content-writing-services',
    'cloud-computing-content-writing-services',
    'construction-content-writing-services',
    'crypto-content-writing-services',
    'cybersecurity-content-writing-services',
    'dental-content-writing-services',
    'ebook-writing-services',
    'ecommerce-content-writing-services',
    'edtech-content-writing-services',
    'education-content-writing-services',
    'enterprise-software-content-writing-services',
    'finance-content-writing-services',
    'fintech-content-writing-services',
    'fitness-content-writing-services',
    'ghostwriting-services',
    'guest-post-writing-services',
    'healthcare-content-writing-services',
    'home-care-content-writing-services',
    'home-services-content-writing-services',
    'hospitality-content-writing-services',
    'hr-recruitment-content-writing-services',
    'hvac-content-writing-services',
    'igaming-content-writing-services',
    'immigration-law-content-writing-services',
    'insurance-content-writing-services',
    'interior-design-content-writing-services',
    'it-services-content-writing-services',
    'legal-content-writing-services',
    'linkedin-profile-writing-services',
    'logistics-content-writing-services',
    'manufacturing-content-writing-services',
    'med-spa-content-writing-services',
    'mortgage-content-writing-services',
    'msp-content-writing-services',
    'newsletter-writing-services',
    'nonprofit-content-writing-services',
    'personal-injury-content-writing-services',
    'plumbing-content-writing-services',
    'press-release-writing-services',
    'product-description-writing-services',
    'project-report-writing-services',
    'real-estate-content-writing-services',
    'restaurant-content-writing-services',
    'resume-writing-services',
    'rfp-writing-services',
    'roofing-content-writing-services',
    'saas-content-writing-services',
    'seo-content-writing-services',
    'social-media-writing-services',
    'software-content-writing-services',
    'solar-content-writing-services',
    'standard-operating-procedure-writing-services',
    'statement-of-purpose-writing-services',
    'technical-content-writing-services',
    'thesis-writing-services',
    'travel-content-writing-services',
    'veterinary-content-writing-services',
    'website-content-writing-services',
    'white-label-content-writing-services',
    'white-paper-writing-services',
];

foreach ($serviceSlugs as $slug) {
    addFilePage(
        'services/' . $slug,
        __DIR__ . '/services/' . $slug . '.php'
    );
}

/* Approved public tools. */
$toolSlugs = [
    'aeo-answer-readiness-checker',
    'autopilot',
    'content-decay-monitor',
    'content-optimizer',
    'content-roi-calculator',
    'geo-citation-readiness-checker',
    'headline-analyzer',
    'internal-link-finder',
    'keyword-cannibalization-checker',
    'schema-markup-generator',
    'seo-content-brief-generator',
    'serp-snippet-preview',
    'wordpress-optimizer',
    'writer-workspace',
];

foreach ($toolSlugs as $slug) {
    addFilePage(
        'tools/' . $slug,
        __DIR__ . '/tools/' . $slug . '.php'
    );
}

/* Published blog posts from the database. */
if ($pdo instanceof PDO) {
    try {
        $blogColumns = [];
        try {
            $blogColumns = $pdo->query("SHOW COLUMNS FROM blogs")->fetchAll(PDO::FETCH_COLUMN);
        } catch (Throwable $e) {}

        $hasPublishedAt = in_array('published_at', $blogColumns, true);
        $hasContentModifiedAt = in_array('content_modified_at', $blogColumns, true);

        $publishedSelect = $hasPublishedAt ? 'published_at' : 'NULL AS published_at';
        $modifiedSelect = $hasContentModifiedAt ? 'content_modified_at' : 'NULL AS content_modified_at';

        $blogQuery = "
            SELECT slug, created_at, {$publishedSelect}, {$modifiedSelect}
            FROM blogs
            WHERE status = 'published'
              AND slug IS NOT NULL
              AND TRIM(slug) != ''
            ORDER BY created_at DESC
        ";

        $blogs = $pdo->query($blogQuery);

        while ($blog = $blogs->fetch(PDO::FETCH_ASSOC)) {
            $slug = trim((string) ($blog['slug'] ?? ''), '/');

            if ($slug === '') {
                continue;
            }

            /* Reject malformed slugs and nested paths not supported by routing. */
            if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
                continue;
            }

            // Google recommends lastmod reflect the last significant page update.
            // Never use blogs.updated_at here because non-content writes can alter it.
            $lastSignificantDate = trim((string)($blog['content_modified_at'] ?? ''));
            if ($lastSignificantDate === '') {
                $lastSignificantDate = trim((string)($blog['published_at'] ?? ''));
            }
            if ($lastSignificantDate === '') {
                $lastSignificantDate = (string)($blog['created_at'] ?? '');
            }

            addUrl(
                $baseUrl . '/blog/' . $slug,
                sitemapDate($lastSignificantDate)
            );
        }
    } catch (Throwable $e) {
        error_log('Sitemap blogs error: ' . $e->getMessage());
    }
}

echo '</urlset>';