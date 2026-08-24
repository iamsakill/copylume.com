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

/* Private resume storage: outside the public document root. */
if (!function_exists('copylume_private_resume_dir')) {
  function copylume_private_resume_dir(): string {
    $configured = trim((string)(getenv('COPYLUME_PRIVATE_RESUME_DIR') ?: ''));
    if ($configured !== '') {
      return rtrim($configured, '/\\') . DIRECTORY_SEPARATOR;
    }

    $publicRoot = realpath(__DIR__) ?: __DIR__;
    return dirname($publicRoot) . DIRECTORY_SEPARATOR . 'copylume-private' . DIRECTORY_SEPARATOR . 'resumes' . DIRECTORY_SEPARATOR;
  }
}

/* Save an uploaded resume. PDF only, 5MB max. Returns [path, name, file] or null. */
if (!function_exists('copylume_save_resume')) {
  function copylume_save_resume(array $file, string &$error): ?array {
    $error = '';
    $code = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($code === UPLOAD_ERR_NO_FILE) { $error = 'Please attach your resume as a PDF.'; return null; }
    if ($code !== UPLOAD_ERR_OK)      { $error = 'The resume upload failed. Please try again.'; return null; }
    if ((int)($file['size'] ?? 0) <= 0)              { $error = 'The resume file looks empty.'; return null; }
    if ((int)($file['size'] ?? 0) > 5 * 1024 * 1024) { $error = 'Resume is too large. Maximum size is 5MB.'; return null; }
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) { $error = 'The resume upload was not received. Please try again.'; return null; }

    $mime = '';
    if (function_exists('finfo_open')) {
      $fi = finfo_open(FILEINFO_MIME_TYPE);
      if ($fi) { $mime = (string)finfo_file($fi, $file['tmp_name']); finfo_close($fi); }
    }
    if ($mime === '' && function_exists('mime_content_type')) {
      $mime = (string)mime_content_type($file['tmp_name']);
    }

    $originalName = (string)($file['name'] ?? 'resume.pdf');
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    if ($mime !== 'application/pdf' || $ext !== 'pdf') {
      $error = 'Only PDF resumes are accepted.';
      return null;
    }

    $dir = copylume_private_resume_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
      $error = 'Could not store the resume right now. Please try again later.';
      return null;
    }
    @chmod($dir, 0700);
    if (!is_writable($dir)) {
      $error = 'Could not store the resume right now. Please try again later.';
      return null;
    }

    // Internal filename is intentionally random because applicant documents are private.
    $fname = 'resume_' . bin2hex(random_bytes(20)) . '.pdf';
    $absolutePath = $dir . $fname;

    if (!move_uploaded_file($file['tmp_name'], $absolutePath)) {
      $error = 'Could not save the resume. Please try again.';
      return null;
    }
    @chmod($absolutePath, 0600);

    // Preserve the applicant's original filename only as download metadata.
    $orig = preg_replace('/[^\pL\pN._ -]+/u', '_', $originalName);
    $orig = trim((string)$orig);
    if ($orig === '') $orig = 'resume.pdf';
    $orig = function_exists('mb_substr') ? mb_substr($orig, 0, 255, 'UTF-8') : substr($orig, 0, 255);

    return [
      'path' => 'private://resumes/' . $fname,
      'name' => $orig,
      'file' => $absolutePath,
    ];
  }
}

