<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/service-data.php';
require_once __DIR__ . '/includes/silo-data.php';

$topics = copylume_topic_silos();
$topicSlug = strtolower(trim((string)($_GET['topic'] ?? ''), '/'));
if (!isset($topics[$topicSlug])) {
  http_response_code(404);
  include __DIR__ . '/404.php';
  exit;
}
$topic = $topics[$topicSlug];
$topic['slug'] = $topicSlug;
$canonicalUrl = rtrim(SITE_URL, '/') . '/topics/' . $topicSlug;

$pdo = null;
$posts = [];
if (defined('COPYLUME_DB_CONFIGURED') && COPYLUME_DB_CONFIGURED) {
  try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_TIMEOUT=>5]);
    $stmt = $pdo->query("SELECT title, slug, excerpt, category, created_at, featured_image FROM blogs WHERE status='published' AND slug IS NOT NULL AND TRIM(slug)<>'' ORDER BY created_at DESC LIMIT 100");
    foreach ($stmt->fetchAll() as $candidate) {
      if (copylume_topic_slug($candidate) !== $topicSlug) continue;
      $posts[] = $candidate;
      if (count($posts) >= 12) break;
    }
  } catch (Throwable $e) {
    $pdo = null;
    $posts = [];
    error_log('Topic hub blog query skipped: ' . $e->getMessage());
  }
}

