<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/service-data.php';

$siteUrl = rtrim(SITE_URL, '/');
$pageUrl = $siteUrl . "/disclaimer";
// Keep legal freshness explicit. File upload timestamps are not editorial dates.
$updated = 'August 2026';
$dateModified = '2026-08-15';

$meta = [
  'title' => "Disclaimer | copylume",
  'description' => "Read copylume’s disclaimer about website content, service information, third-party links, SEO results, AI answer visibility and general business communication.",
  'keywords' => "copylume disclaimer, website disclaimer, SEO disclaimer, content writing disclaimer, service disclaimer",
  'url' => $pageUrl,
  'canonical' => $pageUrl,
  'robots' => 'index, follow',
  'og_type' => 'website'
];

$schema_markup = json_encode([
  [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    '@id' => $pageUrl . '#webpage',
    'name' => 'Disclaimer',
    'description' => $meta['description'],
    'url' => $pageUrl,
    'isPartOf' => ['@id' => $siteUrl . '/#website'],
    'about' => ['@id' => $siteUrl . '/#organization'],
    'breadcrumb' => ['@id' => $pageUrl . '#breadcrumb'],
    'dateModified' => $dateModified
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
        'name' => 'Disclaimer',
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
  --cl-gray-50: #F9FAFB;
  --cl-gray-100: #F3F4F6;
  --cl-border: #E5E7EB;
  --cl-soft-bg: #F7F6F1;
  --cl-shadow: 0 10px 30px rgba(10, 10, 11, 0.06);
  --cl-shadow-lg: 0 22px 55px rgba(10, 10, 11, 0.10);
  --cl-ease: cubic-bezier(0.2, 0.8, 0.2, 1);
}

.cl-disclaimer-page,
.cl-disclaimer-page * {
  box-sizing: border-box;
}

.cl-disclaimer-page {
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
.cl-disclaimer-hero {
  position: relative;
  overflow: hidden;
  isolation: isolate;
  padding: 6.5rem 0 5.5rem;
  background:
    radial-gradient(circle at 16% 14%, rgba(16, 185, 129, 0.24) 0%, transparent 28%),
    radial-gradient(circle at 86% 18%, rgba(5, 150, 105, 0.20) 0%, transparent 30%),
    linear-gradient(135deg, #ECFDF5 0%, #F0FDF4 42%, #FFFFFF 100%);
}

.cl-disclaimer-hero::before {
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

.cl-disclaimer-hero::after {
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

.cl-disclaimer-hero-grid {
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

.cl-disclaimer-hero h1 {
  color: var(--cl-black);
  font-size: clamp(2.7rem, 5.4vw, 4.5rem);
  line-height: 1.02;
  letter-spacing: -0.06em;
  font-weight: 800;
  margin: 0 0 1.2rem;
  max-width: 11ch;
}

.cl-disclaimer-hero p {
  max-width: 680px;
  margin: 0;
  color: var(--cl-body);
  font-size: 1.08rem;
  line-height: 1.75;
}

.cl-disclaimer-date {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  margin-top: 1.6rem;
  padding: 0.72rem 1rem;
  background: rgba(255,255,255,0.82);
  border: 1px solid rgba(5,150,105,0.18);
  border-radius: 999px;
  color: var(--cl-green-darker);
  font-size: 0.9rem;
  font-weight: 800;
}

.cl-disclaimer-summary-card {
  background: var(--cl-white);
  border: 1px solid rgba(5,150,105,0.16);
  border-radius: 28px;
  padding: 1.65rem;
  box-shadow: var(--cl-shadow-lg);
}

.cl-disclaimer-summary-card h2 {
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

/* Content */
.cl-disclaimer-section {
  padding: 5.8rem 0;
  background: var(--cl-white);
}

.cl-disclaimer-intro {
  max-width: 900px;
  margin: 0 auto 2rem;
  padding: 2rem;
  background: var(--cl-soft-bg);
  border: 1px solid #E2DED4;
  border-radius: 26px;
}

.cl-disclaimer-intro h2 {
  color: var(--cl-black);
  font-size: clamp(1.7rem, 3vw, 2.35rem);
  line-height: 1.15;
  letter-spacing: -0.045em;
  font-weight: 800;
  margin: 0 0 0.8rem;
}

.cl-disclaimer-intro p {
  color: var(--cl-body);
  font-size: 1.02rem;
  line-height: 1.75;
  margin: 0;
}

.cl-disclaimer-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1.25rem;
}

.cl-disclaimer-card {
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 24px;
  padding: 1.75rem;
  box-shadow: var(--cl-shadow);
  transition: transform 0.25s var(--cl-ease), border-color 0.25s var(--cl-ease), box-shadow 0.25s var(--cl-ease);
}

.cl-disclaimer-card:hover {
  transform: translateY(-3px);
  border-color: rgba(5,150,105,0.30);
  box-shadow: 0 18px 42px rgba(10,10,11,0.09);
}

.cl-disclaimer-card h2 {
  color: var(--cl-black);
  font-size: 1.35rem;
  line-height: 1.2;
  letter-spacing: -0.035em;
  font-weight: 800;
  margin: 0 0 0.75rem;
}

.cl-disclaimer-card p {
  color: var(--cl-body);
  font-size: 0.98rem;
  line-height: 1.72;
  margin: 0 0 0.9rem;
}

.cl-disclaimer-card p:last-child {
  margin-bottom: 0;
}

.cl-disclaimer-card ul {
  margin: 0.9rem 0 0;
  padding-left: 1.1rem;
}

.cl-disclaimer-card li {
  color: var(--cl-body);
  font-size: 0.96rem;
  line-height: 1.65;
  margin-bottom: 0.45rem;
}

.cl-disclaimer-card li::marker {
  color: var(--cl-green);
}

.cl-disclaimer-card a {
  color: var(--cl-green-darker) !important;
  font-weight: 800;
  text-decoration: none;
}

.cl-disclaimer-card a:hover {
  color: var(--cl-green) !important;
  text-decoration: underline;
}

/* Contact */
.cl-contact-card {
  grid-column: 1 / -1;
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 1.5rem;
  align-items: center;
  padding: 2rem;
  background: var(--cl-green-darker);
  border-radius: 26px;
  box-shadow: var(--cl-shadow-lg);
}

.cl-contact-card h2 {
  color: var(--cl-white);
  font-size: clamp(1.55rem, 2.8vw, 2rem);
  line-height: 1.15;
  letter-spacing: -0.04em;
  font-weight: 800;
  margin: 0 0 0.5rem;
}

.cl-contact-card p {
  color: rgba(255,255,255,0.84);
  line-height: 1.7;
  margin: 0;
}

.cl-contact-card a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 48px;
  padding: 0.9rem 1.25rem;
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  border-radius: 999px;
  font-size: 0.94rem;
  font-weight: 800;
  text-decoration: none !important;
  white-space: nowrap;
}

.cl-contact-card a:hover {
  background: var(--cl-green-tint);
  transform: translateY(-2px);
}

@media (max-width: 900px) {
  .cl-disclaimer-hero-grid,
  .cl-disclaimer-grid,
  .cl-contact-card {
    grid-template-columns: 1fr;
  }

  .cl-disclaimer-hero h1 {
    max-width: 100%;
  }

  .cl-contact-card a {
    width: 100%;
  }
}

@media (max-width: 640px) {
  .cl-container {
    padding: 0 1.25rem;
  }

  .cl-disclaimer-hero {
    padding: 4.4rem 0 4rem;
  }

  .cl-disclaimer-hero h1 {
    font-size: 2.35rem;
  }

  .cl-disclaimer-section {
    padding: 4.2rem 0;
  }

  .cl-disclaimer-intro,
  .cl-disclaimer-card,
  .cl-contact-card {
    padding: 1.35rem;
    border-radius: 20px;
  }
}

/* Final homepage-aligned visual system */
.cl-disclaimer-page .cl-container {
  width: min(calc(100% - 32px), 1200px);
  max-width: 1200px;
  padding: 0;
}

.cl-disclaimer-page .cl-disclaimer-hero {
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

.cl-disclaimer-page .cl-disclaimer-hero::before {
  width: 720px;
  height: 720px;
  top: -280px;
  left: -140px;
  background: rgba(5, 150, 105, 0.10);
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58%;
  transform: rotate(-18deg);
}

.cl-disclaimer-page .cl-disclaimer-hero::after {
  width: 620px;
  height: 620px;
  right: -180px;
  bottom: -240px;
  background: rgba(16, 185, 129, 0.12);
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56%;
  transform: rotate(24deg);
}

.cl-disclaimer-page .cl-disclaimer-hero > .cl-container {
  width: min(calc(100% - 32px), 1200px);
}

.cl-disclaimer-page .cl-disclaimer-hero-grid {
  width: 100%;
  align-items: center;
  transform: none;
}

.cl-disclaimer-page .cl-eyebrow,
.cl-disclaimer-page .cl-disclaimer-date,
.cl-disclaimer-page .cl-disclaimer-summary-card,
.cl-disclaimer-page .cl-summary-list li,
.cl-disclaimer-page .cl-disclaimer-intro,
.cl-disclaimer-page .cl-disclaimer-card,
.cl-disclaimer-page .cl-contact-card a {
  border-radius: 0 !important;
}

.cl-disclaimer-page .cl-eyebrow {
  border-color: var(--cl-green);
  background: var(--cl-green-light);
  color: var(--cl-green-dark);
  box-shadow: none;
}

.cl-disclaimer-page .cl-disclaimer-date {
  background: rgba(255, 255, 255, 0.82);
}

.cl-disclaimer-page .cl-summary-list li span {
  width: 44px;
  height: 44px;
  flex: 0 0 44px;
  align-items: center;
  justify-content: flex-start;
  border-radius: 0;
  background: transparent;
  color: #35B455;
  font-size: 0;
}

.cl-disclaimer-page .cl-summary-list li span svg {
  width: 38px;
  height: 38px;
  stroke-width: 1.8;
}

.cl-disclaimer-page .cl-contact-card {
  position: relative;
  display: block;
  grid-column: auto;
  overflow: hidden;
  padding: 5.5rem 0;
  border-radius: 0;
  background: var(--cl-green-darker);
  box-shadow: none;
}

.cl-disclaimer-page .cl-contact-card::before,
.cl-disclaimer-page .cl-contact-card::after {
  content: '';
  position: absolute;
  display: block;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.06);
  pointer-events: none;
}

.cl-disclaimer-page .cl-contact-card::before {
  top: -220px;
  right: -120px;
  width: 520px;
  height: 520px;
}

.cl-disclaimer-page .cl-contact-card::after {
  bottom: -260px;
  left: -170px;
  width: 600px;
  height: 600px;
}

.cl-disclaimer-page .cl-contact-card-inner {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) minmax(220px, 0.5fr);
  gap: 3rem;
  align-items: center;
}

.cl-disclaimer-page .cl-contact-card h2 {
  max-width: 22ch;
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
}

.cl-disclaimer-page .cl-contact-card p {
  max-width: 46ch;
  margin-top: 1rem;
}

.cl-disclaimer-page .cl-contact-card a {
  min-height: 54px;
  justify-self: end;
  padding: 0.95rem 1.75rem;
  border: 2px solid var(--cl-white);
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  box-shadow: none;
  transition: all 0.25s var(--cl-ease);
}

.cl-disclaimer-page .cl-contact-card a:hover,
.cl-disclaimer-page .cl-contact-card a:focus,
.cl-disclaimer-page .cl-contact-card a:focus-visible {
  border-color: var(--cl-green-tint);
  background: var(--cl-green-tint);
  color: var(--cl-green-darker) !important;
  box-shadow: none;
  transform: translateY(-2px);
}

@media (max-width: 900px) {
  .cl-disclaimer-page .cl-disclaimer-hero-grid,
  .cl-disclaimer-page .cl-contact-card-inner {
    grid-template-columns: 1fr;
  }

  .cl-disclaimer-page .cl-disclaimer-hero-grid {
    gap: 2.5rem;
  }

  .cl-disclaimer-page .cl-contact-card-inner {
    text-align: center;
  }

  .cl-disclaimer-page .cl-contact-card h2,
  .cl-disclaimer-page .cl-contact-card p {
    margin-inline: auto;
  }

  .cl-disclaimer-page .cl-contact-card a {
    width: 100%;
    max-width: 360px;
    justify-self: center;
  }
}

@media (max-width: 640px) {
  .cl-disclaimer-page .cl-container,
  .cl-disclaimer-page .cl-disclaimer-hero > .cl-container {
    width: min(calc(100% - 28px), 1200px);
  }

  .cl-disclaimer-page .cl-disclaimer-hero {
    height: 960px;
    min-height: 960px;
    padding: 0;
  }

  .cl-disclaimer-page .cl-disclaimer-hero::before {
    width: 420px;
    height: 420px;
    top: -140px;
    left: -120px;
  }

  .cl-disclaimer-page .cl-disclaimer-hero::after {
    width: 360px;
    height: 360px;
    right: -120px;
    bottom: -140px;
  }

  .cl-disclaimer-page .cl-disclaimer-intro,
  .cl-disclaimer-page .cl-disclaimer-card {
    border-radius: 0;
  }

  .cl-disclaimer-page .cl-contact-card {
    padding: 4rem 0;
  }
}

@media (prefers-reduced-motion: reduce) {
  .cl-disclaimer-page *,
  .cl-disclaimer-page *::before,
  .cl-disclaimer-page *::after {
    transition: none !important;
  }
}
</style>

<div class="cl-disclaimer-page">

  <section class="cl-disclaimer-hero">
    <div class="cl-container cl-disclaimer-hero-grid">

      <div>
        <span class="cl-eyebrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 8v4"/>
            <path d="M12 16h.01"/>
          </svg>
          Legal
        </span>

        <h1>Disclaimer</h1>
        <p>This disclaimer explains how to interpret the information published on the <?= sanitize(SITE_NAME) ?> website, including service details, marketing claims, third-party links and general business content.</p>

        <div class="cl-disclaimer-date">Last updated: <?= sanitize($updated) ?></div>
      </div>

      <aside class="cl-disclaimer-summary-card">
        <h2>What this disclaimer covers</h2>
        <ul class="cl-summary-list">
          <li>
            <span aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>
              </svg>
            </span>
            Website content is general business information.
          </li>
          <li>
            <span aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>
              </svg>
            </span>
            Service details depend on each project agreement.
          </li>
          <li>
            <span aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>
              </svg>
            </span>
            SEO, traffic, rankings and sales outcomes are not guaranteed.
          </li>
          <li>
            <span aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 13a5 5 0 0 0 7.5.5l2-2a5 5 0 0 0-7-7l-1.1 1.1"/><path d="M14 11a5 5 0 0 0-7.5-.5l-2 2a5 5 0 0 0 7 7l1.1-1.1"/>
              </svg>
            </span>
            Third-party websites and tools follow their own policies.
          </li>
        </ul>
      </aside>

    </div>
  </section>

  <section class="cl-disclaimer-section">
    <div class="cl-container">

      <div class="cl-disclaimer-intro">
        <h2>General information for website visitors and service buyers.</h2>
        <p>The information on this website is published in good faith for general business, B2B content writing, SEO content, AEO and GEO content service awareness.</p>
      </div>

      <div class="cl-disclaimer-grid">

        <article class="cl-disclaimer-card">
          <h2>General information only</h2>
          <p>The content on this website is for general information. It should not be treated as legal, financial, tax, technical or professional advice for your specific situation.</p>
          <p>You should seek qualified professional advice before making decisions that require legal, financial or specialized technical guidance.</p>
        </article>

        <article class="cl-disclaimer-card">
          <h2>Service information</h2>
          <p>copylume describes B2B content writing, SEO content, AEO, GEO, content strategy and related processes in good faith.</p>
          <p>Final scope, deliverables, timeline, pricing and responsibilities depend on the separate agreement, proposal, quote or invoice between copylume and the client.</p>
        </article>

        <article class="cl-disclaimer-card">
          <h2>No guaranteed results</h2>
          <p>copylume does not guarantee specific rankings, traffic growth, AI answer visibility, conversions, leads, revenue or sales outcomes.</p>
          <p>Performance depends on many factors, including competition, website authority, technical SEO, budget, content quality, publishing consistency, market demand and third-party platform changes.</p>
        </article>

        <article class="cl-disclaimer-card">
          <h2>SEO and AI visibility disclaimer</h2>
          <p>SEO, AEO and GEO recommendations are based on current best practices, research, experience and available tools.</p>
          <p>Search engines and AI answer platforms can change how they crawl, rank, summarize or display content. copylume cannot control those third-party systems.</p>
        </article>

        <article class="cl-disclaimer-card">
          <h2>Third-party links</h2>
          <p>This website may include links to third-party websites, tools, platforms or resources. These links are provided for convenience and context.</p>
          <p>copylume does not control third-party content, updates, privacy policies, security practices, pricing or service availability.</p>
        </article>

        <article class="cl-disclaimer-card">
          <h2>Third-party tools and platforms</h2>
          <p>Our services may involve platforms such as CMS tools, hosting services, analytics tools, SEO software, plugins, APIs, email systems or app stores.</p>
          <p>copylume is not responsible for downtime, policy changes, account restrictions, data loss, pricing changes or performance issues caused by third-party tools.</p>
        </article>

        <article class="cl-disclaimer-card">
          <h2>Examples and portfolio work</h2>
          <p>Case studies, examples, portfolio links or sample results are shared to show the type of work copylume can support.</p>
          <p>Past examples do not guarantee the same outcome for every client, website, market or campaign.</p>
        </article>

        <article class="cl-disclaimer-card">
          <h2>Website accuracy</h2>
          <p>We try to keep the website accurate and updated. However, service descriptions, prices, timelines, examples or information may change without notice.</p>
          <p>copylume does not promise that every page will always be complete, current or error-free.</p>
        </article>

        <article class="cl-disclaimer-card">
          <h2>Limitation of responsibility</h2>
          <p>To the extent permitted by law, copylume is not responsible for losses caused by reliance on general website information, third-party platforms, search engine changes or external website content.</p>
          <p>Any formal client responsibility, delivery obligation or project liability must be confirmed in the relevant project agreement.</p>
        </article>

        <article class="cl-disclaimer-card">
          <h2>Policy updates</h2>
          <p>copylume may update this disclaimer when website content, services, tools, business processes or legal requirements change.</p>
          <p>The latest version will be posted on this page with the updated date.</p>
        </article>

      </div>
    </div>
  </section>

  <section class="cl-contact-card" id="contact">
    <div class="cl-container cl-contact-card-inner">
      <div>
        <h2>Have a question about this disclaimer?</h2>
        <p>Contact copylume if you need clarification about website information, service claims or project-specific terms.</p>
      </div>
      <a href="mailto:contact@copylume.com">contact@copylume.com</a>
    </div>
  </section>

</div>



<!-- ================== Shared Copylume Hero Spacing + Continuous Surface ================== -->
<style>
/* Match the approved pricing/contact header-to-title spacing */
.cl-disclaimer-page {
  background: #F3F5F7 !important;
}

.cl-disclaimer-page .cl-disclaimer-hero {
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

/* Keep the hero and disclaimer content on one uninterrupted surface */
.cl-disclaimer-page .cl-disclaimer-section {
  margin-top: 0 !important;
  padding-top: 3.75rem !important;
  background: #F3F5F7 !important;
  border-top: 0 !important;
  border-bottom: 0 !important;
}

/* Remove old decorative hero shapes and hidden separators */
.cl-disclaimer-page .cl-disclaimer-hero::before,
.cl-disclaimer-page .cl-disclaimer-hero::after {
  display: none !important;
}

/* Preserve the existing two-column hero content while using the shared 1200px layout */
.cl-disclaimer-page .cl-disclaimer-hero-grid {
  width: 100% !important;
  max-width: 1200px !important;
  margin: 0 auto !important;
  transform: none !important;
}

@media (max-width: 700px) {
  .cl-disclaimer-page .cl-disclaimer-hero {
    padding: 4.75rem 0 1.5rem !important;
  }

  .cl-disclaimer-page .cl-disclaimer-section {
    padding-top: 3rem !important;
  }
}
</style>

<?php include 'includes/footer.php'; ob_end_flush(); ?>
