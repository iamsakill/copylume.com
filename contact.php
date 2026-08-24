<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/service-data.php';

$meta = [
  'title' => 'Contact copylume | B2B Content Writing Service',
  'description' => 'Contact copylume for SEO, AEO and GEO-ready B2B content writing for SaaS, technology, cybersecurity, FinTech, healthcare and IT service companies.',
  'keywords' => 'contact copylume, B2B content writing service, SEO content writing, AEO content, GEO content',
  'url' => SITE_URL . '/contact',
  'canonical' => SITE_URL . '/contact'
];


$contactSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'ContactPage',
  'name' => 'Contact copylume',
  'url' => SITE_URL . '/contact',
  'description' => 'Contact copylume for B2B content writing, SEO blogs, service pages, website copy, AEO content and GEO-friendly content.'
];

$orgSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'Organization',
  '@id' => SITE_URL . '/#organization',
  'name' => 'copylume',
  'url' => SITE_URL . '/',
  'email' => 'contact@copylume.com'
];

$schema_markup = json_encode([$contactSchema, $orgSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$contactSteps = [
  ['01', 'Share Your Details', 'Send your website, service, content type, target buyers and the pages you want written.'],
  ['02', 'We Review the Need', 'copylume checks your offer, search intent, page goal and the structure your content needs.'],
  ['03', 'You Get a Clear Direction', 'We suggest the right content type, word count, pricing and next steps before writing starts.'],
];

$contactCards = [
  ['Fast Content Brief', 'Tell us the page type, keyword and goal. We will understand the project faster with clear context.'],
  ['SEO-Ready Planning', 'We can help plan headings, page structure, answer-first sections and buyer-focused content flow.'],
  ['Simple Pricing', 'Blogs start at $10 per 1,000 words. Service and website pages start at $15 per 1,000 words.'],
];

$contactCardIcons = [
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4M8 11h6M11 8v6"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12V8H6a2 2 0 0 1 0-4h12v4"/><path d="M4 6v12a2 2 0 0 0 2 2h14v-4"/><path d="M16 12h6v4h-6a2 2 0 0 1 0-4z"/></svg>',
];

include 'includes/header.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

:root {
  --cl-green: #059669;
  --cl-green-dark: #047857;
  --cl-green-darker: #065F46;
  --cl-green-light: #D1FAE5;
  --cl-green-ultra: #ECFDF5;
  --cl-green-tint: #F0FDF4;
  --cl-black: #111827;
  --cl-body: #4B5563;
  --cl-muted: #6B7280;
  --cl-white: #FFFFFF;
  --cl-gray-50: #F8FAFC;
  --cl-border: #E5E7EB;
  --cl-border-soft: #DDE3EA;
  --cl-shadow-soft: 0 10px 30px rgba(17, 24, 39, 0.06);
  --cl-shadow-card: 0 16px 40px rgba(17, 24, 39, 0.08);
  --cl-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  --cl-ease: cubic-bezier(0.2, 0.8, 0.2, 1);
}

.cl-contact-page,
.cl-contact-page * {
  box-sizing: border-box;
  font-family: var(--cl-font) !important;
}

.cl-contact-page {
  color: var(--cl-body);
  background: var(--cl-white);
}

.cl-contact-page h1,
.cl-contact-page h2,
.cl-contact-page h3,
.cl-contact-page h4 {
  margin: 0;
  color: var(--cl-black);
  line-height: 1.1;
  letter-spacing: -0.04em;
}

.cl-container {
  width: min(100% - 32px, 1180px);
  margin: 0 auto;
}

.cl-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.55rem;
  padding: 0.95rem 1.5rem;
  border: 2px solid transparent;
  border-radius: 0;
  text-decoration: none !important;
  font-size: 0.95rem;
  font-weight: 800;
  line-height: 1;
  transition: all .2s var(--cl-ease);
  cursor: pointer;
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
  transform: translateY(-2px);
}

.cl-btn-secondary {
  color: var(--cl-black) !important;
  background: var(--cl-white);
  border-color: var(--cl-black);
}

.cl-btn-secondary:hover,
.cl-btn-secondary:focus,
.cl-btn-secondary:focus-visible {
  color: var(--cl-white) !important;
  background: var(--cl-black);
  border-color: var(--cl-black);
  transform: translateY(-2px);
}

.cl-section {
  padding: 5rem 0;
}

.cl-section-white {
  background: var(--cl-white);
}

.cl-section-soft {
  background: var(--cl-gray-50);
}

.cl-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  margin-bottom: 1rem;
  color: var(--cl-green-darker);
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.cl-eyebrow::before {
  content: '';
  width: 18px;
  height: 2px;
  background: var(--cl-green);
}

.cl-section-head {
  max-width: 760px;
  margin: 0 auto 3rem;
  text-align: center;
}

.cl-section-head.align-left {
  margin: 0 0 1.5rem;
  text-align: left;
}

.cl-section-head h1,
.cl-section-head h2 {
  font-size: clamp(2rem, 4.2vw, 3.25rem);
  font-weight: 800;
}

.cl-section-head h2 {
  font-size: clamp(1.9rem, 3.4vw, 2.65rem);
}

.cl-section-head p,
.cl-lead {
  margin: 1rem auto 0;
  max-width: 56ch;
  color: var(--cl-body);
  font-size: 1rem;
  line-height: 1.7;
}

/* Full-Width Contact Intro Copy */
.cl-contact-intro .cl-section-head {
  max-width: 1100px;
}

.cl-contact-intro .cl-section-head p {
  width: 100%;
  max-width: 900px;
  margin-left: auto;
  margin-right: auto;
}

/* Top Contact Section */
.cl-contact-intro {
  padding: 4.75rem 0 5rem;
  background: var(--cl-white);
}

.cl-contact-panel {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(320px, 0.9fr);
  gap: 2rem;
  max-width: 1100px;
  margin: 0 auto;
  padding: 2rem;
  border: 1px solid var(--cl-border-soft);
  background: var(--cl-white);
  box-shadow: var(--cl-shadow-soft);
}

.cl-form-panel {
  padding-right: 1rem;
}

.cl-side-panel {
  padding-left: 1rem;
  border-left: 1px solid var(--cl-border);
}

.cl-form {
  display: grid;
  gap: 1rem;
}

.cl-field {
  display: grid;
  gap: 0.4rem;
}

.cl-field label,
.cl-agreement {
  color: var(--cl-black);
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  text-transform: uppercase;
}

.cl-form input,
.cl-form select,
.cl-form textarea {
  width: 100%;
  min-height: 54px;
  padding: 0 1rem;
  border: 1px solid var(--cl-border);
  background: #fff;
  color: var(--cl-black);
  border-radius: 0;
  font-size: 0.95rem;
  outline: none;
  transition: border-color .2s var(--cl-ease), box-shadow .2s var(--cl-ease);
}

.cl-form textarea {
  min-height: 140px;
  padding-top: 1rem;
  resize: vertical;
}

.cl-form input:focus,
.cl-form select:focus,
.cl-form textarea:focus {
  border-color: var(--cl-green);
  box-shadow: 0 0 0 4px rgba(5, 150, 105, .12);
}

.cl-checkbox-row {
  display: flex;
  align-items: flex-start;
  gap: 0.65rem;
  margin-top: 0.25rem;
}

.cl-checkbox-row input[type="checkbox"] {
  width: 16px;
  height: 16px;
  min-height: 16px;
  margin-top: 0.12rem;
  accent-color: var(--cl-green);
}

.cl-checkbox-row span {
  color: var(--cl-muted);
  font-size: 0.84rem;
  line-height: 1.6;
}

.cl-checkbox-row a {
  color: var(--cl-green-darker);
  text-decoration: underline;
}

.cl-form button {
  width: 100%;
  min-height: 56px;
  margin-top: 0.2rem;
}

.cl-form button svg,
.cl-direct-link svg,
.cl-mini-contact svg,
.cl-list-check svg,
.cl-final-cta-button svg {
  width: 17px;
  height: 17px;
  stroke-width: 2.4;
}

.cl-side-title {
  margin: 0 0 1rem;
  font-size: 1.15rem;
  font-weight: 800;
}

.cl-service-list {
  display: grid;
  gap: 0.95rem;
  margin: 0;
  padding: 0;
  list-style: none;
}

.cl-service-list li {
  display: flex;
  align-items: flex-start;
  gap: 0.65rem;
  color: var(--cl-body);
  font-size: 0.92rem;
  line-height: 1.6;
}

.cl-list-check {
  width: 18px;
  height: 18px;
  flex: 0 0 18px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: var(--cl-green);
  margin-top: 0.1rem;
}

.cl-divider {
  height: 1px;
  margin: 1.5rem 0;
  background: var(--cl-border);
}

.cl-side-block h4,
.cl-contact-via h4 {
  margin: 0 0 0.9rem;
  font-size: 1rem;
  font-weight: 800;
}

.cl-side-block p {
  margin: 0;
  color: var(--cl-body);
  font-size: 0.93rem;
  line-height: 1.65;
}

.cl-contact-via {
  margin-top: 1.5rem;
}

.cl-contact-via-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0.8rem;
}

