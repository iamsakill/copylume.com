<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/silo-data.php';
require_once 'includes/service-data.php';

$blogUrl = SITE_URL . '/blog';
$searchQuery = trim((string)($_GET['s'] ?? ''));
$selectedCategory = trim((string)($_GET['category'] ?? ''));
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$postsPerPage = 9;

$categories = [];
$posts = [];
$totalPosts = 0;
$totalPages = 1;
$featuredRawPost = null;
$featuredPost = null;
$authorImageColumn = null;
$authorProfiles = [];

try {
  $categoryStmt = $pdo->query(
    "SELECT DISTINCT category
     FROM blogs
     WHERE status = 'published'
       AND category IS NOT NULL
       AND TRIM(category) <> ''
     ORDER BY category ASC"
  );

  $categories = array_values(array_filter(array_map(
    static fn($row) => trim((string)($row['category'] ?? '')),
    $categoryStmt->fetchAll()
  )));
} catch (Throwable $e) {
  $categories = [];
}

/* Use an existing author-image column when the blog table provides one. */
try {
  $columnStmt = $pdo->query("SHOW COLUMNS FROM blogs");
  $availableColumns = array_map(
    static fn($row) => (string)($row['Field'] ?? ''),
    $columnStmt->fetchAll()
  );

  foreach (['author_image', 'author_image_url', 'author_avatar', 'author_avatar_url', 'author_photo', 'author_photo_url', 'author_profile_image', 'author_profile_photo', 'avatar', 'avatar_url', 'profile_image', 'profile_photo', 'profile_picture', 'profile_picture_url'] as $candidateColumn) {
    if (in_array($candidateColumn, $availableColumns, true)) {
      $authorImageColumn = $candidateColumn;
      break;
    }
  }
} catch (Throwable $e) {
  $authorImageColumn = null;
}

if ($selectedCategory !== '' && !in_array($selectedCategory, $categories, true)) {
  $selectedCategory = '';
}

$where = ["status = 'published'"];
$params = [];

if ($searchQuery !== '') {
  $where[] = '(title LIKE ? OR excerpt LIKE ? OR content LIKE ? OR category LIKE ?)';
  $like = '%' . $searchQuery . '%';
  array_push($params, $like, $like, $like, $like);
}

if ($selectedCategory !== '') {
  $where[] = 'category = ?';
  $params[] = $selectedCategory;
}

$whereSql = implode(' AND ', $where);

try {
  $authorImageSelect = $authorImageColumn !== null
    ? ", `{$authorImageColumn}` AS author_image"
    : ", NULL AS author_image";

  /* Keep the newest matching post as the featured article and do not repeat it in the 3 × 3 grid. */
  $featuredStmt = $pdo->prepare(
    "SELECT title, slug, excerpt, content, featured_image, author, category, created_at, updated_at{$authorImageSelect}
     FROM blogs
     WHERE {$whereSql}
     ORDER BY created_at DESC
     LIMIT 1"
  );
  $featuredStmt->execute($params);
  $featuredRawPost = $featuredStmt->fetch() ?: null;

  $gridWhere = $where;
  $gridParams = $params;
  $featuredSlug = trim((string)($featuredRawPost['slug'] ?? ''));

  if ($featuredSlug !== '') {
    $gridWhere[] = 'slug <> ?';
    $gridParams[] = $featuredSlug;
  }

  $gridWhereSql = implode(' AND ', $gridWhere);

  $countStmt = $pdo->prepare("SELECT COUNT(*) FROM blogs WHERE {$gridWhereSql}");
  $countStmt->execute($gridParams);
  $totalPosts = (int)$countStmt->fetchColumn();
  $totalPages = max(1, (int)ceil($totalPosts / $postsPerPage));
  $currentPage = min($currentPage, $totalPages);
  $offset = ($currentPage - 1) * $postsPerPage;

  $postsStmt = $pdo->prepare(
    "SELECT title, slug, excerpt, content, featured_image, author, category, created_at, updated_at{$authorImageSelect}
     FROM blogs
     WHERE {$gridWhereSql}
     ORDER BY created_at DESC
     LIMIT {$postsPerPage} OFFSET {$offset}"
  );
  $postsStmt->execute($gridParams);
  $posts = $postsStmt->fetchAll();

} catch (Throwable $e) {
  $posts = [];
  $featuredRawPost = null;
  $featuredPost = null;
  $totalPosts = 0;
  $totalPages = 1;
  $currentPage = 1;
}

