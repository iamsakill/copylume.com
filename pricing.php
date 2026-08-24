<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/service-data.php';

$pageUrl = copylume_canonical_url(SITE_URL . '/pricing');

$meta = [
  'title' => 'B2B Content Writing Pricing | SEO, AEO & GEO | Copylume',
  'description' => 'See Copylume B2B content writing pricing for SEO blogs, service pages and website copy. AEO and GEO-ready content starts at $10 per 1,000 words.',
  'keywords' => 'B2B content writing pricing, content writing pricing, SEO content writing prices, SEO blog writing price, service page writing price, AEO content writing, GEO content writing',
  'url' => $pageUrl,
  'canonical' => $pageUrl
];


$offerCatalogSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'OfferCatalog',
  '@id' => $pageUrl . '#offers',
  'name' => 'Copylume B2B Content Writing Pricing',
  'url' => $pageUrl,
  'itemListElement' => [
    [
      '@type' => 'Offer',
      'name' => 'SEO Blog Writing',
      'price' => '10',
      'priceCurrency' => 'USD',
      'description' => 'SEO blog writing at $10 per 1,000 words.'
    ],
    [
      '@type' => 'Offer',
      'name' => 'Service Page and Website Page Writing',
      'price' => '15',
      'priceCurrency' => 'USD',
      'description' => 'Service page, landing page and website page writing at $15 per 1,000 words.'
    ],
    [
      '@type' => 'Offer',
      'name' => 'Blog Publishing Add-on',
      'price' => '5',
      'priceCurrency' => 'USD',
      'description' => 'Publishing support for blog posts at $5 per post.'
    ],
    [
      '@type' => 'Offer',
      'name' => 'Blog Image Add-on',
      'price' => '5',
      'priceCurrency' => 'USD',
      'description' => 'Relevant image support for blog posts at $5 per post.'
    ]
  ]
];

$webPageSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'WebPage',
  '@id' => $pageUrl . '#webpage',
  'url' => $pageUrl,
  'name' => $meta['title'],
  'description' => $meta['description'],
  'isPartOf' => [
    '@id' => rtrim(SITE_URL, '/') . '/#website'
  ],
  'about' => [
    '@type' => 'Service',
    'name' => 'B2B Content Writing Services',
    'provider' => [
      '@id' => rtrim(SITE_URL, '/') . '/#organization'
    ]
  ],
  'mainEntity' => [
    '@type' => 'OfferCatalog',
    '@id' => $pageUrl . '#offers'
  ],
  'inLanguage' => 'en'
];

$breadcrumbSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'BreadcrumbList',
  'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pricing', 'item' => $pageUrl]
  ]
];

$schema_markup = json_encode([$webPageSchema, $breadcrumbSchema, $offerCatalogSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$includedItems = [
  ['Keyword and Intent Focus', 'Each piece targets one main keyword, its supporting terms and the search intent behind the page.'],
  ['SEO-Ready Structure', 'Descriptive headings, logical topic coverage, internal link opportunities and meta suggestions support organic search visibility.'],
  ['AEO-Ready Answers', 'Important sections open with concise answers that people, featured snippets and AI answer engines can extract easily.'],
  ['GEO-Friendly Context', 'Clear entities, service definitions, buyer details and specific examples help generative engines understand and cite the content.'],
  ['Buyer-Focused Copy', 'The writing connects your offer with buyer problems, service scope, outcomes and a clear next step.'],
  ['Clean Delivery', 'You receive edited, well-formatted copy that is easy to review, upload and publish on your website.'],
];

$includedIcons = [
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 8h10M7 12h6M7 16h8"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="m8 11 2 2 5-5"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M16 11l2 2 4-4"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h9l5 5v15H6z"/><path d="M14 2v6h6M9 15l2 2 4-4"/></svg>',
];

$steps = [
  ['Share the Topic', 'Send the keyword, page type, website link, notes and any examples you want us to follow.'],
  ['We Write the Draft', 'copylume prepares the content with SEO headings, answer-first sections and buyer-focused copy.'],
  ['Review and Finalize', 'You check the draft, request small edits if needed and approve the final version.'],
  ['Publish if Needed', 'Add publishing or image support when you want us to help with the final upload.'],
];

include 'includes/header.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

:root {
  --cl-green: #059669;
  --cl-green-dark: #047857;
  --cl-green-darker: #065F46;
  --cl-green-light: #E6F4EA;
  --cl-green-ultra: #ECFDF5;
  --cl-green-tint: #F0FDF4;
  --cl-black: #0A0A0B;
  --cl-body: #374151;
  --cl-muted: #6B7280;
  --cl-white: #FFFFFF;
  --cl-gray-bg: #F9FAFB;
  --cl-border: #E5E7EB;
  --cl-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  --cl-ease: cubic-bezier(0.2, 0.8, 0.2, 1);
}

.cl-pricing-page,
.cl-pricing-page * {
  box-sizing: border-box;
  font-family: var(--cl-font) !important;
}

.cl-pricing-page {
  color: var(--cl-body);
  background: var(--cl-white);
  overflow: hidden;
}

.cl-container {
  width: min(100% - 32px, 1200px);
  margin: 0 auto;
}

.cl-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.48rem 0.92rem;
  background: var(--cl-green-light);
  color: var(--cl-green-dark);
  border: 1px solid var(--cl-green);
  border-radius: 0;
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  margin-bottom: 1.25rem;
}

.cl-eyebrow svg,
.cl-btn svg,
.cl-card-icon svg {
  width: 17px;
  height: 17px;
  stroke-width: 2.4;
}

.cl-hero {
  position: relative;
  height: 960px;
  min-height: 960px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0;
  background:
    radial-gradient(circle at 14% 18%, rgba(16, 185, 129, 0.28) 0%, transparent 26%),
    radial-gradient(circle at 86% 16%, rgba(5, 150, 105, 0.24) 0%, transparent 30%),
    radial-gradient(circle at 78% 78%, rgba(52, 211, 153, 0.20) 0%, transparent 28%),
    linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 35%, #F0FDF4 68%, #FFFFFF 100%);
  border-bottom: 1px solid var(--cl-border);
  overflow: hidden;
  isolation: isolate;
}

.cl-hero::before,
.cl-hero::after {
  content: '';
  position: absolute;
  pointer-events: none;
  z-index: 0;
}

.cl-hero::before {
  width: 720px;
  height: 720px;
  top: -280px;
  left: -140px;
  background: rgba(5, 150, 105, 0.10);
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58%;
  transform: rotate(-18deg);
}

.cl-hero::after {
  width: 620px;
  height: 620px;
  right: -180px;
  bottom: -240px;
  background: rgba(16, 185, 129, 0.12);
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56%;
  transform: rotate(24deg);
}

.cl-hero-inner {
  position: relative;
  z-index: 1;
  max-width: 930px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  transform: translateY(-70px);
}

.cl-hero h1 {
  max-width: 15ch;
  margin: 0 auto 1.35rem;
  color: var(--cl-black);
  font-size: clamp(2.5rem, 5.2vw, 4rem);
  line-height: 1.1;
  letter-spacing: -0.04em;
  font-weight: 800;
}

.cl-hero p {
  max-width: 58ch;
  margin: 0 auto;
  color: var(--cl-body);
  font-size: 1.05rem;
  line-height: 1.65;
}

.cl-highlight {
  color: var(--cl-green);
}

.cl-hero-actions,
.cl-actions {
  display: flex;
  justify-content: center;
  gap: 0.85rem;
  flex-wrap: wrap;
  margin-top: 2.25rem;
}

.cl-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.55rem;
  padding: 0.95rem 1.65rem;
  border-radius: 0;
  border: 2px solid transparent;
  font-size: 0.95rem;
  font-weight: 750;
  text-decoration: none !important;
  transition: all .2s ease;
  box-shadow: none !important;
}