.cl-mini-contact,
.cl-direct-link {
  display: inline-flex;
  align-items: center;
  gap: 0.65rem;
  min-height: 52px;
  padding: 0.9rem 1rem;
  border: 1px solid var(--cl-border);
  text-decoration: none;
  color: var(--cl-black);
  background: var(--cl-white);
  transition: all .2s var(--cl-ease);
}

.cl-mini-contact:hover,
.cl-direct-link:hover {
  border-color: rgba(5, 150, 105, 0.4);
  box-shadow: var(--cl-shadow-soft);
  transform: translateY(-2px);
}

.cl-mini-contact .icon,
.cl-direct-link .icon {
  width: 34px;
  height: 34px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
}

.cl-mini-contact span,
.cl-direct-link span {
  display: block;
  font-size: 0.84rem;
  line-height: 1.45;
}

.cl-mini-contact strong,
.cl-direct-link strong {
  display: block;
  margin-bottom: 0.15rem;
  font-size: 0.88rem;
}

/* Shared cards */
.cl-grid {
  display: grid;
  gap: 1.35rem;
}

.cl-grid-3 {
  grid-template-columns: repeat(3, minmax(0, 1fr));
}

.cl-card,
.cl-step-card {
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 0;
  box-shadow: var(--cl-shadow-soft);
}

