<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/service-data.php';
require_once 'includes/silo-data.php';

$slug = trim($_GET['slug'] ?? '', '/');
$post = null;
$relatedPosts = [];

try {
  $stmt = $pdo->prepare("SELECT * FROM blogs WHERE slug=? AND status='published'");
  $stmt->execute([$slug]);
  $post = $stmt->fetch();
  if ($post) {
    try { $pdo->prepare('UPDATE blogs SET views=views+1, updated_at=updated_at WHERE id=?')->execute([$post['id']]); } catch (Throwable $e) {}
    $rel = $pdo->prepare("SELECT title,slug,excerpt,category,created_at FROM blogs WHERE id<>? AND status='published' ORDER BY created_at DESC LIMIT 3");
    $rel->execute([$post['id']]);
    $relatedPosts = $rel->fetchAll();
  }
} catch (Throwable $e) {
  $post = null;
}


if (!$post) {
  http_response_code(404);
  include '404.php';
  exit;
}

// Keep the public brand styling consistent without changing stored blog data.
foreach (['title', 'excerpt', 'content', 'meta_title', 'meta_description', 'author'] as $brandField) {
  if (isset($post[$brandField]) && is_string($post[$brandField])) {
    $post[$brandField] = preg_replace('/\bcopylume\b/i', 'copylume', $post[$brandField]);
  }
}
foreach ($relatedPosts as &$relatedPost) {
  foreach (['title', 'excerpt', 'category'] as $brandField) {
    if (isset($relatedPost[$brandField]) && is_string($relatedPost[$brandField])) {
      $relatedPost[$brandField] = preg_replace('/\bcopylume\b/i', 'copylume', $relatedPost[$brandField]);
    }
  }
}
unset($relatedPost);


function copylume_blog_slugify_heading(string $text): string {
  $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
  $text = trim($text);
  if (function_exists('generateSlug')) {
    $slug = generateSlug($text);
  } else {
    $slug = strtolower($text);
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
    $slug = trim($slug, '-');
  }
  return $slug ?: 'section';
}

function copylume_prepare_blog_content_and_toc(string $html): array {
  $toc = [];
  $used = [];

  $content = preg_replace_callback('/<(h2|h3|h4)([^>]*)>(.*?)<\/\1>/is', function ($m) use (&$toc, &$used) {
    $tag = strtolower($m[1]);
    $attrs = $m[2] ?? '';
    $inner = $m[3] ?? '';
    $text = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES, 'UTF-8'));
    if ($text === '') return $m[0];

    $id = '';
    if (preg_match('/\sid=("|\')([^"\']+)\1/i', $attrs, $idMatch)) {
      $id = $idMatch[2];
    }
    if ($id === '') {
      $id = copylume_blog_slugify_heading($text);
      $baseId = $id;
      $n = 2;
      while (isset($used[$id])) {
        $id = $baseId . '-' . $n;
        $n++;
      }
      $attrs .= ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"';
    } else {
      $id = preg_replace('/[^a-zA-Z0-9_\-:.]/', '', $id);
      $baseId = $id ?: copylume_blog_slugify_heading($text);
      $id = $baseId;
      $n = 2;
      while (isset($used[$id])) {
        $id = $baseId . '-' . $n;
        $n++;
      }
      if (!preg_match('/\sid=("|\')([^"\']+)\1/i', $attrs)) {
        $attrs .= ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"';
      }
    }

    $used[$id] = true;
    $toc[] = ['tag' => $tag, 'id' => $id, 'text' => $text];
    return '<' . $tag . $attrs . '>' . $inner . '</' . $tag . '>';
  }, $html);

  return [$content ?: $html, $toc];
}

