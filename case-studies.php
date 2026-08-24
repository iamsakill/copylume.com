<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/service-data.php';

$siteUrl = rtrim(SITE_URL, '/');
$pageUrl = $siteUrl . "/case-studies";

$caseStudies = [
  [
    'id' => 'callingagency',
    'name' => 'CallingAgency',
    'category' => 'B2B Lead Generation Content',
    'logo' => assetUrl('assets/images/uploads/CallingAgency.webp'),
    'image' => assetUrl('assets/images/uploads/case-study-1.webp'),
    'quote' => 'copylume built clear service and industry content around cold calling, appointment setting and lead generation topics so buyers could understand the offer faster.',
    'stat_one' => '12+',
    'stat_one_text' => 'service and industry pages structured around buyer intent',
    'stat_two' => '5',
    'stat_two_text' => 'content groups mapped across services, industries and FAQs',
    'points' => [
      'Service pages structured around real B2B buyer questions.',
      'Industry pages mapped to outbound sales and lead generation search intent.',
      'FAQ and support content shaped for search, AEO and buyer clarity.'
    ]
  ],
  [
    'id' => 'seo-funeral',
    'name' => 'SEO for Funeral Homes',
    'category' => 'Industry SEO Content',
    'logo' => assetUrl('assets/images/uploads/SEOforFuneralHomes.webp'),
    'image' => assetUrl('assets/images/uploads/case-study-2.webp'),
    'quote' => 'The content focused on funeral home SEO, local search, Google Business Profile visibility and directory strategy in a way funeral directors could understand.',
    'stat_one' => '1',
    'stat_one_text' => 'focused industry service page built around search intent',
    'stat_two' => '8',
    'stat_two_text' => 'buyer questions answered across service, GBP and E-E-A-T sections',
    'points' => [
      'Industry-specific page written for funeral home decision-makers.',
      'GBP, local SEO, directories and E-E-A-T explained in simple language.',
      'Content built around trust, visibility and practical search education.'
    ]
  ],
  [
    'id' => 'meaningful',
    'name' => 'Meaningful Beginnings',
    'category' => 'Website Copy & Service Messaging',
    'logo' => assetUrl('assets/images/uploads/Meaningful-Beginnings.webp'),
    'image' => assetUrl('assets/images/uploads/case-study-3.webp'),
    'quote' => 'copylume shaped warm, clear and service-focused content so the brand could explain sensitive services with more trust, clarity and structure.',
    'stat_one' => '6',
    'stat_one_text' => 'core content sections organized for clarity and conversion',
    'stat_two' => '3',
    'stat_two_text' => 'main buyer concerns answered with clear service messaging',
    'points' => [
      'Sensitive service messaging rewritten with more clarity and warmth.',
      'Core website sections organized around trust and user understanding.',
      'Copy shaped to explain the service without sounding generic.'
    ]
  ]
];

$meta = [
  'title' => 'Case Studies and Project Portfolio | copylume',
  'description' => 'View copylume case studies for B2B content, SEO, website copy and service pages, including work for CallingAgency, SEO for Funeral Homes and others.',
  'keywords' => 'copylume case studies, B2B content case studies, SEO portfolio, website copy portfolio, service page examples',
  'url' => $pageUrl,
  'canonical' => $pageUrl,
  'robots' => 'index, follow',
  'og_type' => 'website'
];

$itemList = [];
foreach ($caseStudies as $i => $case) {
  $itemList[] = [
    '@type' => 'ListItem',
    'position' => $i + 1,
    'item' => [
      '@type' => 'CreativeWork',
      '@id' => $pageUrl . '#' . $case['id'],
      'name' => $case['name'] . ' Case Study',
      'description' => $case['quote'],
      'url' => $pageUrl . '#' . $case['id'],
      'creator' => ['@id' => $siteUrl . '/#organization']
    ]
  ];
}