.cl-card,
.cl-step-card {
  padding: 1.65rem;
  transition: all .25s var(--cl-ease);
}

.cl-card:hover,
.cl-step-card:hover {
  transform: translateY(-3px);
  border-color: rgba(5, 150, 105, 0.32);
  box-shadow: var(--cl-shadow-card);
}

.cl-card-icon {
  width: 48px;
  height: 48px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.05rem;
  color: #35B455;
}

.cl-card-icon svg {
  width: 40px;
  height: 40px;
  stroke-width: 1.8;
}

.cl-card h3,
.cl-step-card h3 {
  margin: 0 0 0.7rem;
  font-size: 1.18rem;
  font-weight: 800;
}

.cl-card p,
.cl-step-card p {
  margin: 0;
  color: var(--cl-body);
  font-size: 0.95rem;
  line-height: 1.65;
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


/* Final CTA */
.cl-final-cta-section {
  position: relative;
  overflow: hidden;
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
  color: var(--cl-white);
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
  font-weight: 700;
  letter-spacing: -0.035em;
}

.cl-final-cta p {
  max-width: 46ch;
  margin: 1rem 0 0;
  color: rgba(255,255,255,0.86);
  font-size: 1rem;
  line-height: 1.7;
}

.cl-final-cta-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.55rem;
  justify-self: end;
  min-height: 54px;
  padding: 0.95rem 1.75rem;
  border: 2px solid var(--cl-white);
  border-radius: 0;
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  text-decoration: none !important;
  font-size: 0.95rem;
  font-weight: 700;
  transition: all .25s var(--cl-ease);
}

.cl-final-cta-button:hover,
.cl-final-cta-button:focus,
.cl-final-cta-button:focus-visible {
  background: var(--cl-green-tint);
  border-color: var(--cl-green-tint);
  transform: translateY(-2px);
}