.cl-btn-primary {
  color: var(--cl-white) !important;
  background: var(--cl-green);
  border-color: var(--cl-green);
}

.cl-btn-primary:hover,
.cl-btn-primary:focus,
.cl-btn-primary:focus-visible {
  color: var(--cl-white) !important;
  background: var(--cl-green-dark);
  border-color: var(--cl-green-dark);
}

.cl-btn-secondary {
  color: var(--cl-black) !important;
  background: transparent;
  border-color: var(--cl-black);
}

.cl-btn-secondary:hover,
.cl-btn-secondary:focus,
.cl-btn-secondary:focus-visible {
  color: var(--cl-white) !important;
  background: var(--cl-black);
  border-color: var(--cl-black);
}

.cl-quick-prices {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1rem;
  max-width: 1000px;
  margin: 3.2rem auto 0;
}

.cl-quick-price {
  padding: 1.2rem 1rem;
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 0;
  text-align: left;
  box-shadow: none !important;
}

.cl-quick-price strong {
  display: block;
  color: var(--cl-black);
  font-size: 1.45rem;
  line-height: 1;
  letter-spacing: -0.04em;
  margin-bottom: 0.4rem;
}

.cl-quick-price span {
  display: block;
  color: var(--cl-body);
  font-size: 0.88rem;
  line-height: 1.45;
}

.cl-section {
  padding: 5rem 0;
  border-bottom: 1px solid var(--cl-border);
}

.cl-section-white {
  background: var(--cl-white);
}

.cl-section-soft {
  background: var(--cl-gray-bg);
}

.cl-section-head {
  max-width: 760px;
  margin: 0 auto 3.2rem;
  text-align: center;
}

.cl-section-head h2 {
  max-width: 18ch;
  margin: 0 auto 1rem;
  color: var(--cl-black);
  font-size: clamp(1.9rem, 3.4vw, 2.7rem);
  line-height: 1.1;
  letter-spacing: -0.04em;
  font-weight: 800;
}

.cl-section-head p {
  max-width: 58ch;
  margin: 0 auto;
  color: var(--cl-body);
  font-size: 1rem;
  line-height: 1.65;
}

.cl-grid {
  display: grid;
  gap: 1.35rem;
}

.cl-grid-3 {
  grid-template-columns: repeat(3, minmax(0, 1fr));
}

.cl-grid-4 {
  grid-template-columns: repeat(4, minmax(0, 1fr));
}

.cl-price-card,
.cl-card,
.cl-step-card,
.cl-addon-card {
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 0;
  padding: 1.75rem;
  transition: all .2s ease;
  box-shadow: none !important;
}

.cl-price-card:hover,
.cl-card:hover,
.cl-step-card:hover,
.cl-addon-card:hover {
  border-color: var(--cl-green);
}

.cl-price-card {
  position: relative;
  display: flex;
  flex-direction: column;
  min-height: 100%;
}

.cl-price-card.is-featured {
  border: 2px solid var(--cl-green);
}

.cl-badge {
  display: inline-flex;
  align-self: flex-start;
  padding: 0.38rem 0.72rem;
  margin-bottom: 1rem;
  background: var(--cl-green);
  color: var(--cl-white);
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}

.cl-card-icon {
  width: 52px;
  height: 44px;
  display: inline-flex;
  align-items: center;
  justify-content: flex-start;
  background: transparent;
  color: #35B455;
  margin-bottom: 1.25rem;
}

.cl-card-icon svg {
  width: 42px;
  height: 42px;
  stroke-width: 1.8;
}

.cl-price-card h3,
.cl-card h3,
.cl-step-card h3,
.cl-addon-card h3 {
  margin: 0 0 0.7rem;
  color: var(--cl-black);
  font-size: 1.2rem;
  line-height: 1.25;
  letter-spacing: -0.025em;
  font-weight: 800;
}

.cl-price {
  display: flex;
  align-items: flex-end;
  gap: 0.42rem;
  margin: 1rem 0 0.8rem;
  color: var(--cl-black);
}

.cl-price strong {
  font-size: clamp(2.7rem, 5vw, 3.5rem);
  line-height: 0.9;
  letter-spacing: -0.05em;
}

.cl-price span {
  color: var(--cl-muted);
  font-size: 0.92rem;
  font-weight: 650;
  padding-bottom: 0.26rem;
}

.cl-price-card p,
.cl-card p,
.cl-step-card p,
.cl-addon-card p {
  margin: 0;
  color: var(--cl-body);
  font-size: 0.95rem;
  line-height: 1.62;
}

.cl-list {
  list-style: none;
  padding: 0;
  margin: 1.35rem 0 1.65rem;
  display: flex;
  flex-direction: column;
  gap: 0.74rem;
}

.cl-list li {
  display: flex;
  gap: 0.62rem;
  color: var(--cl-black);
  font-size: 0.92rem;
  line-height: 1.45;
}

.cl-check {
  width: 20px;
  height: 20px;
  flex: 0 0 20px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: var(--cl-green-light);
  color: var(--cl-green-dark);
  font-size: 0.78rem;
  font-weight: 900;
  margin-top: 0.02rem;
}

.cl-price-card .cl-btn {
  width: 100%;
  margin-top: auto;
}

.cl-addon-band {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.35rem;
  max-width: 930px;
  margin: 0 auto;
}

.cl-addon-card {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 1.1rem;
  align-items: start;
}

.cl-addon-price {
  width: 76px;
  height: 76px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: var(--cl-black);
  color: var(--cl-white);
  font-size: 1.7rem;
  font-weight: 800;
  letter-spacing: -0.04em;
}

.cl-included-grid .cl-card {
  padding: 1.55rem;
}

.cl-included-grid .cl-card p {
  font-size: 0.92rem;
}

.cl-process-panel {
  display: grid;
  grid-template-columns: 0.8fr 1.2fr;
  gap: 3rem;
  align-items: start;
}

.cl-process-copy h2 {
  margin: 0 0 1rem;
  color: var(--cl-black);
  font-size: clamp(1.9rem, 3.3vw, 2.65rem);
  line-height: 1.1;
  letter-spacing: -0.045em;
  font-weight: 800;
}

.cl-process-copy p {
  margin: 0;
  color: var(--cl-body);
  font-size: 1rem;
  line-height: 1.65;
}

.cl-step-list {
  display: grid;
  gap: 1rem;
}

.cl-step-card {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 1rem;
  align-items: start;
}

.cl-step-number {
  width: 44px;
  height: 44px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: var(--cl-green);
  color: var(--cl-white);
  font-weight: 800;
}

.cl-note-panel {
  max-width: 920px;
  margin: 3rem auto 0;
  padding: 1.35rem 1.5rem;
  background: var(--cl-green-light);
  border: 1px solid var(--cl-green);
  color: var(--cl-black);
  font-size: 0.95rem;
  line-height: 1.65;
  text-align: center;
}


.cl-final-cta-section {
  position: relative;
  overflow: hidden;
  padding: 5.5rem 0;
  background: var(--cl-green-darker);
  color: var(--cl-white);
  font-family: var(--cl-font);
}