$schema_markup = json_encode([
  [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    '@id' => $pageUrl . '#webpage',
    'name' => 'Case Studies and Project Portfolio',
    'description' => $meta['description'],
    'url' => $pageUrl,
    'isPartOf' => ['@id' => $siteUrl . '/#website'],
    'about' => ['@id' => $siteUrl . '/#organization'],
    'breadcrumb' => ['@id' => $pageUrl . '#breadcrumb'],
    'mainEntity' => [
      '@type' => 'ItemList',
      '@id' => $pageUrl . '#case-study-list',
      'itemListElement' => $itemList
    ]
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
        'item' => $siteUrl . '/'
      ],
      [
        '@type' => 'ListItem',
        'position' => 2,
        'name' => 'Case Studies',
        'item' => $pageUrl
      ]
    ]
  ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

include 'includes/header.php';
?>

<style>
:root {
  --cl-green: #059669;
  --cl-green-dark: #047857;
  --cl-green-darker: #065F46;
  --cl-green-light: #D1FAE5;
  --cl-green-ultra: #ECFDF5;
  --cl-green-tint: #F0FDF4;
  --cl-black: #0A0A0B;
  --cl-body: #4B5563;
  --cl-muted: #6B7280;
  --cl-white: #FFFFFF;
  --cl-gray-100: #F3F4F6;
  --cl-border: #E5E7EB;
  --cl-soft-bg: #F7F6F1;
  --cl-shadow: 0 10px 30px rgba(10, 10, 11, 0.06);
  --cl-shadow-lg: 0 22px 55px rgba(10, 10, 11, 0.10);
  --cl-ease: cubic-bezier(0.2, 0.8, 0.2, 1);
}

.cl-case-page,
.cl-case-page * {
  box-sizing: border-box;
}

.cl-case-page {
  background: var(--cl-white);
  color: var(--cl-body);
  overflow: hidden;
}

.cl-container {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

/* Hero */
.cl-case-hero {
  position: relative;
  overflow: hidden;
  isolation: isolate;
  padding: 6.5rem 0 5.5rem;
  background:
    radial-gradient(circle at 16% 14%, rgba(16, 185, 129, 0.24) 0%, transparent 28%),
    radial-gradient(circle at 86% 18%, rgba(5, 150, 105, 0.20) 0%, transparent 30%),
    linear-gradient(135deg, #ECFDF5 0%, #F0FDF4 42%, #FFFFFF 100%);
}

.cl-case-hero::before {
  content: "";
  position: absolute;
  width: 720px;
  height: 720px;
  top: -310px;
  left: -190px;
  background: rgba(5, 150, 105, 0.10);
  border-radius: 45% 55% 60% 40% / 42% 44% 56% 58%;
  transform: rotate(-15deg);
  z-index: -1;
}

.cl-case-hero::after {
  content: "";
  position: absolute;
  width: 520px;
  height: 520px;
  right: -180px;
  bottom: -240px;
  background: rgba(16, 185, 129, 0.12);
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56%;
  transform: rotate(22deg);
  z-index: -1;
}

.cl-case-hero-grid {
  display: grid;
  grid-template-columns: minmax(0, 1.08fr) minmax(320px, 0.72fr);
  gap: 3.5rem;
  align-items: center;
}

.cl-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.45rem 0.9rem;
  background: var(--cl-white);
  color: var(--cl-green-darker);
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  border-radius: 100px;
  border: 1px solid var(--cl-green-light);
  box-shadow: 0 8px 20px rgba(5,150,105,0.08);
  margin-bottom: 1.25rem;
}

.cl-eyebrow svg {
  width: 14px;
  height: 14px;
  stroke-width: 2.5;
}

.cl-case-hero h1 {
  color: var(--cl-black);
  font-size: clamp(2.7rem, 5.4vw, 4.5rem);
  line-height: 1.02;
  letter-spacing: -0.06em;
  font-weight: 800;
  margin: 0 0 1.2rem;
  max-width: 13ch;
}

.cl-case-hero p {
  max-width: 680px;
  margin: 0;
  color: var(--cl-body);
  font-size: 1.08rem;
  line-height: 1.75;
}

.cl-case-hero-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 0.85rem;
  margin-top: 2rem;
}

.cl-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 48px;
  padding: 0.9rem 1.45rem;
  border-radius: 999px;
  border: 2px solid transparent;
  font-size: 0.94rem;
  font-weight: 800;
  text-decoration: none !important;
  transition: all 0.25s var(--cl-ease);
}