$meta = ['title'=>$topic['title'],'description'=>$topic['description'],'canonical'=>$canonicalUrl,'url'=>$canonicalUrl];
$itemList = [];
foreach ($posts as $i => $post) {
  $itemList[] = ['@type'=>'ListItem','position'=>$i+1,'name'=>(string)$post['title'],'url'=>rtrim(SITE_URL,'/').'/blog/'.rawurlencode((string)$post['slug'])];
}
$graph = [
  ['@type'=>'CollectionPage','@id'=>$canonicalUrl.'#webpage','url'=>$canonicalUrl,'name'=>$topic['name'].' Hub','description'=>$topic['description'],'isPartOf'=>['@id'=>rtrim(SITE_URL,'/').'/#website'],'about'=>['@type'=>'Thing','name'=>$topic['name']],'breadcrumb'=>['@id'=>$canonicalUrl.'#breadcrumb'],'inLanguage'=>'en'],
  ['@type'=>'BreadcrumbList','@id'=>$canonicalUrl.'#breadcrumb','itemListElement'=>[
    ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>rtrim(SITE_URL,'/').'/' ],
    ['@type'=>'ListItem','position'=>2,'name'=>'Topics','item'=>rtrim(SITE_URL,'/').'/topics'],
    ['@type'=>'ListItem','position'=>3,'name'=>$topic['name'],'item'=>$canonicalUrl],
  ]],
];
if ($itemList) {
  $graph[] = ['@type'=>'ItemList','@id'=>$canonicalUrl.'#articles','name'=>$topic['name'].' articles','numberOfItems'=>count($itemList),'itemListElement'=>$itemList];
  $graph[0]['mainEntity'] = ['@id'=>$canonicalUrl.'#articles'];
}
$schema_markup = json_encode(['@context'=>'https://schema.org','@graph'=>$graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
include __DIR__ . '/includes/header.php';
?>
<style>
.cl-th{font-family:var(--copylume-font,"Google Sans",system-ui,sans-serif);color:#1f2937}.cl-th-wrap{width:min(1160px,calc(100% - 40px));margin:0 auto}.cl-th-hero{padding:84px 0 64px;background:linear-gradient(135deg,#ecfdf5 0%,#f7f6f1 68%,#fff 100%)}.cl-th-kicker{display:inline-flex;padding:7px 11px;border:1px solid #a7f3d0;border-radius:999px;background:#fff;color:#047857;font-size:.76rem;font-weight:850;letter-spacing:.06em;text-transform:uppercase}.cl-th-hero h1{max-width:850px;margin:18px 0 14px;color:#0a0a0b;font-size:clamp(2.4rem,5vw,4.3rem);line-height:1.02;letter-spacing:-.055em}.cl-th-hero p{max-width:800px;margin:0;color:#4b5563;font-size:1.07rem;line-height:1.75}.cl-th-answer{max-width:920px;margin-top:26px;padding:20px 22px;border:1px solid #d1fae5;border-radius:13px;background:#fff}.cl-th-answer strong{display:block;margin-bottom:5px;color:#0a0a0b}.cl-th-section{padding:70px 0}.cl-th-section.alt{background:#f7f6f1}.cl-th-head{margin-bottom:28px}.cl-th-head h2{margin:0 0 8px;color:#0a0a0b;font-size:clamp(1.8rem,3vw,2.45rem);letter-spacing:-.035em}.cl-th-head p{max-width:740px;margin:0;color:#6b7280;line-height:1.7}.cl-th-resource-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.cl-th-resource{display:block;padding:18px;border:1px solid #e5e7eb;border-radius:13px;background:#fff;text-decoration:none!important}.cl-th-resource span{display:block;color:#059669;font-size:.72rem;font-weight:850;text-transform:uppercase;letter-spacing:.05em}.cl-th-resource strong{display:block;margin-top:7px;color:#111827;font-size:1rem;line-height:1.4}.cl-th-resource:hover{border-color:#86d7b4}.cl-th-post-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}.cl-th-post{display:flex;flex-direction:column;padding:20px;border:1px solid #e5e7eb;border-radius:14px;background:#fff;text-decoration:none!important}.cl-th-post .cat{color:#047857;font-size:.73rem;font-weight:800;text-transform:uppercase}.cl-th-post strong{margin-top:8px;color:#111827;font-size:1.03rem;line-height:1.4}.cl-th-post p{margin:9px 0 0;color:#6b7280;line-height:1.6;font-size:.9rem}.cl-th-empty{padding:22px;border:1px dashed #cbd5e1;border-radius:12px;color:#6b7280;background:#fff}.cl-th-cross{display:flex;flex-wrap:wrap;gap:10px}.cl-th-cross a{display:inline-flex;padding:10px 14px;border:1px solid #d1fae5;border-radius:999px;background:#fff;color:#047857!important;font-weight:800;text-decoration:none!important}@media(max-width:860px){.cl-th-resource-grid,.cl-th-post-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:560px){.cl-th-resource-grid,.cl-th-post-grid{grid-template-columns:1fr}.cl-th-section{padding:54px 0}.cl-th-hero{padding:62px 0 52px}}
</style>
<div class="cl-th">
  <section class="cl-th-hero"><div class="cl-th-wrap">
    <nav class="cl-breadcrumb" aria-label="Breadcrumb">
      <a href="<?= sanitize(copylume_url()) ?>">Home</a>
      <span aria-hidden="true">›</span>
      <a href="<?= sanitize(copylume_url('topics')) ?>">Topics</a>
      <span aria-hidden="true">›</span>
      <span aria-current="page"><?= sanitize($topic['name']) ?></span>
    </nav>
    <span class="cl-th-kicker"><?= sanitize($topic['short']) ?> topic hub</span>
    <h1><?= sanitize($topic['name']) ?></h1>
    <p><?= sanitize($topic['description']) ?></p>
    <div class="cl-th-answer"><strong>What is <?= sanitize($topic['short']) ?>?</strong><?= sanitize($topic['definition']) ?></div>
  </div></section>

  <section class="cl-th-section"><div class="cl-th-wrap">
    <div class="cl-th-head"><h2>Core <?= sanitize($topic['short']) ?> resources</h2><p>Services, tools, research and methodology pages that define and support this topic across copylume.</p></div>
    <div class="cl-th-resource-grid">
      <?php foreach ($topic['resources'] as $resource): ?>
        <a class="cl-th-resource" href="<?= sanitize(copylume_url($resource['path'])) ?>"><span><?= sanitize($resource['type']) ?></span><strong><?= sanitize($resource['label']) ?></strong></a>
      <?php endforeach; ?>
    </div>
  </div></section>

  <section class="cl-th-section alt"><div class="cl-th-wrap">
    <div class="cl-th-head"><h2>Latest <?= sanitize($topic['short']) ?> guides</h2><p>Articles are assigned to the hub from their visible category, title and excerpt. The original blog URLs remain unchanged.</p></div>
    <?php if ($posts): ?><div class="cl-th-post-grid">
      <?php foreach ($posts as $post): ?>
        <a class="cl-th-post" href="<?= sanitize(copylume_url('blog/' . rawurlencode((string)$post['slug']))) ?>">
          <span class="cat"><?= sanitize($post['category'] ?: $topic['short']) ?></span>
          <strong><?= sanitize($post['title']) ?></strong>
          <?php if (!empty($post['excerpt'])): ?><p><?= sanitize(excerpt((string)$post['excerpt'], 130)) ?></p><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div><?php else: ?><div class="cl-th-empty">No published articles are currently assigned to this hub. The hub remains useful through its connected service, tool, research and methodology pages.</div><?php endif; ?>
  </div></section>

  <section class="cl-th-section"><div class="cl-th-wrap"><div class="cl-th-head"><h2>Explore adjacent topic silos</h2><p>Use cross-silo links only where the concepts genuinely overlap.</p></div><div class="cl-th-cross">
    <a href="<?= sanitize(copylume_url('topics')) ?>">All topic hubs</a>
    <?php foreach ($topics as $slug => $other): if ($slug === $topicSlug) continue; ?><a href="<?= sanitize(copylume_url('topics/' . $slug)) ?>"><?= sanitize($other['short']) ?> hub</a><?php endforeach; ?>
    <a href="<?= sanitize(copylume_url('industries')) ?>">Industry directory</a>
  </div></div></section>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