function copylume_normalize_blog_content_images(string $html): string {
  if (trim($html) === '') return $html;

  $siteBase = rtrim(SITE_URL, '/');
  $siteHost = strtolower((string)parse_url($siteBase, PHP_URL_HOST));
  $adminBase = defined('ADMIN_URL')
    ? rtrim((string)ADMIN_URL, '/')
    : 'https://admin.copylume.com';
  $adminHost = strtolower((string)parse_url($adminBase, PHP_URL_HOST));

  $normalized = preg_replace_callback(
    '/(<img\b[^>]*\bsrc\s*=\s*)(["\'])(.*?)\2/is',
    static function (array $m) use ($siteBase, $siteHost, $adminBase, $adminHost): string {
      $src = trim(html_entity_decode($m[3], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
      if ($src === '') return $m[0];

      if (strpos($src, '//') === 0) {
        $src = 'https:' . $src;
      }

      $host = '';
      $path = '';

      if (preg_match('#^https?://#i', $src)) {
        $parts = parse_url($src);
        $host = strtolower((string)($parts['host'] ?? ''));
        $path = (string)($parts['path'] ?? '');

        // External images are not touched.
        if (!in_array($host, [$siteHost, 'www.' . $siteHost, $adminHost], true)) {
          return $m[0];
        }
      } elseif (strpos($src, '/assets/') === 0) {
        $host = $siteHost;
        $path = $src;
      } elseif (strpos($src, 'assets/') === 0) {
        $host = $siteHost;
        $path = '/' . $src;
      } else {
        return $m[0];
      }

      if ($path === '' || strpos($path, '/assets/') !== 0) {
        return $m[0];
      }

      $decodedPath = rawurldecode($path);
      $encodedParts = array_map(
        static fn($part) => rawurlencode($part),
        explode('/', ltrim($decodedPath, '/'))
      );
      $encodedPath = '/' . implode('/', $encodedParts);

      // Prefer copylume.com only when the same asset really exists in the
      // public site. This preserves the earlier safe media-migration behavior.
      $localFile = __DIR__ . $decodedPath;
      if (is_file($localFile)) {
        $src = $siteBase . $encodedPath;
      } elseif (strpos($decodedPath, '/assets/images/uploads/blog-images/') === 0) {
        // Legacy inline blog images may still exist only on admin.copylume.com.
        // Never break those pages just because their public mirror is missing.
        $src = $adminBase . $encodedPath;
      } else {
        // For non-blog assets, preserve the original URL if no public copy exists.
        $src = $m[3];
      }

      return $m[1] . $m[2]
        . htmlspecialchars($src, ENT_QUOTES | ENT_HTML5, 'UTF-8')
        . $m[2];
    },
    $html
  );

  return $normalized ?? $html;
}

/**
 * Normalize internal copylume links stored inside blog HTML.
 *
 * Older articles may still contain www/http URLs, root-level service URLs,
 * singular -service slugs, .php routes or trailing slashes. Rewriting only
 * anchor href attributes keeps the stored article untouched while ensuring
 * crawlers and users receive the final canonical URL directly.
 */
function copylume_normalize_internal_blog_links(string $html): string {
  $canonicalHost = 'copylume.com';
  $canonicalBase = 'https://' . $canonicalHost;

  $normalizeHref = static function (string $href) use ($canonicalHost, $canonicalBase): string {
    $href = trim(html_entity_decode($href, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if ($href === '' || $href[0] === '#' || preg_match('#^(?:mailto:|tel:|sms:|javascript:|data:)#i', $href)) {
      return $href;
    }

    $isAbsolute = preg_match('#^https?://#i', $href) === 1;
    $isRootRelative = str_starts_with($href, '/');

    if (!$isAbsolute && !$isRootRelative) {
      return $href;
    }

    $parts = parse_url($isAbsolute ? $href : $canonicalBase . $href);
    if ($parts === false) {
      return $href;
    }

    $host = strtolower((string)($parts['host'] ?? $canonicalHost));
    if ($host !== $canonicalHost && $host !== 'www.' . $canonicalHost) {
      return $href;
    }

    $path = (string)($parts['path'] ?? '/');
    $path = '/' . ltrim($path, '/');
    $path = preg_replace('#/{2,}#', '/', $path) ?: '/';

    // Old generic tool routes.
    if (preg_match('#^/(autopilot|content-optimizer)(?:\.php)?/?$#i', $path, $m)) {
      $path = '/tools/' . strtolower($m[1]);
    }

    // Retired duplicate statistics route.
    if (preg_match('#^/statistics/ai-content-writing-statistics/?$#i', $path)) {
      $path = '/statistics/content-writing-statistics';
    }

    // Root-level legacy service URLs -> /services/{plural-slug}.
    if (preg_match('#^/([a-z0-9-]+-services)(?:\.php)?/?$#i', $path, $m)) {
      $path = '/services/' . strtolower($m[1]);
    } elseif (preg_match('#^/([a-z0-9-]+-service)(?:\.php)?/?$#i', $path, $m)) {
      $path = '/services/' . strtolower($m[1]) . 's';
    }

    // Legacy service file/singular URLs inside /services/.
    if (preg_match('#^/services/([a-z0-9-]+-service)(?:\.php)?/?$#i', $path, $m)) {
      $path = '/services/' . strtolower($m[1]) . 's';
    } elseif (preg_match('#^/services/([a-z0-9-]+)(?:\.php)/?$#i', $path, $m)) {
      $path = '/services/' . strtolower($m[1]);
    }

    // Public root .php routes -> clean route.
    if (preg_match('#^/(about|blog|career|case-studies|contact|decodes-framework|disclaimer|faq|industries|pricing|privacy-policy|satisfied-clients|terms-and-conditions|topics)(?:\.php)/?$#i', $path, $m)) {
      $path = '/' . strtolower($m[1]);
    }

    // Author/tool .php variants -> clean route.
    if (preg_match('#^/(author|tools)/([a-z0-9-]+)(?:\.php)/?$#i', $path, $m)) {
      $path = '/' . strtolower($m[1]) . '/' . strtolower($m[2]);
    }

    // Canonical public URLs are slashless except the homepage.
    if ($path !== '/') {
      $path = rtrim($path, '/');
    }

    // Remove tracking-only parameters from internal links while preserving
    // any functional query parameters a tool/page may actually need.
    $query = '';
    if (!empty($parts['query'])) {
      parse_str((string)$parts['query'], $params);
      foreach (array_keys($params) as $key) {
        if (preg_match('/^(?:utm_.+|fbclid|gclid|msclkid)$/i', (string)$key)) {
          unset($params[$key]);
        }
      }
      if ($params) {
        $query = '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
      }
    }

    $fragment = isset($parts['fragment']) && $parts['fragment'] !== ''
      ? '#' . rawurlencode((string)$parts['fragment'])
      : '';

    $normalized = $path . $query . $fragment;
    return $isAbsolute ? $canonicalBase . $normalized : $normalized;
  };

  $normalizedHtml = preg_replace_callback(
    '/<a\b([^>]*?)\bhref\s*=\s*(["\'])(.*?)\2([^>]*)>/is',
    static function (array $m) use ($normalizeHref): string {
      $normalizedHref = $normalizeHref($m[3]);
      $escapedHref = htmlspecialchars($normalizedHref, ENT_QUOTES | ENT_HTML5, 'UTF-8');
      return '<a' . $m[1] . 'href=' . $m[2] . $escapedHref . $m[2] . $m[4] . '>';
    },
    $html
  );

  return $normalizedHtml ?? $html;
}

function copylume_author_initials(string $name): string {
  $name = trim($name);
  if ($name === '') return 'CL';
  $parts = preg_split('/\s+/', $name);
  $first = strtoupper(substr($parts[0] ?? 'C', 0, 1));
  $last = strtoupper(substr($parts[count($parts)-1] ?? 'L', 0, 1));
  return $first . $last;
}

function copylume_social_link(string $url): string {
  $url = trim($url);
  if ($url === '') return '';
  if ($url === '#') return '#';
  if (!preg_match('/^https?:\/\//i', $url)) $url = 'https://' . $url;
  return $url;
}

function copylume_clean_public_asset_path(string $path): string {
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
  if ($assetPos !== false) {
    return substr($path, $assetPos);
  }

  if (strpos($path, 'uploads/') === 0) {
    return 'assets/images/' . $path;
  }

  if (strpos($path, 'images/uploads/') === 0) {
    return 'assets/' . $path;
  }

  return $path;
}

function copylume_public_image_url(string $path): string {
  $path = trim($path);
  if ($path === '') return '';

  if (preg_match('#^https?://#i', $path)) {
    // assetUrl() safely prefers copylume.com for admin-hosted /assets/
    // files only when the same file exists locally.
    return assetUrl($path);
  }

  return assetUrl(copylume_clean_public_asset_path($path));
}

function copylume_default_author_image_path(string $authorName): string {
  $name = strtolower(trim($authorName));
  if (strpos($name, 'md shakil') !== false || strpos($name, 'shakil ahamed') !== false) {
    return 'assets/images/uploads/Author-Profile-DP.webp';
  }
  return '';
}

function copylume_social_svg(string $type): string {
  $type = strtolower($type);
  $icons = [
    'website' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm7.9 9h-3.1a15.6 15.6 0 0 0-1.2-5.1A8.03 8.03 0 0 1 19.9 11ZM12 4.1c.8 1.1 1.7 3.3 1.9 6.9h-3.8c.2-3.6 1.1-5.8 1.9-6.9ZM4.1 13h3.1c.1 1.9.5 3.7 1.2 5.1A8.03 8.03 0 0 1 4.1 13Zm3.1-2H4.1a8.03 8.03 0 0 1 4.3-5.1A15.6 15.6 0 0 0 7.2 11ZM12 19.9c-.8-1.1-1.7-3.3-1.9-6.9h3.8c-.2 3.6-1.1 5.8-1.9 6.9Zm3.6-1.8c.7-1.4 1.1-3.2 1.2-5.1h3.1a8.03 8.03 0 0 1-4.3 5.1Z"/></svg>',
    'linkedin' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.94 8.98H3.72V20h3.22V8.98ZM5.33 4a1.86 1.86 0 1 0 0 3.72 1.86 1.86 0 0 0 0-3.72Zm14.95 9.7c0-3.3-1.76-4.84-4.1-4.84-1.9 0-2.74 1.04-3.21 1.77V8.98H9.88V20h3.22v-5.45c0-1.44.27-2.84 2.06-2.84 1.76 0 1.79 1.65 1.79 2.93V20h3.33v-6.3Z"/></svg>',
    'facebook' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.2 8.4V6.7c0-.8.4-1.2 1.3-1.2h1.7V2.7c-.8-.1-1.6-.2-2.4-.2-2.5 0-4.2 1.5-4.2 4.3v1.6H7.8v3.2h2.8V21h3.6v-9.4h2.8l.5-3.2h-3.3Z"/></svg>',
    'x' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.7 10.6 22.1 2h-1.8l-6.4 7.4L8.8 2H2.9l7.8 11.3L2.9 22h1.8l6.8-7.8 5.4 7.8h5.9l-8.1-11.4Zm-2.4 2.8-.8-1.1L5.2 3.3H8l5 7.1.8 1.1 6.6 9.3h-2.8l-5.3-7.4Z"/></svg>',
    'whatsapp' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 11.8a8.4 8.4 0 0 1-12.2 7.5L4 20.5l1.2-4.1a8.4 8.4 0 1 1 15.3-4.6ZM12.1 5.1a6.8 6.8 0 0 0-5.8 10.3l.2.4-.7 2.5 2.6-.7.4.2a6.8 6.8 0 1 0 3.3-12.7Zm3.9 9.9c-.2.5-1.2 1-1.7 1-1.2.1-2.5-.6-3.5-1.4-1.4-1.1-2.4-2.6-2.5-3.8-.1-.6.2-1.5.8-1.8.2-.1.4-.1.6-.1h.4c.1 0 .3 0 .4.3l.7 1.6c.1.2.1.4-.1.6l-.3.4c-.1.1-.2.3-.1.5.3.7.9 1.3 1.6 1.7.2.1.4.1.5-.1l.5-.6c.2-.2.4-.2.6-.1l1.5.7c.3.1.5.2.6.4v.7Z"/></svg>'
  ];
  return $icons[$type] ?? $icons['website'];
}

function copylume_limit_text(string $text, int $max = 12000): string {
  $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8')));
  if (function_exists('mb_substr')) return mb_substr($text, 0, $max, 'UTF-8');
  return substr($text, 0, $max);
}

// The blog summary button uses the same working AI endpoint as the floating copylume chat.
// Endpoint source: /api/ai-chat.php -> seoFhAskAi($message).
$postImgUrl = assetUrl($post['featured_image'] ?: 'assets/images/uploads/Useful Website Content.webp');
$authorName = copylume_public_author_name((string)($post['author'] ?? ''));
$authorProfileUrl = '';

if (
  stripos($authorName, 'Md Shakil') !== false ||
  stripos($authorName, 'Shakil Ahamed') !== false
) {
  $authorName = 'Md Shakil Ahamed';
  $authorProfileUrl = SITE_URL . '/author/md-shakil-ahamed';
}
$authorProfile = [
  'name' => $authorName,
  'role' => '',
  'bio' => '',
  'image' => '',
  'website' => '',
  'linkedin_url' => '',
  'facebook_url' => '',
  'x_url' => ''
];

try {
  $authorStmt = $pdo->prepare("SELECT name,role,bio,image,website,linkedin_url,facebook_url,x_url FROM writer_profiles WHERE name=? AND status='active' LIMIT 1");
  $authorStmt->execute([$authorName]);
  $dbAuthor = $authorStmt->fetch();
  if ($dbAuthor) $authorProfile = array_merge($authorProfile, $dbAuthor);
} catch (Throwable $e) {
  // Author table may not exist on older installs. The page still works with the blog author name.
}

if (strpos(strtolower($authorName), 'md shakil') !== false || strpos(strtolower($authorName), 'shakil ahamed') !== false) {
  if (empty($authorProfile['role'])) $authorProfile['role'] = 'B2B Content Strategist';
  if (empty($authorProfile['bio'])) $authorProfile['bio'] = 'Md Shakil Ahamed is a B2B Content Strategist and Writer who creates practical content for SaaS, lead generation, real estate, tech and outbound sales companies.';
  if (empty($authorProfile['website'])) $authorProfile['website'] = SITE_URL . '/contact';
}

$defaultAuthorImagePath = copylume_default_author_image_path($authorName);
$authorImageUrl = '';
$authorImageFallbackUrl = $defaultAuthorImagePath ? copylume_public_image_url($defaultAuthorImagePath) : '';

if (!empty($authorProfile['image'])) {
  $authorImageUrl = copylume_public_image_url($authorProfile['image']);
}
if ($authorImageUrl === '' && $authorImageFallbackUrl !== '') {
  $authorImageUrl = $authorImageFallbackUrl;
  $authorImageFallbackUrl = '';
}

$shareUrl = SITE_URL . '/blog/' . rawurlencode($post['slug']);
$shareTitle = $post['title'];
$encodedShareUrl = rawurlencode($shareUrl);
$encodedShareTitle = rawurlencode($shareTitle);
$heroBgUrl = assetUrl('assets/images/uploads/copylume-hero-bg.webp');

$normalizedBlogContent = copylume_normalize_blog_content_images((string)($post['content'] ?? ''));
$normalizedBlogContent = copylume_normalize_internal_blog_links($normalizedBlogContent);
[$articleContent, $tocItems] = copylume_prepare_blog_content_and_toc($normalizedBlogContent);

$adsenseInArticle = <<<'HTML'
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6775198689453161"
     crossorigin="anonymous"></script>
<div class="cl-adsense-slot cl-adsense-slot--article" data-copylume-ad-slot="8749989023">
  <ins class="adsbygoogle"
       style="display:block; text-align:center;"
       data-ad-layout="in-article"
       data-ad-format="fluid"
       data-ad-client="ca-pub-6775198689453161"
       data-ad-slot="8749989023"></ins>
  <script>
       (adsbygoogle = window.adsbygoogle || []).push({});
  </script>
</div>
HTML;

$adsenseMidArticle = <<<'HTML'
<div class="cl-mid-article-ad cl-adsense-slot cl-adsense-slot--article" data-copylume-ad-slot="7725465782">
  <ins class="adsbygoogle"
       style="display:block; text-align:center;"
       data-ad-layout="in-article"
       data-ad-format="fluid"
       data-ad-client="ca-pub-6775198689453161"
       data-ad-slot="7725465782"></ins>
  <script>
       (adsbygoogle = window.adsbygoogle || []).push({});
  </script>
</div>
HTML;

$adsenseEndArticle = <<<'HTML'
<div class="cl-blog-end-ad cl-adsense-slot cl-adsense-slot--end" data-copylume-ad-slot="7648660347">
  <ins class="adsbygoogle"
       style="display:block"
       data-ad-format="autorelaxed"
       data-ad-client="ca-pub-6775198689453161"
       data-ad-slot="7648660347"></ins>
  <script>
       (adsbygoogle = window.adsbygoogle || []).push({});
  </script>
</div>
HTML;

$paragraphTotal = preg_match_all('/<p\b[^>]*>.*?<\/p>/is', $articleContent, $paragraphMatches);
if ($paragraphTotal > 0) {
  $adAfterParagraph = $paragraphTotal >= 2 ? 2 : 1;
  $paragraphIndex = 0;
  $articleContent = preg_replace_callback('/<p\b[^>]*>.*?<\/p>/is', function ($match) use (&$paragraphIndex, $adAfterParagraph, $adsenseInArticle) {
    $paragraphIndex++;
    return $paragraphIndex === $adAfterParagraph ? $match[0] . $adsenseInArticle : $match[0];
  }, $articleContent);
} else {
  $articleContent = $adsenseInArticle . $articleContent;
}

// Place the second in-article ad after four complete H2 sections (immediately before the 5th H2).
// Skip this mid-article unit on shorter articles to avoid crowding the end-of-blog ad.
$h2Total = preg_match_all('/<h2\b[^>]*>/i', $articleContent, $h2Matches);
$midAdBeforeH2 = $h2Total >= 5 ? 5 : 0;
if ($midAdBeforeH2 > 0) {
  $h2Index = 0;
  $articleContent = preg_replace_callback('/<h2\b[^>]*>.*?<\/h2>/is', function ($match) use (&$h2Index, $midAdBeforeH2, $adsenseMidArticle) {
    $h2Index++;
    return $h2Index === $midAdBeforeH2 ? $adsenseMidArticle . $match[0] : $match[0];
  }, $articleContent);
}

$summaryEndpoint = SITE_URL . '/api/ai-chat.php';
$summaryTitle = (string)($post['title'] ?? '');
$summaryContent = copylume_limit_text((string)($post['content'] ?? ''), 10000);

// Blog SERP title: use the editor's meta title without an automatic brand suffix.
// Existing rows may already contain "| copylume", "- copylume", etc.; remove only
// a trailing brand suffix and leave the actual SEO title untouched.
if (!function_exists('copylume_clean_blog_serp_title')) {
  function copylume_clean_blog_serp_title(string $title): string {
    $title = trim($title);
    if ($title === '') return '';

    $clean = preg_replace(
      '/\s*(?:\||-|–|—|:|•|·)\s*(?:www\.)?copylume(?:\.com)?\s*$/iu',
      '',
      $title
    );

    return trim(is_string($clean) ? $clean : $title);
  }
}

$blogMetaTitle = copylume_clean_blog_serp_title(
  (string)($post['meta_title'] ?: $post['title'])
);

$meta = [
  'title' => $blogMetaTitle,
  'description' => $post['meta_description'] ?: excerpt($post['excerpt'] ?: $post['content'], 155),
  'url' => $shareUrl,
  'canonical' => $shareUrl,
  'og_type' => 'article',
  'image' => $postImgUrl
];
$publishedDateValue = trim((string)($post['published_at'] ?? ''));
if ($publishedDateValue === '') {
  $publishedDateValue = (string)($post['created_at'] ?? '');
}

$modifiedDateValue = trim((string)($post['content_modified_at'] ?? ''));
if ($modifiedDateValue === '') {
  $modifiedDateValue = $publishedDateValue !== ''
    ? $publishedDateValue
    : (string)($post['created_at'] ?? '');
}

$publishedTimestamp = strtotime($publishedDateValue);
$modifiedTimestamp = strtotime($modifiedDateValue);

// Modification must never appear earlier than first publication.
if ($publishedTimestamp && (!$modifiedTimestamp || $modifiedTimestamp < $publishedTimestamp)) {
  $modifiedTimestamp = $publishedTimestamp;
  $modifiedDateValue = $publishedDateValue;
}

$showUpdatedDate = $publishedTimestamp
  && $modifiedTimestamp
  && $modifiedTimestamp > ($publishedTimestamp + 60);
$primaryTopic = copylume_topic_for_post($post);
$primaryTopicUrl = copylume_url('topics/' . $primaryTopic['slug']);

$articleSchema = [
  '@context'=>'https://schema.org',
  '@type'=>'BlogPosting',
  '@id'=>$shareUrl . '#article',
  'headline'=>$post['title'],
  'description'=>$meta['description'],
  'image'=>$postImgUrl,
  'author'=>$authorProfileUrl !== ''
    ? [
        '@type'=>'Person',
        '@id'=>$authorProfileUrl . '#person',
        'name'=>$authorName,
        'url'=>$authorProfileUrl
      ]
    : [
        '@type'=>'Person',
        'name'=>$authorName
      ],
  'datePublished'=>$publishedTimestamp ? date('c', $publishedTimestamp) : $publishedDateValue,
  'dateModified'=>$modifiedTimestamp ? date('c', $modifiedTimestamp) : $modifiedDateValue,
  'publisher'=>['@id'=>SITE_URL.'/#organization'],
  'mainEntityOfPage'=>['@type'=>'WebPage','@id'=>$shareUrl],
  'isPartOf'=>['@id'=>SITE_URL.'/#website'],
  'inLanguage'=>'en',
  'wordCount'=>str_word_count(strip_tags((string)($post['content'] ?? ''))),
  'articleSection'=>(string)($post['category'] ?? ''),
  'about'=>[
    '@type'=>'Thing',
    'name'=>$primaryTopic['name'],
    'url'=>$primaryTopicUrl
  ]
];
$breadcrumbSchema = ['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
  ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>SITE_URL.'/'],
  ['@type'=>'ListItem','position'=>2,'name'=>'Blog','item'=>SITE_URL.'/blog'],
  ['@type'=>'ListItem','position'=>3,'name'=>$primaryTopic['name'],'item'=>$primaryTopicUrl],
  ['@type'=>'ListItem','position'=>4,'name'=>$post['title'],'item'=>$shareUrl]
]];
$schema_markup = json_encode([$articleSchema,$breadcrumbSchema], JSON_UNESCAPED_SLASHES);
include 'includes/header.php';
?>
<style>
  .cl-page-hero,
  .cl-section,
  .cl-content,
  .cl-card,
  .cl-blog-detail-page,
  .cl-blog-detail-page * {
    font-family: "Plus Jakarta Sans", Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  }
  .cl-blog-detail-hero {
    background:
      radial-gradient(circle at 14% 18%, rgba(16, 185, 129, 0.28) 0%, transparent 26%),
      radial-gradient(circle at 86% 16%, rgba(5, 150, 105, 0.24) 0%, transparent 30%),
      radial-gradient(circle at 78% 78%, rgba(52, 211, 153, 0.20) 0%, transparent 28%),
      linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 35%, #F0FDF4 68%, #FFFFFF 100%) !important;
    padding: 86px 0 158px !important;
    position: relative !important;
    overflow: hidden !important;
    isolation: isolate !important;
    border-bottom: 1px solid rgba(15,23,42,.08);
  }
  .cl-blog-detail-hero::before {
    content: '';
    position: absolute;
    width: 720px;
    height: 720px;
    top: -280px;
    left: -140px;
    background: rgba(5, 150, 105, 0.10);
    border-radius: 38% 62% 55% 45% / 42% 44% 56% 58%;
    transform: rotate(-18deg);
    pointer-events: none;
    z-index: 0;
  }
  .cl-blog-detail-hero::after {
    content: '';
    position: absolute;
    width: 620px;
    height: 620px;
    right: -180px;
    bottom: -240px;
    background: rgba(16, 185, 129, 0.12);
    border-radius: 58% 42% 47% 53% / 44% 55% 45% 56%;
    transform: rotate(24deg);
    pointer-events: none;
    z-index: 0;
  }
  .cl-blog-detail-hero .cl-container {
    position: relative;
    z-index: 1;
  }
  .cl-blog-detail-hero .cl-breadcrumb {
    display: flex !important;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-start;
    gap: 7px;
    margin: 0 0 18px;
    color: #46635b;
    font-size: .88rem;
    line-height: 1.5;
  }
  .cl-blog-detail-hero .cl-breadcrumb a {
    color: #047857 !important;
    font-weight: 750;
    text-decoration: none !important;
  }
  .cl-blog-detail-hero .cl-breadcrumb a:hover {
    text-decoration: underline !important;
  }
  .cl-blog-detail-hero .cl-breadcrumb [aria-current="page"] {
    color: #5f6f69;
    max-width: 42ch;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .cl-blog-detail-hero h1 {
    font-size: 32px !important;
    line-height: 1.22 !important;
    letter-spacing: -0.02em !important;
    max-width: 820px !important;
    margin-left: auto !important;
    margin-right: auto !important;
  }
  .cl-blog-detail-hero p {
    max-width: 720px !important;
    margin-left: auto !important;
    margin-right: auto !important;
  }
  .cl-blog-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(300px, 370px);
    gap: 44px;
    align-items: start;
  }
  .cl-blog-detail-page {
    padding-top: 76px !important;
  }
  .cl-blog-content-flat {
    min-width: 0;
    background: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
    padding: 0 !important;
  }
  .cl-blog-content-flat h2,
  .cl-blog-content-flat h3,
  .cl-blog-content-flat h4 {
    scroll-margin-top: 120px;
  }
  .cl-blog-content-flat h2 {
    font-size: 24px !important;
    line-height: 1.36 !important;
    margin-top: 28px !important;
    margin-bottom: 12px !important;
  }
  .cl-blog-content-flat h3 {
    font-size: 18px !important;
    line-height: 1.42 !important;
    margin-top: 22px !important;
    margin-bottom: 10px !important;
    text-transform: none !important;
    letter-spacing: 0 !important;
  }
  .cl-blog-content-flat h4 {
    font-size: 14px !important;
    line-height: 1.55 !important;
    margin-top: 20px !important;
    margin-bottom: 8px !important;
  }
  .cl-blog-content-flat img {
    max-width: 100%;
    height: auto;
    border-radius: 16px;
  }
  /* All internal and external links inside blog content use plain green text. */
  .cl-blog-body-content a {
    color: #059669 !important;
    font-weight: inherit !important;
    font-style: normal !important;
    text-decoration: none !important;
  }
  .cl-blog-body-content a:hover,
  .cl-blog-body-content a:focus,
  .cl-blog-body-content a:focus-visible {
    color: #047857 !important;
    font-style: normal !important;
    text-decoration: none !important;
  }
  .cl-blog-content-flat blockquote {
    position: relative;
    margin: 26px 0 !important;
    padding: 22px 24px 22px 60px !important;
    background: #f2fbf7 !important;
    border: 1px solid #d7f0e4 !important;
    border-left: 4px solid #059669 !important;
    border-radius: 0 14px 14px 0 !important;
    box-shadow: 0 8px 24px rgba(15, 118, 85, 0.06);
    color: #173d35 !important;
  }
  .cl-blog-content-flat blockquote::before {
    content: "“";
    position: absolute;
    top: 10px;
    left: 18px;
    color: #059669;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 46px;
    font-weight: 700;
    line-height: 1;
  }
  .cl-blog-content-flat blockquote p {
    margin-top: 0 !important;
    margin-bottom: 10px !important;
    color: inherit !important;
  }
  .cl-blog-content-flat blockquote p:last-child {
    margin-bottom: 0 !important;
  }
  .cl-blog-content-flat table {
    width: 100%;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    margin: 26px 0;
    background: #fff;
    border: 1.5px solid #cbd5e1 !important;
    outline: 1px solid #cbd5e1 !important;
    box-shadow: 0 0 0 1px #cbd5e1 !important;
    border-radius: 0 !important;
    overflow: visible !important;
    font-size: 15px;
  }
  .cl-blog-content-flat th,
  .cl-blog-content-flat td {
    border-right: 1px solid #cbd5e1 !important;
    border-bottom: 1px solid #cbd5e1 !important;
    border-top: 0 !important;
    border-left: 0 !important;
    padding: 13px 15px;
    vertical-align: top;
    text-align: left;
  }
  .cl-blog-content-flat tr:last-child td { border-bottom: 0 !important; }
  .cl-blog-content-flat th:last-child,
  .cl-blog-content-flat td:last-child { border-right: 0 !important; }
  .cl-blog-content-flat th {
    background: #f8fafc;
    color: #0f172a;
    font-weight: 800;
  }
  .cl-blog-sidebar-sticky {
    position: sticky;
    top: 92px;
    align-self: start;
    display: flex;
    flex-direction: column;
    gap: 18px;
    max-height: none !important;
    overflow: visible !important;
    padding-right: 0 !important;
  }
  .cl-blog-sidebar-sticky .cl-card {
    background: #ffffff !important;
    background-image: none !important;
    border: 1px solid #dbe3ea !important;
    border-radius: 18px !important;
    box-shadow: 0 12px 28px rgba(15, 23, 42, .045) !important;
    overflow: hidden;
  }
  .cl-blog-sidebar-sticky .cl-card:hover {
    transform: none !important;
    border-color: #cbd5e1 !important;
    box-shadow: 0 16px 32px rgba(15, 23, 42, .07) !important;
  }
  .cl-toc-card,
  .cl-sidebar-cta,
  .cl-suggested-card {
    padding: 22px !important;
  }
  .cl-toc-card {
    padding: 0 !important;
    overflow: hidden !important;
    border-top: 4px solid #059669 !important;
  }
  .cl-toc-details {
    margin: 0;
  }
  .cl-toc-details summary {
    cursor: pointer;
    list-style: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 20px;
    color: #0f172a;
    font-size: 16px;
    font-weight: 800;
  }
  .cl-toc-details summary::-webkit-details-marker {
    display: none;
  }
  .cl-toc-details summary::after {
    content: '+';
    width: 28px;
    height: 28px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 28px;
    background: #eefaf6;
    color: #009879;
    font-weight: 900;
    border: 1px solid rgba(0,152,121,.18);
  }
  .cl-toc-details[open] summary::after {
    content: '–';
  }
  .cl-sidebar-cta h3,
  .cl-suggested-card h3 {
    margin-top: 0;
  }
  .cl-toc-list {
    margin: 0;
    padding: 0 20px 18px;
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 7px;
  }
  .cl-toc-list li {
    margin: 0;
  }
  .cl-toc-link {
    display: grid;
    grid-template-columns: 14px minmax(0, 1fr);
    gap: 8px;
    align-items: start;
    color: #334155;
    text-decoration: none;
    line-height: 1.45;
    padding: 6px 0;
  }
  .cl-toc-link::before {
    content: "✓";
    color: #009879;
    font-weight: 900;
  }
  .cl-toc-link:hover {
    color: #009879;
  }
  .cl-toc-h2 .cl-toc-link { font-size: 18px; font-weight: 800; }
  .cl-toc-h3 .cl-toc-link { padding-left: 14px; font-size: 13px; font-weight: 700; }
  .cl-toc-h4 .cl-toc-link { padding-left: 26px; font-size: 1rem; font-weight: 400; color: #64748b; }
  .cl-sidebar-cta {
    background: #0f172a !important;
    color: #e5eef7 !important;
    border-color: #0f172a !important;
    position: relative;
  }
  .cl-sidebar-cta::before {
    content: 'copylume';
    display: inline-flex;
    margin-bottom: 12px;
    padding: 5px 8px;
    border-radius: 999px;
    background: rgba(5, 150, 105, .18);
    color: #a7f3d0;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: .12em;
  }
  .cl-sidebar-cta h3 {
    color: #fff !important;
    font-size: 18px !important;
    line-height: 1.35 !important;
    margin-bottom: 10px !important;
  }
  .cl-sidebar-cta p {
    color: #cbd5e1 !important;
    font-size: 14px !important;
    line-height: 1.65 !important;
  }
  .cl-sidebar-cta .cl-related {
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;
    margin-top: 18px;
  }
  .cl-sidebar-cta .cl-related a {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    border-radius: 999px;
    text-decoration: none;
    font-weight: 800;
    font-size: 14px;
    border: 1px solid rgba(255,255,255,.18);
    color: #fff !important;
    background: rgba(255,255,255,.06);
  }
  .cl-sidebar-cta .cl-related a:first-child {
    background: #059669;
    border-color: #059669;
  }
  .cl-sidebar-cta .cl-related a:hover {
    background: #047857;
    border-color: #047857;
  }
  .cl-suggested-card {
    background: #fff !important;
  }
  .cl-suggested-card h3 {
    font-size: 18px !important;
    margin-bottom: 4px !important;
    padding-bottom: 14px;
    border-bottom: 1px solid #e2e8f0;
  }
  .cl-suggested-list {
    display: grid;
    gap: 0;
    margin-top: 0;
    counter-reset: suggestedBlog;
  }
  .cl-suggested-post {
    counter-increment: suggestedBlog;
    display: grid;
    grid-template-columns: 34px minmax(0, 1fr);
    column-gap: 12px;
    color: inherit;
    text-decoration: none;
    padding: 16px 0;
    border-bottom: 1px solid #e2e8f0;
  }
  .cl-suggested-post::before {
    content: counter(suggestedBlog, decimal-leading-zero);
    width: 30px;
    height: 30px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #ecfdf5;
    color: #047857;
    font-size: 12px;
    font-weight: 900;
    line-height: 1;
  }
  .cl-suggested-post:last-child {
    border-bottom: 0;
    padding-bottom: 0;
  }
  .cl-suggested-post span,
  .cl-suggested-post strong,
  .cl-suggested-post p {
    grid-column: 2;
  }
  .cl-suggested-post span {
    display: block;
    margin-bottom: 5px;
    font-size: 11px;
    font-weight: 900;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: #059669;
  }
  .cl-suggested-post strong {
    display: block;
    color: #0f172a;
    line-height: 1.35;
    font-size: 14px;
  }
  .cl-suggested-post p {
    margin: 7px 0 0;
    font-size: 13px;
    line-height: 1.5;
    color: #64748b;
  }
  .cl-suggested-post:hover strong {
    color: #047857;
  }
  .cl-blog-author-line {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 20px;
  }
  .cl-author-avatar-wrap {
    position: relative;
    width: 64px;
    height: 64px;
    flex: 0 0 64px;
  }
  .cl-author-avatar,
  .cl-author-avatar-fallback {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(0,152,121,.28);
    background: #eefaf6;
  }
  .cl-author-avatar {
    display: block;
  }
  .cl-author-avatar-fallback {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #00745f;
    font-weight: 900;
    letter-spacing: -.03em;
  }
  .cl-author-avatar-wrap .cl-author-avatar-fallback {
    display: none;
    position: absolute;
    inset: 0;
  }
  .cl-author-copy {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    line-height: 1.25;
  }
  .cl-author-copy strong {
    color: #0f172a;
  }
  .cl-author-name-link {
    color: inherit;
    text-decoration: none;
  }
  .cl-author-name-link strong {
    color: #0f172a;
    transition: color 0.2s ease;
  }
  .cl-author-name-link:hover strong {
    color: #047857;
    text-decoration: underline;
  }
  .cl-author-copy small {
    color: #64748b;
    font-weight: 600;
  }
  .cl-author-socials,
  .cl-share-icons {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .cl-author-socials a,
  .cl-share-icons a {
    width: 36px;
    height: 36px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(15,23,42,.12);
    color: #0f172a;
    background: #fff;
    text-decoration: none;
    box-shadow: 0 8px 18px rgba(15,23,42,.06);
  }
  .cl-author-socials svg,
  .cl-share-icons svg {
    width: 17px;
    height: 17px;
    fill: currentColor;
    display: block;
  }
  .cl-author-socials a:hover,
  .cl-share-icons a:hover {
    color: #fff;
    background: #009879;
    border-color: #009879;
  }
  .cl-blog-share-box {
    margin-top: 34px;
    padding: 24px;
    border: 1px solid rgba(15,23,42,.10);
    border-radius: 20px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
  }
  .cl-blog-share-box h3 {
    margin: 0 0 5px;
  }
  .cl-blog-share-box p {
    margin: 0;
    color: #64748b;
  }
  /* Left-side display ad rail: uses only the wide-screen empty gutter. */
  .cl-left-ad-rail {
    display: none;
  }

  @media (min-width: 1600px) {
    .cl-blog-layout {
      position: relative;
    }

    .cl-left-ad-rail {
      display: block;
      position: absolute;
      top: 0;
      bottom: 0;
      right: calc(100% + 24px);
      width: min(300px, calc(50vw - 624px));
    }

    .cl-left-ad-rail-inner {
      position: sticky;
      top: 110px;
      width: 100%;
      min-height: 0;
    }
  }

  @media (max-width: 980px) {
    .cl-blog-layout {
      grid-template-columns: 1fr;
    }
    .cl-blog-detail-page {
      padding-top: 54px !important;
    }
    .cl-blog-sidebar-sticky {
      position: static;
    }
    .cl-blog-author-line {
      justify-content: flex-start;
    }
  }

  @media (max-width: 600px) {
    .cl-blog-detail-hero {
      padding: 62px 0 118px !important;
    }
    .cl-blog-detail-hero::before {
      width: 420px;
      height: 420px;
      top: -140px;
      left: -120px;
    }
    .cl-blog-detail-hero::after {
      width: 360px;
      height: 360px;
      right: -120px;
      bottom: -140px;
    }
    .cl-blog-detail-hero h1 {
      font-size: 32px !important;
    }
  }


/* === Sidebar design correction: visible, premium, non-AI card styling === */
.cl-blog-sidebar-sticky > .cl-card,
.cl-blog-sidebar-sticky > .cl-card:hover {
  transform: none !important;
}

.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card {
  background: #071713 !important;
  background-image:
    radial-gradient(circle at 88% 8%, rgba(16, 185, 129, 0.22) 0%, transparent 34%),
    linear-gradient(180deg, #0b1f1a 0%, #071713 100%) !important;
  border: 1px solid rgba(16, 185, 129, 0.25) !important;
  border-radius: 22px !important;
  padding: 26px 24px 24px !important;
  box-shadow: 0 22px 50px rgba(7, 23, 19, 0.22) !important;
  overflow: hidden !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card::before {
  content: 'copylume' !important;
  display: inline-flex !important;
  width: auto !important;
  height: auto !important;
  position: static !important;
  margin: 0 0 18px !important;
  padding: 6px 10px !important;
  border-radius: 999px !important;
  background: rgba(16, 185, 129, 0.18) !important;
  color: #a7f3d0 !important;
  font-size: 10px !important;
  line-height: 1 !important;
  font-weight: 900 !important;
  letter-spacing: .13em !important;
  text-transform: uppercase !important;
  opacity: 1 !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card::after {
  content: '' !important;
  position: absolute !important;
  right: -60px !important;
  bottom: -70px !important;
  width: 170px !important;
  height: 170px !important;
  border-radius: 50% !important;
  background: rgba(16, 185, 129, 0.12) !important;
  pointer-events: none !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card h3 {
  color: #ffffff !important;
  font-size: 19px !important;
  line-height: 1.3 !important;
  margin: 0 0 12px !important;
  letter-spacing: -0.025em !important;
  position: relative !important;
  z-index: 1 !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card p {
  color: #d7e7e2 !important;
  font-size: 14px !important;
  line-height: 1.7 !important;
  margin: 0 !important;
  position: relative !important;
  z-index: 1 !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card .cl-related {
  display: grid !important;
  grid-template-columns: 1fr !important;
  gap: 10px !important;
  margin-top: 22px !important;
  position: relative !important;
  z-index: 1 !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card .cl-related a {
  min-height: 44px !important;
  border-radius: 12px !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  border: 1px solid rgba(255,255,255,.14) !important;
  background: rgba(255,255,255,.08) !important;
  color: #ffffff !important;
  font-size: 14px !important;
  font-weight: 850 !important;
  text-decoration: none !important;
  box-shadow: none !important;
  transition: background .2s ease, border-color .2s ease, transform .2s ease !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card .cl-related a:first-child {
  background: #059669 !important;
  border-color: #059669 !important;
  color: #ffffff !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card .cl-related a:hover {
  transform: translateY(-1px) !important;
  background: #047857 !important;
  border-color: #047857 !important;
  color: #ffffff !important;
}

.cl-blog-sidebar-sticky > .cl-toc-card.cl-card,
.cl-blog-sidebar-sticky > .cl-suggested-card.cl-card {
  background: #ffffff !important;
  border: 1px solid #d9e2e7 !important;
  border-radius: 22px !important;
  box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06) !important;
}
.cl-blog-sidebar-sticky > .cl-toc-card.cl-card {
  padding: 0 !important;
  border-top: 0 !important;
}
.cl-blog-sidebar-sticky > .cl-toc-card .cl-toc-details summary {
  padding: 19px 22px !important;
  font-size: 17px !important;
  border-bottom: 0 !important;
}
.cl-blog-sidebar-sticky > .cl-toc-card .cl-toc-details[open] summary {
  border-bottom: 1px solid #e2e8f0 !important;
}
.cl-blog-sidebar-sticky > .cl-toc-card .cl-toc-details summary::after {
  background: #ecfdf5 !important;
  border-color: #b8efe0 !important;
  color: #047857 !important;
}

.cl-blog-sidebar-sticky > .cl-suggested-card.cl-card {
  padding: 22px !important;
}
.cl-blog-sidebar-sticky > .cl-suggested-card h3 {
  color: #0f172a !important;
  font-size: 18px !important;
  line-height: 1.25 !important;
  margin: 0 0 12px !important;
  padding: 0 0 14px !important;
  border-bottom: 1px solid #e5edf1 !important;
}
.cl-blog-sidebar-sticky > .cl-suggested-card .cl-suggested-post {
  border-bottom: 1px solid #e5edf1 !important;
  padding: 15px 0 !important;
}
.cl-blog-sidebar-sticky > .cl-suggested-card .cl-suggested-post::before {
  background: #f1f5f9 !important;
  color: #047857 !important;
  border-radius: 12px !important;
}
.cl-blog-sidebar-sticky > .cl-suggested-card .cl-suggested-post strong {
  color: #0f172a !important;
}
.cl-blog-sidebar-sticky > .cl-suggested-card .cl-suggested-post:hover strong {
  color: #047857 !important;
}



/* === Summary button + clean heading weights === */
.cl-blog-detail-hero {
  padding-bottom: 176px !important;
}
.cl-blog-detail-hero h1 {
  font-weight: 850 !important;
}
.cl-summary-action-wrap {
  max-width: 720px;
  margin: 34px auto -92px;
  position: relative;
  z-index: 2;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 14px;
}
.cl-summary-button {
  appearance: none;
  border: 1px solid rgba(4, 120, 87, .20);
  background: #ffffff;
  color: #064e3b;
  min-height: 46px;
  padding: 0 18px 0 14px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  font-family: "Plus Jakarta Sans", Inter, system-ui, sans-serif;
  font-size: 14px;
  font-weight: 650;
  cursor: pointer;
  box-shadow: 0 14px 34px rgba(15, 23, 42, .10);
  transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
}
.cl-summary-button:hover {
  transform: translateY(-1px);
  border-color: rgba(4, 120, 87, .38);
  box-shadow: 0 18px 42px rgba(15, 23, 42, .14);
}
.cl-summary-button:disabled {
  cursor: wait;
  opacity: .72;
}
.cl-summary-button-icon {
  width: 28px;
  height: 28px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  background: #059669;
}
.cl-summary-button-icon svg {
  width: 16px;
  height: 16px;
}
.cl-summary-panel {
  width: min(100%, 720px);
  background: rgba(255,255,255,.96);
  border: 1px solid rgba(15,23,42,.10);
  border-radius: 20px;
  padding: 18px 20px 20px;
  box-shadow: 0 22px 54px rgba(15, 23, 42, .13);
  text-align: left;
}
.cl-summary-panel-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 10px;
  color: #0f172a;
  font-size: 14px;
  font-weight: 650;
}
.cl-summary-panel-head button {
  width: 30px;
  height: 30px;
  border: 1px solid rgba(15,23,42,.12);
  border-radius: 999px;
  background: #fff;
  color: #0f172a;
  cursor: pointer;
  font-size: 20px;
  line-height: 1;
}
.cl-summary-panel p {
  color: #334155 !important;
  font-size: 15px !important;
  line-height: 1.75 !important;
  margin: 0 !important;
  max-width: none !important;
}
.cl-blog-content-flat h2,
.cl-blog-content-flat h3,
.cl-blog-content-flat h4,
.cl-blog-share-box h3,
.cl-blog-sidebar-sticky h3,
.cl-blog-sidebar-sticky summary,
.cl-suggested-post strong,
.cl-toc-link,
.cl-blog-content-flat th {
  font-weight: 500 !important;
}
.cl-blog-detail-hero h1,
.cl-blog-detail-hero h1 * {
  font-weight: 850 !important;
}
.cl-blog-content-flat h2 { font-size: 24px !important; }
.cl-blog-content-flat h3 { font-size: 18px !important; }
.cl-blog-content-flat h4 { font-size: 14px !important; }
@media (max-width: 600px) {
  .cl-summary-action-wrap {
    margin: 26px auto -70px;
  }
  .cl-blog-detail-hero {
    padding-bottom: 138px !important;
  }
}

/* === Finalized copylume page system: homepage hero and square UI === */
.cl-blog-detail-hero {
  box-sizing: border-box !important;
  width: 100% !important;
  height: auto !important;
  min-height: 0 !important;
  padding: 86px 0 176px !important;
  background:
    radial-gradient(circle at 14% 18%, rgba(16, 185, 129, 0.28) 0%, transparent 26%),
    radial-gradient(circle at 86% 16%, rgba(5, 150, 105, 0.24) 0%, transparent 30%),
    radial-gradient(circle at 78% 78%, rgba(52, 211, 153, 0.20) 0%, transparent 28%),
    linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 35%, #F0FDF4 68%, #FFFFFF 100%) !important;
  border-bottom: 1px solid #E5E7EB !important;
}
.cl-blog-detail-hero::before {
  width: 720px !important;
  height: 720px !important;
  top: -280px !important;
  left: -140px !important;
  right: auto !important;
  bottom: auto !important;
  background: rgba(5, 150, 105, 0.10) !important;
  background-image: none !important;
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58% !important;
  transform: rotate(-18deg) !important;
  filter: none !important;
  opacity: 1 !important;
}
.cl-blog-detail-hero::after {
  width: 620px !important;
  height: 620px !important;
  top: auto !important;
  left: auto !important;
  right: -180px !important;
  bottom: -240px !important;
  background: rgba(16, 185, 129, 0.12) !important;
  background-image: none !important;
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56% !important;
  transform: rotate(24deg) !important;
  opacity: 1 !important;
}
.cl-blog-detail-hero > .cl-container {
  width: 100% !important;
  max-width: 1200px !important;
  margin: 0 auto !important;
  padding: 0 1.5rem !important;
  display: flex !important;
  flex-direction: column !important;
  align-items: center !important;
  justify-content: center !important;
  text-align: center !important;
  transform: none !important;
}
.cl-blog-detail-hero h1 {
  max-width: 930px !important;
  margin: 0.9rem auto 1.15rem !important;
  font-size: clamp(2.5rem, 5.2vw, 4rem) !important;
  line-height: 1.08 !important;
  text-align: center !important;
}
.cl-blog-detail-hero > .cl-container > p {
  max-width: 760px !important;
  margin: 0 auto !important;
  text-align: center !important;
}
.cl-blog-detail-hero .cl-blog-author-line {
  justify-content: center !important;
}
.cl-summary-action-wrap {
  width: min(100%, 720px) !important;
  margin: 34px auto -92px !important;
}
.cl-summary-button {
  min-height: 48px !important;
  border-radius: 0 !important;
  border-color: #059669 !important;
  background: #059669 !important;
  color: #ffffff !important;
  box-shadow: none !important;
}
.cl-summary-button:hover,
.cl-summary-button:focus,
.cl-summary-button:focus-visible {
  background: #047857 !important;
  border-color: #047857 !important;
  color: #ffffff !important;
  box-shadow: none !important;
}
.cl-summary-button-icon {
  border-radius: 0 !important;
  background: transparent !important;
  color: #ffffff !important;
}
.cl-summary-panel,
.cl-summary-panel-head button,
.cl-blog-sidebar-sticky > .cl-card,
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card,
.cl-blog-sidebar-sticky > .cl-toc-card.cl-card,
.cl-blog-sidebar-sticky > .cl-suggested-card.cl-card,
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card::before,
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card .cl-related a,
.cl-blog-sidebar-sticky > .cl-suggested-card .cl-suggested-post::before,
.cl-blog-share-box,
.cl-blog-content-flat img {
  border-radius: 0 !important;
}
.cl-summary-panel {
  background: transparent !important;
  border-color: rgba(4, 120, 87, .24) !important;
  box-shadow: none !important;
}
.cl-summary-panel-head {
  color: #064e3b !important;
}
.cl-summary-panel-head button {
  background: transparent !important;
  border-color: rgba(4, 120, 87, .24) !important;
  color: #064e3b !important;
}
.cl-summary-panel p.is-typing::after {
  content: '|';
  display: inline-block;
  margin-left: 2px;
  color: #047857;
  font-weight: 700;
  animation: cl-summary-cursor-blink .72s steps(1, end) infinite;
}
@keyframes cl-summary-cursor-blink {
  0%, 48% { opacity: 1; }
  49%, 100% { opacity: 0; }
}
@media (prefers-reduced-motion: reduce) {
  .cl-summary-panel p.is-typing::after {
    animation: none;
  }
}
.cl-summary-panel-head button:hover,
.cl-summary-panel-head button:focus,
.cl-summary-panel-head button:focus-visible {
  background: #0A0A0B !important;
  border-color: #0A0A0B !important;
  color: #ffffff !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card .cl-related a:hover,
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card .cl-related a:focus,
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card .cl-related a:focus-visible {
  background: #047857 !important;
  border-color: #047857 !important;
  color: #ffffff !important;
}
.cl-blog-sidebar-sticky > .cl-sidebar-cta.cl-card::before {
  text-transform: lowercase !important;
}

@media (max-width: 600px) {
  .cl-blog-detail-hero {
    height: auto !important;
    min-height: 0 !important;
    padding: 62px 0 138px !important;
  }
  .cl-blog-detail-hero h1 {
    font-size: 2.2rem !important;
  }
  .cl-blog-detail-hero::before {
    width: 420px !important;
    height: 420px !important;
    top: -140px !important;
    left: -120px !important;
  }
  .cl-blog-detail-hero::after {
    width: 360px !important;
    height: 360px !important;
    right: -120px !important;
    bottom: -140px !important;
  }
  .cl-summary-action-wrap {
    margin: 26px auto -70px !important;
  }
}


/* === Final single-blog hero: one surface with image on the right === */
.cl-blog-detail-hero,
.cl-section.cl-section-white.cl-blog-detail-page {
  background: #F3F5F7 !important;
}

.cl-blog-detail-hero {
  width: 100% !important;
  height: auto !important;
  min-height: 0 !important;
  padding: 6.2rem 0 2.25rem !important;
  border-bottom: 0 !important;
  overflow: visible !important;
  isolation: auto !important;
}

.cl-blog-detail-hero::before,
.cl-blog-detail-hero::after {
  display: none !important;
  content: none !important;
}

.cl-blog-detail-hero > .cl-blog-hero-grid {
  width: 100% !important;
  max-width: 1200px !important;
  margin: 0 auto !important;
  padding: 0 1.5rem !important;
  display: grid !important;
  grid-template-columns: minmax(0, 1.05fr) minmax(360px, .95fr) !important;
  gap: clamp(2.75rem, 6vw, 6rem) !important;
  align-items: start !important;
  text-align: left !important;
  transform: none !important;
}

.cl-blog-hero-copy {
  min-width: 0;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  text-align: left;
}

.cl-blog-detail-hero .cl-eyebrow {
  margin: 0 0 1.15rem !important;
}

.cl-blog-detail-hero h1 {
  max-width: 12ch !important;
  margin: 0 0 1.15rem !important;
  font-size: clamp(2.45rem, 4.5vw, 4.15rem) !important;
  line-height: 1.04 !important;
  letter-spacing: -0.052em !important;
  text-align: left !important;
}

.cl-blog-detail-hero .cl-blog-hero-copy > p {
  max-width: 58ch !important;
  margin: 0 !important;
  color: #475569 !important;
  font-size: 1rem !important;
  line-height: 1.72 !important;
  text-align: left !important;
}

.cl-blog-detail-hero .cl-summary-action-wrap {
  width: 100% !important;
  max-width: 620px !important;
  margin: 1.65rem 0 1.45rem !important;
  align-items: flex-start !important;
}

.cl-blog-detail-hero .cl-summary-panel {
  grid-column: 1 / -1 !important;
  width: 100% !important;
  max-width: none !important;
  margin: 0.35rem 0 0 !important;
  align-self: stretch !important;
}

.cl-blog-detail-hero .cl-blog-author-line {
  justify-content: flex-start !important;
  margin-top: 0 !important;
  gap: 10px 12px !important;
}

.cl-blog-detail-hero .cl-author-avatar-wrap,
.cl-blog-detail-hero .cl-author-avatar,
.cl-blog-detail-hero .cl-author-avatar-fallback {
  width: 44px !important;
  height: 44px !important;
  flex-basis: 44px !important;
}

.cl-blog-detail-hero .cl-meta {
  margin: 0 !important;
}

.cl-blog-hero-media {
  width: 100%;
  min-width: 0;
  display: flex;
  align-items: flex-start;
  justify-content: center;
  align-self: start;
  margin-top: 0;
}

.cl-blog-hero-media img {
  display: block;
  width: 100%;
  max-width: 560px;
  height: auto;
  object-fit: contain;
  object-position: center;
  border: 0;
  border-radius: 18px;
  box-shadow: none;
}

.cl-section.cl-section-white.cl-blog-detail-page {
  border-top: 0 !important;
  padding-top: 2.5rem !important;
}

@media (max-width: 980px) {
  .cl-blog-detail-hero > .cl-blog-hero-grid {
    grid-template-columns: 1fr !important;
    gap: 2.75rem !important;
  }

  .cl-blog-hero-copy {
    max-width: 760px;
  }

  .cl-blog-detail-hero h1 {
    max-width: 15ch !important;
  }

  .cl-blog-hero-media {
    justify-content: flex-start;
  }

  .cl-blog-hero-media img {
    max-width: 760px;
  }
}

@media (max-width: 600px) {
  .cl-blog-detail-hero {
    padding: 4.75rem 0 2rem !important;
  }

  .cl-blog-detail-hero > .cl-blog-hero-grid {
    padding: 0 1.25rem !important;
    gap: 2.1rem !important;
  }

  .cl-blog-detail-hero h1 {
    max-width: none !important;
    font-size: 2.35rem !important;
  }

  .cl-blog-detail-hero .cl-summary-action-wrap {
    margin: 1.4rem 0 1.25rem !important;
  }

  .cl-blog-detail-hero .cl-summary-button {
    width: 100%;
  }

  .cl-blog-detail-hero .cl-author-socials {
    width: 100%;
  }

  .cl-blog-hero-media img {
    border-radius: 12px;
  }
}


/* ---------------------------------------------------------------
   AdSense zero-gap mode.
   IMPORTANT: every slot is physically collapsed from first paint.
   It opens only after AdSense explicitly reports data-ad-status="filled".
   An empty iframe is NOT treated as a filled ad.
---------------------------------------------------------------- */
.cl-adsense-slot {
  display: block !important;
  width: 100% !important;
  height: 0 !important;
  min-height: 0 !important;
  max-height: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
  overflow: hidden !important;
  border: 0 !important;
}

.cl-adsense-slot > .adsbygoogle {
  display: block !important;
  width: 100% !important;
  min-height: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
}

/* No approval / no fill / still waiting = zero layout space. */
.cl-adsense-slot:not(.is-filled),
.cl-adsense-slot.is-unfilled {
  height: 0 !important;
  min-height: 0 !important;
  max-height: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
  overflow: hidden !important;
}

/* A real Google fill is the only state that may consume space. */
.cl-adsense-slot.is-filled {
  height: auto !important;
  min-height: 0 !important;
  max-height: none !important;
  overflow: visible !important;
}

.cl-adsense-slot--article.is-filled {
  margin: 32px 0 !important;
}

.cl-adsense-slot--end.is-filled {
  margin: 36px 0 0 !important;
}

/* Wide-screen rail never reserves article-flow space. */
.cl-adsense-slot--rail {
  margin: 0 !important;
}

</style>
<section class="cl-page-hero cl-blog-detail-hero">
  <div class="cl-container cl-blog-hero-grid">
    <div class="cl-blog-hero-copy">
      <nav class="cl-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= sanitize(copylume_url()) ?>">Home</a>
        <span aria-hidden="true">›</span>
        <a href="<?= sanitize(copylume_url('blog')) ?>">Blog</a>
        <span aria-hidden="true">›</span>
        <a href="<?= sanitize($primaryTopicUrl) ?>"><?= sanitize($primaryTopic['name']) ?></a>
        <span aria-hidden="true">›</span>
        <span aria-current="page"><?= sanitize($post['title']) ?></span>
      </nav>
      <h1><?= sanitize($post['title']) ?></h1>
      <p><?= sanitize($post['excerpt'] ?: $meta['description']) ?></p>

      <div class="cl-summary-action-wrap">
        <button type="button" class="cl-summary-button" id="copylumeSummarizeBlog">
          <span class="cl-summary-button-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16"/><path d="M4 12h10"/><path d="M4 19h7"/><path d="m17 15 1.2 2.5L21 18.7l-2.8 1.2L17 22.5l-1.2-2.6L13 18.7l2.8-1.2L17 15Z"/></svg>
          </span>
          Summarize this blog
        </button>
      </div>

      <div class="cl-blog-author-line">
        <span class="cl-author-avatar-wrap">
          <?php if ($authorImageUrl): ?>
            <img class="cl-author-avatar" src="<?= sanitize($authorImageUrl) ?>" data-fallback="<?= sanitize($authorImageFallbackUrl) ?>" alt="<?= sanitize($authorName) ?> author profile image" loading="lazy" onerror="if(this.dataset.fallback){this.src=this.dataset.fallback;this.dataset.fallback='';}else{this.style.display='none';var fb=this.parentNode.querySelector('.cl-author-avatar-fallback');if(fb){fb.style.display='inline-flex';}}">
            <span class="cl-author-avatar-fallback" aria-hidden="true"><?= sanitize(copylume_author_initials($authorName)) ?></span>
          <?php else: ?>
            <span class="cl-author-avatar-fallback" aria-hidden="true" style="display:inline-flex;position:static;"><?= sanitize(copylume_author_initials($authorName)) ?></span>
          <?php endif; ?>
        </span>
        <div class="cl-author-copy">
          <span>
            By
            <?php if ($authorProfileUrl): ?>
              <a class="cl-author-name-link" href="<?= sanitize($authorProfileUrl) ?>">
                <strong><?= sanitize($authorName) ?></strong>
              </a>
            <?php else: ?>
              <strong><?= sanitize($authorName) ?></strong>
            <?php endif; ?>
          </span>
          <?php if (!empty($authorProfile['role'])): ?>
            <small><?= sanitize($authorProfile['role']) ?></small>
          <?php endif; ?>
        </div>
        <span class="cl-meta">
          <span>Published <?= $publishedTimestamp ? date('M d, Y', $publishedTimestamp) : '' ?></span>
          <?php if ($showUpdatedDate): ?>
            <span>Updated <?= date('M d, Y', $modifiedTimestamp) ?></span>
          <?php endif; ?>
        </span>
        <div class="cl-author-socials" aria-label="Author social links">
          <?php if (!empty($authorProfile['linkedin_url'])): ?><a href="<?= sanitize(copylume_social_link($authorProfile['linkedin_url'])) ?>" target="_blank" rel="noopener" aria-label="Author LinkedIn"><?= copylume_social_svg('linkedin') ?></a><?php endif; ?>
          <?php if (!empty($authorProfile['facebook_url'])): ?><a href="<?= sanitize(copylume_social_link($authorProfile['facebook_url'])) ?>" target="_blank" rel="noopener" aria-label="Author Facebook"><?= copylume_social_svg('facebook') ?></a><?php endif; ?>
          <?php if (!empty($authorProfile['x_url'])): ?><a href="<?= sanitize(copylume_social_link($authorProfile['x_url'])) ?>" target="_blank" rel="noopener" aria-label="Author X"><?= copylume_social_svg('x') ?></a><?php endif; ?>
        </div>
      </div>
    </div>

    <div class="cl-blog-hero-media">
      <img src="<?= sanitize($postImgUrl) ?>" alt="<?= sanitize($post['title']) ?> featured image" loading="eager" fetchpriority="high">
    </div>

    <div class="cl-summary-panel" id="copylumeSummaryPanel" hidden>
      <div class="cl-summary-panel-head">
        <span>Blog summary</span>
        <button type="button" id="copylumeSummaryClose" aria-label="Close summary">×</button>
      </div>
      <p id="copylumeSummaryText" aria-live="polite">Generating summary...</p>
    </div>
  </div>
</section>
<section class="cl-section cl-section-white cl-blog-detail-page">
  <div class="cl-container cl-blog-layout">
    <aside class="cl-left-ad-rail cl-adsense-slot cl-adsense-slot--rail" aria-label="Advertisement" data-copylume-ad-slot="8690279277">
      <div class="cl-left-ad-rail-inner" id="copylumeLeftDisplayAd">
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="ca-pub-6775198689453161"
             data-ad-slot="8690279277"
             data-ad-format="auto"
             data-full-width-responsive="true"></ins>
      </div>
    </aside>
    <script>
    (function () {
      var rail = document.getElementById('copylumeLeftDisplayAd');
      if (!rail || !window.matchMedia) return;

      var wideScreen = window.matchMedia('(min-width: 1600px)');
      var initialized = false;

      function initLeftDisplayAd() {
        if (initialized || !wideScreen.matches) return;
        initialized = true;
        (adsbygoogle = window.adsbygoogle || []).push({});
      }

      initLeftDisplayAd();
      if (wideScreen.addEventListener) {
        wideScreen.addEventListener('change', initLeftDisplayAd);
      } else if (wideScreen.addListener) {
        wideScreen.addListener(initLeftDisplayAd);
      }
    })();
    </script>
    <article class="cl-content cl-blog-content-flat" id="article">
      <div class="cl-blog-body-content">
        <?= $articleContent ?>
      </div>
      <div class="cl-blog-share-box">
        <div>
          <h3>Share this article</h3>
          <p>Send this guide to your team or save it for later.</p>
        </div>
        <div class="cl-share-icons" aria-label="Share this blog">
          <a href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?= $encodedShareUrl ?>&amp;title=<?= $encodedShareTitle ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><?= copylume_social_svg('linkedin') ?></a>
          <a href="https://twitter.com/intent/tweet?url=<?= $encodedShareUrl ?>&amp;text=<?= $encodedShareTitle ?>" target="_blank" rel="noopener" aria-label="Share on X"><?= copylume_social_svg('x') ?></a>
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $encodedShareUrl ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><?= copylume_social_svg('facebook') ?></a>
          <a href="https://api.whatsapp.com/send?text=<?= $encodedShareTitle ?>%20<?= $encodedShareUrl ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><?= copylume_social_svg('whatsapp') ?></a>
        </div>
      </div>
      <?= $adsenseEndArticle ?>
    </article>
    <aside class="cl-blog-sidebar-sticky" aria-label="Blog sidebar">
      <div class="cl-card cl-toc-card">
        <details class="cl-toc-details">
          <summary>Table of contents</summary>
          <ul class="cl-toc-list">
            <?php if (!empty($tocItems)): foreach ($tocItems as $item): ?>
              <li class="cl-toc-<?= sanitize($item['tag']) ?>"><a class="cl-toc-link" href="#<?= sanitize($item['id']) ?>"><?= sanitize($item['text']) ?></a></li>
            <?php endforeach; else: ?>
              <li><a class="cl-toc-link" href="#article">Article</a></li>
            <?php endif; ?>
          </ul>
        </details>
      </div>
      <div class="cl-card cl-sidebar-cta">
        <h3>Need help with B2B content?</h3>
        <p>copylume writes service pages, SEO blogs, AEO sections, GEO-friendly content and industry pages for B2B companies.</p>
        <div class="cl-related"><a href="<?= sanitize($primaryTopicUrl) ?>">Explore <?= sanitize($primaryTopic['short']) ?> hub</a><a href="<?= copylume_url('services') ?>">View services</a><a href="<?= copylume_url('contact') ?>">Contact copylume</a></div>
      </div>
      <?php if (!empty($relatedPosts)): ?>
      <div class="cl-card cl-suggested-card">
        <h3>Suggested blogs</h3>
        <div class="cl-suggested-list">
          <?php foreach ($relatedPosts as $rel): ?>
            <a class="cl-suggested-post" href="<?= SITE_URL ?>/blog/<?= rawurlencode($rel['slug']) ?>">
              <span><?= sanitize($rel['category'] ?? 'B2B Content') ?></span>
              <strong><?= sanitize($rel['title']) ?></strong>
              <?php if (!empty($rel['excerpt'])): ?><p><?= sanitize(excerpt($rel['excerpt'], 90)) ?></p><?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </aside>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var button = document.getElementById('copylumeSummarizeBlog');
  var panel = document.getElementById('copylumeSummaryPanel');
  var textNode = document.getElementById('copylumeSummaryText');
  var closeButton = document.getElementById('copylumeSummaryClose');
  var hasLoadedSummary = false;
  var typingTimer = null;
  var summaryEndpoint = <?= json_encode($summaryEndpoint, JSON_UNESCAPED_SLASHES) ?>;
  var summaryTitle = <?= json_encode($summaryTitle, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  var summaryContent = <?= json_encode($summaryContent, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;

  if (!button || !panel || !textNode || !closeButton) return;

  function parseAiSummary(data) {
    if (!data) return '';
    if (typeof data === 'string') return data.trim();

    var possibleKeys = ['reply', 'answer', 'response', 'summary', 'text', 'content', 'message'];
    for (var i = 0; i < possibleKeys.length; i++) {
      var value = data[possibleKeys[i]];
      if (typeof value === 'string' && value.trim()) return value.trim();
    }

    if (data.data && typeof data.data === 'object') {
      return parseAiSummary(data.data);
    }

    return '';
  }

  function cleanSummary(summary) {
    return String(summary || '')
      .replace(/^```[a-z]*\s*/i, '')
      .replace(/```$/i, '')
      .replace(/^#{1,6}\s+/gm, '')
      .replace(/\*\*/g, '')
      .replace(/\s+/g, ' ')
      .trim();
  }

  function countSummaryWords(summary) {
    var clean = cleanSummary(summary);
    return clean ? clean.split(/\s+/).length : 0;
  }

  function trimSummaryToMaximum(summary) {
    var words = cleanSummary(summary).split(/\s+/);
    if (words.length <= 150) return words.join(' ');

    var trimmed = words.slice(0, 150).join(' ').replace(/[,;:]$/, '');
    return /[.!?]$/.test(trimmed) ? trimmed : trimmed + '.';
  }

  function typeSummary(summary) {
    var characters = Array.from(cleanSummary(summary));
    var index = 0;

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      textNode.textContent = characters.join('');
      return Promise.resolve();
    }

    textNode.textContent = '';
    textNode.classList.add('is-typing');
    textNode.setAttribute('aria-busy', 'true');

    return new Promise(function (resolve) {
      function typeNextCharacter() {
        if (index >= characters.length) {
          textNode.classList.remove('is-typing');
          textNode.removeAttribute('aria-busy');
          typingTimer = null;
          resolve();
          return;
        }

        var character = characters[index++];
        textNode.textContent += character;

        var delay = 10;
        if (character === '.' || character === '!' || character === '?') delay = 65;
        else if (character === ',' || character === ';' || character === ':') delay = 32;

        typingTimer = window.setTimeout(typeNextCharacter, delay);
      }

      typeNextCharacter();
    });
  }

  function buildSummaryPrompt(attempt, previousSummary) {
    var instruction = [
      'Summarize the blog below in 100 to 150 words.',
      'The final summary must contain at least 100 words and no more than 150 words.',
      'Cover the main point, the most important supporting ideas and the practical takeaway.',
      'Use one or two short paragraphs. Return only the summary without a heading, bullets or a word-count note.'
    ].join(' ');

    if (attempt > 0) {
      instruction += ' Your previous response contained ' + countSummaryWords(previousSummary) +
        ' words. Rewrite it now and follow the 100 to 150 word limit exactly.';
    }

    return instruction + '\n\nBlog title: ' + summaryTitle + '\n\nBlog content:\n' + summaryContent;
  }

  function requestSummary(attempt, previousSummary) {
    var prompt = buildSummaryPrompt(attempt, previousSummary || '');

    return fetch(summaryEndpoint, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        task: 'blog_summary',
        title: summaryTitle,
        content: summaryContent,
        message: prompt,
        instructions: 'Return a blog summary between 100 and 150 words.',
        min_words: 100,
        max_words: 150
      })
    })
    .then(function (response) {
      return response.text().then(function (raw) {
        try { return JSON.parse(raw); } catch (e) { return raw; }
      });
    })
    .then(function (data) {
      if (data && data.success === false) {
        throw new Error(data.error || data.message || 'Summary request failed.');
      }

      var summary = cleanSummary(parseAiSummary(data));
      var wordCount = countSummaryWords(summary);

      if (wordCount >= 100 && wordCount <= 150) return summary;
      if (wordCount > 150 && attempt >= 2) return trimSummaryToMaximum(summary);
      if (attempt < 2) return requestSummary(attempt + 1, summary);

      throw new Error('The AI did not return a 100 to 150 word summary.');
    });
  }

  closeButton.addEventListener('click', function () {
    panel.hidden = true;
  });

  button.addEventListener('click', function () {
    panel.hidden = false;
    panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

    if (hasLoadedSummary) return;

    button.disabled = true;
    textNode.classList.remove('is-typing');
    textNode.textContent = 'Generating summary...';

    requestSummary(0, '')
    .then(function (summary) {
      return typeSummary(summary).then(function () {
        hasLoadedSummary = true;
      });
    })
    .catch(function () {
      if (typingTimer) window.clearTimeout(typingTimer);
      typingTimer = null;
      textNode.classList.remove('is-typing');
      textNode.removeAttribute('aria-busy');
      textNode.textContent = 'Could not generate a 100 to 150 word summary. Please try again.';
    })
    .finally(function () {
      button.disabled = false;
    });
  });
});
</script>

<script>
(function () {
  function applyAdState(slot) {
    if (!slot) return;

    var ad = slot.querySelector('.adsbygoogle');
    if (!ad) {
      slot.classList.remove('is-filled');
      slot.classList.add('is-unfilled');
      slot.setAttribute('aria-hidden', 'true');
      return;
    }

    var status = String(ad.getAttribute('data-ad-status') || '').toLowerCase();

    /*
     * Only Google's explicit "filled" state can open the slot.
     * Do NOT use iframe height as a fallback: AdSense may create an
     * empty iframe/container before approval or when no ad is served.
     */
    if (status === 'filled') {
      slot.classList.add('is-filled');
      slot.classList.remove('is-unfilled');
      slot.removeAttribute('aria-hidden');
    } else {
      slot.classList.remove('is-filled');
      slot.classList.add('is-unfilled');
      slot.setAttribute('aria-hidden', 'true');
    }
  }

  function watchAdSlot(slot) {
    var ad = slot.querySelector('.adsbygoogle');
    if (!ad) {
      applyAdState(slot);
      return;
    }

    /* First paint stays collapsed. */
    applyAdState(slot);

    var observer = new MutationObserver(function () {
      applyAdState(slot);
    });

    observer.observe(ad, {
      attributes: true,
      attributeFilter: ['data-ad-status'],
      childList: true,
      subtree: true
    });
  }

  function initCopylumeAdSlots() {
    document.querySelectorAll('.cl-adsense-slot').forEach(watchAdSlot);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCopylumeAdSlots, { once: true });
  } else {
    initCopylumeAdSlots();
  }
})();
</script>

<?php include 'includes/footer.php'; ?>