.cl-btn-primary {
  background: var(--cl-green);
  border-color: var(--cl-green);
  color: var(--cl-white) !important;
  box-shadow: 0 8px 24px rgba(5, 150, 105, 0.25);
}

.cl-btn-primary:hover {
  background: var(--cl-green-dark);
  border-color: var(--cl-green-dark);
  color: var(--cl-white) !important;
  transform: translateY(-2px);
}

.cl-btn-secondary {
  background: transparent;
  border-color: var(--cl-black);
  color: var(--cl-black) !important;
}

.cl-btn-secondary:hover {
  background: var(--cl-black);
  border-color: var(--cl-black);
  color: var(--cl-white) !important;
  transform: translateY(-2px);
}

.cl-case-summary-card {
  background: var(--cl-white);
  border: 1px solid rgba(5,150,105,0.16);
  border-radius: 28px;
  padding: 1.65rem;
  box-shadow: var(--cl-shadow-lg);
}

.cl-case-summary-card h2 {
  color: var(--cl-black);
  font-size: 1.35rem;
  line-height: 1.2;
  letter-spacing: -0.035em;
  font-weight: 800;
  margin: 0 0 1rem;
}

.cl-summary-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  gap: 0.8rem;
}

.cl-summary-list li {
  display: flex;
  gap: 0.75rem;
  align-items: flex-start;
  padding: 0.9rem;
  background: var(--cl-green-ultra);
  border: 1px solid var(--cl-green-light);
  border-radius: 16px;
  color: var(--cl-body);
  font-size: 0.94rem;
  line-height: 1.55;
}

.cl-summary-list li span {
  width: 24px;
  height: 24px;
  flex: 0 0 24px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: var(--cl-green);
  color: var(--cl-white);
  border-radius: 50%;
  font-size: 0.75rem;
  font-weight: 900;
}

/* Categories */
.cl-category-section {
  padding: 4.5rem 0;
  background: var(--cl-white);
}

.cl-section-head {
  max-width: 760px;
  margin: 0 auto 2.8rem;
  text-align: center;
}

.cl-section-head h2 {
  color: var(--cl-black);
  font-size: clamp(1.85rem, 3.4vw, 2.55rem);
  line-height: 1.12;
  letter-spacing: -0.045em;
  font-weight: 800;
  margin: 0 0 0.9rem;
}

.cl-section-head p {
  color: var(--cl-body);
  font-size: 1.02rem;
  line-height: 1.7;
  margin: 0 auto;
  max-width: 58ch;
}

.cl-category-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1rem;
}

.cl-category-card {
  min-height: 140px;
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 22px;
  padding: 1.35rem;
  box-shadow: var(--cl-shadow);
  transition: all 0.25s var(--cl-ease);
}

.cl-category-card:hover {
  transform: translateY(-3px);
  border-color: rgba(5,150,105,0.30);
  box-shadow: 0 18px 42px rgba(10,10,11,0.09);
}

.cl-category-icon {
  width: 42px;
  height: 42px;
  border-radius: 12px;
  background: var(--cl-green);
  color: var(--cl-white);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 0.9rem;
}

.cl-category-icon svg {
  width: 21px;
  height: 21px;
  stroke-width: 2.2;
}

.cl-category-card h3 {
  color: var(--cl-black);
  font-size: 1rem;
  font-weight: 800;
  line-height: 1.25;
  margin: 0;
}

/* Case studies */
.cl-studies-section {
  padding: 5.8rem 0;
  background: var(--cl-soft-bg);
}

.cl-tabs {
  display: flex;
  justify-content: center;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 2rem;
}

.cl-tab {
  border: 1px solid #D8D5CC;
  background: var(--cl-white);
  color: var(--cl-black);
  border-radius: 999px;
  padding: 0.78rem 1rem;
  font-size: 0.9rem;
  font-weight: 800;
  cursor: pointer;
  transition: all 0.25s var(--cl-ease);
}