/* Load the same active author profile images used on single blog pages. */
try {
  $archiveAuthorNames = [];

  if ($featuredRawPost !== null) {
    $featuredAuthorName = trim((string)($featuredRawPost['author'] ?? ''));
    if ($featuredAuthorName !== '') $archiveAuthorNames[$featuredAuthorName] = true;
  }

  foreach ($posts as $archivePost) {
    $archiveAuthorName = trim((string)($archivePost['author'] ?? ''));
    if ($archiveAuthorName !== '') $archiveAuthorNames[$archiveAuthorName] = true;
  }

  $archiveAuthorNames = array_keys($archiveAuthorNames);

  if (!empty($archiveAuthorNames)) {
    $profilePlaceholders = implode(',', array_fill(0, count($archiveAuthorNames), '?'));
    $profileStmt = $pdo->prepare(
      "SELECT name, image
       FROM writer_profiles
       WHERE status = 'active'
         AND name IN ({$profilePlaceholders})"
    );
    $profileStmt->execute($archiveAuthorNames);

    foreach ($profileStmt->fetchAll() as $profileRow) {
      $profileName = strtolower(trim((string)($profileRow['name'] ?? '')));
      if ($profileName !== '') $authorProfiles[$profileName] = $profileRow;
    }
  }
} catch (Throwable $e) {
  /* Older installs may not have writer_profiles. Blog cards still use safe fallbacks. */
  $authorProfiles = [];
}

if ($currentPage === 1 && $featuredRawPost !== null) {
  $featuredPost = copylume_blog_post_data($featuredRawPost, $authorProfiles);
}

function copylume_blog_archive_url(
  string $blogUrl,
  string $searchQuery,
  string $selectedCategory,
  int $page = 1,
  ?string $categoryOverride = null
): string {
  $params = [];
  $category = $categoryOverride !== null ? $categoryOverride : $selectedCategory;

  if ($searchQuery !== '') {
    $params['s'] = $searchQuery;
  }

  if ($category !== '') {
    $params['category'] = $category;
  }

  if ($page > 1) {
    $params['page'] = $page;
  }

  return $blogUrl . ($params ? '?' . http_build_query($params) : '');
}

function copylume_archive_clean_public_asset_path(string $path): string {
  $path = trim($path);
  if ($path === '') return '';

  if (preg_match('#^https?://#i', $path)) {
    $parts = parse_url($path);
    $urlPath = $parts['path'] ?? '';
    $assetPos = strpos($urlPath, '/assets/');
    if ($assetPos !== false) {
      $path = substr($urlPath, $assetPos + 1);
    } else {
      return $path;
    }
  }

  $path = str_replace('\\', '/', $path);
  $path = preg_replace('#^\.\./#', '', $path);
  $path = preg_replace('#^\./#', '', $path);
  $path = ltrim($path, '/');

  $assetPos = strpos($path, 'assets/images/uploads/');
  if ($assetPos !== false) return substr($path, $assetPos);
  if (strpos($path, 'uploads/') === 0) return 'assets/images/' . $path;
  if (strpos($path, 'images/uploads/') === 0) return 'assets/' . $path;

  return $path;
}

function copylume_archive_public_image_url(string $path): string {
  $path = trim($path);
  if ($path === '') return '';

  if (preg_match('#^https?://#i', $path)) {
    // assetUrl() safely canonicalizes admin-hosted /assets/ URLs only
    // when the same file exists on the public site.
    return assetUrl($path);
  }

  return assetUrl(copylume_archive_clean_public_asset_path($path));
}

function copylume_archive_default_author_image_path(string $authorName): string {
  $name = strtolower(trim($authorName));
  if (strpos($name, 'md shakil') !== false || strpos($name, 'shakil ahamed') !== false) {
    return 'assets/images/uploads/Author-Profile-DP.webp';
  }
  return '';
}

function copylume_archive_author_url(string $authorName): string {
  $authorName = trim($authorName);
  if ($authorName === '') return SITE_URL . '/blog';

  if (stripos($authorName, 'Md Shakil') !== false || stripos($authorName, 'Shakil Ahamed') !== false) {
    return SITE_URL . '/author/md-shakil-ahamed';
  }

  if (function_exists('copylume_author_link')) {
    $authorUrl = trim((string)copylume_author_link($authorName));
    if ($authorUrl !== '') return $authorUrl;
  }

  return SITE_URL . '/blog?author=' . rawurlencode($authorName);
}

