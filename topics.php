<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/service-data.php';
require_once __DIR__ . '/includes/silo-data.php';
$pdo = null;
if (defined('COPYLUME_DB_CONFIGURED') && COPYLUME_DB_CONFIGURED) {
  try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_TIMEOUT=>5]);
  } catch (Throwable $e) { $pdo = null; }
}
$topicSilos = copylume_topic_silos();
$canonicalUrl = rtrim(SITE_URL, '/') . '/topics';
$meta = [
  'title' => 'SEO, AEO & GEO Content Hubs | copylume',
  'description' => 'Explore copylume topic hubs for SEO, AEO, GEO and B2B content strategy, connecting guides, services, tools, research and buyer-focused resources.',
  'canonical' => $canonicalUrl,
  'url' => $canonicalUrl,
];
$itemList = [];
$pos = 1;
foreach ($topicSilos as $slug => $topic) {
  $itemList[] = ['@type'=>'ListItem','position'=>$pos++,'name'=>$topic['name'],'url'=>rtrim(SITE_URL,'/').'/topics/'.$slug];
}
$schema_markup = json_encode([
  '@context'=>'https://schema.org',
  '@graph'=>[
    ['@type'=>'CollectionPage','@id'=>$canonicalUrl.'#webpage','url'=>$canonicalUrl,'name'=>'copylume Search & Content Topic Hubs','description'=>$meta['description'],'isPartOf'=>['@id'=>rtrim(SITE_URL,'/').'/#website'],'mainEntity'=>['@id'=>$canonicalUrl.'#topics'],'breadcrumb'=>['@id'=>$canonicalUrl.'#breadcrumb'],'inLanguage'=>'en'],
    ['@type'=>'ItemList','@id'=>$canonicalUrl.'#topics','numberOfItems'=>count($itemList),'itemListElement'=>$itemList],
    ['@type'=>'BreadcrumbList','@id'=>$canonicalUrl.'#breadcrumb','itemListElement'=>[
      ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>rtrim(SITE_URL,'/').'/' ],
      ['@type'=>'ListItem','position'=>2,'name'=>'Topics','item'=>$canonicalUrl],
    ]],
  ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
include __DIR__ . '/includes/header.php';
?>
<style>
.cl-topic-index{font-family:var(--copylume-font,"Google Sans",system-ui,sans-serif);color:#1f2937}.cl-topic-wrap{width:min(1160px,calc(100% - 40px));margin:0 auto}.cl-topic-hero{padding:88px 0 72px;background:linear-gradient(135deg,#ecfdf5,#f7f6f1 68%,#fff)}.cl-topic-eyebrow{display:inline-flex;padding:7px 11px;border:1px solid #a7f3d0;border-radius:999px;background:#fff;color:#047857;font-size:.76rem;font-weight:800;text-transform:uppercase;letter-spacing:.04em}.cl-topic-hero h1{max-width:850px;margin:18px 0 15px;color:#0a0a0b;font-size:clamp(2.4rem,5vw,4.4rem);line-height:1.02;letter-spacing:-.055em}.cl-topic-hero p{max-width:770px;margin:0;color:#4b5563;font-size:1.08rem;line-height:1.75}.cl-topic-section{padding:72px 0}.cl-topic-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.cl-topic-card{padding:28px;border:1px solid #e5e7eb;border-radius:16px;background:#fff;box-shadow:0 10px 30px rgba(10,10,11,.04)}.cl-topic-card .short{color:#059669;font-size:.78rem;font-weight:850;letter-spacing:.08em}.cl-topic-card h2{margin:10px 0 10px;color:#0a0a0b;font-size:1.55rem;letter-spacing:-.03em}.cl-topic-card p{margin:0;color:#5b6470;line-height:1.7}.cl-topic-card>a{display:inline-flex;margin-top:18px;color:#047857!important;font-weight:800;text-decoration:none!important}.cl-topic-resources{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}.cl-topic-resources a{padding:8px 10px;border-radius:999px;background:#ecfdf5;color:#065f46!important;font-size:.78rem;font-weight:750;text-decoration:none!important}@media(max-width:720px){.cl-topic-grid{grid-template-columns:1fr}.cl-topic-section{padding:54px 0}.cl-topic-hero{padding:64px 0 54px}}
</style>
<div class="cl-topic-index">
  <section class="cl-topic-hero"><div class="cl-topic-wrap"><nav class="cl-breadcrumb" aria-label="Breadcrumb"><a href="<?= sanitize(copylume_url()) ?>">Home</a><span aria-hidden="true"> › </span><span aria-current="page">Topics</span></nav><span class="cl-topic-eyebrow">Topical silos</span><h1>SEO, AEO, GEO & B2B Content Hubs</h1><p>These hubs connect educational articles with the services, tools, research and entities that support each topic. Existing URLs stay unchanged; the hubs add a clear parent layer for users and crawlers.</p></div></section>
  <section class="cl-topic-section"><div class="cl-topic-wrap"><div class="cl-topic-grid">
    <?php foreach ($topicSilos as $slug => $topic): ?>
      <article class="cl-topic-card">
        <span class="short"><?= sanitize($topic['short']) ?></span>
        <h2><?= sanitize($topic['name']) ?></h2>
        <p><?= sanitize($topic['definition']) ?></p>
        <a href="<?= sanitize(copylume_url('topics/' . $slug)) ?>">Explore the <?= sanitize($topic['short']) ?> hub →</a>
        <div class="cl-topic-resources" aria-label="Featured <?= sanitize($topic['short']) ?> resources">
          <?php foreach (array_slice($topic['resources'], 0, 3) as $resource): ?>
            <a href="<?= sanitize(copylume_url($resource['path'])) ?>"><?= sanitize($resource['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div></div></section>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