/* ---- Jobs table. Created here too so the page never errors before an admin logs in. ---- */
try {
  $pdo->exec("CREATE TABLE IF NOT EXISTS copylume_jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    department VARCHAR(150) DEFAULT NULL,
    location VARCHAR(180) DEFAULT NULL,
    employment_type VARCHAR(80) DEFAULT NULL,
    salary_range VARCHAR(150) DEFAULT NULL,
    description TEXT NOT NULL,
    requirements TEXT DEFAULT NULL,
    apply_email VARCHAR(180) DEFAULT NULL,
    apply_url VARCHAR(255) DEFAULT NULL,
    status ENUM('open','closed') NOT NULL DEFAULT 'open',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_jobs_status_sort (status, sort_order, created_at)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Throwable $e) {
  // Non-fatal.
}

/* ---- Applications table. Created here so the form works before an admin logs in. ---- */
try {
  $pdo->exec("CREATE TABLE IF NOT EXISTS copylume_job_applications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_id BIGINT UNSIGNED DEFAULT NULL,
    job_title VARCHAR(180) NOT NULL,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(180) NOT NULL,
    phone VARCHAR(80) NOT NULL,
    current_address VARCHAR(400) DEFAULT NULL,
    expected_salary VARCHAR(120) DEFAULT NULL,
    expected_joining_date DATE DEFAULT NULL,
    experience TEXT DEFAULT NULL,
    portfolio_url VARCHAR(255) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    resume_path VARCHAR(400) NOT NULL,
    resume_name VARCHAR(255) DEFAULT NULL,
    status ENUM('new','reviewed','shortlisted','rejected','archived') NOT NULL DEFAULT 'new',
    ip_address VARCHAR(80) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_applications_status_created (status, created_at),
    INDEX idx_applications_job (job_id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Throwable $e) {
  // Non-fatal.
}

$pageUrl = rtrim(SITE_URL, '/') . '/career';

$jobs = [];
try {
  $jobs = $pdo->query(
    "SELECT * FROM copylume_jobs WHERE status='open' ORDER BY sort_order ASC, created_at DESC LIMIT 100"
  )->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
  $jobs = [];
}
$jobCount = count($jobs);

/* Map of open job id => title, used to validate the selected role. */
$openJobMap = [];
foreach ($jobs as $j) { $openJobMap[(int)$j['id']] = (string)$j['title']; }

$applied = isset($_GET['applied']) && $_GET['applied'] === '1';
$appError = '';
$appOld = [
  'job_id' => '', 'name' => '', 'email' => '', 'phone' => '',
  'current_address' => '', 'expected_salary' => '', 'expected_joining_date' => '',
  'experience' => '', 'portfolio_url' => '', 'notes' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'apply_job') {
  foreach ($appOld as $k => $_) { $appOld[$k] = trim((string)($_POST[$k] ?? '')); }

  $honeypot = trim((string)($_POST['company'] ?? '')); // hidden anti-bot field
  $jobId = (int)($appOld['job_id']);

  if (!copylume_public_csrf_ok()) {
    $appError = 'Your session expired. Please try submitting again.';
  } elseif ($honeypot !== '') {
    $appError = 'Your application could not be submitted.';
  } elseif ($jobId < 1 || !isset($openJobMap[$jobId])) {
    $appError = 'Please choose one of the open roles.';
  } elseif (copylume_len($appOld['name']) < 2 || copylume_len($appOld['name']) > 150) {
    $appError = 'Please enter your full name.';
  } elseif (!filter_var($appOld['email'], FILTER_VALIDATE_EMAIL)) {
    $appError = 'Please enter a valid email address.';
  } elseif (copylume_len($appOld['phone']) < 5 || copylume_len($appOld['phone']) > 80) {
    $appError = 'Please enter a valid phone number.';
  } elseif (copylume_len($appOld['current_address']) < 4) {
    $appError = 'Please enter your current address.';
  } elseif ($appOld['expected_salary'] === '') {
    $appError = 'Please enter your expected salary.';
  } elseif (copylume_len($appOld['experience']) < 10) {
    $appError = 'Please describe your relevant experience.';
  } elseif ($appOld['expected_joining_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $appOld['expected_joining_date'])) {
    $appError = 'Please enter a valid expected joining date.';
  } elseif ($appOld['portfolio_url'] !== '' && !filter_var($appOld['portfolio_url'], FILTER_VALIDATE_URL)) {
    $appError = 'Please enter a valid portfolio or LinkedIn URL, or leave it blank.';
  } else {
    $resumeError = '';
    $resume = copylume_save_resume($_FILES['resume'] ?? [], $resumeError);
    if (!$resume) {
      $appError = $resumeError ?: 'Please attach your resume as a PDF.';
    } else {
      try {
        $stmt = $pdo->prepare(
          "INSERT INTO copylume_job_applications
            (job_id, job_title, name, email, phone, current_address, expected_salary,
             expected_joining_date, experience, portfolio_url, notes, resume_path, resume_name,
             status, ip_address, user_agent)
           VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?, 'new', ?, ?)"
        );
        $stmt->execute([
          $jobId,
          $openJobMap[$jobId],
          $appOld['name'],
          $appOld['email'],
          $appOld['phone'],
          $appOld['current_address'],
          $appOld['expected_salary'],
          $appOld['expected_joining_date'] !== '' ? $appOld['expected_joining_date'] : null,
          $appOld['experience'],
          $appOld['portfolio_url'] !== '' ? $appOld['portfolio_url'] : null,
          $appOld['notes'] !== '' ? $appOld['notes'] : null,
          $resume['path'],
          $resume['name'],
          substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 80),
          substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
        header('Location: ' . $pageUrl . '?applied=1#open-roles');
        exit;
      } catch (Throwable $e) {
        if (!empty($resume['file']) && is_file($resume['file'])) {
          @unlink($resume['file']);
        }
        $appError = 'Something went wrong saving your application. Please try again later.';
      }
    }
  }
}

$meta = [
  'title' => 'Join copylume | Career',
  'description' => 'Explore open roles at copylume. Join a team building content, SEO and writing tools.',
  'url' => $pageUrl,
  'canonical' => $pageUrl,
  'robots' => 'index, follow',
  'og_type' => 'website',
  'og_image' => defined('DEFAULT_OG_IMAGE') ? DEFAULT_OG_IMAGE : '',
];


/* ---- Career page structured data ---- */
$schema_markup = json_encode([
  [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    '@id' => $pageUrl . '#webpage',
    'name' => 'Careers at copylume',
    'description' => $meta['description'],
    'url' => $pageUrl,
    'isPartOf' => ['@id' => rtrim(SITE_URL, '/') . '/#website'],
    'about' => ['@id' => rtrim(SITE_URL, '/') . '/#organization'],
    'breadcrumb' => ['@id' => $pageUrl . '#breadcrumb']
  ],
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    '@id' => $pageUrl . '#breadcrumb',
    'itemListElement' => [
      [
        '@type' => 'ListItem',
        'position' => 1,
        'name' => 'Home',
        'item' => rtrim(SITE_URL, '/') . '/'
      ],
      [
        '@type' => 'ListItem',
        'position' => 2,
        'name' => 'Career',
        'item' => $pageUrl
      ]
    ]
  ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

/* ---- JobPosting structured data for each open role ---- */
$employmentTypeMap = [
  'Full-time' => 'FULL_TIME',
  'Part-time' => 'PART_TIME',
  'Contract' => 'CONTRACTOR',
  'Freelance' => 'CONTRACTOR',
  'Internship' => 'INTERN',
  'Remote' => 'OTHER',
  'Hybrid' => 'OTHER',
];
$jobPostings = [];
foreach ($jobs as $job) {
  $posting = [
    '@context' => 'https://schema.org',
    '@type' => 'JobPosting',
    'title' => (string)$job['title'],
    'description' => (string)$job['description'],
    'datePosted' => date('Y-m-d', strtotime((string)$job['created_at'])),
    'hiringOrganization' => [
      '@id' => rtrim(SITE_URL, '/') . '/#organization'
    ],
    'url' => $pageUrl . '#job-' . (int)$job['id'],
    'directApply' => true,
  ];
  if (!empty($job['employment_type']) && isset($employmentTypeMap[$job['employment_type']])) {
    $posting['employmentType'] = $employmentTypeMap[$job['employment_type']];
  }
  if (!empty($job['location'])) {
    $jobLocationText = trim((string)$job['location']);

    if (stripos($jobLocationText, 'remote') !== false) {
      // Fully remote roles should not also claim "Remote" as a physical Place.
      $posting['jobLocationType'] = 'TELECOMMUTE';
    } else {
      $posting['jobLocation'] = [
        '@type' => 'Place',
        'address' => [
          '@type' => 'PostalAddress',
          'addressLocality' => $jobLocationText
        ],
      ];
    }
  }
  $jobPostings[] = $posting;
}
$jobs_schema_markup = $jobCount ? json_encode(
  count($jobPostings) === 1 ? $jobPostings[0] : $jobPostings,
  JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
) : '';

include __DIR__ . '/includes/header.php';

if ($jobs_schema_markup !== '') {
  echo '<script type="application/ld+json">' . $jobs_schema_markup . '</script>';
}
?>

<style>
.copylume-careers-page,
.copylume-careers-page * {
  box-sizing: border-box;
}

.copylume-careers-page {
  min-height: 100vh;
  background: linear-gradient(180deg, #F3F5F7 0%, #EEF2F5 100%);
  color: #17201f;
}

.copylume-careers-hero {
  position: relative;
  display: block;
  padding: 10.25rem 0 2.4rem;
  background: linear-gradient(180deg, #F3F5F7 0%, #EEF2F5 100%);
  border-bottom: 0;
  color: #171717;
  text-align: center;
}

.copylume-careers-hero::before,
.copylume-careers-hero::after {
  display: none;
}

.copylume-careers-inner {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.copylume-careers-hero .copylume-careers-inner {
  position: relative;
  z-index: 1;
}

.copylume-careers-kicker {
  margin: 0 0 1rem;
  color: #059669;
  font-size: .82rem;
  font-weight: 800;
  letter-spacing: .08em;
  text-transform: uppercase;
}

.copylume-careers-hero h1 {
  max-width: 10.5ch;
  margin: 0 auto;
  color: #0a0a0b;
  font-size: clamp(3rem, 6.2vw, 5rem);
  line-height: 0.98;
  letter-spacing: -.055em;
}

.copylume-careers-hero-copy {
  max-width: 60ch;
  margin: 1.25rem auto 0;
  color: #374151;
  font-size: 1.08rem;
  line-height: 1.68;
}

.copylume-careers-count {
  margin-top: 1.4rem;
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  padding: .72rem 1rem;
  border: 1px solid #D7DEE5;
  border-radius: 0;
  background: rgba(255, 255, 255, .72);
  color: #065f46;
  font-size: .84rem;
  font-weight: 700;
}

.copylume-careers-section {
  padding: 4.5rem 1.25rem 6rem;
}

.copylume-jobs-list {
  display: flex;
  flex-direction: column;
  gap: 1.15rem;
}

.copylume-job-card {
  padding: 1.75rem 1.75rem 1.9rem;
  border: 1px solid #dfe8e3;
  border-radius: 0;
  background: #fff;
  transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease;
}

.copylume-job-card:hover {
  border-color: #b6e6d3;
  box-shadow: 0 20px 45px -32px rgba(5, 150, 105, .55);
  transform: translateY(-2px);
}

.copylume-job-head {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1rem;
}

.copylume-job-title {
  margin: 0;
  color: #0a0a0b;
  font-size: 1.4rem;
  letter-spacing: -.02em;
}

.copylume-job-dept {
  margin: .25rem 0 0;
  color: #059669;
  font-size: .82rem;
  font-weight: 700;
}

.copylume-job-chips {
  display: flex;
  flex-wrap: wrap;
  gap: .5rem;
  margin: 1.1rem 0 0;
}

.copylume-job-chip {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  padding: .38rem .8rem;
  border-radius: 0;
  background: #ecfdf5;
  border: 1px solid rgba(5, 150, 105, .16);
  color: #065f46;
  font-size: .76rem;
  font-weight: 650;
}

.copylume-job-chip--salary {
  background: #17201f;
  border-color: #17201f;
  color: #fff;
}

.copylume-job-body {
  margin: 1.3rem 0 0;
  color: #40504a;
  font-size: .93rem;
  line-height: 1.75;
  white-space: pre-line;
}

.copylume-job-reqs-title {
  margin: 1.5rem 0 .6rem;
  color: #111715;
  font-size: .82rem;
  font-weight: 800;
  letter-spacing: .04em;
  text-transform: uppercase;
}

.copylume-job-reqs {
  margin: 0;
  padding-left: 1.15rem;
  color: #40504a;
  font-size: .9rem;
  line-height: 1.7;
}

.copylume-job-reqs li { margin-bottom: .35rem; }

.copylume-job-actions {
  margin-top: 1.6rem;
  padding-top: 1.35rem;
  border-top: 1px solid #edf2ef;
  display: flex;
  flex-wrap: wrap;
  gap: .7rem;
  align-items: center;
}

.copylume-job-apply {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  padding: .75rem 1.5rem;
  border-radius: 0;
  background: #059669;
  color: #fff;
  font-size: .88rem;
  font-weight: 750;
  text-decoration: none;
  transition: background .15s ease, transform .1s ease;
}

.copylume-job-apply:hover { background: #047857; transform: translateY(-1px); color: #fff; }

.copylume-careers-empty {
  max-width: 620px;
  margin: 0 auto;
  padding: 4rem 2rem;
  border: 1px dashed #cbdad3;
  border-radius: 0;
  background: #fff;
  text-align: center;
}

.copylume-careers-empty-badge {
  width: 62px;
  height: 62px;
  margin: 0 auto 1.35rem;
  display: grid;
  place-items: center;
  border-radius: 50%;
  background: #ecfdf5;
  color: #059669;
  font-size: 1.7rem;
}

.copylume-careers-empty h2 {
  margin: 0 0 .6rem;
  color: #0a0a0b;
  font-size: 1.6rem;
  letter-spacing: -.02em;
}

.copylume-careers-empty p {
  margin: 0 auto;
  max-width: 440px;
  color: #64716c;
  font-size: .95rem;
  line-height: 1.7;
}

.copylume-careers-empty a {
  color: #047857;
  font-weight: 700;
  text-decoration: none;
}

.copylume-careers-empty a:hover { text-decoration: underline; }

@media (max-width: 620px) {
  .copylume-careers-hero { padding: 8.1rem 0 2.5rem; }
  .copylume-careers-hero h1 { max-width: 11ch; font-size: 2.8rem; }
  .copylume-careers-hero-copy { font-size: 1rem; }
  .copylume-job-title { font-size: 1.25rem; }
}

/* ---- Hero CTA ---- */
.copylume-hero-cta-wrap { margin-top: 1.9rem; }
.copylume-hero-cta {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  padding: .95rem 2rem;
  border-radius: 0;
  background: #059669;
  color: #fff;
  font-size: .95rem;
  font-weight: 750;
  text-decoration: none;
  transition: background .15s ease, transform .1s ease;
}
.copylume-hero-cta:hover { background: #047857; transform: translateY(-1px); color: #fff; }

/* ---- Content blocks ---- */
.copylume-block { padding: 4.75rem 1.25rem; }
.copylume-block--mission { background: #fff; border-top: 1px solid #eef3f0; }
.copylume-block--values  { background: #f7faf8; }
.copylume-block--perks   { background: #fff; }
.copylume-block--roles   { background: #f7faf8; }

.copylume-section-head { max-width: 720px; margin: 0 auto 2.6rem; text-align: center; }
.copylume-section-head h2 { margin: 0; color: #0a0a0b; font-size: clamp(1.85rem, 3.6vw, 2.55rem); letter-spacing: -.03em; }
.copylume-section-head p { margin: .95rem auto 0; color: #4b5a54; font-size: 1.02rem; line-height: 1.7; }

.copylume-prose { max-width: 760px; }
.copylume-prose h2 { margin: 0 0 1.5rem; color: #0a0a0b; font-size: clamp(1.85rem, 3.6vw, 2.55rem); letter-spacing: -.03em; text-align: center; }
.copylume-prose p { margin: 0 0 1.2rem; color: #40504a; font-size: 1.04rem; line-height: 1.85; }
.copylume-prose p:last-child { margin-bottom: 0; }

/* ---- Values ---- */
.copylume-approach {
  position: relative;
  overflow: hidden;
  background:
    radial-gradient(circle at 14% 18%, rgba(209, 250, 229, 0.70), transparent 28%),
    linear-gradient(135deg, #ECFDF5 0%, #FFFFFF 56%, #F0FDF4 100%);
  padding: 6.25rem 1.25rem;
}
.copylume-approach-head {
  display: grid;
  grid-template-columns: 1.08fr 0.92fr;
  gap: 4rem;
  align-items: start;
  margin-bottom: 3rem;
}
.copylume-approach-symbol-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.9rem;
}
.copylume-approach-symbol {
  width: 56px;
  height: 56px;
  border-radius: 0;
  background: #fff;
  color: #059669;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 14px 34px rgba(5, 150, 105, 0.14);
  border: 1px solid rgba(5, 150, 105, 0.15);
  flex-shrink: 0;
}
.copylume-approach-symbol svg { width: 28px; height: 28px; }
.copylume-approach-symbol-row::after {
  content: '';
  flex: 1;
  max-width: 360px;
  border-top: 1px dashed rgba(5, 150, 105, 0.30);
}
.copylume-approach-title h2 {
  margin: 0;
  color: #0A0A0B;
  font-size: clamp(2.1rem, 4.2vw, 3.3rem);
  font-weight: 800;
  line-height: 1.02;
  letter-spacing: -0.045em;
  max-width: 14ch;
}
.copylume-approach-copy { padding-top: 1.3rem; }
.copylume-approach-copy p {
  color: #171717;
  font-size: 1rem;
  line-height: 1.72;
  max-width: 46ch;
  margin: 0 0 1.2rem;
}
.copylume-approach-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  margin-top: 0.4rem;
  padding: 0.85rem 1.5rem;
  border: 2px solid #059669;
  border-radius: 0;
  background: transparent;
  color: #047857;
  font-size: 0.92rem;
  font-weight: 700;
  text-decoration: none;
  transition: background .18s ease, color .18s ease, transform .1s ease;
}
.copylume-approach-btn:hover { background: #059669; color: #fff; transform: translateY(-1px); }
@media (max-width: 860px) {
  .copylume-approach { padding: 4rem 1.25rem; }
  .copylume-approach-head { grid-template-columns: 1fr; gap: 1.8rem; margin-bottom: 2.5rem; }
  .copylume-approach-copy { padding-top: 0; }
  .copylume-approach-symbol-row::after { max-width: none; }
}
.copylume-values-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.15rem; }
.copylume-value-card,
.copylume-perk-card {
  padding: 2rem 1.75rem;
  border: 1px solid rgba(5, 150, 105, 0.14);
  border-radius: 0;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(240, 253, 244, 0.62) 100%);
  box-shadow: 0 10px 30px rgba(10, 10, 11, 0.06);
  transition: transform .3s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow .3s ease, border-color .3s ease;
}
.copylume-value-card:hover,
.copylume-perk-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 45px rgba(10, 10, 11, 0.12);
  border-color: rgba(5, 150, 105, 0.32);
}
.copylume-card-icon {
  display: block;
  padding-bottom: 1.15rem;
  margin-bottom: 1.15rem;
  border-bottom: 1px solid #eef3f0;
  color: #35B455;
  line-height: 0;
}
.copylume-card-icon svg { width: 42px; height: 42px; stroke-width: 1.8; }
.copylume-value-card h3, .copylume-perk-card h3 { margin: 0 0 .55rem; color: #0A0A0B; font-size: 1.14rem; letter-spacing: -.01em; }
.copylume-value-card p, .copylume-perk-card p { margin: 0; color: #4B5563; font-size: .95rem; line-height: 1.65; }

/* ---- Perks ---- */
.copylume-perks-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.15rem; }

/* ---- Expandable job cards ---- */
.copylume-job-card { padding: 0; overflow: hidden; }
.copylume-job-summary { display: flex; align-items: center; gap: 1rem; padding: 1.2rem 1.5rem; cursor: pointer; }
.copylume-job-toggle {
  flex: 0 0 auto;
  width: 32px;
  height: 32px;
  display: grid;
  place-items: center;
  border: 1px solid #d7ede4;
  border-radius: 0;
  background: #ecfdf5;
  color: #047857;
  cursor: pointer;
  transition: background .15s ease, border-color .15s ease;
}
.copylume-job-toggle:hover { background: #d1fae5; }
.copylume-job-toggle svg { width: 16px; height: 16px; transition: transform .2s ease; }
.copylume-job-toggle[aria-expanded="true"] svg { transform: rotate(180deg); }
.copylume-job-summary-text { flex: 1 1 auto; min-width: 0; display: flex; align-items: center; gap: .8rem; flex-wrap: wrap; }
.copylume-job-summary-text .copylume-job-title { margin: 0; color: #0a0a0b; font-size: 1.15rem; letter-spacing: -.01em; }
.copylume-job-salary {
  display: inline-flex;
  align-items: center;
  padding: .32rem .8rem;
  border-radius: 0;
  background: #17201f;
  color: #fff;
  font-size: .78rem;
  font-weight: 700;
  white-space: nowrap;
}
.copylume-job-summary .copylume-job-apply { flex: 0 0 auto; cursor: pointer; }
.copylume-job-details { padding: 0 1.5rem 1.6rem; border-top: 1px solid #edf2ef; }
.copylume-job-details[hidden] { display: none; }
.copylume-job-details .copylume-job-chips { margin-top: 1.3rem; }
.copylume-job-details .copylume-job-body { margin-top: 1.3rem; }
.copylume-job-details .copylume-job-reqs-title { margin-top: 1.4rem; }
.copylume-job-details-actions { margin-top: 1.5rem; }

/* ---- Spontaneous application ---- */
.copylume-spontaneous {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.5rem;
  flex-wrap: wrap;
  margin-top: 2.5rem;
  padding: 1.75rem 2rem;
  border: 1px dashed #cbdad3;
  border-radius: 0;
  background: #fff;
}
.copylume-spontaneous h3 { margin: 0 0 .35rem; color: #0a0a0b; font-size: 1.2rem; }
.copylume-spontaneous p { margin: 0; max-width: 620px; color: #4b5a54; font-size: .93rem; line-height: 1.6; }
.copylume-spontaneous-btn {
  flex: 0 0 auto;
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  padding: .8rem 1.6rem;
  border-radius: 0;
  background: #17201f;
  color: #fff;
  font-size: .88rem;
  font-weight: 700;
  text-decoration: none;
  transition: background .15s ease, transform .1s ease;
}
.copylume-spontaneous-btn:hover { background: #0a0a0b; transform: translateY(-1px); color: #fff; }

/* ---- Footer CTA ---- */
.copylume-footer-cta {
  position: relative;
  overflow: hidden;
  padding: 5.5rem 1.25rem;
  background: #065F46;
  color: #fff;
  text-align: left;
}
.copylume-footer-cta::before,
.copylume-footer-cta::after {
  content: '';
  position: absolute;
  display: block;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.06);
  pointer-events: none;
  z-index: 0;
}
.copylume-footer-cta::before { top: -220px; right: -120px; width: 520px; height: 520px; }
.copylume-footer-cta::after { bottom: -260px; left: -170px; width: 600px; height: 600px; }
.copylume-footer-cta-grid {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) minmax(220px, 0.5fr);
  gap: 3rem;
  align-items: center;
}
.copylume-footer-cta-label {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  margin-bottom: 0.9rem;
  color: #D1FAE5;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}
.copylume-footer-cta-label::before {
  content: '';
  width: 18px;
  height: 3px;
  border-radius: 100px;
  background: #34D399;
}
.copylume-footer-cta h2 {
  max-width: 22ch;
  margin: 0;
  color: #fff;
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
  font-weight: 800;
  line-height: 1.15;
  letter-spacing: -0.035em;
}
.copylume-footer-cta p {
  max-width: 46ch;
  margin: 1rem 0 0;
  color: rgba(255, 255, 255, 0.86);
  font-size: 1rem;
  line-height: 1.7;
}
.copylume-footer-cta-button {
  display: inline-flex;
  min-height: 54px;
  align-items: center;
  justify-content: center;
  gap: 0.55rem;
  justify-self: end;
  padding: 0.95rem 1.75rem;
  border: 2px solid #fff;
  border-radius: 0;
  background: #fff;
  color: #065F46;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
  font-size: 0.95rem;
  font-weight: 700;
  line-height: 1;
  text-decoration: none;
  white-space: nowrap;
  transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
}
.copylume-footer-cta-button:hover {
  background: #F0FDF4;
  color: #065F46;
  transform: translateY(-2px);
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.22);
}
@media (max-width: 768px) {
  .copylume-footer-cta-grid { grid-template-columns: 1fr; gap: 1.75rem; }
  .copylume-footer-cta-button { justify-self: start; }
}

@media (max-width: 720px) {
  .copylume-values-grid, .copylume-perks-grid { grid-template-columns: 1fr; }
  .copylume-block { padding: 3.5rem 1.25rem; }
}
@media (max-width: 620px) {
  .copylume-job-summary { flex-wrap: wrap; }
  .copylume-job-summary .copylume-job-apply { width: 100%; justify-content: center; }
  .copylume-spontaneous { padding: 1.5rem; }
}
</style>

<div class="copylume-careers-page">
  <section class="copylume-careers-hero">
    <div class="copylume-careers-inner">
      <p class="copylume-careers-kicker">Careers at copylume</p>
      <h1>Help Us Write the Future of Search</h1>
      <p class="copylume-careers-hero-copy">Join copylume. We are building a remote, specialized team of technical storytellers, digital marketers, and content strategists who build SEO, AEO, and GEO-ready copy for growing B2B brands.</p>
      <div class="copylume-hero-cta-wrap">
        <a class="copylume-hero-cta" href="#open-roles">Explore Open Roles &rarr;</a>
      </div>

      <?php if ($jobCount > 0): ?>
        <div class="copylume-careers-count">
          <span aria-hidden="true">&#9679;</span>
          <span><?= $jobCount ?> open <?= $jobCount === 1 ? 'position' : 'positions' ?></span>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="copylume-block copylume-approach">
    <div class="copylume-careers-inner">
      <div class="copylume-approach-head">
        <div class="copylume-approach-title">
          <div class="copylume-approach-symbol-row">
            <span class="copylume-approach-symbol" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            </span>
          </div>
          <h2>Moving Beyond Traditional SEO</h2>
        </div>
        <div class="copylume-approach-copy">
          <p>The search landscape is shifting fast and standard keyword stuffing is dead. B2B brands now need content that ranks on Google and carries the structured depth to power LLMs and answer engines like Perplexity, Gemini, and ChatGPT.</p>
          <p>We don't just write blog posts. We engineer authoritative, high-readability content, breaking complex technical subjects into clear language that drives real revenue. If that excites you, you will fit right in.</p>
          <a class="copylume-approach-btn" href="#open-roles">Explore Open Roles <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
      <div class="copylume-values-grid">
        <div class="copylume-value-card">
          <span class="copylume-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/><line x1="16" y1="8" x2="2" y2="22"/><line x1="17.5" y1="15" x2="9" y2="15"/></svg></span>
          <h3>Simplicity Over Complexity</h3>
          <p>We take complex technical topics, from mobile app development frameworks to advanced enterprise SaaS platforms, and explain them in simple, crystal-clear language. We value clarity over jargon.</p>
        </div>
        <div class="copylume-value-card">
          <span class="copylume-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg></span>
          <h3>AI-Forward Thinking</h3>
          <p>We don't fear AI; we leverage it and optimize for it. We actively study how generative search engines consume data, ensuring our content is perfectly structured for both humans and algorithms.</p>
        </div>
        <div class="copylume-value-card">
          <span class="copylume-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></span>
          <h3>Radical Ownership</h3>
          <p>We work remotely and trust our team completely. You manage your time, respect deadlines, and take deep pride in the thoroughness of your research and the quality of your first drafts.</p>
        </div>
        <div class="copylume-value-card">
          <span class="copylume-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></span>
          <h3>Continuous Growth</h3>
          <p>The digital marketing industry updates daily. We love curious minds who are always experimenting with new SEO frameworks, content structures, and optimization tools.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="copylume-block copylume-block--perks">
    <div class="copylume-careers-inner">
      <div class="copylume-section-head">
        <h2>Why You'll Love Working With Us</h2>
      </div>
      <div class="copylume-perks-grid">
        <div class="copylume-perk-card">
          <span class="copylume-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span>
          <h3>100% Remote Workspace</h3>
          <p>Work from wherever you are most productive, whether that's a home office in Dhaka, a local coffee shop, or anywhere else in the world.</p>
        </div>
        <div class="copylume-perk-card">
          <span class="copylume-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
          <h3>Flexible Hours</h3>
          <p>We care about output and quality, not hours logged on a tracker. Structure your day in a way that fits your life.</p>
        </div>
        <div class="copylume-perk-card">
          <span class="copylume-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></span>
          <h3>Continuous Learning</h3>
          <p>Access to industry-leading SEO, technical writing, and marketing resources to keep your skills sharp.</p>
        </div>
        <div class="copylume-perk-card">
          <span class="copylume-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="3" x2="6" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/></svg></span>
          <h3>Streamlined Workflows</h3>
          <p>No endless, unproductive meetings. We use clean, organized documentation and clear briefs so you can focus on doing your best work.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="copylume-block copylume-block--roles" id="open-roles">
    <div class="copylume-careers-inner">
      <div class="copylume-section-head">
        <h2>Ready to Build With Us?</h2>
        <p>We are always looking for exceptional talent to join our growing network. Check out our open roles below.</p>
      </div>

      <?php if ($applied): ?>
        <div class="copylume-apply-banner" role="status">
          <span aria-hidden="true">&#10003;</span>
          <span><strong>Application received.</strong> Thank you for applying. Our team will review it and reach out if it is a match.</span>
        </div>
      <?php endif; ?>
      <?php if ($jobs): ?>
        <div class="copylume-jobs-list">
          <?php foreach ($jobs as $job): ?>
            <?php
              $reqLines = preg_split('/\r\n|\r|\n/', (string)($job['requirements'] ?? ''));
              $reqLines = array_values(array_filter(array_map('trim', $reqLines), static fn($l) => $l !== ''));
              $salary = trim((string)($job['salary_range'] ?? ''));
            ?>
            <article class="copylume-job-card" id="job-<?= (int)$job['id'] ?>" data-job-card>
              <div class="copylume-job-summary">
                <button type="button" class="copylume-job-toggle" data-job-toggle aria-expanded="false" aria-label="Toggle role details">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="copylume-job-summary-text">
                  <h3 class="copylume-job-title"><?= copylume_review_e((string)$job['title']) ?></h3>
                  <?php if ($salary !== ''): ?><span class="copylume-job-salary"><?= copylume_review_e($salary) ?></span><?php endif; ?>
                </div>
                <button type="button" class="copylume-job-apply" data-apply-open data-job-id="<?= (int)$job['id'] ?>" data-job-title="<?= copylume_review_e((string)$job['title']) ?>">Apply &rarr;</button>
              </div>
              <div class="copylume-job-details" data-job-details hidden>
                <?php if (!empty($job['employment_type']) || !empty($job['location']) || !empty($job['department'])): ?>
                  <div class="copylume-job-chips">
                    <?php if (!empty($job['employment_type'])): ?><span class="copylume-job-chip"><?= copylume_review_e((string)$job['employment_type']) ?></span><?php endif; ?>
                    <?php if (!empty($job['location'])): ?><span class="copylume-job-chip"><?= copylume_review_e((string)$job['location']) ?></span><?php endif; ?>
                    <?php if (!empty($job['department'])): ?><span class="copylume-job-chip"><?= copylume_review_e((string)$job['department']) ?></span><?php endif; ?>
                  </div>
                <?php endif; ?>

                <div class="copylume-job-body"><?= copylume_review_e((string)$job['description']) ?></div>

                <?php if ($reqLines): ?>
                  <p class="copylume-job-reqs-title">What we are looking for</p>
                  <ul class="copylume-job-reqs">
                    <?php foreach ($reqLines as $line): ?><li><?= copylume_review_e($line) ?></li><?php endforeach; ?>
                  </ul>
                <?php endif; ?>

                <div class="copylume-job-details-actions">
                  <button type="button" class="copylume-job-apply" data-apply-open data-job-id="<?= (int)$job['id'] ?>" data-job-title="<?= copylume_review_e((string)$job['title']) ?>">Apply for this role &rarr;</button>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="copylume-careers-empty">
          <div class="copylume-careers-empty-badge" aria-hidden="true">&#9788;</div>
          <h2>No open positions right now</h2>
          <p>We do not have any roles open for hiring at the moment. Please check back soon, or reach out through our <a href="<?= copylume_review_e(rtrim(SITE_URL, '/') . '/contact') ?>">contact page</a> to introduce yourself.</p>
        </div>
      <?php endif; ?>

      <div class="copylume-spontaneous">
        <div>
          <h3>Don't see your role?</h3>
          <p>Are you a brilliant editor, designer, or digital marketer who thinks they can elevate copylume? We want to hear from you.</p>
        </div>
        <a class="copylume-spontaneous-btn" href="mailto:careers@copylume.com?subject=<?= rawurlencode('Spontaneous Application') ?>">Mail Your Resume &rarr;</a>
      </div>
    </div>
  </section>

  <section class="copylume-block copylume-footer-cta">
    <div class="copylume-careers-inner">
      <div class="copylume-footer-cta-grid">
        <div>
          <span class="copylume-footer-cta-label">Join the copylume Team</span>
          <h2>Let's Write Something Great Together</h2>
          <p>Follow your passion for clear communication and cutting-edge digital marketing strategy. Explore our open roles and help build the future of search.</p>
        </div>
        <a class="copylume-footer-cta-button" href="<?= copylume_review_e(rtrim(SITE_URL, '/') . '/about') ?>">Know More About Us <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
  </section>
</div>

<?php if ($jobs): ?>
<div class="copylume-apply-overlay" id="copylumeApplyOverlay" aria-hidden="true" data-autoopen="<?= $appError !== '' ? '1' : '0' ?>">
  <div class="copylume-apply-modal" role="dialog" aria-modal="true" aria-labelledby="copylumeApplyTitle">
    <div class="copylume-apply-modal-head">
      <div>
        <h2 id="copylumeApplyTitle">Apply for a role</h2>
        <p id="copylumeApplyRoleLabel"></p>
      </div>
      <button type="button" class="copylume-apply-close" data-apply-close aria-label="Close">&times;</button>
    </div>
    <div class="copylume-apply-modal-body">
      <?php if ($appError !== ''): ?>
        <div class="copylume-apply-error" role="alert"><?= copylume_review_e($appError) ?></div>
      <?php endif; ?>
      <form method="post" action="<?= copylume_review_e($pageUrl) ?>" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="form" value="apply_job">
        <input type="hidden" name="copylume_csrf" value="<?= copylume_review_e(copylume_public_csrf()) ?>">
        <div class="copylume-hp" aria-hidden="true"><label>Company<input type="text" name="company" tabindex="-1" autocomplete="off"></label></div>

        <div class="copylume-apply-field">
          <label for="apply-role">Role you are applying for <span>*</span></label>
          <select id="apply-role" name="job_id" required>
            <option value="">Select a role</option>
            <?php foreach ($jobs as $j): ?>
              <option value="<?= (int)$j['id'] ?>" <?= ((int)$appOld['job_id'] === (int)$j['id']) ? 'selected' : '' ?>><?= copylume_review_e((string)$j['title']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="copylume-apply-row">
          <div class="copylume-apply-field">
            <label for="apply-name">Full name <span>*</span></label>
            <input type="text" id="apply-name" name="name" maxlength="150" required value="<?= copylume_review_e($appOld['name']) ?>">
          </div>
          <div class="copylume-apply-field">
            <label for="apply-email">Email <span>*</span></label>
            <input type="email" id="apply-email" name="email" maxlength="180" required value="<?= copylume_review_e($appOld['email']) ?>">
          </div>
        </div>

        <div class="copylume-apply-row">
          <div class="copylume-apply-field">
            <label for="apply-phone">Phone number <span>*</span></label>
            <input type="text" id="apply-phone" name="phone" maxlength="80" required value="<?= copylume_review_e($appOld['phone']) ?>">
          </div>
          <div class="copylume-apply-field">
            <label for="apply-salary">Expected salary <span>*</span></label>
            <input type="text" id="apply-salary" name="expected_salary" maxlength="120" required placeholder="e.g. $60,000 / year" value="<?= copylume_review_e($appOld['expected_salary']) ?>">
          </div>
        </div>

        <div class="copylume-apply-field">
          <label for="apply-address">Current address <span>*</span></label>
          <input type="text" id="apply-address" name="current_address" maxlength="400" required value="<?= copylume_review_e($appOld['current_address']) ?>">
        </div>

        <div class="copylume-apply-row">
          <div class="copylume-apply-field">
            <label for="apply-join">Expected joining date if hired</label>
            <input type="date" id="apply-join" name="expected_joining_date" value="<?= copylume_review_e($appOld['expected_joining_date']) ?>">
          </div>
          <div class="copylume-apply-field">
            <label for="apply-portfolio">Portfolio or LinkedIn URL</label>
            <input type="url" id="apply-portfolio" name="portfolio_url" maxlength="255" placeholder="https://" value="<?= copylume_review_e($appOld['portfolio_url']) ?>">
          </div>
        </div>

        <div class="copylume-apply-field">
          <label for="apply-experience">Describe your experience <span>*</span></label>
          <textarea id="apply-experience" name="experience" rows="5" required placeholder="Tell us about all your relevant experience, roles and achievements."><?= copylume_review_e($appOld['experience']) ?></textarea>
        </div>

        <div class="copylume-apply-field">
          <label for="apply-notes">Notes <span class="copylume-apply-optional">(optional)</span></label>
          <textarea id="apply-notes" name="notes" rows="3" placeholder="Anything else you would like us to know."><?= copylume_review_e($appOld['notes']) ?></textarea>
        </div>

        <div class="copylume-apply-field">
          <label for="apply-resume">Resume (PDF only) <span>*</span></label>
          <input type="file" id="apply-resume" name="resume" accept="application/pdf,.pdf" required>
          <small class="copylume-apply-hint">PDF format, up to 5MB. Please re-attach if you saw an error above.</small>
        </div>

        <div class="copylume-apply-actions">
          <button type="button" class="copylume-apply-cancel" data-apply-close>Cancel</button>
          <button type="submit" class="copylume-apply-submit">Submit Application</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
.copylume-apply-banner {
  display: flex;
  align-items: flex-start;
  gap: .7rem;
  margin: 0 0 2rem;
  padding: 1.05rem 1.2rem;
  border: 1px solid rgba(5, 150, 105, .28);
  border-radius: 14px;
  background: #ecfdf5;
  color: #065f46;
  font-size: .95rem;
  line-height: 1.6;
}
.copylume-apply-banner strong { color: #064e3b; }

.copylume-apply-overlay {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: none;
  align-items: flex-start;
  justify-content: center;
  padding: 4vh 1rem;
  background: rgba(6, 20, 16, .55);
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
}
.copylume-apply-overlay.is-open { display: flex; }

.copylume-apply-modal {
  width: min(640px, 100%);
  margin: auto;
  background: #fff;
  border: 1px solid #dfe8e3;
  border-radius: 20px;
  box-shadow: 0 30px 70px -30px rgba(6, 20, 16, .6);
  overflow: hidden;
}

.copylume-apply-modal-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1rem;
  padding: 1.4rem 1.6rem;
  border-bottom: 1px solid #edf2ef;
  background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 60%, #fff 100%);
}
.copylume-apply-modal-head h2 { margin: 0; color: #0a0a0b; font-size: 1.35rem; letter-spacing: -.02em; }
.copylume-apply-modal-head p { margin: .2rem 0 0; color: #059669; font-size: .85rem; font-weight: 700; }

.copylume-apply-close {
  flex: 0 0 auto;
  width: 36px;
  height: 36px;
  border: 1px solid #d7ded9;
  border-radius: 10px;
  background: #fff;
  color: #43504b;
  font-size: 1.3rem;
  line-height: 1;
  cursor: pointer;
  transition: border-color .15s ease, color .15s ease, background .15s ease;
}
.copylume-apply-close:hover { border-color: #10b981; color: #047857; background: #ecfdf5; }

.copylume-apply-modal-body { padding: 1.5rem 1.6rem 1.7rem; }

.copylume-apply-error {
  margin: 0 0 1.25rem;
  padding: .85rem 1.1rem;
  border: 1px solid rgba(190, 18, 60, .28);
  border-radius: 12px;
  background: #fff1f2;
  color: #9f1239;
  font-size: .88rem;
}

.copylume-apply-field { margin-bottom: 1.15rem; }
.copylume-apply-field label {
  display: block;
  margin-bottom: .4rem;
  color: #17201f;
  font-size: .82rem;
  font-weight: 700;
}
.copylume-apply-field label span { color: #059669; }
.copylume-apply-optional { color: #9aa6a0 !important; font-weight: 600 !important; }

.copylume-apply-field input[type="text"],
.copylume-apply-field input[type="email"],
.copylume-apply-field input[type="url"],
.copylume-apply-field input[type="date"],
.copylume-apply-field select,
.copylume-apply-field textarea {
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
.copylume-apply-field input:focus,
.copylume-apply-field select:focus,
.copylume-apply-field textarea:focus {
  outline: none;
  border-color: #10b981;
  box-shadow: 0 0 0 3px rgba(16, 185, 129, .15);
}
.copylume-apply-field textarea { resize: vertical; }
.copylume-apply-field input[type="file"] {
  width: 100%;
  padding: .6rem .7rem;
  border: 1px dashed #cbd5d0;
  border-radius: 11px;
  background: #f7faf8;
  font-size: .88rem;
  cursor: pointer;
}
.copylume-apply-hint { display: block; margin-top: .35rem; color: #7a8782; font-size: .74rem; }

.copylume-apply-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.15rem; }

.copylume-hp { position: absolute !important; left: -9999px !important; width: 1px; height: 1px; overflow: hidden; }

.copylume-apply-actions {
  display: flex;
  justify-content: flex-end;
  gap: .7rem;
  margin-top: 1.6rem;
  padding-top: 1.35rem;
  border-top: 1px solid #edf2ef;
}
.copylume-apply-cancel {
  padding: .75rem 1.3rem;
  border: 1px solid #d7ded9;
  border-radius: 999px;
  background: #fff;
  color: #43504b;
  font-family: inherit;
  font-size: .9rem;
  font-weight: 650;
  cursor: pointer;
  transition: border-color .15s ease, color .15s ease;
}
.copylume-apply-cancel:hover { border-color: #b6c2bc; color: #17201f; }
.copylume-apply-submit {
  padding: .8rem 1.7rem;
  border: 0;
  border-radius: 999px;
  background: #059669;
  color: #fff;
  font-family: inherit;
  font-size: .92rem;
  font-weight: 750;
  cursor: pointer;
  transition: background .15s ease, transform .1s ease;
}
.copylume-apply-submit:hover { background: #047857; transform: translateY(-1px); }

@media (max-width: 620px) {
  .copylume-apply-row { grid-template-columns: 1fr; }
  .copylume-apply-modal-head { padding: 1.15rem 1.2rem; }
  .copylume-apply-modal-body { padding: 1.2rem 1.2rem 1.4rem; }
}
</style>

<script>
(function () {
  var overlay = document.getElementById('copylumeApplyOverlay');
  if (!overlay) return;
  var roleSelect = document.getElementById('apply-role');
  var roleLabel = document.getElementById('copylumeApplyRoleLabel');

  function setRoleLabel() {
    if (!roleLabel) return;
    var opt = roleSelect && roleSelect.options[roleSelect.selectedIndex];
    roleLabel.textContent = (roleSelect && roleSelect.value && opt) ? opt.text : '';
  }
  function openModal(jobId) {
    if (jobId && roleSelect) {
      for (var i = 0; i < roleSelect.options.length; i++) {
        if (roleSelect.options[i].value === String(jobId)) { roleSelect.selectedIndex = i; break; }
      }
    }
    setRoleLabel();
    overlay.classList.add('is-open');
    overlay.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }
  function closeModal() {
    overlay.classList.remove('is-open');
    overlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-apply-open]').forEach(function (btn) {
    btn.addEventListener('click', function () { openModal(btn.getAttribute('data-job-id')); });
  });
  overlay.querySelectorAll('[data-apply-close]').forEach(function (btn) {
    btn.addEventListener('click', closeModal);
  });
  overlay.addEventListener('click', function (e) { if (e.target === overlay) closeModal(); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay.classList.contains('is-open')) closeModal();
  });
  if (roleSelect) roleSelect.addEventListener('change', setRoleLabel);

  if (overlay.getAttribute('data-autoopen') === '1') {
    openModal(roleSelect ? roleSelect.value : '');
  }
})();

(function () {
  // Expandable job cards: collapsed shows role + salary + Apply; click the row to reveal details.
  document.querySelectorAll('[data-job-card]').forEach(function (card) {
    var details = card.querySelector('[data-job-details]');
    var toggleBtn = card.querySelector('[data-job-toggle]');
    var summary = card.querySelector('.copylume-job-summary');
    if (!details || !summary) return;
    summary.addEventListener('click', function (e) {
      if (e.target.closest('.copylume-job-apply') || e.target.closest('a')) return;
      var willOpen = details.hasAttribute('hidden');
      if (willOpen) { details.removeAttribute('hidden'); } else { details.setAttribute('hidden', ''); }
      if (toggleBtn) toggleBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });
  });
})();
</script>
<?php endif; ?>



<!-- ================== Final Pricing-Style Career Redesign ================== -->
<style>
.copylume-careers-page {
  background: #FFFFFF !important;
}

.copylume-careers-inner {
  width: min(100% - 32px, 1200px) !important;
  max-width: 1200px !important;
  margin: 0 auto !important;
}

.copylume-careers-hero {
  min-height: 0 !important;
  display: block !important;
  padding: 6.2rem 1.25rem 5rem !important;
  background: linear-gradient(180deg, #F3F5F7 0%, #EEF2F5 100%) !important;
  border-bottom: 1px solid #E3E8EF !important;
  overflow: visible !important;
  isolation: auto !important;
}

.copylume-careers-hero::before,
.copylume-careers-hero::after {
  display: none !important;
}

.copylume-careers-hero .copylume-careers-inner {
  max-width: 820px !important;
  text-align: center !important;
}

.copylume-careers-kicker {
  display: none !important;
}

.copylume-careers-hero h1 {
  max-width: none !important;
  margin: 0 auto 1.2rem !important;
  color: #0A0A0B !important;
  font-size: clamp(3.2rem, 5.8vw, 4.6rem) !important;
  line-height: .98 !important;
  letter-spacing: -.055em !important;
  font-weight: 800 !important;
}

.copylume-careers-hero-copy {
  width: 100% !important;
  max-width: 720px !important;
  margin: 0 auto !important;
  color: #334155 !important;
  font-size: 1rem !important;
  line-height: 1.65 !important;
}

.copylume-hero-cta-wrap {
  margin-top: 2rem !important;
}

.copylume-hero-cta,
.copylume-job-apply,
.copylume-spontaneous-btn,
.copylume-approach-btn,
.copylume-footer-cta-button,
.copylume-apply-cancel,
.copylume-apply-submit {
  border-radius: 0 !important;
  box-shadow: none !important;
}

.copylume-hero-cta {
  min-height: 50px !important;
  padding: .95rem 1.7rem !important;
  background: #059669 !important;
  border: 2px solid #059669 !important;
}

.copylume-hero-cta:hover {
  background: #047857 !important;
  border-color: #047857 !important;
}

.copylume-careers-count,
.copylume-job-chip,
.copylume-job-salary {
  border-radius: 0 !important;
  box-shadow: none !important;
}

.copylume-careers-count {
  margin-top: 1.25rem !important;
  background: #FFFFFF !important;
  border-color: #DDE3EA !important;
}

.copylume-block,
.copylume-careers-section,
.copylume-approach {
  padding-left: 1.25rem !important;
  padding-right: 1.25rem !important;
}

.copylume-block--mission,
.copylume-block--perks {
  background: #FFFFFF !important;
}

.copylume-block--values,
.copylume-block--roles,
.copylume-approach {
  background: #F7F9FB !important;
  background-image: none !important;
}

.copylume-value-card,
.copylume-perk-card,
.copylume-job-card,
.copylume-careers-empty,
.copylume-spontaneous,
.copylume-apply-banner,
.copylume-apply-modal,
.copylume-apply-modal-head,
.copylume-apply-error,
.copylume-apply-field input,
.copylume-apply-field select,
.copylume-apply-field textarea,
.copylume-apply-close,
.copylume-job-toggle,
.copylume-approach-symbol {
  border-radius: 0 !important;
}

.copylume-value-card,
.copylume-perk-card,
.copylume-job-card,
.copylume-careers-empty,
.copylume-spontaneous {
  background: #FFFFFF !important;
  border: 1px solid #DDE3EA !important;
  box-shadow: none !important;
}

.copylume-value-card:hover,
.copylume-perk-card:hover,
.copylume-job-card:hover {
  transform: translateY(-3px) !important;
  border-color: #059669 !important;
  box-shadow: none !important;
}

.copylume-approach-symbol {
  background: #FFFFFF !important;
  border: 1px solid #DDE3EA !important;
  box-shadow: none !important;
}

.copylume-approach-btn {
  background: #FFFFFF !important;
}

.copylume-job-toggle {
  background: #ECFDF5 !important;
  border-color: #B7E8D5 !important;
}

.copylume-footer-cta-label::before {
  border-radius: 0 !important;
}

.copylume-footer-cta-button {
  color: #065F46 !important;
}

.copylume-apply-modal-head {
  background: #F3F5F7 !important;
}

.copylume-apply-field input[type="file"] {
  border-radius: 0 !important;
  background: #F8FAFC !important;
}

@media (max-width: 700px) {
  .copylume-careers-inner {
    width: min(100% - 28px, 1200px) !important;
  }

  .copylume-careers-hero {
    padding: 4.75rem 1rem 4rem !important;
  }

  .copylume-careers-hero h1 {
    font-size: 2.8rem !important;
  }

  .copylume-careers-hero-copy {
    font-size: .98rem !important;
  }
}
</style>



<!-- ================== Shared copylume Hero Spacing + Continuous Surface ================== -->
<style>
/* Match the approved pricing/contact header-to-title spacing */
.copylume-careers-hero {
  padding: 10.25rem 1.25rem 1.9rem !important;
  background: #F3F5F7 !important;
  background-image: none !important;
  border-top: 0 !important;
  border-bottom: 0 !important;
}

/* Keep the hero and the first section on one uninterrupted surface */
.copylume-careers-page {
  background: #F3F5F7 !important;
}

.copylume-careers-hero + .copylume-approach,
.copylume-approach {
  margin-top: 0 !important;
  background: #F3F5F7 !important;
  background-image: none !important;
  border-top: 0 !important;
  border-bottom: 0 !important;
}

/* Prevent hidden separators inherited from older section styles */
.copylume-careers-hero::before,
.copylume-careers-hero::after {
  display: none !important;
}

@media (max-width: 700px) {
  .copylume-careers-hero {
    padding: 4.75rem 1rem 1.5rem !important;
  }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>