function copylume_author_avatar_data_uri(string $author): string {
  /* Neutral profile portrait fallback. A stored author photo is always used first. */
  $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96">'
    . '<rect width="96" height="96" rx="48" fill="#E6F4EA"/>'
    . '<circle cx="48" cy="36" r="17" fill="#9ED8BB"/>'
    . '<path d="M19 84c3-19 14-29 29-29s26 10 29 29" fill="#5AB98C"/>'
    . '<circle cx="48" cy="48" r="46.5" fill="none" stroke="#CDE5D9" stroke-width="3"/>'
    . '</svg>';

  return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

function copylume_blog_post_data(array $post, array $authorProfiles = []): array {
  $title = preg_replace('/\bcopylume\b/i', 'copylume', (string)($post['title'] ?? 'Untitled article'));
  $slug = trim((string)($post['slug'] ?? ''));
  $excerptText = trim((string)($post['excerpt'] ?? ''));

  if ($excerptText === '') {
    $excerptText = excerpt((string)($post['content'] ?? ''), 120);
  }

  $excerptText = preg_replace('/\bcopylume\b/i', 'copylume', $excerptText);
  $author = preg_replace('/\bcopylume\b/i', 'copylume', trim((string)($post['author'] ?? 'copylume')));
  if ($author === '') $author = 'copylume';

  $category = trim((string)($post['category'] ?? 'B2B Content'));
  $dateRaw = (string)($post['created_at'] ?? 'now');
  $dateTimestamp = strtotime($dateRaw) ?: time();
  $dateLabel = date('M d, Y', $dateTimestamp);
  $dateIso = date('Y-m-d', $dateTimestamp);
  $imagePath = trim((string)($post['featured_image'] ?? ''));
  $imageUrl = $imagePath !== '' ? assetUrl($imagePath) : '';
  $postUrl = $slug !== '' ? SITE_URL . '/blog/' . rawurlencode($slug) : '#';
  $authorInitial = strtoupper(substr($author, 0, 1));
  $authorUrl = copylume_archive_author_url($author);

  $profileKey = strtolower(trim($author));
  $profileImagePath = trim((string)($authorProfiles[$profileKey]['image'] ?? ''));
  $postAuthorImagePath = trim((string)($post['author_image'] ?? ''));
  $defaultAuthorImagePath = copylume_archive_default_author_image_path($author);

  $authorImageUrl = '';
  $authorImageFallbackUrl = copylume_author_avatar_data_uri($author);

  if ($profileImagePath !== '') {
    $authorImageUrl = copylume_archive_public_image_url($profileImagePath);
    if ($defaultAuthorImagePath !== '') {
      $authorImageFallbackUrl = copylume_archive_public_image_url($defaultAuthorImagePath);
    }
  } elseif ($postAuthorImagePath !== '') {
    $authorImageUrl = copylume_archive_public_image_url($postAuthorImagePath);
    if ($defaultAuthorImagePath !== '') {
      $authorImageFallbackUrl = copylume_archive_public_image_url($defaultAuthorImagePath);
    }
  } elseif ($defaultAuthorImagePath !== '') {
    $authorImageUrl = copylume_archive_public_image_url($defaultAuthorImagePath);
  } else {
    $authorImageUrl = $authorImageFallbackUrl;
  }

  return compact(
    'title',
    'excerptText',
    'author',
    'authorUrl',
    'category',
    'dateLabel',
    'dateIso',
    'imageUrl',
    'postUrl',
    'authorInitial',
    'authorImageUrl',
    'authorImageFallbackUrl'
  );
}

$hasArchiveParams = $searchQuery !== '' || $selectedCategory !== '' || $currentPage > 1;

$meta = [
  'title' => 'B2B Content Writing Blog | SEO, AEO & GEO Insights',
  'description' => 'Practical guides on B2B content, SEO, AEO and GEO strategy, SaaS pages and technical writing to help you plan clearer, buyer-focused content.',
  'keywords' => 'B2B content writing blog, B2B content writing, SEO content writing, AEO content, GEO content, SaaS content writing, technical content writing, industry content writing',
  'url' => $blogUrl,
  'canonical' => $blogUrl,
  'og_type' => 'website',
  'robots' => $hasArchiveParams ? 'noindex,follow' : 'index,follow'
];

$itemList = [];
foreach ($posts as $index => $post) {
  $postSlug = trim((string)($post['slug'] ?? ''));
  if ($postSlug === '') continue;

  $itemList[] = [
    '@type' => 'ListItem',
    'position' => (($currentPage - 1) * $postsPerPage) + $index + 1,
    'url' => SITE_URL . '/blog/' . rawurlencode($postSlug),
    'name' => preg_replace('/\bcopylume\b/i', 'copylume', (string)($post['title'] ?? ''))
  ];
}

$schema_markup = json_encode([
  [
    '@context' => 'https://schema.org',
    '@type' => 'Blog',
    'name' => 'B2B Content Writing Blog',
    'url' => $blogUrl,
    'description' => $meta['description'],
    'publisher' => ['@id' => SITE_URL . '/#organization'],
    'isPartOf' => ['@id' => SITE_URL . '/#website'],
    'inLanguage' => 'en'
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Latest copylume blog posts',
    'itemListElement' => $itemList
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $blogUrl]
    ]
  ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);


include 'includes/header.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

:root {
  --cl-green: #059669;
  --cl-green-dark: #047857;
  --cl-green-darker: #065F46;
  --cl-green-soft: #ECFDF5;
  --cl-black: #0A0A0B;
  --cl-body: #5F6672;
  --cl-muted: #8A919D;
  --cl-white: #FFFFFF;
  --cl-border: #E6E8EC;
  --cl-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  --cl-ease: cubic-bezier(0.2, 0.8, 0.2, 1);
}

.cl-blog-page,
.cl-blog-page * {
  box-sizing: border-box;
  font-family: var(--cl-font) !important;
}

.cl-blog-page {
  overflow: hidden;
  color: var(--cl-body);
  background: var(--cl-white);
}

.cl-container {
  width: min(100% - 40px, 1110px);
  margin: 0 auto;
}

.cl-blog-main {
  padding: 10.25rem 0 5.25rem;
  background: linear-gradient(180deg, #F3F5F7 0%, #EEF2F5 100%);
}

/* Hero */
.cl-blog-hero {
  max-width: 820px;
  margin: 0 auto;
  text-align: center;
}

.cl-blog-label,
.cl-section-label {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 29px;
  padding: 0.38rem 0.72rem;
  border: 1px solid #DDE2E8;
  border-radius: 999px;
  background: #FFFFFF;
  color: var(--cl-green-dark);
  box-shadow: 0 5px 16px rgba(15, 23, 42, 0.06);
  font-size: 0.72rem;
  font-weight: 800;
  line-height: 1;
}

.cl-blog-hero h1 {
  max-width: 17ch;
  margin: 0 auto 1.2rem;
  color: var(--cl-black);
  font-size: clamp(2.7rem, 5vw, 4.35rem);
  font-weight: 800;
  line-height: 1.04;
  letter-spacing: -0.06em;
}

.cl-blog-hero p {
  max-width: 62ch;
  margin: 0 auto;
  color: var(--cl-body);
  font-size: 0.98rem;
  line-height: 1.7;
}

/* Featured article */
.cl-featured-wrap {
  margin-top: 3rem;
}

.cl-featured-post {
  display: grid;
  grid-template-columns: minmax(0, 1.04fr) minmax(0, 0.96fr);
  gap: 3rem;
  align-items: center;
}

.cl-featured-media,
.cl-featured-placeholder {
  width: 100%;
  aspect-ratio: 1.48 / 1;
  display: block;
  overflow: hidden;
  border-radius: 18px;
  background: #F0F2F4;
}

.cl-featured-media img {
  width: 100%;
  height: 100%;
  display: block;
  object-fit: contain;
  object-position: center;
  background: #FFFFFF;
  transition: transform 0.35s var(--cl-ease);
}

.cl-featured-post:hover .cl-featured-media img {
  transform: none;
}

.cl-featured-placeholder {
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--cl-green-dark);
  background: linear-gradient(135deg, #ECFDF5 0%, #F4F6F8 100%);
}

.cl-featured-placeholder svg {
  width: 58px;
  height: 58px;
  stroke-width: 1.6;
}

.cl-featured-copy {
  min-width: 0;
}

.cl-post-category {
  display: inline-flex;
  margin-bottom: 0.72rem;
  color: var(--cl-green-dark);
  font-size: 0.72rem;
  font-weight: 800;
  line-height: 1.2;
}

.cl-featured-copy h2 {
  max-width: 15ch;
  margin: 0 0 0.95rem;
  color: var(--cl-black);
  font-size: clamp(2rem, 3.4vw, 3rem);
  font-weight: 800;
  line-height: 1.08;
  letter-spacing: -0.055em;
}

.cl-featured-copy h2 a,
.cl-card-title a {
  color: inherit !important;
  text-decoration: none !important;
}

.cl-featured-copy p {
  max-width: 48ch;
  margin: 0 0 1.35rem;
  color: var(--cl-body);
  font-size: 0.91rem;
  line-height: 1.65;
}

.cl-post-meta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  color: #737B87;
  font-size: 0.75rem;
  line-height: 1.3;
}

.cl-author {
  min-width: 0;
  display: inline-flex;
  align-items: center;
  gap: 0.55rem;
}

.cl-author-link {
  color: inherit !important;
  text-decoration: none !important;
  transition: color 0.2s var(--cl-ease);
}

.cl-author-link:hover .cl-author-name,
.cl-author-link:focus-visible .cl-author-name {
  color: var(--cl-green-dark);
  text-decoration: underline;
  text-underline-offset: 3px;
}

.cl-author-avatar {
  width: 28px;
  height: 28px;
  flex: 0 0 28px;
  display: block;
  border: 1px solid #E2E7EC;
  border-radius: 50%;
  background: #FFFFFF;
  object-fit: cover;
  object-position: center;
}

.cl-author-name {
  overflow: hidden;
  color: #4D5560;
  font-weight: 650;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* Article heading and controls */
.cl-articles-section {
  margin-top: 2.25rem;
}

.cl-articles-heading {
  max-width: 720px;
  margin: 0 auto 1.65rem;
  text-align: center;
}

.cl-articles-heading h2 {
  margin: 0;
  color: var(--cl-black);
  font-size: clamp(2rem, 3.3vw, 3.15rem);
  font-weight: 800;
  line-height: 1.08;
  letter-spacing: -0.055em;
}

.cl-archive-controls {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.2rem;
  margin-bottom: 2rem;
}

.cl-topic-hub-nav {
  display: flex;
  flex-wrap: wrap;
  gap: .55rem;
  margin: 0 0 1rem;
}

.cl-topic-hub-link {
  display: inline-flex;
  align-items: center;
  min-height: 34px;
  padding: .58rem .9rem;
  border: 1px solid #CDE5D9;
  border-radius: 7px;
  background: #ECFDF5;
  color: #047857 !important;
  font-size: .72rem;
  font-weight: 750;
  text-decoration: none !important;
}

.cl-topic-hub-link:hover,
.cl-topic-hub-link:focus {
  border-color: #86D7B4;
  background: #DDF8EA;
}

.cl-category-filter-shell {
  min-width: 0;
  flex: 1 1 auto;
  overflow: visible;
}

.cl-category-filter {
  width: 100%;
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 0.55rem;
}

.cl-category-link {
  min-height: 34px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.58rem 0.9rem;
  border: 1px solid #DFE3E9;
  border-radius: 7px;
  background: #FFFFFF;
  color: #68707C !important;
  font-size: 0.72rem;
  font-weight: 650;
  line-height: 1;
  text-decoration: none !important;
  white-space: nowrap;
  transition: border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
}

.cl-category-link:hover,
.cl-category-link:focus,
.cl-category-link:focus-visible {
  border-color: #B7DCCB;
  background: #F4FBF7;
  color: var(--cl-green-dark) !important;
}

.cl-category-link.is-active {
  border-color: #CDE5D9;
  background: var(--cl-green-soft);
  color: var(--cl-green-dark) !important;
}

.cl-blog-search {
  width: 276px;
  flex: 0 0 276px;
  min-height: 36px;
  display: grid;
  grid-template-columns: 38px 1fr;
  align-items: center;
  border: 1px solid #DFE3E8;
  border-radius: 7px;
  background: #FFFFFF;
}

.cl-search-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: #8B939E;
}

.cl-search-icon svg {
  width: 15px;
  height: 15px;
  stroke-width: 2;
}

.cl-blog-search input {
  width: 100%;
  min-width: 0;
  min-height: 34px;
  padding: 0 0.8rem 0 0;
  border: 0;
  outline: none;
  background: transparent;
  color: var(--cl-black);
  font-size: 0.74rem;
}

.cl-blog-search:focus-within {
  border-color: var(--cl-green);
  box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.08);
}