.cl-final-cta-section::before,
.cl-final-cta-section::after {
  content: '';
  position: absolute;
  display: block;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.06);
  pointer-events: none;
}

.cl-final-cta-section::before {
  top: -220px;
  right: -120px;
  width: 520px;
  height: 520px;
}

.cl-final-cta-section::after {
  bottom: -260px;
  left: -170px;
  width: 600px;
  height: 600px;
}

.cl-final-cta {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) minmax(220px, 0.5fr);
  gap: 3rem;
  align-items: center;
}

.cl-final-cta-label {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  margin-bottom: 0.9rem;
  color: #D1FAE5;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}

.cl-final-cta-label::before {
  content: '';
  width: 18px;
  height: 3px;
  border-radius: 0;
  background: #34D399;
}

.cl-final-cta h2 {
  max-width: 22ch;
  margin: 0;
  color: var(--cl-white);
  font-family: var(--cl-font);
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
  font-weight: 700;
  line-height: 1.15;
  letter-spacing: -0.035em;
}

.cl-final-cta p {
  max-width: 46ch;
  margin: 1rem 0 0;
  color: rgba(255, 255, 255, 0.86);
  font-size: 1rem;
  line-height: 1.7;
}

.cl-final-cta-button {
  display: inline-flex;
  min-height: 54px;
  align-items: center;
  justify-content: center;
  gap: 0.55rem;
  justify-self: end;
  padding: 0.95rem 1.75rem;
  border: 2px solid var(--cl-white);
  border-radius: 0;
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  box-shadow: none;
  font-family: var(--cl-font);
  font-size: 0.95rem;
  font-weight: 700;
  line-height: 1;
  text-decoration: none;
  white-space: nowrap;
  transition: all 0.25s var(--cl-ease);
}

.cl-final-cta-button:hover,
.cl-final-cta-button:focus,
.cl-final-cta-button:focus-visible {
  border-color: var(--cl-green-tint);
  background: var(--cl-green-tint);
  color: var(--cl-green-darker) !important;
  box-shadow: none;
  transform: translateY(-2px);
}

@media (max-width: 980px) {
  .cl-quick-prices,
  .cl-grid-3,
  .cl-grid-4 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .cl-process-panel,
  .cl-final-cta {
    grid-template-columns: 1fr;
    gap: 2rem;
    text-align: center;
  }

  .cl-process-copy h2,
  .cl-process-copy p,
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
    width: min(100% - 28px, 1200px);
  }

  .cl-hero {
    height: 960px;
    min-height: 960px;
    padding: 4rem 0 3.5rem;
  }

  .cl-hero-inner {
    transform: translateY(-45px);
  }

  .cl-hero::before {
    width: 420px;
    height: 420px;
    top: -140px;
    left: -120px;
  }

  .cl-hero::after {
    width: 360px;
    height: 360px;
    right: -120px;
    bottom: -140px;
  }

  .cl-hero h1 {
    max-width: 13ch;
  }

  .cl-hero p {
    font-size: 0.98rem;
  }

  .cl-quick-prices,
  .cl-grid-3,
  .cl-grid-4,
  .cl-addon-band {
    grid-template-columns: 1fr;
  }

  .cl-section {
    padding: 3.5rem 0;
  }

  .cl-price-card,
  .cl-card,
  .cl-step-card,
  .cl-addon-card {
    padding: 1.35rem;
  }

  .cl-addon-card,
  .cl-step-card {
    grid-template-columns: 1fr;
  }

  .cl-addon-price {
    width: 64px;
    height: 64px;
    font-size: 1.45rem;
  }

  .cl-btn {
    width: 100%;
  }

  .cl-final-cta-section {
    padding: 4.5rem 0;
  }

  .cl-final-cta-button {
    width: 100%;
    white-space: normal;
    text-align: center;
  }
}

@media (max-width: 600px) {
  .cl-hero h1 {
    font-size: 2.2rem;
  }
}

/* ================== 2026 Pricing Redesign ================== */
.cl-hero {
  height: auto !important;
  min-height: 0 !important;
  display: block !important;
  padding: 5.25rem 0 1.5rem !important;
  background: linear-gradient(180deg, #F4F6F8 0%, #EFF2F6 100%) !important;
  border-bottom: 0 !important;
  overflow: visible !important;
  isolation: auto !important;
}

.cl-hero::before,
.cl-hero::after {
  display: none !important;
}

.cl-hero-inner {
  max-width: 760px !important;
  transform: none !important;
}

.cl-hero .cl-eyebrow,
.cl-hero .cl-hero-actions,
.cl-hero .cl-quick-prices {
  display: none !important;
}

.cl-hero h1 {
  max-width: none !important;
  margin: 0 auto 1rem !important;
  font-size: clamp(2.45rem, 4.8vw, 3.7rem) !important;
  line-height: 1.05 !important;
  letter-spacing: -0.045em !important;
  text-align: center !important;
}

.cl-hero p {
  max-width: 38ch !important;
  font-size: 1.05rem !important;
  text-align: center !important;
}

.cl-pricing-showcase {
  background: linear-gradient(180deg, #EFF2F6 0%, #F6F8FB 100%);
  padding-top: 0 !important;
  padding-bottom: 5rem !important;
  border-bottom: 1px solid #E3E8EF;
}

.cl-pricing-showcase .cl-container {
  width: min(100% - 32px, 1320px);
}

.cl-pricing-tabs-wrap {
  display: flex;
  justify-content: center;
  margin: 0 0 2rem;
}

.cl-pricing-tabs {
  display: inline-flex;
  align-items: center;
  gap: 0;
  padding: 0;
  background: rgba(255, 255, 255, 0.88);
  border: 1px solid #E6EAF0;
  border-radius: 0;
  overflow: hidden;
  box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
}

.cl-pricing-tab {
  appearance: none;
  border: 0;
  border-right: 1px solid #E3E7EE;
  background: transparent;
  color: #3F4752;
  font-size: 0.97rem;
  font-weight: 700;
  line-height: 1;
  padding: 0.95rem 1.25rem;
  border-radius: 0;
  cursor: pointer;
  transition: all .2s ease;
}

.cl-pricing-tab:last-child {
  border-right: 0;
}

.cl-pricing-tab:hover {
  background: #F2F5F9;
  color: #111827;
}

.cl-pricing-tab.is-active {
  background: var(--cl-green);
  color: #FFFFFF;
  box-shadow: none;
}

.cl-pricing-tab.is-active:hover {
  background: var(--cl-green-dark);
  color: #FFFFFF;
}

.cl-tab-panel {
  display: none;
}

.cl-tab-panel.is-active {
  display: block;
}

.cl-pricing-grid {
  grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
  align-items: stretch;
  gap: 1.2rem !important;
}

.cl-price-card {
  border-radius: 0 !important;
  padding: 0.9rem !important;
  background: rgba(255, 255, 255, 0.78) !important;
  border: 1px solid #E3E7EE !important;
  box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05) !important;
  overflow: hidden;
}

.cl-price-card:hover {
  transform: translateY(-4px);
  border-color: #D6DEE8 !important;
  box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08) !important;
}

.cl-price-card.is-featured {
  border: 1px solid #CBD8F0 !important;
  box-shadow: 0 16px 34px rgba(37, 99, 235, 0.12) !important;
}

.cl-plan-visual {
  position: relative;
  min-height: 128px;
  border-radius: 0;
  overflow: hidden;
  margin-bottom: 1rem;
  border: 1px solid rgba(255, 255, 255, 0.7);
}