@media (max-width: 980px) {
  .cl-contact-panel,
  .cl-final-cta {
    grid-template-columns: 1fr;
  }

  .cl-form-panel,
  .cl-side-panel {
    padding: 0;
  }

  .cl-side-panel {
    border-left: 0;
    border-top: 1px solid var(--cl-border);
    padding-top: 1.5rem;
  }

  .cl-grid-3 {
    grid-template-columns: 1fr;
  }

  .cl-final-cta {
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
    width: min(100% - 28px, 1180px);
  }

  .cl-section,
  .cl-contact-intro {
    padding: 4rem 0;
  }

  .cl-contact-panel,
  .cl-card,
  .cl-step-card {
    padding: 1.35rem;
  }

  .cl-contact-via-grid {
    grid-template-columns: 1fr;
  }

  .cl-step-card {
    grid-template-columns: 1fr;
  }

  .cl-final-cta-section {
    padding: 4.25rem 0;
  }

  .cl-final-cta-button {
    width: 100%;
    text-align: center;
  }
}




/* ================== Contact Hero — Exact Pricing Page Match ================== */
.cl-contact-hero {
  display: block;
  /* Pricing page has 65px more space between the menu and title. */
  padding: 10.25rem 0 1.9rem;
  background: linear-gradient(180deg, #F3F5F7 0%, #EEF2F5 100%);
  border-bottom: 0;
}

.cl-contact-hero-inner {
  max-width: 700px;
  margin: 0 auto;
  text-align: center;
}

.cl-contact-hero h1 {
  max-width: none;
  margin: 0 auto 1.2rem;
  color: var(--cl-black);
  font-size: clamp(3.2rem, 5.8vw, 4.6rem);
  line-height: 0.98;
  letter-spacing: -0.055em;
  font-weight: 800;
  text-align: center;
}

.cl-contact-hero p {
  width: 100%;
  max-width: 700px;
  margin: 0 auto;
  color: #334155;
  font-size: 1rem;
  line-height: 1.65;
  text-align: center;
}

/* Continue the pricing-page background behind the contact form */
.cl-contact-form-section {
  padding-top: 0;
  padding-bottom: 5rem;
  background: linear-gradient(180deg, #EEF2F5 0%, #F7F9FB 100%);
  border-bottom: 1px solid #E3E8EF;
}

.cl-contact-panel {
  margin-top: 0;
}

@media (max-width: 700px) {
  .cl-contact-hero {
    padding: 4.75rem 0 1.5rem;
  }

  .cl-contact-hero h1 {
    font-size: 2.8rem;
  }

  .cl-contact-hero p {
    width: 100%;
    max-width: 100%;
    font-size: 0.98rem;
  }

  .cl-contact-form-section {
    padding-top: 0;
    padding-bottom: 4rem;
  }
}
</style>

<main class="cl-contact-page">

  <section class="cl-contact-hero">
    <div class="cl-container cl-contact-hero-inner">
      <h1>Get in Touch With Us</h1>
      <p>Contact copylume for SEO, AEO and GEO-friendly B2B content writing. Share your website, target buyers and content goals, and we will recommend the right blogs, service pages or website copy.</p>
    </div>
  </section>

  <section id="contact-form" class="cl-section cl-contact-form-section">
    <div class="cl-container">
      <div class="cl-contact-panel">
        <div class="cl-form-panel">
          <form id="contactForm" class="cl-form" method="post" action="<?= SITE_URL ?>/api/contact.php">
            <div class="cl-field">
              <label for="cl-name">Name</label>
              <input id="cl-name" type="text" name="name" placeholder="Your name" required>
            </div>

            <div class="cl-field">
              <label for="cl-email">Email</label>
              <input id="cl-email" type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="cl-field">
              <label for="cl-service">Service Needed</label>
              <select id="cl-service" name="service" required>
                <option value="">Select a service</option>
                <?php foreach (copylume_services() as $service): ?>
                  <option value="<?= sanitize($service['name']) ?>"><?= sanitize($service['name']) ?></option>
                <?php endforeach; ?>
                <option value="SEO Blog Writing">SEO Blog Writing</option>
                <option value="Service Page Writing">Service Page Writing</option>
                <option value="Website Page Copy">Website Page Copy</option>
                <option value="Publishing Support">Publishing Support</option>
                <option value="Other B2B Content Writing">Other B2B Content Writing</option>
              </select>
            </div>

            <div class="cl-field">
              <label for="cl-message">Message</label>
              <textarea id="cl-message" name="message" placeholder="Tell us about your content goals, target buyers and priority pages" required></textarea>
            </div>

            <label class="cl-checkbox-row" for="cl-agree">
              <input id="cl-agree" type="checkbox" required>
              <span>I agree with the <a href="<?= SITE_URL ?>/terms-and-conditions">Terms and Conditions</a>.</span>
            </label>

            <button class="cl-btn cl-btn-primary" type="submit">
              Send Your Request
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <line x1="22" y1="2" x2="11" y2="13"/>
                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
              </svg>
            </button>
          </form>
        </div>

        <aside class="cl-side-panel">
          <h3 class="cl-side-title">With Our Services You Can</h3>

          <ul class="cl-service-list">
            <li>
              <span class="cl-list-check">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/></svg>
              </span>
              Improve your website content structure for SEO, AEO and GEO visibility.
            </li>
            <li>
              <span class="cl-list-check">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/></svg>
              </span>
              Turn service pages and landing pages into clearer, buyer-focused sales copy.
            </li>
            <li>
              <span class="cl-list-check">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/></svg>
              </span>
              Get blog content that answers search intent and supports topical authority.
            </li>
            <li>
              <span class="cl-list-check">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/></svg>
              </span>
              Plan the right page types, keyword targets and next content priorities.
            </li>
          </ul>

          <div class="cl-divider"></div>

          <div class="cl-side-block">
            <h4>Best Details to Send</h4>
            <p>Your website, target buyers, page type, main keyword, competitors and the pages you want us to prioritize first.</p>
          </div>

          <div class="cl-contact-via">
            <h4>You Can Also Contact Us Via</h4>
            <div class="cl-contact-via-grid">
              <a class="cl-mini-contact" href="mailto:contact@copylume.com">
                <span class="icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="m4 7 8 6 8-6"/></svg>
                </span>
                <span>
                  <strong>Email Us</strong>
                  contact@copylume.com
                </span>
              </a>

              <a class="cl-mini-contact" href="#contact-form">
                <span class="icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/></svg>
                </span>
                <span>
                  <strong>Quick Reply</strong>
                  We review inquiries and reply with the next step.
                </span>
              </a>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="cl-section cl-section-soft">
    <div class="cl-container">
      <div class="cl-section-head">
        <span class="cl-eyebrow">Before You Send</span>
        <h2>What Makes a Good Content Brief?</h2>
        <p>Clear details help copylume understand your offer faster and suggest the right content structure.</p>
      </div>

      <div class="cl-grid cl-grid-3">
        <?php foreach ($contactCards as $index => $card): ?>
          <article class="cl-card">
            <span class="cl-card-icon" aria-hidden="true"><?= $contactCardIcons[$index] ?></span>
            <h3><?= sanitize($card[0]) ?></h3>
            <p><?= sanitize($card[1]) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="cl-section cl-section-white">
    <div class="cl-container">
      <div class="cl-section-head">
        <span class="cl-eyebrow">Simple Process</span>
        <h2>What Happens After You Contact Us?</h2>
        <p>We keep the first step simple. You send the project details. We review the need and reply with a clear next step.</p>
      </div>

      <div class="cl-grid cl-grid-3">
        <?php foreach ($contactSteps as $step): ?>
          <article class="cl-step-card">
            <span class="cl-step-number"><?= sanitize($step[0]) ?></span>
            <div>
              <h3><?= sanitize($step[1]) ?></h3>
              <p><?= sanitize($step[2]) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <section class="cl-final-cta-section">
    <div class="cl-container cl-final-cta">
      <div>
        <h2>Ready to Plan Your Next Content Page?</h2>
        <p>Send your website, topic and content goal. copylume will help you understand what page or blog structure fits best.</p>
      </div>

      <a class="cl-final-cta-button" href="#contact-form">
        Start Your Message
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"/>
          <polyline points="12 5 19 12 12 19"/>
        </svg>
      </a>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ob_end_flush(); ?>