.cl-search-note {
  margin: -0.7rem 0 1.45rem;
  color: var(--cl-muted);
  font-size: 0.8rem;
  text-align: right;
}

/* 3 × 3 article grid */
.cl-article-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 2.5rem 1.8rem;
}

.cl-blog-card {
  min-width: 0;
}

.cl-card-media,
.cl-card-placeholder {
  width: 100%;
  aspect-ratio: 1.54 / 1;
  display: block;
  overflow: hidden;
  border-radius: 12px;
  background: #F0F2F4;
}

.cl-card-media img {
  width: 100%;
  height: 100%;
  display: block;
  object-fit: contain;
  object-position: center;
  background: #FFFFFF;
  transition: transform 0.35s var(--cl-ease);
}

.cl-blog-card:hover .cl-card-media img {
  transform: none;
}

.cl-card-placeholder {
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--cl-green-dark);
  background: linear-gradient(135deg, #ECFDF5 0%, #F2F4F6 100%);
}

.cl-card-placeholder svg {
  width: 42px;
  height: 42px;
  stroke-width: 1.7;
}

.cl-card-body {
  padding-top: 1rem;
}

.cl-card-body .cl-post-category {
  margin-bottom: 0.62rem;
}

.cl-card-title {
  margin: 0 0 0.65rem;
  color: var(--cl-black);
  font-size: 1.08rem;
  font-weight: 800;
  line-height: 1.28;
  letter-spacing: -0.028em;
}

