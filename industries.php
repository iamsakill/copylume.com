<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/service-data.php';
require_once __DIR__ . '/includes/silo-data.php';

// Header/footer can use the database when available, but this hub remains
// renderable even during a temporary database outage.
$pdo = null;
if (defined('COPYLUME_DB_CONFIGURED') && COPYLUME_DB_CONFIGURED) {
  try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
      PDO::ATTR_TIMEOUT => 5,
    ]);
  } catch (Throwable $e) {
    $pdo = null;
    error_log('Industries hub database connection skipped: ' . $e->getMessage());
  }
}

$groups = copylume_industry_groups();
$industryItems = [];
$position = 1;
foreach ($groups as $group) {
  foreach (($group['services'] ?? []) as $service) {
    $industryItems[] = [
      '@type' => 'ListItem',
      'position' => $position++,
      'name' => $service['name'] . ' Content Writing Services',
      'url' => rtrim(SITE_URL, '/') . '/services/' . $service['slug'],
    ];
  }
}

$canonicalUrl = rtrim(SITE_URL, '/') . '/industries';
$meta = [
  'title' => 'Industry Content Writing Services | 49 Markets | copylume',
  'description' => 'Explore copylume content writing services across 49 industries, including SaaS, cybersecurity, FinTech, healthcare, legal, manufacturing, real estate and more.',
  'canonical' => $canonicalUrl,
  'url' => $canonicalUrl,
];
$schema_markup = json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'CollectionPage',
      '@id' => $canonicalUrl . '#webpage',
      'url' => $canonicalUrl,
      'name' => 'Industry Content Writing Services',
      'description' => $meta['description'],
      'isPartOf' => ['@id' => rtrim(SITE_URL, '/') . '/#website'],
      'about' => [
        '@type' => 'Thing',
        'name' => 'Industry-specific B2B content writing',
      ],
      'mainEntity' => ['@id' => $canonicalUrl . '#industries'],
      'breadcrumb' => ['@id' => $canonicalUrl . '#breadcrumb'],
      'inLanguage' => 'en',
    ],
    [
      '@type' => 'ItemList',
      '@id' => $canonicalUrl . '#industries',
      'name' => 'copylume industry content writing services',
      'numberOfItems' => count($industryItems),
      'itemListElement' => $industryItems,
    ],
    [
      '@type' => 'BreadcrumbList',
      '@id' => $canonicalUrl . '#breadcrumb',
      'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => rtrim(SITE_URL, '/') . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Industries', 'item' => $canonicalUrl],
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
include __DIR__ . '/includes/header.php';
?>
<style>
.cl-silo-page{font-family:var(--copylume-font,"Google Sans",system-ui,sans-serif);color:#1f2937;background:#fff}.cl-silo-wrap{width:min(1180px,calc(100% - 40px));margin:0 auto}.cl-silo-hero{padding:88px 0 70px;background:linear-gradient(135deg,#ecfdf5 0%,#f7f6f1 65%,#fff 100%);border-bottom:1px solid #e5e7eb}.cl-silo-kicker{display:inline-flex;padding:7px 11px;border:1px solid #a7f3d0;border-radius:999px;background:#fff;color:#047857;font-size:.78rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase}.cl-silo-hero h1{max-width:820px;margin:18px 0 16px;color:#0a0a0b;font-size:clamp(2.35rem,5vw,4.4rem);line-height:1.02;letter-spacing:-.055em}.cl-silo-hero p{max-width:780px;margin:0;color:#4b5563;font-size:1.08rem;line-height:1.75}.cl-silo-answer{margin-top:28px;max-width:900px;padding:20px 22px;border-left:4px solid #059669;border-radius:0 12px 12px 0;background:#fff;box-shadow:0 10px 28px rgba(10,10,11,.05)}.cl-silo-answer strong{display:block;color:#0a0a0b;margin-bottom:6px}.cl-silo-section{padding:72px 0}.cl-silo-section.alt{background:#f7f6f1}.cl-silo-head{display:flex;justify-content:space-between;align-items:end;gap:28px;margin-bottom:28px}.cl-silo-head h2{margin:0;color:#0a0a0b;font-size:clamp(1.8rem,3vw,2.5rem);letter-spacing:-.035em}.cl-silo-head p{max-width:620px;margin:8px 0 0;line-height:1.7;color:#6b7280}.cl-silo-count{font-weight:800;color:#047857;white-space:nowrap}.cl-silo-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}.cl-silo-card{display:block;padding:20px;border:1px solid #e5e7eb;border-radius:14px;background:#fff;color:#111827!important;text-decoration:none!important;transition:.2s ease}.cl-silo-card:hover,.cl-silo-card:focus{border-color:#86d7b4;transform:translateY(-2px);box-shadow:0 12px 30px rgba(10,10,11,.06)}.cl-silo-card span{display:block;color:#047857;font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.04em}.cl-silo-card strong{display:block;margin-top:8px;font-size:1.04rem;line-height:1.35}.cl-silo-path{margin-top:8px;color:#6b7280;font-size:.8rem}.cl-silo-links{display:flex;flex-wrap:wrap;gap:10px}.cl-silo-pill{display:inline-flex;padding:10px 14px;border:1px solid #d1fae5;border-radius:999px;background:#fff;color:#047857!important;font-weight:750;text-decoration:none!important}.cl-silo-pill:hover{background:#ecfdf5}.cl-silo-group+.cl-silo-group{margin-top:48px}@media(max-width:880px){.cl-silo-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.cl-silo-head{align-items:start;flex-direction:column}}@media(max-width:560px){.cl-silo-grid{grid-template-columns:1fr}.cl-silo-hero{padding:64px 0 54px}.cl-silo-section{padding:54px 0}}
</style>
<div class="cl-silo-page">
  <section class="cl-silo-hero">
    <div class="cl-silo-wrap">
      <nav class="cl-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= sanitize(copylume_url()) ?>">Home</a>
        <span aria-hidden="true">›</span>
        <span aria-current="page">Industries</span>
      </nav>
      <span class="cl-silo-kicker">Industry silo</span>
      <h1>Industry Content Writing Services</h1>
      <p>Choose the market closest to your buyers. Each industry page connects terminology, buyer questions, service context and supporting content without changing the URL structure already used across copylume.</p>
      <div class="cl-silo-answer"><strong>What are industry content writing services?</strong>Industry content writing applies a writing service to the terminology, buyers, risks, workflows and search questions of a specific market. The hub below connects 49 market pages to one clear parent topic.</div>
    </div>
  </section>

  <section class="cl-silo-section">
    <div class="cl-silo-wrap">
      <?php foreach ($groups as $group): ?>
        <section class="cl-silo-group" aria-labelledby="industry-<?= sanitize(generateSlug($group['heading'])) ?>">
          <div class="cl-silo-head">
            <div>
              <h2 id="industry-<?= sanitize(generateSlug($group['heading'])) ?>"><?= sanitize($group['heading']) ?></h2>
              <p><?= sanitize($group['description']) ?></p>
            </div>
            <span class="cl-silo-count"><?= count($group['services']) ?> markets</span>
          </div>
          <div class="cl-silo-grid">
            <?php foreach ($group['services'] as $service): ?>
              <a class="cl-silo-card" href="<?= sanitize(copylume_url('services/' . $service['slug'])) ?>">
                <span>Industry content</span>
                <strong><?= sanitize($service['name']) ?> Content Writing Services</strong>
                <div class="cl-silo-path">/services/<?= sanitize($service['slug']) ?></div>
              </a>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="cl-silo-section alt">
    <div class="cl-silo-wrap">
      <div class="cl-silo-head"><div><h2>Connect industry expertise with search topics</h2><p>These hubs organize the supporting guidance that explains how copylume approaches traditional search, direct answers and generative search.</p></div></div>
      <div class="cl-silo-links">
        <a class="cl-silo-pill" href="<?= sanitize(copylume_url('services')) ?>">All writing services</a>
        <a class="cl-silo-pill" href="<?= sanitize(copylume_url('topics/seo')) ?>">SEO content hub</a>
        <a class="cl-silo-pill" href="<?= sanitize(copylume_url('topics/aeo')) ?>">AEO content hub</a>
        <a class="cl-silo-pill" href="<?= sanitize(copylume_url('topics/geo')) ?>">GEO & AI search hub</a>
        <a class="cl-silo-pill" href="<?= sanitize(copylume_url('blog')) ?>">Blog</a>
      </div>
    </div>
  </section>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
