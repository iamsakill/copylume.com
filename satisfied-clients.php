<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (!function_exists('copylume_review_e')) {
  function copylume_review_e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
  }
}

if (!function_exists('copylume_len')) {
  function copylume_len(string $value): int {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
  }
}

/* ---- Lightweight, self-contained CSRF for this public form ----
   Named separately so it never clashes with the admin panel's CSRF helpers. */
if (!function_exists('copylume_public_csrf')) {
  function copylume_public_csrf(): string {
    if (empty($_SESSION['copylume_public_csrf'])) {
      $_SESSION['copylume_public_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['copylume_public_csrf'];
  }
}
if (!function_exists('copylume_public_csrf_ok')) {
  function copylume_public_csrf_ok(): bool {
    return isset($_POST['copylume_csrf'])
      && is_string($_POST['copylume_csrf'])
      && hash_equals($_SESSION['copylume_public_csrf'] ?? '', $_POST['copylume_csrf']);
  }
}

/* ---- Table for submitted reviews (moderated).
   Created here too so the form works even before an admin logs in.
   Identical definition to the admin panel's auto-provisioner. ---- */
try {
  $pdo->exec("CREATE TABLE IF NOT EXISTS copylume_client_reviews (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(180) DEFAULT NULL,
    role VARCHAR(150) DEFAULT NULL,
    rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
    comment TEXT NOT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    ip_address VARCHAR(80) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_client_reviews_status_created (status, created_at)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Throwable $e) {
  // Non-fatal: the page still renders existing reviews.
}

$pageUrl = rtrim(SITE_URL, '/') . '/satisfied-clients';

/* ---- Handle a submitted review (runs before any output, so redirect is safe) ---- */
$formError = '';
$formOld = ['name' => '', 'email' => '', 'role' => '', 'rating' => '5', 'comment' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'leave_review') {
  $formOld['name']    = trim((string)($_POST['name'] ?? ''));
  $formOld['email']   = trim((string)($_POST['email'] ?? ''));
  $formOld['role']    = trim((string)($_POST['role'] ?? ''));
  $formOld['rating']  = (string)($_POST['rating'] ?? '5');
  $formOld['comment'] = trim((string)($_POST['comment'] ?? ''));

  $honeypot = trim((string)($_POST['website'] ?? '')); // hidden field; real users leave it empty
  $rating = (int)$formOld['rating'];

  if (!copylume_public_csrf_ok()) {
    $formError = 'Your session expired. Please try submitting again.';
  } elseif ($honeypot !== '') {
    $formError = 'Your review could not be submitted.';
  } elseif (copylume_len($formOld['name']) < 2 || copylume_len($formOld['name']) > 120) {
    $formError = 'Please enter your name (2 to 120 characters).';
  } elseif ($rating < 1 || $rating > 5) {
    $formError = 'Please choose a star rating from 1 to 5.';
  } elseif (copylume_len($formOld['comment']) < 4) {
    $formError = 'Please write a short review (at least a few words).';
  } elseif (copylume_len($formOld['comment']) > 2000) {
    $formError = 'Your review is too long. Please keep it under 2000 characters.';
  } elseif ($formOld['email'] !== '' && !filter_var($formOld['email'], FILTER_VALIDATE_EMAIL)) {
    $formError = 'Please enter a valid email address, or leave it blank.';
  } else {
    try {
      $stmt = $pdo->prepare(
        "INSERT INTO copylume_client_reviews (name,email,role,rating,comment,status,ip_address,user_agent)
         VALUES (?,?,?,?,?, 'pending', ?, ?)"
      );
      $stmt->execute([
        $formOld['name'],
        $formOld['email'] !== '' ? $formOld['email'] : null,
        $formOld['role'] !== '' ? $formOld['role'] : null,
        $rating,
        $formOld['comment'],
        substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 80),
        substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
      ]);
      // Post/Redirect/Get so a refresh does not resubmit.
      header('Location: ' . $pageUrl . '?submitted=1#leave-review');
      exit;
    } catch (Throwable $e) {
      $formError = 'Something went wrong saving your review. Please try again later.';
    }
  }
}

$justSubmitted = isset($_GET['submitted']) && $_GET['submitted'] === '1';

/* ---- Existing Autopilot reviews (tool users) ---- */
$reviews = [];
try {
  $reviewQuery = $pdo->query(
    "SELECT r.rating,r.comment,r.created_at,
            u.name,u.avatar_url
     FROM copylume_autopilot_reviews r
     JOIN copylume_tool_users u ON u.id=r.user_id
     WHERE r.is_public=1 AND TRIM(r.comment)<>''
     ORDER BY r.created_at DESC
     LIMIT 200"
  );
  $reviews = $reviewQuery->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $reviewError) {
  $reviews = [];
}

/* ---- Approved, admin-moderated public reviews. Merged into the same wall. ---- */
try {
  $approved = $pdo->query(
    "SELECT name, role, rating, comment, created_at
     FROM copylume_client_reviews
     WHERE status='approved' AND TRIM(comment)<>''
     ORDER BY created_at DESC
     LIMIT 200"
  )->fetchAll(PDO::FETCH_ASSOC);

  foreach ($approved as $row) {
    $reviews[] = [
      'rating'     => $row['rating'],
      'comment'    => $row['comment'],
      'created_at' => $row['created_at'],
      'name'       => $row['name'],
      'role'       => $row['role'],
      'avatar_url' => null,
    ];
  }

  // Newest first across both sources.
  usort($reviews, static function (array $a, array $b): int {
    return strtotime((string)($b['created_at'] ?? '')) <=> strtotime((string)($a['created_at'] ?? ''));
  });
} catch (Throwable $e) {
  // If this fails, we simply show the Autopilot reviews already loaded.
}

$reviewCount = count($reviews);
$averageRating = $reviewCount
  ? round(
      array_sum(array_map(
        static fn(array $review): int => max(
          1,
          min(5, (int)$review['rating'])
        ),
        $reviews
      )) / $reviewCount,
      1
    )
  : 0;

$meta = [
  'title' => 'Our Satisfied Clients | Copylume Reviews',
  'description' => 'Read real feedback from people who use copylume Autopilot to generate WordPress content and save posts as drafts or publish them.',
  'url' => $pageUrl,
  'canonical' => $pageUrl,
  'robots' => 'index,follow',
  'og_image' => defined('DEFAULT_OG_IMAGE') ? DEFAULT_OG_IMAGE : '',
];

$reviewSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'CollectionPage',
  '@id' => $pageUrl . '#page',
  'url' => $pageUrl,
  'name' => 'Our Satisfied Clients',
  'description' => $meta['description'],
  'mainEntity' => [
    '@type' => 'SoftwareApplication',
    '@id' => rtrim(SITE_URL, '/') . '/tools/autopilot#application',
    'name' => 'copylume Autopilot',
    'applicationCategory' => 'BusinessApplication',
    'operatingSystem' => 'Web',
  ],
];

if ($reviewCount > 0) {
  $reviewSchema['mainEntity']['aggregateRating'] = [
    '@type' => 'AggregateRating',
    'ratingValue' => $averageRating,
    'bestRating' => 5,
    'worstRating' => 1,
    'reviewCount' => $reviewCount,
  ];
  $reviewSchema['mainEntity']['review'] = array_map(
    static function (array $review): array {
      return [
        '@type' => 'Review',
        'author' => [
          '@type' => 'Person',
          'name' => (string)($review['name'] ?? 'copylume User'),
        ],
        'datePublished' => date(
          'Y-m-d',
          strtotime((string)$review['created_at'])
        ),
        'reviewBody' => (string)$review['comment'],
        'reviewRating' => [
          '@type' => 'Rating',
          'ratingValue' => max(1, min(5, (int)$review['rating'])),
          'bestRating' => 5,
          'worstRating' => 1,
        ],
      ];
    },
    $reviews
  );
}

$schema_markup = json_encode(
  $reviewSchema,
  JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);

include __DIR__ . '/includes/header.php';
?>

<style>
.copylume-reviews-page,
.copylume-reviews-page * {
  box-sizing: border-box;
}

.copylume-reviews-page {
  min-height: 100vh;
  background: #f7faf8;
  color: #17201f;
}

.copylume-reviews-hero {
  position: relative;
  padding: 10.5rem 1.25rem 5.25rem;
  background:
    radial-gradient(circle at 14% 18%, rgba(16, 185, 129, .28) 0%, transparent 26%),
    radial-gradient(circle at 86% 16%, rgba(5, 150, 105, .24) 0%, transparent 30%),
    radial-gradient(circle at 78% 78%, rgba(52, 211, 153, .20) 0%, transparent 28%),
    linear-gradient(135deg, #ecfdf5 0%, #d1fae5 35%, #f0fdf4 68%, #fff 100%);
  border-bottom: 1px solid #e5e7eb;
  color: #17201f;
  text-align: center;
  overflow: hidden;
  isolation: isolate;
}

.copylume-reviews-hero::before,
.copylume-reviews-hero::after {
  content: '';
  position: absolute;
  z-index: 0;
  pointer-events: none;
}

.copylume-reviews-hero::before {
  width: 720px;
  height: 720px;
  top: -280px;
  left: -140px;
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58%;
  background: rgba(5, 150, 105, .10);
  transform: rotate(-18deg);
}

.copylume-reviews-hero::after {
  width: 620px;
  height: 620px;
  right: -180px;
  bottom: -240px;
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56%;
  background: rgba(16, 185, 129, .12);
  transform: rotate(24deg);
}

.copylume-reviews-inner {
  width: min(1160px, 100%);
  margin: 0 auto;
}

.copylume-reviews-hero .copylume-reviews-inner {
  position: relative;
  z-index: 1;
}

.copylume-reviews-kicker {
  margin: 0 0 1rem;
  color: #047857;
  font-size: .76rem;
  font-weight: 850;
  letter-spacing: .09em;
  text-transform: uppercase;
}

.copylume-reviews-hero h1 {
  max-width: 780px;
  margin: 0 auto;
  color: #0a0a0b;
  font-size: clamp(2.45rem, 6vw, 4.65rem);
  line-height: 1.02;
  letter-spacing: -.055em;
}

.copylume-reviews-hero-copy {
  max-width: 690px;
  margin: 1.15rem auto 0;
  color: #374151;
  font-size: 1rem;
  line-height: 1.7;
}

.copylume-review-summary {
  margin-top: 1.75rem;
  display: inline-flex;
  align-items: center;
  gap: .75rem;
  padding: .7rem 1rem;
  border: 1px solid rgba(5, 150, 105, .20);
  border-radius: 999px;
  background: rgba(255, 255, 255, .72);
}

.copylume-review-summary-stars,
.copylume-review-card-stars {
  color: #f6b800;
  letter-spacing: .045em;
}

.copylume-review-summary strong {
  color: #111715;
  font-size: .86rem;
}

.copylume-review-summary span:last-child {
  color: #64716c;
  font-size: .76rem;
}

.copylume-reviews-section {
  padding: 5rem 1.25rem 6rem;
}

/* ---- Leave a review ---- */
.copylume-review-form-wrap {
  max-width: 720px;
  margin: 0 auto 3.5rem;
  padding: 2rem 1.75rem 2.15rem;
  border: 1px solid #dfe8e3;
  border-radius: 20px;
  background: #fff;
  box-shadow: 0 18px 40px -30px rgba(5, 150, 105, .5);
}

.copylume-review-form-wrap h2 {
  margin: 0 0 .35rem;
  color: #0a0a0b;
  font-size: 1.5rem;
  letter-spacing: -.02em;
}

.copylume-review-form-intro {
  margin: 0 0 1.5rem;
  color: #64716c;
  font-size: .92rem;
  line-height: 1.65;
}

.copylume-review-thanks {
  display: flex;
  align-items: flex-start;
  gap: .7rem;
  margin: 0 0 1.5rem;
  padding: 1rem 1.15rem;
  border: 1px solid rgba(5, 150, 105, .28);
  border-radius: 14px;
  background: #ecfdf5;
  color: #065f46;
  font-size: .92rem;
  line-height: 1.6;
}

.copylume-review-thanks strong { color: #064e3b; }

.copylume-review-error {
  margin: 0 0 1.25rem;
  padding: .85rem 1.1rem;
  border: 1px solid rgba(190, 18, 60, .28);
  border-radius: 12px;
  background: #fff1f2;
  color: #9f1239;
  font-size: .88rem;
}

.copylume-field { margin-bottom: 1.15rem; }

.copylume-field label {
  display: block;
  margin-bottom: .4rem;
  color: #17201f;
  font-size: .82rem;
  font-weight: 700;
  letter-spacing: .01em;
}

.copylume-field label span { color: #059669; }

.copylume-field input[type="text"],
.copylume-field input[type="email"],
.copylume-field textarea {
  width: 100%;
  padding: .7rem .85rem;
  border: 1px solid #cbd5d0;
  border-radius: 11px;
  background: #fff;
  color: #17201f;
  font-family: inherit;
  font-size: .92rem;
  transition: border-color .15s ease, box-shadow .15s ease;
}

.copylume-field input:focus,
.copylume-field textarea:focus {
  outline: none;
  border-color: #10b981;
  box-shadow: 0 0 0 3px rgba(16, 185, 129, .15);
}

.copylume-field textarea { min-height: 130px; resize: vertical; }

.copylume-field-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.15rem;
}

/* Honeypot: hidden from real users, visible to naive bots */
.copylume-hp {
  position: absolute !important;
  left: -9999px !important;
  width: 1px;
  height: 1px;
  overflow: hidden;
}

/* Accessible CSS star-rating using reversed radios */
.copylume-stars {
  display: inline-flex;
  flex-direction: row-reverse;
  gap: .2rem;
}

.copylume-stars input { position: absolute; opacity: 0; width: 0; height: 0; }

.copylume-stars label {
  margin: 0;
  font-size: 2rem;
  line-height: 1;
  color: #d7ded9;
  cursor: pointer;
  transition: color .12s ease, transform .12s ease;
}

.copylume-stars label:hover { transform: scale(1.08); }

.copylume-stars input:checked ~ label,
.copylume-stars label:hover,
.copylume-stars label:hover ~ label {
  color: #f6b800;
}

.copylume-stars input:focus-visible + label {
  outline: 2px solid #10b981;
  outline-offset: 2px;
  border-radius: 4px;
}

.copylume-review-submit {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  margin-top: .4rem;
  padding: .8rem 1.6rem;
  border: 0;
  border-radius: 999px;
  background: #059669;
  color: #fff;
  font-family: inherit;
  font-size: .92rem;
  font-weight: 750;
  letter-spacing: .01em;
  cursor: pointer;
  transition: background .15s ease, transform .1s ease;
}

.copylume-review-submit:hover { background: #047857; transform: translateY(-1px); }
.copylume-review-submit:active { transform: translateY(0); }

.copylume-reviews-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1rem;
}

.copylume-review-card {
  min-width: 0;
  padding: 1.45rem;
  display: flex;
  flex-direction: column;
  border: 1px solid #dfe8e3;
  border-radius: 16px;
  background: #fff;
}

.copylume-review-card blockquote {
  margin: 1rem 0 1.3rem;
  color: #40504a;
  font-size: .9rem;
  line-height: 1.7;
}

.copylume-review-person {
  margin-top: auto;
  padding-top: 1rem;
  display: flex;
  align-items: center;
  gap: .75rem;
  border-top: 1px solid #edf2ef;
}

.copylume-review-avatar,
.copylume-review-initial {
  width: 42px;
  height: 42px;
  flex: 0 0 auto;
  border-radius: 50%;
  object-fit: cover;
}

.copylume-review-initial {
  display: grid;
  place-items: center;
  background: #ecfdf5;
  color: #047857;
  font-weight: 850;
}

.copylume-review-person strong,
.copylume-review-person time {
  display: block;
}

.copylume-review-person strong {
  color: #111715;
  font-size: .82rem;
}

.copylume-review-role {
  display: block;
  margin-top: .1rem;
  color: #6a776f;
  font-size: .7rem;
}

.copylume-review-person time {
  margin-top: .2rem;
  color: #7a8782;
  font-size: .7rem;
}

.copylume-reviews-empty {
  padding: 3.5rem 1.5rem;
  border: 1px dashed #cbdad3;
  border-radius: 18px;
  background: #fff;
  text-align: center;
}

.copylume-reviews-empty h2 {
  margin: 0 0 .55rem;
  color: #111715;
  font-size: 1.35rem;
}

.copylume-reviews-empty p {
  margin: 0;
  color: #64716c;
}

@media (max-width: 920px) {
  .copylume-reviews-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 620px) {
  .copylume-reviews-hero {
    padding-top: 8.5rem;
  }

  .copylume-reviews-hero::before {
    width: 420px;
    height: 420px;
    top: -140px;
    left: -120px;
  }

  .copylume-reviews-hero::after {
    width: 360px;
    height: 360px;
    right: -120px;
    bottom: -140px;
  }

  .copylume-reviews-grid {
    grid-template-columns: 1fr;
  }

  .copylume-field-row {
    grid-template-columns: 1fr;
  }

  .copylume-review-summary {
    border-radius: 15px;
    flex-wrap: wrap;
    justify-content: center;
  }
}
</style>

<div class="copylume-reviews-page">
  <section class="copylume-reviews-hero">
    <div class="copylume-reviews-inner">
      <p class="copylume-reviews-kicker">Real Autopilot Feedback</p>
      <h1>Our Satisfied Clients</h1>
      <p class="copylume-reviews-hero-copy">Read what copylume Autopilot users say after generating and sending their content to WordPress.</p>

      <?php if ($reviewCount > 0): ?>
        <div class="copylume-review-summary" aria-label="<?= copylume_review_e((string)$averageRating) ?> out of 5 stars from <?= $reviewCount ?> reviews">
          <span class="copylume-review-summary-stars" aria-hidden="true">
            <?php for ($star = 1; $star <= 5; $star++): ?><?= $star <= round($averageRating) ? '&#9733;' : '&#9734;' ?><?php endfor; ?>
          </span>
          <strong><?= copylume_review_e(number_format($averageRating, 1)) ?> out of 5</strong>
          <span><?= $reviewCount ?> <?= $reviewCount === 1 ? 'review' : 'reviews' ?></span>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="copylume-reviews-section">
    <div class="copylume-reviews-inner">

      <div class="copylume-review-form-wrap" id="leave-review">
        <h2>Leave a Review</h2>
        <p class="copylume-review-form-intro">Used copylume Autopilot? Tell others how it went. Submitted reviews are checked before they appear on this page.</p>

        <?php if ($justSubmitted): ?>
          <div class="copylume-review-thanks" role="status">
            <span aria-hidden="true">&#10003;</span>
            <span><strong>Thank you for your feedback.</strong> Your review has been submitted and will appear here once it is approved.</span>
          </div>
        <?php endif; ?>

        <?php if ($formError !== ''): ?>
          <div class="copylume-review-error" role="alert"><?= copylume_review_e($formError) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= copylume_review_e($pageUrl) ?>#leave-review" novalidate>
          <input type="hidden" name="form" value="leave_review">
          <input type="hidden" name="copylume_csrf" value="<?= copylume_review_e(copylume_public_csrf()) ?>">

          <!-- Honeypot: keep empty. Hidden from people, tempting to bots. -->
          <div class="copylume-hp" aria-hidden="true">
            <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
          </div>

          <div class="copylume-field">
            <label>Your rating <span>*</span></label>
            <div class="copylume-stars" role="radiogroup" aria-label="Star rating">
              <?php for ($star = 5; $star >= 1; $star--): ?>
                <input type="radio" id="copylume-star-<?= $star ?>" name="rating" value="<?= $star ?>" <?= ((int)$formOld['rating'] === $star) ? 'checked' : '' ?>>
                <label for="copylume-star-<?= $star ?>" title="<?= $star ?> star<?= $star > 1 ? 's' : '' ?>" aria-label="<?= $star ?> star<?= $star > 1 ? 's' : '' ?>">&#9733;</label>
              <?php endfor; ?>
            </div>
          </div>

          <div class="copylume-field-row">
            <div class="copylume-field">
              <label for="copylume-name">Your name <span>*</span></label>
              <input type="text" id="copylume-name" name="name" maxlength="120" required value="<?= copylume_review_e($formOld['name']) ?>">
            </div>
            <div class="copylume-field">
              <label for="copylume-role">Role &amp; company <span style="color:#9aa6a0;font-weight:600;">(optional)</span></label>
              <input type="text" id="copylume-role" name="role" maxlength="150" placeholder="Founder, Acme Co." value="<?= copylume_review_e($formOld['role']) ?>">
            </div>
          </div>

          <div class="copylume-field">
            <label for="copylume-email">Email <span style="color:#9aa6a0;font-weight:600;">(optional, never shown publicly)</span></label>
            <input type="email" id="copylume-email" name="email" maxlength="180" value="<?= copylume_review_e($formOld['email']) ?>">
          </div>

          <div class="copylume-field">
            <label for="copylume-comment">Your review <span>*</span></label>
            <textarea id="copylume-comment" name="comment" maxlength="2000" required placeholder="What did you use it for, and how did it go?"><?= copylume_review_e($formOld['comment']) ?></textarea>
          </div>

          <button type="submit" class="copylume-review-submit">Submit Review</button>
        </form>
      </div>

      <?php if ($reviews): ?>
        <div class="copylume-reviews-grid">
          <?php foreach ($reviews as $review): ?>
            <?php
              $rating = max(1, min(5, (int)$review['rating']));
              $name = trim((string)($review['name'] ?? 'copylume User'));
              $initial = function_exists('mb_substr')
                ? mb_substr($name, 0, 1, 'UTF-8')
                : substr($name, 0, 1);
              $publishedAt = strtotime((string)$review['created_at']);
            ?>
            <article class="copylume-review-card">
              <div class="copylume-review-card-stars" aria-label="<?= $rating ?> out of 5 stars">
                <?php for ($star = 1; $star <= 5; $star++): ?><?= $star <= $rating ? '&#9733;' : '&#9734;' ?><?php endfor; ?>
              </div>
              <blockquote><?= nl2br(copylume_review_e((string)$review['comment'])) ?></blockquote>
              <div class="copylume-review-person">
                <?php if (!empty($review['avatar_url'])): ?>
                  <img class="copylume-review-avatar" src="<?= copylume_review_e((string)$review['avatar_url']) ?>" alt="">
                <?php else: ?>
                  <span class="copylume-review-initial"><?= copylume_review_e(strtoupper($initial)) ?></span>
                <?php endif; ?>
                <div>
                  <strong><?= copylume_review_e($name) ?></strong>
                  <?php if (!empty($review['role'])): ?><span class="copylume-review-role"><?= copylume_review_e((string)$review['role']) ?></span><?php endif; ?>
                  <time datetime="<?= copylume_review_e(date('Y-m-d', $publishedAt)) ?>"><?= copylume_review_e(date('F j, Y', $publishedAt)) ?></time>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="copylume-reviews-empty">
          <h2>No reviews yet</h2>
          <p>Be the first to leave a review using the form above.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