.cl-card-excerpt {
  margin: 0 0 1rem;
  color: var(--cl-body);
  font-size: 0.82rem;
  line-height: 1.62;
}

.cl-card-body .cl-post-meta {
  font-size: 0.72rem;
}

.cl-card-body .cl-author-avatar {
  width: 25px;
  height: 25px;
  flex-basis: 25px;
  font-size: 0.66rem;
}

.cl-empty-state {
  max-width: 720px;
  margin: 2rem auto 0;
  padding: 3rem 1.5rem;
  border: 1px solid var(--cl-border);
  border-radius: 12px;
  background: #FAFBFC;
  text-align: center;
}

.cl-empty-state h2 {
  margin: 0 0 0.7rem;
  color: var(--cl-black);
  font-size: 1.4rem;
}

.cl-empty-state p {
  margin: 0;
  line-height: 1.65;
}

/* Pagination */
.cl-pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 0.55rem;
  margin-top: 2.5rem;
}

.cl-page-link,
.cl-page-number,
.cl-page-ellipsis {
  min-width: 40px;
  min-height: 40px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.7rem 0.85rem;
  border: 1px solid #DFE3E8;
  border-radius: 7px;
  background: #FFFFFF;
  color: var(--cl-black) !important;
  font-size: 0.78rem;
  font-weight: 750;
  line-height: 1;
  text-decoration: none !important;
  transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
}

.cl-page-link {
  min-width: auto;
  padding-inline: 1rem;
}

.cl-page-link:hover,
.cl-page-link:focus,
.cl-page-link:focus-visible,
.cl-page-number:hover,
.cl-page-number:focus,
.cl-page-number:focus-visible,
.cl-page-number.is-current,
.cl-page-link.is-next {
  border-color: var(--cl-green);
  background: var(--cl-green);
  color: #FFFFFF !important;
  transform: translateY(-1px);
}