.cl-tab:hover,
.cl-tab.is-active {
  background: var(--cl-green);
  color: var(--cl-white);
  border-color: var(--cl-green);
  transform: translateY(-2px);
}

.cl-study-card {
  background: var(--cl-white);
  border: 1px solid #D8D5CC;
  border-radius: 28px;
  padding: 1.4rem;
  box-shadow: 0 18px 48px rgba(10,10,11,0.08);
}

.cl-study-card[hidden] {
  display: none !important;
}

.cl-study-main {
  display: grid;
  grid-template-columns: minmax(0, 1.18fr) minmax(320px, 0.82fr);
  gap: 2rem;
  align-items: stretch;
}

.cl-study-image {
  min-height: 380px;
  border-radius: 22px;
  overflow: hidden;
  background: var(--cl-gray-100);
  border: 1px solid var(--cl-border);
}

.cl-study-image img {
  width: 100%;
  height: 100%;
  min-height: 380px;
  object-fit: cover;
  display: block;
}

.cl-study-content {
  padding: 1rem 0.5rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.cl-company-logo {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: fit-content;
  max-width: 210px;
  min-height: 58px;
  margin-bottom: 1rem;
  padding: 0.7rem 0.9rem;
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 14px;
}

.cl-company-logo img {
  display: block;
  max-width: 165px;
  max-height: 38px;
  width: auto;
  height: auto;
  object-fit: contain;
}

.cl-case-tag {
  display: inline-flex;
  width: fit-content;
  padding: 0.42rem 0.7rem;
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  border: 1px solid var(--cl-green-light);
  border-radius: 999px;
  font-size: 0.78rem;
  font-weight: 800;
  margin-bottom: 1rem;
}

.cl-study-content h2 {
  color: var(--cl-black);
  font-size: clamp(1.55rem, 3vw, 2.25rem);
  line-height: 1.12;
  letter-spacing: -0.045em;
  font-weight: 800;
  margin: 0 0 0.9rem;
}

.cl-study-content p {
  color: var(--cl-body);
  font-size: 1rem;
  line-height: 1.75;
  margin: 0 0 1rem;
}

.cl-point-list {
  list-style: none;
  margin: 1rem 0 0;
  padding: 0;
  display: grid;
  gap: 0.65rem;
}

.cl-point-list li {
  display: grid;
  grid-template-columns: 20px minmax(0, 1fr);
  gap: 0.6rem;
  color: var(--cl-body);
  font-size: 0.95rem;
  line-height: 1.55;
}

.cl-point-list li::before {
  content: '✓';
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: var(--cl-green-ultra);
  color: var(--cl-green);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.72rem;
  font-weight: 900;
  margin-top: 0.08rem;
}

.cl-study-stats {
  display: grid;
  grid-template-columns: 1fr 1px 1fr;
  align-items: center;
  margin-top: 1.5rem;
  padding-top: 1.35rem;
  border-top: 1px dashed #D7D4CB;
}

.cl-study-stat {
  text-align: center;
  padding: 0 1.2rem;
}

.cl-study-stat strong {
  display: block;
  color: var(--cl-black);
  font-size: clamp(2rem, 4vw, 3rem);
  line-height: 1;
  letter-spacing: -0.055em;
  font-weight: 800;
  margin-bottom: 0.45rem;
}

.cl-study-stat span {
  color: var(--cl-body);
  font-size: 0.9rem;
  line-height: 1.45;
}

.cl-stat-divider {
  width: 1px;
  height: 62px;
  background: var(--cl-border);
}

/* Method */
.cl-method-section {
  padding: 5.5rem 0;
  background: var(--cl-white);
}

.cl-method-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 1rem;
}

.cl-method-card {
  min-height: 160px;
  padding: 1.25rem;
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 22px;
  box-shadow: var(--cl-shadow);
}

.cl-method-num {
  width: 38px;
  height: 38px;
  border-radius: 12px;
  background: var(--cl-green);
  color: var(--cl-white);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-weight: 900;
  margin-bottom: 1rem;
}

.cl-method-card h3 {
  color: var(--cl-black);
  font-size: 1rem;
  font-weight: 800;
  margin: 0 0 0.45rem;
}