.cl-plan-visual::before {
  content: "";
  position: absolute;
  inset: 0;
  background:
    radial-gradient(circle at 18% 22%, rgba(255,255,255,0.75) 0%, rgba(255,255,255,0) 32%),
    radial-gradient(circle at 80% 20%, rgba(255,255,255,0.55) 0%, rgba(255,255,255,0) 30%),
    radial-gradient(circle at 72% 78%, rgba(255,255,255,0.55) 0%, rgba(255,255,255,0) 34%);
  pointer-events: none;
}

.cl-plan-visual--mint {
  background: linear-gradient(135deg, #D8F5E6 0%, #EAFBF4 52%, #F8FFFC 100%);
}

.cl-plan-visual--blue {
  background: linear-gradient(135deg, #BFD3FF 0%, #DCE7FF 45%, #EEF3FF 100%);
}

.cl-plan-visual--green {
  background: linear-gradient(135deg, #C9F0DD 0%, #DCF7EA 45%, #EEFDF6 100%);
}

.cl-plan-visual--slate {
  background: linear-gradient(135deg, #D6E1EA 0%, #E8EFF6 45%, #F7FBFF 100%);
}

.cl-plan-pill {
  position: absolute;
  top: 0.8rem;
  left: 0.8rem;
  z-index: 1;
  display: inline-flex;
  align-items: center;
  min-height: 30px;
  padding: 0.4rem 0.72rem;
  border-radius: 0;
  background: rgba(255,255,255,0.95);
  color: #303743;
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  border: 1px solid rgba(223, 228, 235, 0.95);
}

.cl-plan-body {
  padding: 0.2rem 0.2rem 0.35rem;
}

.cl-price-card h3 {
  margin: 0 0 0.5rem !important;
  font-size: 1.45rem !important;
  line-height: 1.12 !important;
  letter-spacing: -0.035em !important;
}

.cl-price-card p {
  font-size: 0.9rem !important;
  line-height: 1.55 !important;
}

.cl-price {
  margin: 1rem 0 0.7rem !important;
  gap: 0.2rem !important;
  align-items: flex-end;
}

.cl-price strong {
  font-size: clamp(2.2rem, 4vw, 3rem) !important;
  line-height: 0.92 !important;
}

.cl-price span {
  font-size: 0.84rem !important;
  padding-bottom: 0.38rem !important;
}

.cl-plan-subcopy {
  margin-bottom: 0.9rem !important;
  color: #556070 !important;
  font-size: 0.84rem !important;
  line-height: 1.45 !important;
}

.cl-price-card .cl-btn {
  width: 100%;
  margin-top: 0.25rem;
  min-height: 48px;
  border-radius: 0 !important;
  font-size: 0.9rem !important;
  font-weight: 700 !important;
}

.cl-price-card .cl-btn-primary {
  background: var(--cl-green) !important;
  border-color: var(--cl-green) !important;
}

.cl-price-card .cl-btn-primary:hover,
.cl-price-card .cl-btn-primary:focus,
.cl-price-card .cl-btn-primary:focus-visible {
  background: var(--cl-green-dark) !important;
  border-color: var(--cl-green-dark) !important;
}

.cl-price-card .cl-btn-secondary {
  background: #F3F4F6 !important;
  border-color: #F3F4F6 !important;
  color: #1F2937 !important;
}

.cl-price-card .cl-btn-secondary:hover,
.cl-price-card .cl-btn-secondary:focus,
.cl-price-card .cl-btn-secondary:focus-visible {
  background: #E5E7EB !important;
  border-color: #E5E7EB !important;
  color: #111827 !important;
}

.cl-list {
  margin: 1rem 0 0 !important;
  gap: 0.58rem !important;
}

.cl-list li {
  color: #374151 !important;
  font-size: 0.86rem !important;
}

.cl-check {
  width: 18px !important;
  height: 18px !important;
  flex: 0 0 18px !important;
  background: transparent !important;
  border: 1px solid #C5CCD6;
  color: #4B5563 !important;
  border-radius: 0 !important;
  font-size: 0.66rem !important;
  font-weight: 900;
}

.cl-price-card.is-featured .cl-check {
  border-color: #86D9B6;
  color: var(--cl-green-dark) !important;
}

.cl-note-panel {
  max-width: 1040px !important;
  margin: 1.9rem auto 0 !important;
  padding: 1rem 1.15rem !important;
  background: rgba(255, 255, 255, 0.76) !important;
  border: 1px solid #E2E8F0 !important;
  border-radius: 0 !important;
  color: #4B5563 !important;
  font-size: 0.92rem !important;
  box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
}

/* ================== Custom Monthly Pricing Calculator ================== */
.cl-custom-pricing-section {
  background: #F6F8FB;
}

.cl-pricing-calculator {
  display: grid;
  grid-template-columns: minmax(0, 1.55fr) minmax(300px, 0.7fr);
  max-width: 1120px;
  margin: 0 auto;
  background: var(--cl-white);
  border: 1px solid #E1E6ED;
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07);
}

.cl-calculator-config {
  padding: 2.25rem;
}

.cl-calculator-config > h3 {
  max-width: 19ch;
  margin: 0 0 2.1rem;
  color: var(--cl-black);
  font-size: clamp(1.7rem, 3vw, 2.25rem);
  font-weight: 800;
  line-height: 1.15;
  letter-spacing: -0.04em;
}

.cl-volume-control {
  margin-bottom: 2.4rem;
}

.cl-volume-range {
  --cl-range-progress: 16.6667%;
  width: 100%;
  height: 28px;
  margin: 0;
  padding: 0;
  appearance: none;
  -webkit-appearance: none;
  background: transparent;
  cursor: pointer;
  outline: none;
}

.cl-volume-range::-webkit-slider-runnable-track {
  width: 100%;
  height: 5px;
  border: 0;
  border-radius: 0;
  background: linear-gradient(
    to right,
    var(--cl-green) 0%,
    var(--cl-green) var(--cl-range-progress),
    #D7DDE5 var(--cl-range-progress),
    #D7DDE5 100%
  );
  box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.08);
}

.cl-volume-range::-webkit-slider-thumb {
  width: 20px;
  height: 20px;
  margin-top: -7.5px;
  border: 3px solid #FFFFFF;
  border-radius: 50%;
  background: var(--cl-green);
  box-shadow: 0 0 0 1px var(--cl-green), 0 3px 8px rgba(5, 150, 105, 0.24);
  appearance: none;
  -webkit-appearance: none;
}

.cl-volume-range:focus-visible::-webkit-slider-thumb {
  box-shadow: 0 0 0 1px var(--cl-green), 0 0 0 5px rgba(5, 150, 105, 0.16);
}

.cl-volume-range::-moz-range-track {
  width: 100%;
  height: 5px;
  border: 0;
  border-radius: 0;
  background: #D7DDE5;
  box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.08);
}

.cl-volume-range::-moz-range-progress {
  height: 5px;
  border-radius: 0;
  background: var(--cl-green);
}

.cl-volume-range::-moz-range-thumb {
  width: 16px;
  height: 16px;
  border: 3px solid #FFFFFF;
  border-radius: 50%;
  background: var(--cl-green);
  box-shadow: 0 0 0 1px var(--cl-green), 0 3px 8px rgba(5, 150, 105, 0.24);
}

.cl-volume-labels {
  position: relative;
  height: 38px;
  margin-top: 0.15rem;
  color: var(--cl-black);
  font-size: 0.9rem;
  font-weight: 750;
}

.cl-volume-labels span {
  position: absolute;
  top: 13px;
  left: var(--cl-position);
  line-height: 1;
  white-space: nowrap;
  transform: translateX(-50%);
}

.cl-volume-labels span::before {
  content: '';
  position: absolute;
  top: -13px;
  left: 50%;
  width: 1px;
  height: 6px;
  background: #9CA3AF;
  transform: translateX(-50%);
}

.cl-volume-labels span:first-child {
  transform: none;
}

.cl-volume-labels span:first-child::before {
  left: 0;
  transform: none;
}

.cl-volume-labels span:last-child {
  transform: translateX(-100%);
}

.cl-volume-labels span:last-child::before {
  left: 100%;
  transform: translateX(-100%);
}

.cl-calculator-options {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1.25rem;
  padding-top: 2rem;
  border-top: 4px solid #E5E7EB;
}

.cl-option-group {
  min-width: 0;
  margin: 0;
  padding: 0;
  border: 0;
}

.cl-option-group legend {
  width: 100%;
  margin-bottom: 0.9rem;
  padding: 0;
  color: var(--cl-black);
  font-size: 1rem;
  font-weight: 800;
}

.cl-option-card {
  display: flex;
  align-items: flex-start;
  gap: 0.75rem;
  min-height: 82px;
  margin-bottom: 0.7rem;
  padding: 1rem;
  background: #FFFFFF;
  border: 1px solid #DCE2EA;
  cursor: pointer;
  transition: border-color 0.2s ease, background 0.2s ease;
}

.cl-option-card:hover {
  border-color: var(--cl-green);
  background: var(--cl-green-tint);
}

.cl-option-card:has(input:checked) {
  border-color: var(--cl-green);
  background: var(--cl-green-ultra);
}

.cl-option-card input {
  flex: 0 0 auto;
  margin-top: 0.2rem;
  accent-color: var(--cl-green);
}

.cl-option-card span {
  display: block;
}

.cl-option-card strong {
  display: block;
  margin-bottom: 0.28rem;
  color: var(--cl-black);
  font-size: 0.94rem;
  line-height: 1.35;
}

.cl-option-card small {
  display: block;
  color: var(--cl-muted);
  font-size: 0.8rem;
  line-height: 1.45;
}

.cl-calculator-includes {
  margin-top: 2rem;
  padding-top: 1.75rem;
  border-top: 1px solid #E1E6ED;
}

.cl-calculator-includes h4 {
  margin: 0 0 1.2rem;
  color: var(--cl-black);
  font-size: 1.02rem;
  font-weight: 800;
  text-align: center;
  text-decoration: underline;
  text-underline-offset: 4px;
}

.cl-calculator-includes-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1rem 1.5rem;
}