.cl-page-link.is-next:hover,
.cl-page-link.is-next:focus,
.cl-page-link.is-next:focus-visible {
  border-color: var(--cl-green-dark);
  background: var(--cl-green-dark);
}

.cl-page-link.is-disabled {
  pointer-events: none;
  border-color: #E7E9ED;
  background: #F7F8FA;
  color: #A1A7B0 !important;
  transform: none;
}

.cl-page-ellipsis {
  border-color: transparent;
  background: transparent;
  color: var(--cl-muted) !important;
}

/* Final CTA */
.cl-final-cta-section {
  padding: 5.2rem 0;
  background: var(--cl-green-darker);
}

.cl-final-cta {
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) minmax(220px, 0.5fr);
  gap: 3rem;
  align-items: center;
}

.cl-final-cta h2 {
  max-width: 22ch;
  margin: 0;
  color: var(--cl-white);
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
  font-weight: 700;
  line-height: 1.15;
  letter-spacing: -0.035em;
}

.cl-final-cta p {
  max-width: 48ch;
  margin: 1rem 0 0;
  color: rgba(255, 255, 255, 0.86);
  font-size: 1rem;
  line-height: 1.7;
}

.cl-final-cta-button {
  min-height: 54px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.55rem;
  justify-self: end;
  padding: 0.95rem 1.75rem;
  border: 2px solid var(--cl-white);
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  font-size: 0.95rem;
  font-weight: 700;
  text-decoration: none !important;
  transition: transform 0.2s ease, background 0.2s ease;
}

.cl-final-cta-button:hover,
.cl-final-cta-button:focus,
.cl-final-cta-button:focus-visible {
  background: #F0FDF4;
  transform: translateY(-2px);
}

@media (max-width: 920px) {
  .cl-featured-post {
    grid-template-columns: 1fr;
    gap: 2rem;
  }

  .cl-featured-copy h2 {
    max-width: 20ch;
  }

  .cl-archive-controls {
    align-items: stretch;
    flex-direction: column;
  }

  .cl-blog-search {
    width: 100%;
    flex-basis: auto;
  }

  .cl-article-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .cl-final-cta {
    grid-template-columns: 1fr;
    gap: 2rem;
    text-align: center;
  }

  .cl-final-cta h2,
  .cl-final-cta p {
    margin-left: auto;
    margin-right: auto;
  }

  .cl-final-cta-button {
    justify-self: center;
  }
}

@media (max-width: 700px) {
  .cl-container {
    width: min(100% - 28px, 1110px);
  }

  .cl-blog-main {
    padding: 7rem 0 4.25rem;
  }

  .cl-blog-hero h1 {
    max-width: 13ch;
    font-size: 2.75rem;
  }

  .cl-featured-wrap {
    margin-top: 2.5rem;
  }

  .cl-featured-media,
  .cl-featured-placeholder {
    border-radius: 12px;
  }

  .cl-featured-copy h2 {
    font-size: 2rem;
  }

  .cl-articles-section {
    margin-top: 2.25rem;
  }

  .cl-articles-heading {
    margin-bottom: 1.55rem;
  }

  .cl-article-grid {
    grid-template-columns: 1fr;
    gap: 2.3rem;
  }

  .cl-post-meta {
    align-items: flex-start;
  }

  .cl-pagination {
    flex-wrap: wrap;
  }


  .cl-final-cta-section {
    padding: 4.4rem 0;
  }

  .cl-final-cta-button {
    width: 100%;
  }
}

@media (max-width: 480px) {
  .cl-blog-hero h1 {
    font-size: 2.35rem;
  }

  .cl-category-link {
    padding-inline: 0.78rem;
  }
}


/* Let every article-card image use its natural height. This removes empty
   bands above and below while keeping the complete image uncropped. */
.cl-card-media {
  display: block !important;
  aspect-ratio: auto !important;
  height: auto !important;
  overflow: hidden !important;
  background: transparent !important;
}

.cl-card-media img {
  display: block !important;
  width: 100% !important;
  height: auto !important;
  max-width: 100% !important;
  object-fit: contain !important;
  object-position: center !important;
  transform: none !important;
}

/* Let the featured image set its own height. This removes the empty bands
   above and below while preserving the complete image without cropping. */
.cl-featured-media {
  display: block !important;
  aspect-ratio: auto !important;
  height: auto !important;
  background: transparent !important;
}

.cl-featured-media img {
  display: block !important;
  width: 100% !important;
  height: auto !important;
  max-width: 100% !important;
  object-fit: contain !important;
  object-position: center !important;
  transform: none !important;
}
</style>