.cl-method-card p {
  color: var(--cl-body);
  font-size: 0.88rem;
  line-height: 1.55;
  margin: 0;
}

/* CTA */
.cl-case-cta {
  padding: 5.5rem 0;
  background: var(--cl-green-darker);
  color: var(--cl-white);
}

.cl-case-cta-grid {
  display: grid;
  grid-template-columns: minmax(0, 1.4fr) minmax(260px, 0.6fr);
  gap: 2.5rem;
  align-items: center;
}

.cl-case-cta h2 {
  color: var(--cl-white);
  font-size: clamp(1.85rem, 3.4vw, 2.55rem);
  line-height: 1.12;
  letter-spacing: -0.045em;
  font-weight: 800;
  margin: 0 0 0.8rem;
}

.cl-case-cta p {
  color: rgba(255,255,255,0.86);
  font-size: 1.03rem;
  line-height: 1.7;
  margin: 0;
  max-width: 52ch;
}

.cl-case-cta .cl-btn-primary {
  background: var(--cl-white);
  border-color: var(--cl-white);
  color: var(--cl-green-darker) !important;
  box-shadow: none;
}

.cl-case-cta .cl-btn-primary:hover {
  background: var(--cl-green-tint);
  border-color: var(--cl-green-tint);
  color: var(--cl-green-darker) !important;
}

.cl-case-cta-actions {
  display: flex;
  justify-content: flex-end;
}

@media (max-width: 980px) {
  .cl-case-hero-grid,
  .cl-study-main,
  .cl-case-cta-grid {
    grid-template-columns: 1fr;
  }

  .cl-category-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .cl-method-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .cl-case-cta,
  .cl-case-cta-grid {
    text-align: center;
  }

  .cl-case-cta p {
    margin-inline: auto;
  }

  .cl-case-cta-actions {
    justify-content: center;
  }
}

@media (max-width: 640px) {
  .cl-container {
    padding: 0 1.25rem;
  }

  .cl-case-hero {
    padding: 4.4rem 0 4rem;
  }

  .cl-case-hero h1 {
    font-size: 2.35rem;
  }

  .cl-case-hero-actions,
  .cl-btn {
    width: 100%;
  }

  .cl-category-grid,
  .cl-method-grid {
    grid-template-columns: 1fr;
  }

  .cl-studies-section,
  .cl-method-section,
  .cl-category-section {
    padding: 4.2rem 0;
  }

  .cl-study-card {
    padding: 1rem;
    border-radius: 22px;
  }

  .cl-study-image {
    min-height: 250px;
  }

  .cl-study-image img {
    min-height: 250px;
  }

  .cl-study-content {
    padding: 0.8rem 0.2rem;
  }

  .cl-study-stats {
    grid-template-columns: 1fr;
    gap: 1.2rem;
  }

  .cl-stat-divider {
    display: none;
  }

  .cl-study-stat {
    padding: 0;
  }

  .cl-case-cta {
    padding: 4.2rem 0;
  }
}

/* Final homepage-aligned visual system */
.cl-case-page .cl-container {
  width: min(calc(100% - 32px), 1200px);
  max-width: 1200px;
  padding: 0;
}

.cl-case-page .cl-case-hero {
  box-sizing: border-box;
  height: 960px;
  min-height: 960px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0;
  border-bottom: 1px solid var(--cl-border);
  background:
    radial-gradient(circle at 14% 18%, rgba(16, 185, 129, 0.28) 0%, transparent 26%),
    radial-gradient(circle at 86% 16%, rgba(5, 150, 105, 0.24) 0%, transparent 30%),
    radial-gradient(circle at 78% 78%, rgba(52, 211, 153, 0.20) 0%, transparent 28%),
    linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 35%, #F0FDF4 68%, #FFFFFF 100%);
}

.cl-case-page .cl-case-hero::before {
  width: 720px;
  height: 720px;
  top: -280px;
  left: -140px;
  background: rgba(5, 150, 105, 0.10);
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58%;
  transform: rotate(-18deg);
}