.cl-calculator-include {
  display: flex;
  align-items: flex-start;
  gap: 0.65rem;
}

.cl-calculator-include span {
  width: 22px;
  height: 22px;
  display: inline-flex;
  flex: 0 0 22px;
  align-items: center;
  justify-content: center;
  background: var(--cl-green-ultra);
  border: 1px solid #86D9B6;
  color: var(--cl-green-dark);
  font-size: 0.72rem;
  font-weight: 900;
}

.cl-calculator-include p {
  margin: 0;
  color: var(--cl-black);
  font-size: 0.9rem;
  line-height: 1.5;
}

.cl-calculator-summary {
  padding: 2.25rem 2rem;
  background: #FAFBFD;
  border-left: 1px solid #E1E6ED;
}

.cl-calculated-price {
  display: flex;
  align-items: flex-end;
  gap: 0.65rem;
  margin-bottom: 0.65rem;
}

.cl-calculated-price strong {
  color: var(--cl-black);
  font-size: clamp(2.7rem, 5vw, 3.65rem);
  font-weight: 800;
  line-height: 0.95;
  letter-spacing: -0.055em;
}

.cl-calculated-price span {
  padding-bottom: 0.36rem;
  color: var(--cl-black);
  font-size: 0.94rem;
  font-weight: 750;
}

.cl-calculator-description {
  min-height: 48px;
  margin: 0 0 1.5rem;
  color: var(--cl-body);
  font-size: 0.91rem;
  font-style: italic;
  line-height: 1.55;
}

.cl-calculator-cta {
  width: 100%;
  min-height: 56px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.95rem 1.25rem;
  background: var(--cl-green);
  border: 2px solid var(--cl-green);
  color: #FFFFFF !important;
  font-size: 0.95rem;
  font-weight: 800;
  line-height: 1.2;
  text-align: center;
  text-decoration: none !important;
  transition: background 0.2s ease, border-color 0.2s ease;
}

.cl-calculator-cta:hover,
.cl-calculator-cta:focus,
.cl-calculator-cta:focus-visible {
  background: var(--cl-green-dark);
  border-color: var(--cl-green-dark);
  color: #FFFFFF !important;
}

.cl-selected-plan {
  margin-top: 1.55rem;
}

.cl-selected-plan h4 {
  margin: 0 0 1rem;
  color: var(--cl-black);
  font-size: 1rem;
  font-weight: 800;
  line-height: 1.5;
  text-align: center;
  text-decoration: underline;
  text-underline-offset: 4px;
}

.cl-selected-plan ul {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 0.85rem;
  margin: 0;
  padding: 0;
}

.cl-selected-plan li {
  display: flex;
  align-items: flex-start;
  gap: 0.75rem;
  color: var(--cl-black);
  font-size: 0.9rem;
  line-height: 1.55;
}

.cl-summary-arrow {
  flex: 0 0 auto;
  color: var(--cl-green);
  font-size: 1.15rem;
  font-weight: 900;
  line-height: 1.25;
}

.cl-calculator-note {
  margin: 1.6rem 0 0;
  padding-top: 1.1rem;
  border-top: 1px solid #E1E6ED;
  color: var(--cl-muted);
  font-size: 0.78rem;
  line-height: 1.55;
}

@media (max-width: 1180px) {
  .cl-pricing-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
  }
}

@media (max-width: 900px) {
  .cl-pricing-calculator {
    grid-template-columns: 1fr;
  }

  .cl-calculator-summary {
    border-top: 1px solid #E1E6ED;
    border-left: 0;
  }
}

@media (max-width: 700px) {
  .cl-hero {
    padding: 4.5rem 0 1.1rem !important;
  }

  .cl-pricing-showcase {
    padding-bottom: 4rem !important;
  }

  .cl-pricing-tabs-wrap {
    margin-bottom: 1.35rem;
  }

  .cl-pricing-tabs {
    width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
  }

  .cl-pricing-tab {
    padding: 0.9rem 0.8rem;
    font-size: 0.9rem;
  }

  .cl-pricing-grid {
    grid-template-columns: 1fr !important;
  }

  .cl-calculator-config,
  .cl-calculator-summary {
    padding: 1.4rem;
  }

  .cl-calculator-options,
  .cl-calculator-includes-grid {
    grid-template-columns: 1fr;
  }

  .cl-volume-labels {
    font-size: 0.76rem;
  }

  .cl-calculator-config > h3 {
    margin-bottom: 1.5rem;
  }
}