<main class="cl-blog-page">
  <section class="cl-blog-main">
    <div class="cl-container">
      <header class="cl-blog-hero">
        <h1>Insights and Strategies Shaping Better B2B Content</h1>
        <p>Stay informed with practical guidance on SEO, AEO, GEO and buyer-focused content for SaaS, technology and other B2B companies.</p>
      </header>

      <?php if ($featuredPost !== null): ?>
        <div class="cl-featured-wrap">
          <article class="cl-featured-post">
            <?php if ($featuredPost['imageUrl'] !== ''): ?>
              <a class="cl-featured-media" href="<?= sanitize($featuredPost['postUrl']) ?>" aria-label="Read <?= sanitize($featuredPost['title']) ?>">
                <img src="<?= sanitize($featuredPost['imageUrl']) ?>" alt="<?= sanitize($featuredPost['title']) ?> featured image" loading="eager">
              </a>
            <?php else: ?>
              <a class="cl-featured-placeholder" href="<?= sanitize($featuredPost['postUrl']) ?>" aria-label="Read <?= sanitize($featuredPost['title']) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                  <polyline points="14 2 14 8 20 8"/>
                  <path d="M8 13h8M8 17h5"/>
                </svg>
              </a>
            <?php endif; ?>

            <div class="cl-featured-copy">
              <span class="cl-post-category"><?= sanitize($featuredPost['category']) ?></span>
              <h2><a href="<?= sanitize($featuredPost['postUrl']) ?>"><?= sanitize($featuredPost['title']) ?></a></h2>
              <p><?= sanitize($featuredPost['excerptText']) ?></p>

              <div class="cl-post-meta">
                <a class="cl-author cl-author-link" href="<?= sanitize($featuredPost['authorUrl']) ?>" aria-label="View <?= sanitize($featuredPost['author']) ?> author profile">
                  <img
                    class="cl-author-avatar"
                    src="<?= sanitize($featuredPost['authorImageUrl']) ?>"
                    data-fallback="<?= sanitize($featuredPost['authorImageFallbackUrl']) ?>"
                    alt="<?= sanitize($featuredPost['author']) ?> author profile image"
                    loading="lazy"
                    onerror="if(this.dataset.fallback&&this.src!==this.dataset.fallback){this.src=this.dataset.fallback;}"
                  >
                  <span class="cl-author-name"><?= sanitize($featuredPost['author']) ?></span>
                </a>
                <time datetime="<?= sanitize($featuredPost['dateIso']) ?>"><?= sanitize($featuredPost['dateLabel']) ?></time>
              </div>
            </div>
          </article>
        </div>
      <?php endif; ?>

      <section class="cl-articles-section">
        <div class="cl-articles-heading">
          <h2>Check Out Our Newest Articles</h2>
        </div>

        <nav class="cl-topic-hub-nav" aria-label="SEO, AEO and GEO topic hubs">
          <a class="cl-topic-hub-link" href="<?= sanitize(copylume_url('topics/seo')) ?>">SEO Hub</a>
          <a class="cl-topic-hub-link" href="<?= sanitize(copylume_url('topics/aeo')) ?>">AEO Hub</a>
          <a class="cl-topic-hub-link" href="<?= sanitize(copylume_url('topics/geo')) ?>">GEO &amp; AI Search Hub</a>
          <a class="cl-topic-hub-link" href="<?= sanitize(copylume_url('topics/b2b-content')) ?>">B2B Content Hub</a>
        </nav>

        <div class="cl-archive-controls">
          <nav class="cl-category-filter-shell" aria-label="Blog categories">
            <div class="cl-category-filter">
              <a
                class="cl-category-link<?= $selectedCategory === '' ? ' is-active' : '' ?>"
                href="<?= sanitize(copylume_blog_archive_url($blogUrl, $searchQuery, '', 1, '')) ?>"
              >
                All
              </a>

              <?php foreach ($categories as $categoryName): ?>
                <a
                  class="cl-category-link<?= $selectedCategory === $categoryName ? ' is-active' : '' ?>"
                  href="<?= sanitize(copylume_blog_archive_url($blogUrl, $searchQuery, $selectedCategory, 1, $categoryName)) ?>"
                >
                  <?= sanitize($categoryName) ?>
                </a>
              <?php endforeach; ?>
            </div>
          </nav>

          <form class="cl-blog-search" action="<?= sanitize($blogUrl) ?>" method="get" role="search">
            <?php if ($selectedCategory !== ''): ?>
              <input type="hidden" name="category" value="<?= sanitize($selectedCategory) ?>">
            <?php endif; ?>

            <span class="cl-search-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-4-4"/>
              </svg>
            </span>
            <input
              type="search"
              name="s"
              value="<?= sanitize($searchQuery) ?>"
              placeholder="Search articles, keyword..."
              aria-label="Search blog posts"
            >
          </form>
        </div>

        <?php if ($searchQuery !== ''): ?>
          <p class="cl-search-note">Showing results for “<?= sanitize($searchQuery) ?>”</p>
        <?php endif; ?>

        <?php if (!empty($posts)): ?>
          <div class="cl-article-grid">
            <?php foreach ($posts as $post): ?>
              <?php $card = copylume_blog_post_data($post, $authorProfiles); ?>

              <article class="cl-blog-card">
                <?php if ($card['imageUrl'] !== ''): ?>
                  <a class="cl-card-media" href="<?= sanitize($card['postUrl']) ?>" aria-label="Read <?= sanitize($card['title']) ?>">
                    <img src="<?= sanitize($card['imageUrl']) ?>" alt="<?= sanitize($card['title']) ?> featured image" loading="lazy">
                  </a>
                <?php else: ?>
                  <a class="cl-card-placeholder" href="<?= sanitize($card['postUrl']) ?>" aria-label="Read <?= sanitize($card['title']) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                      <polyline points="14 2 14 8 20 8"/>
                      <path d="M8 13h8M8 17h5"/>
                    </svg>
                  </a>
                <?php endif; ?>

                <div class="cl-card-body">
                  <span class="cl-post-category"><?= sanitize($card['category']) ?></span>
                  <h3 class="cl-card-title"><a href="<?= sanitize($card['postUrl']) ?>"><?= sanitize($card['title']) ?></a></h3>
                  <p class="cl-card-excerpt"><?= sanitize($card['excerptText']) ?></p>

                  <div class="cl-post-meta">
                    <a class="cl-author cl-author-link" href="<?= sanitize($card['authorUrl']) ?>" aria-label="View <?= sanitize($card['author']) ?> author profile">
                      <img
                        class="cl-author-avatar"
                        src="<?= sanitize($card['authorImageUrl']) ?>"
                        data-fallback="<?= sanitize($card['authorImageFallbackUrl']) ?>"
                        alt="<?= sanitize($card['author']) ?> author profile image"
                        loading="lazy"
                        onerror="if(this.dataset.fallback&&this.src!==this.dataset.fallback){this.src=this.dataset.fallback;}"
                      >
                      <span class="cl-author-name"><?= sanitize($card['author']) ?></span>
                    </a>
                    <time datetime="<?= sanitize($card['dateIso']) ?>"><?= sanitize($card['dateLabel']) ?></time>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <?php if ($totalPages >= 1): ?>
            <?php
              $paginationStart = max(1, $currentPage - 2);
              $paginationEnd = min($totalPages, $currentPage + 2);
            ?>
            <nav class="cl-pagination" aria-label="Blog pagination">
              <?php if ($currentPage > 1): ?>
                <a
                  class="cl-page-link"
                  href="<?= sanitize(copylume_blog_archive_url($blogUrl, $searchQuery, $selectedCategory, $currentPage - 1)) ?>"
                >
                  ← Previous
                </a>
              <?php else: ?>
                <span class="cl-page-link is-disabled" aria-disabled="true">← Previous</span>
              <?php endif; ?>

              <?php if ($paginationStart > 1): ?>
                <a class="cl-page-number" href="<?= sanitize(copylume_blog_archive_url($blogUrl, $searchQuery, $selectedCategory, 1)) ?>">1</a>
                <?php if ($paginationStart > 2): ?>
                  <span class="cl-page-ellipsis" aria-hidden="true">…</span>
                <?php endif; ?>
              <?php endif; ?>

              <?php for ($pageNumber = $paginationStart; $pageNumber <= $paginationEnd; $pageNumber++): ?>
                <a
                  class="cl-page-number<?= $pageNumber === $currentPage ? ' is-current' : '' ?>"
                  href="<?= sanitize(copylume_blog_archive_url($blogUrl, $searchQuery, $selectedCategory, $pageNumber)) ?>"
                  <?= $pageNumber === $currentPage ? 'aria-current="page"' : '' ?>
                >
                  <?= $pageNumber ?>
                </a>
              <?php endfor; ?>

              <?php if ($paginationEnd < $totalPages): ?>
                <?php if ($paginationEnd < $totalPages - 1): ?>
                  <span class="cl-page-ellipsis" aria-hidden="true">…</span>
                <?php endif; ?>
                <a class="cl-page-number" href="<?= sanitize(copylume_blog_archive_url($blogUrl, $searchQuery, $selectedCategory, $totalPages)) ?>"><?= $totalPages ?></a>
              <?php endif; ?>

              <?php if ($currentPage < $totalPages): ?>
                <a
                  class="cl-page-link is-next"
                  href="<?= sanitize(copylume_blog_archive_url($blogUrl, $searchQuery, $selectedCategory, $currentPage + 1)) ?>"
                >
                  Next →
                </a>
              <?php else: ?>
                <span class="cl-page-link is-disabled" aria-disabled="true">Next →</span>
              <?php endif; ?>
            </nav>
          <?php endif; ?>
        <?php elseif ($featuredPost === null): ?>
          <div class="cl-empty-state">
            <h2>No Matching Articles Found</h2>
            <p>Choose another category, clear the current search or publish a new article from the admin panel.</p>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </section>

  <section class="cl-final-cta-section">
    <div class="cl-container cl-final-cta">
      <div>
        <h2>Need a Clearer Content Plan for Your B2B Website?</h2>
        <p>Share your website, target buyers and priority pages. copylume can recommend the right service pages, supporting blogs and answer-first content structure.</p>
      </div>

      <a class="cl-final-cta-button schedule-meeting-open" href="<?= copylume_url('contact') ?>">
        Book a Free Consultation
        <span aria-hidden="true">→</span>
      </a>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ob_end_flush(); ?>