.cl-case-page .cl-case-hero::after {
  width: 620px;
  height: 620px;
  right: -180px;
  bottom: -240px;
  background: rgba(16, 185, 129, 0.12);
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56%;
  transform: rotate(24deg);
}

.cl-case-page .cl-case-hero > .cl-container {
  width: min(calc(100% - 32px), 1200px);
}

.cl-case-page .cl-case-hero-grid {
  width: 100%;
  align-items: center;
  transform: none;
}

.cl-case-page .cl-eyebrow,
.cl-case-page .cl-btn,
.cl-case-page .cl-case-summary-card,
.cl-case-page .cl-summary-list li,
.cl-case-page .cl-category-card,
.cl-case-page .cl-tab,
.cl-case-page .cl-study-card,
.cl-case-page .cl-study-image,
.cl-case-page .cl-company-logo,
.cl-case-page .cl-case-tag,
.cl-case-page .cl-method-card {
  border-radius: 0 !important;
}

.cl-case-page .cl-eyebrow {
  border-color: var(--cl-green);
  background: var(--cl-green-light);
  color: var(--cl-green-dark);
  box-shadow: none;
}

.cl-case-page .cl-category-icon,
.cl-case-page .cl-method-num {
  width: 44px;
  height: 44px;
  justify-content: flex-start;
  border-radius: 0;
  background: transparent;
  color: #35B455;
}

.cl-case-page .cl-category-icon svg {
  width: 38px;
  height: 38px;
  stroke-width: 1.8;
}

.cl-case-page .cl-method-num {
  border: 2px solid #35B455;
  justify-content: center;
  font-size: 0.9rem;
}

.cl-case-page .cl-summary-list li span,
.cl-case-page .cl-point-list li::before {
  border-radius: 0;
}

.cl-case-page .cl-summary-list li span {
  border: 2px solid #35B455;
  background: transparent;
  color: #35B455;
}

.cl-case-page .cl-btn:hover,
.cl-case-page .cl-btn:focus,
.cl-case-page .cl-btn:focus-visible,
.cl-case-page .cl-tab:hover,
.cl-case-page .cl-tab:focus,
.cl-case-page .cl-tab:focus-visible,
.cl-case-page .cl-tab.is-active {
  text-decoration: none !important;
}

.cl-case-page .cl-case-cta {
  position: relative;
  overflow: hidden;
  background: var(--cl-green-darker);
}

.cl-case-page .cl-case-cta::before,
.cl-case-page .cl-case-cta::after {
  content: '';
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.06);
  pointer-events: none;
}

.cl-case-page .cl-case-cta::before {
  top: -220px;
  right: -120px;
  width: 520px;
  height: 520px;
}

.cl-case-page .cl-case-cta::after {
  bottom: -260px;
  left: -170px;
  width: 600px;
  height: 600px;
}

.cl-case-page .cl-case-cta-grid {
  position: relative;
  z-index: 1;
}

.cl-case-page .cl-case-cta .cl-btn-primary:hover,
.cl-case-page .cl-case-cta .cl-btn-primary:focus,
.cl-case-page .cl-case-cta .cl-btn-primary:focus-visible {
  background: var(--cl-green-tint);
  border-color: var(--cl-green-tint);
  color: var(--cl-green-darker) !important;
}