/* ================== Final Hero Spacing Override ================== */
.cl-hero {
  padding: 4.6rem 0 1.6rem !important;
  background: linear-gradient(180deg, #F3F5F7 0%, #EEF2F5 100%) !important;
}

.cl-hero-inner {
  max-width: 700px !important;
}

.cl-hero h1 {
  margin: 0 auto 1.2rem !important;
  font-size: clamp(3.2rem, 5.8vw, 4.6rem) !important;
  line-height: 0.98 !important;
  letter-spacing: -0.055em !important;
  font-weight: 800 !important;
}

.cl-hero p {
  width: 100% !important;
  max-width: 700px !important;
  margin: 0 auto !important;
  font-size: 1rem !important;
  line-height: 1.65 !important;
  color: #334155 !important;
}

.cl-pricing-showcase {
  padding-top: 0 !important;
  padding-bottom: 5rem !important;
  background: linear-gradient(180deg, #EEF2F5 0%, #F7F9FB 100%) !important;
}

.cl-pricing-tabs-wrap {
  margin: 0 0 2.6rem !important;
}

.cl-pricing-tabs {
  box-shadow: none !important;
  border: 1px solid #DDE3EA !important;
  background: #FFFFFF !important;
}

.cl-pricing-tab {
  min-height: 46px;
  padding: 0.9rem 1.45rem !important;
  font-size: 0.96rem !important;
  font-weight: 800 !important;
}

.cl-pricing-tab.is-active {
  background: var(--cl-green) !important;
  color: #FFFFFF !important;
}

@media (max-width: 700px) {
  .cl-hero {
    padding: 3.6rem 0 1.25rem !important;
  }

  .cl-hero h1 {
    font-size: 2.8rem !important;
  }

  .cl-hero p {
    width: 100% !important;
    max-width: 100% !important;
    font-size: 0.98rem !important;
  }

  .cl-pricing-tabs-wrap {
    margin-bottom: 2rem !important;
  }
}


/* Final: reduce space between global menu/header and pricing hero title */
.cl-pricing-page .cl-hero {
  padding-top: 4.6rem !important;
}

@media (max-width: 700px) {
  .cl-pricing-page .cl-hero {
    padding-top: 3.6rem !important;
  }
}


/* Hero title spacing matched to Contact page */
.cl-pricing-page .cl-hero {
  padding-top: 10.25rem !important;
}

@media (max-width: 700px) {
  .cl-pricing-page .cl-hero {
    padding-top: 4.75rem !important;
  }
}

</style>

<main class="cl-pricing-page">
  <!-- ================== Hero ================== -->
  <section class="cl-hero">
    <div class="cl-container cl-hero-inner">
      <h1>B2B Content Writing Pricing</h1>
      <p>See Copylume’s B2B content writing prices at a glance. Get SEO, AEO and GEO-friendly blogs, service pages and website copy with clear rates and optional publishing support.</p>
    </div>
  </section>

  <!-- ================== Main Pricing ================== -->
  <section id="pricing-plans" class="cl-section cl-pricing-showcase">
    <div class="cl-container">
      <div class="cl-pricing-tabs-wrap">
        <div class="cl-pricing-tabs" role="tablist" aria-label="Pricing categories">
          <button class="cl-pricing-tab is-active" type="button" role="tab" aria-selected="true" data-pricing-tab="core">Content Writing</button>
          <button class="cl-pricing-tab" type="button" role="tab" aria-selected="false" data-pricing-tab="addons">Add-Ons and Support</button>
        </div>
      </div>

      <div class="cl-tab-panel is-active" data-pricing-panel="core">
        <div class="cl-grid cl-pricing-grid">
          <article class="cl-price-card">
            <div class="cl-plan-visual cl-plan-visual--mint">
              <span class="cl-plan-pill">Core</span>
            </div>
            <div class="cl-plan-body">
              <h3>SEO Blog Post</h3>
              <div class="cl-price"><strong>$10</strong><span>/ 1,000 words</span></div>
              <p class="cl-plan-subcopy">Best for search-focused blog content that answers buyer questions and builds topical authority.</p>
              <a class="cl-btn cl-btn-secondary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Start Blog Order</a>
              <ul class="cl-list">
                <li><span class="cl-check">✓</span>SEO Blog Structure</li>
                <li><span class="cl-check">✓</span>Search Intent-Focused Outline</li>
                <li><span class="cl-check">✓</span>H2 and H3 Heading Flow</li>
                <li><span class="cl-check">✓</span>Meta Title and Description Suggestion</li>
              </ul>
            </div>
          </article>

          <article class="cl-price-card is-featured">
            <div class="cl-plan-visual cl-plan-visual--blue">
              <span class="cl-plan-pill">Most Popular</span>
            </div>
            <div class="cl-plan-body">
              <h3>Service Page / Website Page</h3>
              <div class="cl-price"><strong>$15</strong><span>/ 1,000 words</span></div>
              <p class="cl-plan-subcopy">Best for service pages, landing pages and website copy that explain your offer and move readers to action.</p>
              <a class="cl-btn cl-btn-primary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Start Page Order</a>
              <ul class="cl-list">
                <li><span class="cl-check">✓</span>Conversion-Focused Web Copy</li>
                <li><span class="cl-check">✓</span>Buyer Pain Points and Service Value</li>
                <li><span class="cl-check">✓</span>CTA-Focused Section Flow</li>
                <li><span class="cl-check">✓</span>AEO and GEO-Ready Content Blocks</li>
              </ul>
            </div>
          </article>

          <article class="cl-price-card">
            <div class="cl-plan-visual cl-plan-visual--green">
              <span class="cl-plan-pill">Add-On</span>
            </div>
            <div class="cl-plan-body">
              <h3>Content Add-Ons</h3>
              <div class="cl-price"><strong>+$5</strong><span>/ per add-on</span></div>
              <p class="cl-plan-subcopy">For clients who want publishing help, image support and a cleaner handoff for blog delivery.</p>
              <a class="cl-btn cl-btn-secondary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Add Support</a>
              <ul class="cl-list">
                <li><span class="cl-check">✓</span>Publish Blog Post: +$5</li>
                <li><span class="cl-check">✓</span>Add Blog Images: +$5</li>
                <li><span class="cl-check">✓</span>Basic Formatting Support</li>
                <li><span class="cl-check">✓</span>Alt Text for Images</li>
              </ul>
            </div>
          </article>

          <article class="cl-price-card">
            <div class="cl-plan-visual cl-plan-visual--slate">
              <span class="cl-plan-pill">Custom</span>
            </div>
            <div class="cl-plan-body">
              <h3>Custom Content Plan</h3>
              <div class="cl-price"><strong>Custom</strong><span>/ quote</span></div>
              <p class="cl-plan-subcopy">Best for recurring content, mixed page types or bulk monthly writing support across your site.</p>
              <a class="cl-btn cl-btn-secondary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Contact Us</a>
              <ul class="cl-list">
                <li><span class="cl-check">✓</span>Bulk Blog Orders</li>
                <li><span class="cl-check">✓</span>Mixed Service Page Requests</li>
                <li><span class="cl-check">✓</span>Monthly Content Workflows</li>
                <li><span class="cl-check">✓</span>Custom Scope Discussion</li>
              </ul>
            </div>
          </article>
        </div>
      </div>

      <div class="cl-tab-panel" data-pricing-panel="addons">
        <div class="cl-grid cl-pricing-grid">
          <article class="cl-price-card">
            <div class="cl-plan-visual cl-plan-visual--mint">
              <span class="cl-plan-pill">Support</span>
            </div>
            <div class="cl-plan-body">
              <h3>Blog Publishing</h3>
              <div class="cl-price"><strong>+$5</strong><span>/ post</span></div>
              <p class="cl-plan-subcopy">We can publish your finished blog post inside your website when access and posting instructions are provided.</p>
              <a class="cl-btn cl-btn-secondary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Add Publishing</a>
              <ul class="cl-list">
                <li><span class="cl-check">✓</span>Basic Formatting Support</li>
                <li><span class="cl-check">✓</span>Publish Inside Your Site</li>
                <li><span class="cl-check">✓</span>Cleaner Final Handoff</li>
                <li><span class="cl-check">✓</span>Ready to Go Live</li>
              </ul>
            </div>
          </article>

          <article class="cl-price-card is-featured">
            <div class="cl-plan-visual cl-plan-visual--blue">
              <span class="cl-plan-pill">Support</span>
            </div>
            <div class="cl-plan-body">
              <h3>Blog Images + Alt Text</h3>
              <div class="cl-price"><strong>+$5</strong><span>/ post</span></div>
              <p class="cl-plan-subcopy">We can add relevant images to your blog post with placement support and descriptive alt text.</p>
              <a class="cl-btn cl-btn-primary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Add Images</a>
              <ul class="cl-list">
                <li><span class="cl-check">✓</span>Relevant Image Support</li>
                <li><span class="cl-check">✓</span>Image Placement Guidance</li>
                <li><span class="cl-check">✓</span>Alt Text Included</li>
                <li><span class="cl-check">✓</span>More Complete Final Draft</li>
              </ul>
            </div>
          </article>

          <article class="cl-price-card">
            <div class="cl-plan-visual cl-plan-visual--green">
              <span class="cl-plan-pill">Bundle</span>
            </div>
            <div class="cl-plan-body">
              <h3>Publishing + Images</h3>
              <div class="cl-price"><strong>+$10</strong><span>/ post</span></div>
              <p class="cl-plan-subcopy">Choose both add-ons when you want the article uploaded, supported with images and prepared for a smoother launch.</p>
              <a class="cl-btn cl-btn-secondary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Get Full Support</a>
              <ul class="cl-list">
                <li><span class="cl-check">✓</span>Publishing Included</li>
                <li><span class="cl-check">✓</span>Images Included</li>
                <li><span class="cl-check">✓</span>Alt Text Included</li>
                <li><span class="cl-check">✓</span>Single Request Workflow</li>
              </ul>
            </div>
          </article>

          <article class="cl-price-card">
            <div class="cl-plan-visual cl-plan-visual--slate">
              <span class="cl-plan-pill">Custom</span>
            </div>
            <div class="cl-plan-body">
              <h3>Custom Upload Request</h3>
              <div class="cl-price"><strong>Custom</strong><span>/ quote</span></div>
              <p class="cl-plan-subcopy">Need a different upload or publishing workflow? Tell us what you need and we can quote it clearly.</p>
              <a class="cl-btn cl-btn-secondary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Request a Quote</a>
              <ul class="cl-list">
                <li><span class="cl-check">✓</span>Custom Publishing Workflow</li>
                <li><span class="cl-check">✓</span>Special Access Needs</li>
                <li><span class="cl-check">✓</span>Unique Posting Instructions</li>
                <li><span class="cl-check">✓</span>Clear Scope Before Starting</li>
              </ul>
            </div>
          </article>
        </div>
      </div>

      <div class="cl-note-panel">
        All listed writing prices cover 1,000 words. Longer content is priced by word count. Share your topic, primary keyword, target reader, page type and website link before ordering so the content matches your business, search intent and target buyer.
      </div>
    </div>
  </section>

  <!-- ================== Custom Monthly Pricing ================== -->
  <section id="custom-pricing" class="cl-section cl-section-soft cl-custom-pricing-section">
    <div class="cl-container">
      <div class="cl-section-head">
        <span class="cl-eyebrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 4h16v16H4z"/>
            <path d="M8 8h8M8 12h3M15 12h1M8 16h1M12 16h4"/>
          </svg>
          Custom Pricing
        </span>

        <h2>Build Your Monthly Content Plan</h2>

        <p>Select your monthly content volume, choose the page type and add optional publishing or image support to see your estimated price.</p>
      </div>

      <div class="cl-pricing-calculator" data-pricing-calculator>
        <div class="cl-calculator-config">
          <h3>How Much Content Do You Need Each Month?</h3>

          <div class="cl-volume-control">
            <input
              id="cl-content-volume"
              class="cl-volume-range"
              type="range"
              min="0"
              max="6"
              step="1"
              value="1"
              aria-label="Select the number of monthly content pieces"
            >

            <div class="cl-volume-labels" aria-hidden="true">
              <span style="--cl-position: 0%">1</span>
              <span style="--cl-position: 16.6667%">5</span>
              <span style="--cl-position: 33.3333%">10</span>
              <span style="--cl-position: 50%">20</span>
              <span style="--cl-position: 66.6667%">30</span>
              <span style="--cl-position: 83.3333%">50</span>
              <span style="--cl-position: 100%">100</span>
            </div>
          </div>

          <div class="cl-calculator-options">
            <fieldset class="cl-option-group">
              <legend>Choose Your Content Type</legend>

              <label class="cl-option-card">
                <input
                  type="radio"
                  name="cl-content-type"
                  value="10"
                  data-label="SEO Blog Posts"
                  checked
                >

                <span>
                  <strong>SEO Blog Posts</strong>
                  <small>$10 per 1,000-word post</small>
                </span>
              </label>

              <label class="cl-option-card">
                <input
                  type="radio"
                  name="cl-content-type"
                  value="15"
                  data-label="Service or Website Pages"
                >

                <span>
                  <strong>Service or Website Pages</strong>
                  <small>$15 per 1,000-word page</small>
                </span>
              </label>
            </fieldset>

            <fieldset class="cl-option-group">
              <legend>Add Optional Support</legend>

              <label class="cl-option-card">
                <input
                  type="checkbox"
                  name="cl-content-addon"
                  value="5"
                  data-label="Publishing Support"
                >

                <span>
                  <strong>Publishing Support</strong>
                  <small>Add $5 per content piece</small>
                </span>
              </label>

              <label class="cl-option-card">
                <input
                  type="checkbox"
                  name="cl-content-addon"
                  value="5"
                  data-label="Images and Alt Text"
                >

                <span>
                  <strong>Images and Alt Text</strong>
                  <small>Add $5 per content piece</small>
                </span>
              </label>
            </fieldset>
          </div>

          <div class="cl-calculator-includes">
            <h4>Every Content Plan Includes:</h4>

            <div class="cl-calculator-includes-grid">
              <div class="cl-calculator-include">
                <span>✓</span>
                <p>Keyword and Search Intent Focus</p>
              </div>

              <div class="cl-calculator-include">
                <span>✓</span>
                <p>SEO, AEO and GEO Structure</p>
              </div>

              <div class="cl-calculator-include">
                <span>✓</span>
                <p>Meta Title and Description Suggestions</p>
              </div>

              <div class="cl-calculator-include">
                <span>✓</span>
                <p>Clear Headings and Buyer-Focused Copy</p>
              </div>
            </div>
          </div>
        </div>

        <aside class="cl-calculator-summary" aria-live="polite">
          <div class="cl-calculated-price">
            <strong id="cl-monthly-price">$50</strong>
            <span>per month</span>
          </div>

          <p id="cl-calculator-description" class="cl-calculator-description">Based on 5 SEO blog posts with 1,000 words per post.</p>

          <a
            id="cl-calculator-cta"
            class="cl-calculator-cta schedule-meeting-open"
            href="<?= copylume_url('contact') ?>"
          >
            Request This $50 Plan
          </a>

          <div class="cl-selected-plan">
            <h4>Your Selected Plan Includes:</h4>

            <ul>
              <li>
                <span class="cl-summary-arrow">→</span>
                <span id="cl-selected-volume">5 SEO Blog Posts Per Month</span>
              </li>

              <li>
                <span class="cl-summary-arrow">→</span>
                <span id="cl-selected-words">5,000 Total Words</span>
              </li>

              <li>
                <span class="cl-summary-arrow">→</span>
                <span id="cl-selected-rate">$10 Per Content Piece</span>
              </li>

              <li id="cl-selected-addons-row" hidden>
                <span class="cl-summary-arrow">→</span>
                <span id="cl-selected-addons"></span>
              </li>
            </ul>
          </div>

          <p class="cl-calculator-note">This calculator provides an estimate. Large, technical or research-heavy projects may require a custom quote.</p>
        </aside>
      </div>
    </div>
  </section>

  <!-- ================== Included ================== -->
  <section class="cl-section cl-section-white">
    <div class="cl-container">
      <div class="cl-section-head">
        <span class="cl-eyebrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
          What You Get
        </span>
        <h2>Every Piece Supports SEO, AEO and GEO Visibility.</h2>
        <p>copylume writes for people first. We also structure each page so search engines can index the topic, answer engines can extract direct responses and generative engines can understand the entities, services and buyer context.</p>
      </div>

      <div class="cl-grid cl-grid-3 cl-included-grid">
        <?php foreach ($includedItems as $index => $item): ?>
          <article class="cl-card">
            <span class="cl-card-icon">
              <?= $includedIcons[$index] ?>
            </span>
            <h3><?= sanitize($item[0]) ?></h3>
            <p><?= sanitize($item[1]) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================== Process ================== -->
  <section class="cl-section cl-section-soft">
    <div class="cl-container">
      <div class="cl-process-panel">
        <div class="cl-process-copy">
          <span class="cl-eyebrow">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
            Simple Process
          </span>
          <h2>How Your Content Order Works.</h2>
          <p>Send your topic, keyword, target reader and page details. We write the copy, structure it for SEO, AEO and GEO then deliver a polished draft you can review, publish or ask us to upload.</p>
        </div>

        <div class="cl-step-list">
          <?php foreach ($steps as $index => $step): ?>
            <article class="cl-step-card">
              <span class="cl-step-number"><?= sprintf('%02d', $index + 1) ?></span>
              <div>
                <h3><?= sanitize($step[0]) ?></h3>
                <p><?= sanitize($step[1]) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================== CTA ================== -->
  <section class="cl-final-cta-section">
    <div class="cl-container">
      <div class="cl-final-cta">
        <div>
          <span class="cl-final-cta-label">Start Your Content Project</span>
          <h2>Ready for Content That Ranks and Gets Understood by AI?</h2>
          <p>Tell copylume what you sell, who you sell to and which pages you need first. We'll review your site and recommend where to start.</p>
        </div>

        <a class="cl-final-cta-button schedule-meeting-open" href="<?= copylume_url('contact') ?>">
          Book a Free Consultation
          <span aria-hidden="true">→</span>
        </a>
      </div>
    </div>
  </section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  /* Pricing tabs */
  const tabs = document.querySelectorAll('.cl-pricing-tab');
  const panels = document.querySelectorAll('.cl-tab-panel');

  if (tabs.length && panels.length) {
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        const target = tab.getAttribute('data-pricing-tab');

        tabs.forEach(function (item) {
          const active = item === tab;
          item.classList.toggle('is-active', active);
          item.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        panels.forEach(function (panel) {
          const activePanel = panel.getAttribute('data-pricing-panel') === target;
          panel.classList.toggle('is-active', activePanel);
        });
      });
    });
  }

  /* Custom monthly pricing calculator */
  const calculator = document.querySelector('[data-pricing-calculator]');

  if (!calculator) return;

  const contentVolumes = [1, 5, 10, 20, 30, 50, 100];
  const volumeRange = document.getElementById('cl-content-volume');
  const contentTypes = calculator.querySelectorAll('input[name="cl-content-type"]');
  const addOns = calculator.querySelectorAll('input[name="cl-content-addon"]');

  const monthlyPrice = document.getElementById('cl-monthly-price');
  const description = document.getElementById('cl-calculator-description');
  const selectedVolume = document.getElementById('cl-selected-volume');
  const selectedWords = document.getElementById('cl-selected-words');
  const selectedRate = document.getElementById('cl-selected-rate');
  const selectedAddOnsRow = document.getElementById('cl-selected-addons-row');
  const selectedAddOns = document.getElementById('cl-selected-addons');
  const calculatorCta = document.getElementById('cl-calculator-cta');

  function formatNumber(number) {
    return new Intl.NumberFormat('en-US').format(number);
  }

  function getSelectedContentType() {
    return calculator.querySelector('input[name="cl-content-type"]:checked');
  }

  function updateCalculator() {
    const volumeIndex = Number(volumeRange.value);
    const quantity = contentVolumes[volumeIndex];
    const rangeMaximum = Number(volumeRange.max) || 1;
    const rangeMinimum = Number(volumeRange.min) || 0;
    const rangeProgress = ((volumeIndex - rangeMinimum) / (rangeMaximum - rangeMinimum)) * 100;

    volumeRange.style.setProperty('--cl-range-progress', rangeProgress + '%');

    const contentType = getSelectedContentType();

    if (!contentType) return;

    const baseRate = Number(contentType.value);
    const contentLabel = contentType.dataset.label;
    let addOnRate = 0;
    const selectedAddOnLabels = [];

    addOns.forEach(function (addOn) {
      if (!addOn.checked) return;

      addOnRate += Number(addOn.value);
      selectedAddOnLabels.push(addOn.dataset.label);
    });

    const totalRatePerPiece = baseRate + addOnRate;
    const totalPrice = quantity * totalRatePerPiece;
    const totalWords = quantity * 1000;

    monthlyPrice.textContent = '$' + formatNumber(totalPrice);

    description.textContent =
      'Based on ' +
      quantity +
      ' ' +
      contentLabel.toLowerCase() +
      ' with 1,000 words per content piece.';

    selectedVolume.textContent = quantity + ' ' + contentLabel + ' Per Month';
    selectedWords.textContent = formatNumber(totalWords) + ' Total Words';
    selectedRate.textContent = '$' + formatNumber(totalRatePerPiece) + ' Per Content Piece';

    if (selectedAddOnLabels.length) {
      selectedAddOnsRow.hidden = false;
      selectedAddOns.textContent = selectedAddOnLabels.join(' + ');
    } else {
      selectedAddOnsRow.hidden = true;
      selectedAddOns.textContent = '';
    }

    calculatorCta.textContent = 'Request This $' + formatNumber(totalPrice) + ' Plan';
  }

  volumeRange.addEventListener('input', updateCalculator);

  contentTypes.forEach(function (input) {
    input.addEventListener('change', updateCalculator);
  });

  addOns.forEach(function (input) {
    input.addEventListener('change', updateCalculator);
  });

  updateCalculator();
});
</script>

</main>

<?php include 'includes/footer.php'; ob_end_flush(); ?>
