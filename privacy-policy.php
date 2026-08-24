<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/service-data.php';

$siteUrl = rtrim(SITE_URL, '/');
$pageUrl = $siteUrl . "/privacy-policy";
$lastUpdated = "July 10, 2026";

$meta = [
  'title' => "Privacy Policy | copylume",
  'description' => "Read copylume’s privacy policy to understand how we collect, use, store and protect website visitor information, contact form data and communication details.",
  'keywords' => "copylume privacy policy, website privacy policy, contact form data, content writing service privacy policy",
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
    'name' => 'Privacy Policy',
    'description' => $meta['description'],
    'url' => $pageUrl,
    'isPartOf' => ['@id' => $siteUrl . '/#website'],
    'about' => ['@id' => $siteUrl . '/#organization'],
    'breadcrumb' => ['@id' => $pageUrl . '#breadcrumb'],
    'dateModified' => '2026-07-10'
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
        'name' => 'Privacy Policy',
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

.cl-privacy-page,
.cl-privacy-page * {
  box-sizing: border-box;
}

.cl-privacy-page {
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
.cl-privacy-hero {
  position: relative;
  overflow: hidden;
  isolation: isolate;
  padding: 6.5rem 0 5.5rem;
  background:
    radial-gradient(circle at 16% 14%, rgba(16, 185, 129, 0.24) 0%, transparent 28%),
    radial-gradient(circle at 86% 18%, rgba(5, 150, 105, 0.20) 0%, transparent 30%),
    linear-gradient(135deg, #ECFDF5 0%, #F0FDF4 42%, #FFFFFF 100%);
}

.cl-privacy-hero::before {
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

.cl-privacy-hero::after {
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

.cl-privacy-hero-grid {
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

.cl-privacy-hero h1 {
  color: var(--cl-black);
  font-size: clamp(2.7rem, 5.4vw, 4.5rem);
  line-height: 1.02;
  letter-spacing: -0.06em;
  font-weight: 800;
  margin: 0 0 1.2rem;
  max-width: 11ch;
}

.cl-privacy-hero p {
  max-width: 660px;
  margin: 0;
  color: var(--cl-body);
  font-size: 1.08rem;
  line-height: 1.75;
}

.cl-policy-date {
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

.cl-privacy-summary-card {
  background: var(--cl-white);
  border: 1px solid rgba(5,150,105,0.16);
  border-radius: 28px;
  padding: 1.65rem;
  box-shadow: var(--cl-shadow-lg);
}

.cl-privacy-summary-card h2 {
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
.cl-policy-section {
  padding: 5.8rem 0;
  background: var(--cl-white);
}

.cl-policy-intro {
  max-width: 900px;
  margin: 0 auto 2rem;
  padding: 2rem;
  background: var(--cl-soft-bg);
  border: 1px solid #E2DED4;
  border-radius: 26px;
}

.cl-policy-intro h2 {
  color: var(--cl-black);
  font-size: clamp(1.7rem, 3vw, 2.35rem);
  line-height: 1.15;
  letter-spacing: -0.045em;
  font-weight: 800;
  margin: 0 0 0.8rem;
}

.cl-policy-intro p {
  color: var(--cl-body);
  font-size: 1.02rem;
  line-height: 1.75;
  margin: 0;
}

.cl-policy-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1.25rem;
}

.cl-policy-card {
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 24px;
  padding: 1.75rem;
  box-shadow: var(--cl-shadow);
  transition: transform 0.25s var(--cl-ease), border-color 0.25s var(--cl-ease), box-shadow 0.25s var(--cl-ease);
}

.cl-policy-card:hover {
  transform: translateY(-3px);
  border-color: rgba(5,150,105,0.30);
  box-shadow: 0 18px 42px rgba(10,10,11,0.09);
}

.cl-policy-card.wide {
  grid-column: 1 / -1;
}

.cl-policy-card h2 {
  color: var(--cl-black);
  font-size: 1.35rem;
  line-height: 1.2;
  letter-spacing: -0.035em;
  font-weight: 800;
  margin: 0 0 0.75rem;
}

.cl-policy-card p {
  color: var(--cl-body);
  font-size: 0.98rem;
  line-height: 1.72;
  margin: 0 0 0.9rem;
}

.cl-policy-card p:last-child {
  margin-bottom: 0;
}

.cl-policy-card ul {
  margin: 0.9rem 0 0;
  padding-left: 1.1rem;
}

.cl-policy-card li {
  color: var(--cl-body);
  font-size: 0.96rem;
  line-height: 1.65;
  margin-bottom: 0.45rem;
}

.cl-policy-card li::marker {
  color: var(--cl-green);
}

.cl-policy-card a {
  color: var(--cl-green-darker) !important;
  font-weight: 800;
  text-decoration: none;
}

.cl-policy-card a:hover {
  color: var(--cl-green) !important;
  text-decoration: underline;
}

/* CTA contact */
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
  .cl-privacy-hero-grid,
  .cl-policy-grid,
  .cl-contact-card {
    grid-template-columns: 1fr;
  }

  .cl-privacy-hero h1 {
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

  .cl-privacy-hero {
    padding: 4.4rem 0 4rem;
  }

  .cl-privacy-hero h1 {
    font-size: 2.35rem;
  }

  .cl-policy-section {
    padding: 4.2rem 0;
  }

  .cl-policy-intro,
  .cl-policy-card,
  .cl-contact-card {
    padding: 1.35rem;
    border-radius: 20px;
  }
}

/* Final homepage-aligned visual system */
.cl-privacy-page .cl-container {
  width: min(calc(100% - 32px), 1200px);
  max-width: 1200px;
  padding: 0;
}

.cl-privacy-page .cl-privacy-hero {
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

.cl-privacy-page .cl-privacy-hero::before {
  width: 720px;
  height: 720px;
  top: -280px;
  left: -140px;
  background: rgba(5, 150, 105, 0.10);
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58%;
  transform: rotate(-18deg);
}

.cl-privacy-page .cl-privacy-hero::after {
  width: 620px;
  height: 620px;
  right: -180px;
  bottom: -240px;
  background: rgba(16, 185, 129, 0.12);
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56%;
  transform: rotate(24deg);
}

.cl-privacy-page .cl-privacy-hero > .cl-container {
  width: min(calc(100% - 32px), 1200px);
}

.cl-privacy-page .cl-privacy-hero-grid {
  width: 100%;
  align-items: center;
  transform: none;
}

.cl-privacy-page .cl-eyebrow,
.cl-privacy-page .cl-policy-date,
.cl-privacy-page .cl-privacy-summary-card,
.cl-privacy-page .cl-summary-list li,
.cl-privacy-page .cl-policy-intro,
.cl-privacy-page .cl-policy-card,
.cl-privacy-page .cl-contact-card a {
  border-radius: 0 !important;
}

.cl-privacy-page .cl-eyebrow {
  border-color: var(--cl-green);
  background: var(--cl-green-light);
  color: var(--cl-green-dark);
  box-shadow: none;
}

.cl-privacy-page .cl-policy-date {
  background: rgba(255, 255, 255, 0.82);
}

.cl-privacy-page .cl-summary-list li span {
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

.cl-privacy-page .cl-summary-list li span svg {
  width: 38px;
  height: 38px;
  stroke-width: 1.8;
}

.cl-privacy-page .cl-contact-card {
  position: relative;
  display: block;
  grid-column: auto;
  overflow: hidden;
  padding: 5.5rem 0;
  border-radius: 0;
  background: var(--cl-green-darker);
  box-shadow: none;
}

.cl-privacy-page .cl-contact-card::before,
.cl-privacy-page .cl-contact-card::after {
  content: '';
  position: absolute;
  display: block;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.06);
  pointer-events: none;
}

.cl-privacy-page .cl-contact-card::before {
  top: -220px;
  right: -120px;
  width: 520px;
  height: 520px;
}

.cl-privacy-page .cl-contact-card::after {
  bottom: -260px;
  left: -170px;
  width: 600px;
  height: 600px;
}

.cl-privacy-page .cl-contact-card-inner {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) minmax(220px, 0.5fr);
  gap: 3rem;
  align-items: center;
}

.cl-privacy-page .cl-contact-card h2 {
  max-width: 22ch;
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
}

.cl-privacy-page .cl-contact-card p {
  max-width: 46ch;
  margin-top: 1rem;
}

.cl-privacy-page .cl-contact-card a {
  min-height: 54px;
  justify-self: end;
  padding: 0.95rem 1.75rem;
  border: 2px solid var(--cl-white);
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  box-shadow: none;
  transition: all 0.25s var(--cl-ease);
}

.cl-privacy-page .cl-contact-card a:hover,
.cl-privacy-page .cl-contact-card a:focus,
.cl-privacy-page .cl-contact-card a:focus-visible {
  border-color: var(--cl-green-tint);
  background: var(--cl-green-tint);
  color: var(--cl-green-darker) !important;
  box-shadow: none;
  transform: translateY(-2px);
}

@media (max-width: 900px) {
  .cl-privacy-page .cl-privacy-hero-grid,
  .cl-privacy-page .cl-contact-card-inner {
    grid-template-columns: 1fr;
  }

  .cl-privacy-page .cl-privacy-hero-grid {
    gap: 2.5rem;
  }

  .cl-privacy-page .cl-contact-card-inner {
    text-align: center;
  }

  .cl-privacy-page .cl-contact-card h2,
  .cl-privacy-page .cl-contact-card p {
    margin-inline: auto;
  }

  .cl-privacy-page .cl-contact-card a {
    width: 100%;
    max-width: 360px;
    justify-self: center;
  }
}

@media (max-width: 640px) {
  .cl-privacy-page .cl-container,
  .cl-privacy-page .cl-privacy-hero > .cl-container {
    width: min(calc(100% - 28px), 1200px);
  }

  .cl-privacy-page .cl-privacy-hero {
    height: 960px;
    min-height: 960px;
    padding: 0;
  }

  .cl-privacy-page .cl-privacy-hero::before {
    width: 420px;
    height: 420px;
    top: -140px;
    left: -120px;
  }

  .cl-privacy-page .cl-privacy-hero::after {
    width: 360px;
    height: 360px;
    right: -120px;
    bottom: -140px;
  }

  .cl-privacy-page .cl-policy-intro,
  .cl-privacy-page .cl-policy-card {
    border-radius: 0;
  }

  .cl-privacy-page .cl-contact-card {
    padding: 4rem 0;
  }
}

@media (prefers-reduced-motion: reduce) {
  .cl-privacy-page *,
  .cl-privacy-page *::before,
  .cl-privacy-page *::after {
    transition: none !important;
  }
}
</style>

<div class="cl-privacy-page">

  <section class="cl-privacy-hero">
    <div class="cl-container cl-privacy-hero-grid">

      <div>
        <span class="cl-eyebrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
            <path d="m9 12 2 2 4-4"/>
          </svg>
          Legal
        </span>

        <h1>Privacy Policy</h1>
        <p>copylume respects your privacy. This page explains what information we collect through our website, how we use it and how you can contact us about your data.</p>

        <div class="cl-policy-date">Last updated: <?= sanitize($lastUpdated) ?></div>
      </div>

      <aside class="cl-privacy-summary-card">
        <h2>What this policy covers</h2>
        <ul class="cl-summary-list">
          <li>
            <span aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                <path d="M14 2v6h6M8 13h8M8 17h5"/>
              </svg>
            </span>
            Contact form and inquiry information you submit.
          </li>
          <li>
            <span aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/>
              </svg>
            </span>
            Basic website data used for analytics, security and performance.
          </li>
          <li>
            <span aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                <path d="m9 12 2 2 4-4"/>
              </svg>
            </span>
            How copylume uses, stores and protects communication details.
          </li>
          <li>
            <span aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16v16H4z"/>
                <path d="m4 6 8 7 8-7"/>
              </svg>
            </span>
            How you can contact us about privacy questions or data requests.
          </li>
        </ul>
      </aside>

    </div>
  </section>

  <section class="cl-policy-section">
    <div class="cl-container">

      <div class="cl-policy-intro">
        <h2>Clear privacy terms for website visitors and service inquiries.</h2>
        <p>This Privacy Policy applies to information collected through the copylume website, contact forms, email communication and other website-based interactions.</p>
      </div>

      <div class="cl-policy-grid">

        <article class="cl-policy-card">
          <h2>Information we collect</h2>
          <p>copylume may collect personal and business information that you choose to submit through website forms or direct communication.</p>
          <ul>
            <li>Name, email address, phone number or company name.</li>
            <li>Website URL, selected service, project details or message content.</li>
            <li>Information shared when you request a quote, consultation or service information.</li>
            <li>Basic technical data such as browser type, device type, referring page, IP address and website activity data.</li>
          </ul>
        </article>

        <article class="cl-policy-card">
          <h2>How we use information</h2>
          <p>We use submitted information to understand your request, respond to your message and communicate about copylume services.</p>
          <ul>
            <li>Reply to contact form submissions and service inquiries.</li>
            <li>Understand your B2B content, SEO content, AEO, GEO or website copy needs.</li>
            <li>Prepare project recommendations, quotes or follow-up communication.</li>
            <li>Improve website content, user experience and service pages.</li>
            <li>Protect the website from spam, misuse or technical issues.</li>
          </ul>
        </article>

        <article class="cl-policy-card">
          <h2>Contact form data</h2>
          <p>When you submit a form, your details may be stored in the website database, email inbox or connected communication tools.</p>
          <p>We keep this information so we can reply, track inquiries and manage project communication.</p>
        </article>

        <article class="cl-policy-card">
          <h2>Cookies and third-party tools</h2>
          <p>The website may use cookies, analytics, hosting, email, security or form-processing tools.</p>
          <p>These tools may collect limited technical information to keep the website functional, secure and useful.</p>
        </article>

        <article class="cl-policy-card">
          <h2>How we share information</h2>
          <p>copylume does not sell contact form submissions as lead lists. We may share limited information only when needed to operate the website, respond to your inquiry, provide services or comply with legal obligations.</p>
          <ul>
            <li>With service providers that support hosting, email, analytics, forms or security.</li>
            <li>With internal team members who need the information to respond or deliver a service.</li>
            <li>When required by law, regulation, legal process or security needs.</li>
          </ul>
        </article>

        <article class="cl-policy-card">
          <h2>Data retention</h2>
          <p>We keep submitted information only as long as needed for business communication, project records, service delivery, legal compliance or website security.</p>
          <p>You may contact us to request deletion of your inquiry details, unless we need to keep certain information for legitimate business, legal or security reasons.</p>
        </article>

        <article class="cl-policy-card">
          <h2>Security</h2>
          <p>We use reasonable website, hosting and administrative measures to protect submitted information.</p>
          <p>However, no website, email system or online transmission method is completely secure.</p>
        </article>

        <article class="cl-policy-card">
          <h2>Your choices</h2>
          <p>You can contact copylume to ask about the information you submitted, request correction or ask us to delete your contact form details where possible.</p>
          <ul>
            <li>You can avoid submitting optional form fields.</li>
            <li>You can ask us to stop non-essential communication.</li>
            <li>You can disable cookies through your browser settings.</li>
            <li>You can contact us if you want your submitted inquiry removed from our records.</li>
          </ul>
        </article>

        <article class="cl-policy-card">
          <h2>External links</h2>
          <p>This website may link to third-party websites, tools or resources. copylume is not responsible for the privacy practices, content or security of external websites.</p>
        </article>

        <article class="cl-policy-card">
          <h2>Policy updates</h2>
          <p>We may update this Privacy Policy when our website, tools, services or legal requirements change. The latest version will always be available on this page with an updated date.</p>
        </article>

      </div>
    </div>
  </section>

  <section class="cl-contact-card" id="contact">
    <div class="cl-container cl-contact-card-inner">
      <div>
        <h2>Have a privacy question?</h2>
        <p>For privacy questions, data requests or concerns about how your information is handled, contact copylume by email.</p>
      </div>
      <a href="mailto:copylume@gmail.com">copylume@gmail.com</a>
    </div>
  </section>

</div>



<!-- ================== Shared Copylume Hero Spacing + Continuous Surface ================== -->
<style>
/* Match the approved pricing/contact header-to-title spacing */
.cl-privacy-page {
  background: #F3F5F7 !important;
}

.cl-privacy-page .cl-privacy-hero {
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

/* Keep the hero and policy content on one uninterrupted surface */
.cl-privacy-page .cl-policy-section {
  margin-top: 0 !important;
  padding-top: 3.75rem !important;
  background: #F3F5F7 !important;
  border-top: 0 !important;
  border-bottom: 0 !important;
}

/* Remove old decorative hero shapes and hidden separators */
.cl-privacy-page .cl-privacy-hero::before,
.cl-privacy-page .cl-privacy-hero::after {
  display: none !important;
}

/* Preserve the existing two-column hero content inside the shared 1200px layout */
.cl-privacy-page .cl-privacy-hero-grid {
  width: 100% !important;
  max-width: 1200px !important;
  margin: 0 auto !important;
  transform: none !important;
}

@media (max-width: 700px) {
  .cl-privacy-page .cl-privacy-hero {
    padding: 4.75rem 0 1.5rem !important;
  }

  .cl-privacy-page .cl-policy-section {
    padding-top: 3rem !important;
  }
}
</style>

<?php include 'includes/footer.php'; ob_end_flush(); ?>