@media (max-width: 640px) {
  .cl-case-page .cl-container,
  .cl-case-page .cl-case-hero > .cl-container {
    width: min(calc(100% - 28px), 1200px);
  }

  .cl-case-page .cl-case-hero {
    height: 960px;
    min-height: 960px;
    padding: 0;
  }

  .cl-case-page .cl-case-hero::before {
    width: 420px;
    height: 420px;
    top: -140px;
    left: -120px;
  }

  .cl-case-page .cl-case-hero::after {
    width: 360px;
    height: 360px;
    right: -120px;
    bottom: -140px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .cl-case-page *,
  .cl-case-page *::before,
  .cl-case-page *::after {
    transition: none !important;
  }
}
</style>

<div class="cl-case-page">

  <section class="cl-case-hero">
    <div class="cl-container cl-case-hero-grid">
      <div>
        <span class="cl-eyebrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 3v18h18"/>
            <path d="m7 15 4-4 3 3 5-7"/>
          </svg>
          Case Studies
        </span>

        <h1>Case Studies and Project Portfolio</h1>
        <p>See how copylume shapes service pages, website copy, SEO content and industry-specific content systems for growing brands.</p>

        <div class="cl-case-hero-actions">
          <a class="cl-btn cl-btn-primary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Discuss Your Project</a>
          <a class="cl-btn cl-btn-secondary" href="#case-studies">View Case Studies</a>
        </div>
      </div>

      <aside class="cl-case-summary-card">
        <h2>Featured homepage projects</h2>
        <ul class="cl-summary-list">
          <li><span>1</span> CallingAgency service and industry content system.</li>
          <li><span>2</span> SEO for Funeral Homes industry-specific SEO page.</li>
          <li><span>3</span> Meaningful Beginnings website copy and service messaging.</li>
          <li><span>4</span> Content built around clarity, trust, search intent and buyer questions.</li>
        </ul>
      </aside>
    </div>
  </section>

  <section class="cl-category-section">
    <div class="cl-container">
      <div class="cl-section-head">
        <span class="cl-eyebrow">Project Categories</span>
        <h2>Portfolio coverage across content, SEO and website copy.</h2>
        <p>These examples show how copylume works across B2B content, industry SEO, service pages and brand messaging.</p>
      </div>

      <div class="cl-category-grid">
        <?php
          $categories = [
            ['Content Strategy', '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M8 7h8M8 11h8M8 15h5"/>'],
            ['SEO Service Pages', '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><path d="M8 11h6M11 8v6"/>'],
            ['Website Copy', '<rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 18v3"/><path d="M7 9h10M7 13h6"/>'],
            ['Industry Messaging', '<path d="M3 21V9l6 4V9l6 4V5h4v16H3Z"/><path d="M7 17h2M12 17h2M17 17h2"/>']
          ];
        ?>

        <?php foreach ($categories as $category): ?>
          <article class="cl-category-card">
            <span class="cl-category-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $category[1] ?></svg>
            </span>
            <h3><?= sanitize($category[0]) ?></h3>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cl-studies-section" id="case-studies">
    <div class="cl-container">
      <div class="cl-section-head">
        <span class="cl-eyebrow">Featured Work</span>
        <h2>Homepage case studies from copylume projects.</h2>
        <p>These are the same case study examples shown on the homepage, expanded into a dedicated portfolio page.</p>
      </div>

      <div class="cl-tabs" aria-label="Case study tabs">
        <?php foreach ($caseStudies as $i => $case): ?>
          <button class="cl-tab<?= $i === 0 ? ' is-active' : '' ?>" type="button" data-case="<?= sanitize($case['id']) ?>">
            <?= sanitize($case['name']) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <?php foreach ($caseStudies as $i => $case): ?>
        <article class="cl-study-card" id="<?= sanitize($case['id']) ?>" data-case-panel="<?= sanitize($case['id']) ?>"<?= $i !== 0 ? ' hidden' : '' ?>>
          <div class="cl-study-main">
            <div class="cl-study-image">
              <img src="<?= sanitize($case['image']) ?>" alt="<?= sanitize($case['name']) ?> case study visual" loading="lazy">
            </div>

            <div class="cl-study-content">
              <span class="cl-company-logo">
                <img src="<?= sanitize($case['logo']) ?>" alt="<?= sanitize($case['name']) ?>" loading="lazy">
              </span>

              <span class="cl-case-tag"><?= sanitize($case['category']) ?></span>
              <h2><?= sanitize($case['name']) ?> Case Study</h2>
              <p><?= sanitize($case['quote']) ?></p>

              <ul class="cl-point-list">
                <?php foreach ($case['points'] as $point): ?>
                  <li><?= sanitize($point) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>

          <div class="cl-study-stats">
            <div class="cl-study-stat">
              <strong><?= sanitize($case['stat_one']) ?></strong>
              <span><?= sanitize($case['stat_one_text']) ?></span>
            </div>
            <span class="cl-stat-divider" aria-hidden="true"></span>
            <div class="cl-study-stat">
              <strong><?= sanitize($case['stat_two']) ?></strong>
              <span><?= sanitize($case['stat_two_text']) ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="cl-method-section">
    <div class="cl-container">
      <div class="cl-section-head">
        <span class="cl-eyebrow">Our Method</span>
        <h2>How copylume runs each content project.</h2>
      </div>

      <?php
        $steps = [
          ['Discovery', 'Understand the offer, ICP, market and page goal.'],
          ['Research', 'Map search intent, buyer questions and content gaps.'],
          ['Strategy', 'Plan page structure, messaging, internal links and CTA direction.'],
          ['Writing', 'Write clear content around the buyer problem and service value.'],
          ['Improve', 'Review, refine and prepare the page for search and conversion.']
        ];
      ?>

      <div class="cl-method-grid">
        <?php foreach ($steps as $i => $step): ?>
          <article class="cl-method-card">
            <span class="cl-method-num"><?= $i + 1 ?></span>
            <h3><?= sanitize($step[0]) ?></h3>
            <p><?= sanitize($step[1]) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cl-case-cta">
    <div class="cl-container cl-case-cta-grid">
      <div>
        <h2>Want content work like this for your business?</h2>
        <p>Tell copylume what you sell, who you sell to and which pages you need first. We’ll map the content plan around your offer.</p>
      </div>
      <div class="cl-case-cta-actions">
        <a class="cl-btn cl-btn-primary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Book a Free Consultation</a>
      </div>
    </div>
  </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var tabs = document.querySelectorAll('.cl-tab[data-case]');
  var panels = document.querySelectorAll('.cl-study-card[data-case-panel]');

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var target = tab.getAttribute('data-case');

      tabs.forEach(function (item) {
        item.classList.remove('is-active');
      });

      panels.forEach(function (panel) {
        panel.hidden = panel.getAttribute('data-case-panel') !== target;
      });

      tab.classList.add('is-active');
    });
  });
});
</script>



<!-- ================== Shared copylume Hero Spacing + Continuous Surface ================== -->
<style>
/* Match the approved pricing/contact header-to-title spacing */
.cl-case-page {
  background: #F3F5F7 !important;
}

.cl-case-page .cl-case-hero {
  height: auto !important;
  min-height: 0 !important;
  display: block !important;
  padding: 10.25rem 0 1.9rem !important;
  background: #F3F5F7 !important;
  background-image: none !important;
  border-top: 0 !important;
  border-bottom: 0 !important;
  overflow: visible !important;
  isolation: auto !important;
}

/* Keep the hero and first content section on one uninterrupted surface */
.cl-case-page .cl-category-section {
  margin-top: 0 !important;
  padding-top: 3.75rem !important;
  background: #F3F5F7 !important;
  border-top: 0 !important;
  border-bottom: 0 !important;
}

/* Remove old decorative hero shapes and hidden separators */
.cl-case-page .cl-case-hero::before,
.cl-case-page .cl-case-hero::after {
  display: none !important;
}

/* Preserve the existing two-column hero inside the shared 1200px layout */
.cl-case-page .cl-case-hero-grid {
  width: 100% !important;
  max-width: 1200px !important;
  margin: 0 auto !important;
  transform: none !important;
}

/* Keep the cards and controls aligned with the square copylume page system */
.cl-case-page .cl-case-summary-card,
.cl-case-page .cl-summary-list li,
.cl-case-page .cl-category-card,
.cl-case-page .cl-tab,
.cl-case-page .cl-study-card,
.cl-case-page .cl-study-image,
.cl-case-page .cl-company-logo,
.cl-case-page .cl-case-tag,
.cl-case-page .cl-method-card,
.cl-case-page .cl-btn {
  border-radius: 0 !important;
}

@media (max-width: 700px) {
  .cl-case-page .cl-case-hero {
    padding: 4.75rem 0 1.5rem !important;
  }

  .cl-case-page .cl-category-section {
    padding-top: 3rem !important;
  }
}
</style>

<?php include 'includes/footer.php'; ob_end_flush(); ?>
