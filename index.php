<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/service-data.php';
$meta = [
  'title' => "SEO, AEO & GEO Focused B2B Content Writing Service | copylume",
  'description' => "Drive high-intent pipeline with an expert B2B content writing service that creates SEO, AEO, and GEO-focused content designed to rank, answer, and convert.",
  'keywords' => "B2B content writing service, B2B content writing services, B2B content writer, B2B website content writing, B2B SEO content writing, AEO content writing, GEO content writing, technical content writing service, industry content writing service",
  'url' => SITE_URL . "/",
  'canonical' => SITE_URL . "/"
];
$webPageSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'WebPage',
  '@id' => SITE_URL . '/#webpage',
  'url' => SITE_URL . '/',
  'name' => $meta['title'],
  'description' => $meta['description'],
  'isPartOf' => ['@id' => SITE_URL . '/#website'],
  'about' => ['@id' => SITE_URL . '/#organization'],
  'inLanguage' => 'en'
];
$breadcrumbSchema = ['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
  ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>SITE_URL.'/']
]];
$schema_markup = json_encode([$webPageSchema, $breadcrumbSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

include 'includes/header.php';
?>

<style>
/* ============================================================
   copylume — Professional Green + Black + White
   NOTE: All images use picsum.photos placeholders. Replace with
   your own images after upload. Search for "REPLACE-IMAGE" comments.
   ============================================================ */
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap');

:root {
  --cl-green: #059669;
  --cl-green-dark: #047857;
  --cl-green-darker: #065F46;
  --cl-green-light: #D1FAE5;
  --cl-green-ultra: #ECFDF5;
  --cl-green-tint: #F0FDF4;
  --cl-black: #0A0A0B;
  --cl-dark: #171717;
  --cl-body: #4B5563;
  --cl-muted: #6B7280;
  --cl-subtle: #9CA3AF;
  --cl-white: #FFFFFF;
  --cl-gray-50: #F9FAFB;
  --cl-gray-100: #F3F4F6;
  --cl-border: #E5E7EB;
  --cl-border-hover: #D1D5DB;
  --cl-shadow-sm: 0 1px 3px rgba(10, 10, 11, 0.05);
  --cl-shadow: 0 4px 20px rgba(10, 10, 11, 0.06);
  --cl-shadow-lg: 0 12px 40px rgba(10, 10, 11, 0.10);
  --cl-shadow-green: 0 8px 24px rgba(5, 150, 105, 0.25);
  --cl-radius: 10px;
  --cl-radius-lg: 16px;
  --cl-radius-xl: 20px;
  --cl-ease: cubic-bezier(0.2, 0.8, 0.2, 1);
  --cl-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  --cl-font-body: 'Inter', -apple-system, sans-serif;
}

.cl-hero, .cl-section, .cl-cta {
  font-family: var(--cl-font-body);
  color: var(--cl-body);
  line-height: 1.65;
}
.cl-hero *, .cl-section *, .cl-cta * { box-sizing: border-box; }
.cl-hero p, .cl-section p, .cl-cta p { margin: 0 0 1rem; }
.cl-hero p:last-child, .cl-section p:last-child, .cl-cta p:last-child { margin-bottom: 0; }

.cl-hero h1, .cl-section h2, .cl-section h3, .cl-cta h2 {
  font-family: var(--cl-font);
  color: var(--cl-black);
  letter-spacing: -0.025em;
  line-height: 1.15;
  margin: 0;
  font-weight: 700;
}
.cl-hero h1 { font-size: clamp(2.5rem, 5.2vw, 4rem); font-weight: 800; line-height: 1.05; }
.cl-section h2, .cl-cta h2 { font-size: clamp(1.85rem, 3.4vw, 2.5rem); font-weight: 700; }
.cl-section h3 { font-size: 1.2rem; font-weight: 700; letter-spacing: -0.015em; }

.cl-container {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

/* Section eyebrow — green pill */
.cl-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.45rem 0.9rem;
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  font-family: var(--cl-font);
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.03em;
  text-transform: uppercase;
  border-radius: 100px;
  border: 1px solid var(--cl-green-light);
  margin-bottom: 1.25rem;
}
.cl-eyebrow svg { width: 14px; height: 14px; stroke-width: 2.5; }

/* Buttons */
.cl-actions {
  display: flex;
  gap: 0.85rem;
  flex-wrap: wrap;
  margin-top: 2.25rem;
}
.cl-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.95rem 1.75rem;
  font-family: var(--cl-font);
  font-size: 0.95rem;
  font-weight: 600;
  border-radius: 100px;
  border: 2px solid transparent;
  cursor: pointer;
  transition: all 0.25s var(--cl-ease);
  text-decoration: none;
  letter-spacing: -0.005em;
}
.cl-btn svg { width: 18px; height: 18px; stroke-width: 2.5; }
.cl-btn,
.cl-btn:hover,
.cl-btn:focus,
.cl-btn:visited {
  text-decoration: none;
}
.cl-btn-primary {
  background: var(--cl-green);
  color: var(--cl-white) !important;
  border-color: var(--cl-green);
  box-shadow: var(--cl-shadow-green);
}
.cl-btn-primary:hover,
.cl-btn-primary:focus {
  background: var(--cl-green-dark);
  color: var(--cl-white) !important;
  border-color: var(--cl-green-dark);
  transform: translateY(-2px);
  box-shadow: none;
}
.cl-btn-secondary {
  background: transparent;
  color: var(--cl-black);
  border-color: var(--cl-black);
}
.cl-btn-secondary:hover,
.cl-btn-secondary:focus,
.cl-btn-secondary:focus-visible {
  background: var(--cl-black);
  color: var(--cl-white) !important;
  border-color: var(--cl-black);
  transform: translateY(-2px);
  outline: none;
}
.cl-btn-dark {
  background: #1F2937;
  color: var(--cl-white) !important;
  border-color: #1F2937;
  font-weight: 700;
  letter-spacing: -0.01em;
}
.cl-btn-dark:hover,
.cl-btn-dark:focus {
  background: var(--cl-black);
  color: var(--cl-white) !important;
  border-color: var(--cl-black);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(10, 10, 11, 0.25);
}
.cl-btn-dark svg { color: var(--cl-green); }
.cl-btn-dark:hover svg,
.cl-btn-dark:focus svg { color: var(--cl-green-light); }

.cl-btn-whatsapp {
  background: #1F2937;
  color: var(--cl-white) !important;
  border-color: #1F2937;
  font-weight: 700;
}
.cl-btn-whatsapp svg {
  color: #25D366;
  fill: none;
}
.cl-btn-whatsapp:hover,
.cl-btn-whatsapp:focus {
  background: var(--cl-black);
  color: var(--cl-white) !important;
  border-color: var(--cl-black);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(10, 10, 11, 0.25);
}
.cl-btn-whatsapp:hover svg,
.cl-btn-whatsapp:focus svg {
  color: #25D366;
}


/* Social proof — avatars + count */
.cl-social-proof {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-top: 2rem;
  flex-wrap: wrap;
}
.cl-avatars {
  display: flex;
  padding-left: 14px;
}
.cl-avatars img {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  border: 3px solid var(--cl-white);
  margin-left: -14px;
  object-fit: cover;
  box-shadow: 0 2px 8px rgba(10, 10, 11, 0.12);
  transition: transform 0.25s var(--cl-ease);
}
.cl-avatars img:hover {
  transform: translateY(-4px);
  z-index: 10;
}
.cl-social-text strong {
  display: block;
  font-family: var(--cl-font);
  font-size: 1.6rem;
  font-weight: 800;
  color: var(--cl-black);
  line-height: 1.1;
  letter-spacing: -0.02em;
}
.cl-social-text span {
  font-size: 0.9rem;
  color: var(--cl-green-dark);
  font-weight: 600;
  font-family: var(--cl-font);
}

/* Trustpilot rating */
.cl-rating {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  margin-top: 1rem;
  font-size: 0.92rem;
  color: var(--cl-black);
  font-family: var(--cl-font);
  font-weight: 500;
}
.cl-rating .cl-star {
  color: var(--cl-green);
  width: 18px;
  height: 18px;
}
.cl-rating strong {
  font-weight: 700;
  color: var(--cl-black);
  letter-spacing: -0.005em;
}

/* Hero */
.cl-hero {
  background: var(--cl-gray-50);
  padding: 6rem 0 5rem;
  position: relative;
  overflow: hidden;
  isolation: isolate;
}
.cl-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: url('assets/images/uploads/copylume-hero-bg.webp') center right / cover no-repeat;
  opacity: 1;
  filter: contrast(1.08) saturate(1.06);
  transform: scale(1.01);
  pointer-events: none;
  z-index: 0;
}
.cl-hero::after {
  content: '';
  position: absolute;
  inset: 0;
  background-image: none !important;
  pointer-events: none;
  z-index: 0;
}
.cl-hero-grid {
  display: grid;
  grid-template-columns: 1.1fr 1fr;
  gap: 4rem;
  align-items: center;
  position: relative;
  z-index: 1;
}
.cl-hero h1 { margin-bottom: 1.35rem; max-width: 16ch; }
.cl-hero h1 .cl-highlight {
  color: var(--cl-green);
  position: relative;
  display: inline-block;
}
.cl-hero h1 .cl-highlight::after {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0.1em;
  height: 0.22em;
  background: var(--cl-green-light);
  z-index: -1;
  border-radius: 4px;
}
.cl-hero p {
  font-size: 1.1rem;
  color: var(--cl-body);
  max-width: 46ch;
  line-height: 1.65;
}

.cl-proof-list {
  list-style: none;
  padding: 0;
  margin: 2.75rem 0 0;
  display: flex;
  flex-wrap: wrap;
  gap: 1rem 1.5rem;
}
.cl-proof-list li {
  font-size: 0.92rem;
  color: var(--cl-black);
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-family: var(--cl-font);
}
.cl-proof-list li svg {
  width: 20px;
  height: 20px;
  color: var(--cl-green);
  flex-shrink: 0;
  stroke-width: 2.5;
}

/* Hero visual — image + floating stats card */
.cl-hero-visual {
  position: relative;
}
.cl-hero-image {
  border-radius: var(--cl-radius-xl);
  overflow: hidden;
  box-shadow: var(--cl-shadow-lg);
  position: relative;
  aspect-ratio: 4/5;
  background: var(--cl-gray-100);
}
.cl-hero-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.cl-hero-image::after {
  content: '';
  position: absolute;
  inset: 0;
  background-image: none !important;
}
.cl-hero-badge {
  position: absolute;
  bottom: -20px;
  left: -20px;
  background: var(--cl-white);
  border-radius: var(--cl-radius-lg);
  padding: 1.1rem 1.35rem;
  box-shadow: var(--cl-shadow-lg);
  display: flex;
  align-items: center;
  gap: 0.85rem;
  max-width: 260px;
}
.cl-hero-badge-icon {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  background: var(--cl-green);
  color: var(--cl-white);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.cl-hero-badge-icon svg { width: 22px; height: 22px; stroke-width: 2.2; }
.cl-hero-badge-text strong {
  display: block;
  font-family: var(--cl-font);
  font-weight: 700;
  color: var(--cl-black);
  font-size: 0.95rem;
  margin-bottom: 0.15rem;
}
.cl-hero-badge-text span { font-size: 0.82rem; color: var(--cl-muted); line-height: 1.4; }

.cl-hero-badge-top {
  position: absolute;
  top: -20px;
  right: -20px;
  background: var(--cl-white);
  border-radius: var(--cl-radius-lg);
  padding: 0.9rem 1.15rem;
  box-shadow: var(--cl-shadow-lg);
  display: flex;
  align-items: center;
  gap: 0.65rem;
}
.cl-hero-badge-top svg { width: 20px; height: 20px; color: var(--cl-green); stroke-width: 2.5; }
.cl-hero-badge-top strong { font-family: var(--cl-font); font-weight: 700; color: var(--cl-black); font-size: 0.88rem; }

/* Trusted logo section */
.cl-trust {
  padding: 3.25rem 0 3.5rem;
  background: #ffffff !important;
  border-top: 1px solid #e8eeeb;
  border-bottom: 1px solid #e8eeeb;
  overflow: hidden;
}

.cl-trust-head {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1.2rem;
  margin-bottom: 2.2rem;
}

.cl-trust-head::before,
.cl-trust-head::after {
  content: "";
  width: 60px;
  height: 1px;
  background: #d7e5df;
}

.cl-trust-title {
  margin: 0;
  color: #0a0a0b;
  font-family: var(--cl-font);
  font-size: clamp(1.2rem, 2vw, 1.5rem);
  font-weight: 700;
  text-align: center;
  letter-spacing: -0.025em;
}

.cl-trust-title .cl-count {
  color: var(--cl-green);
}

.cl-trust-marquee {
  width: 100%;
  overflow: hidden;
}

.cl-trust-logos {
  display: flex;
  width: max-content;
  animation: cl-logo-marquee 22s linear infinite;
  will-change: transform;
}

.cl-trust-group {
  display: flex;
  align-items: center;
  justify-content: space-around;
  flex: 0 0 1200px;
  width: 1200px;
  gap: 2rem;
  padding: 0 2rem;
  box-sizing: border-box;
}

.cl-trust .cl-logo-img {
  display: flex;
  align-items: center;
  justify-content: center;
  flex: 0 0 190px;
  width: 190px !important;
  min-height: 70px !important;
  padding: 0 !important;
  background: transparent !important;
  border: none !important;
  border-radius: 0 !important;
  box-shadow: none !important;
  transform: none !important;
}

.cl-trust .cl-logo-img img {
  display: block;
  max-width: 160px;
  max-height: 48px;
  width: auto;
  height: auto;
  object-fit: contain;
}

.cl-trust-marquee:hover .cl-trust-logos {
  animation-play-state: paused;
}

@keyframes cl-logo-marquee {
  from {
    transform: translate3d(0, 0, 0);
  }

  to {
    transform: translate3d(-50%, 0, 0);
  }
}

@media (max-width: 600px) {
  .cl-trust {
    padding: 2.75rem 0 3rem;
  }

  .cl-trust-head::before,
  .cl-trust-head::after {
    width: 22px;
  }

  .cl-trust-group {
    gap: 1.5rem;
    padding: 0 1.5rem;
  }
}

@media (prefers-reduced-motion: reduce) {
  .cl-trust-logos {
    animation: none;
  }
}
@keyframes cl-logo-marquee {
  from { transform: translate3d(0, 0, 0); }
  to { transform: translate3d(-50%, 0, 0); }
}
@media (max-width: 600px) {
  .cl-trust { padding: 3rem 0 3.25rem; }
  .cl-trust-head { margin-bottom: 1.6rem; }
  .cl-trust-head::before,
  .cl-trust-head::after { width: 26px; }
  .cl-trust-group { gap: 0.8rem; padding-right: 0.8rem; }
  .cl-logo-img { min-height: 74px; padding: 0.9rem 1rem; }
}
@media (prefers-reduced-motion: reduce) {
  .cl-trust-marquee { overflow-x: auto; scrollbar-width: none; }
  .cl-trust-marquee::-webkit-scrollbar { display: none; }
  .cl-trust-logos { animation: none; }
  .cl-trust-group[aria-hidden='true'] { display: none; }
}
.cl-section { scroll-margin-top: 130px; }
.cl-section-white { background: var(--cl-white); }
.cl-section-soft { background: var(--cl-gray-50); }
.cl-section-warm { background: var(--cl-green-tint); }

.cl-section-head {
  max-width: 720px;
  margin: 0 auto 3.5rem;
  text-align: center;
}
.cl-section-head.align-left { margin-left: 0; text-align: left; }
.cl-section-head h2 { margin-bottom: 1rem; max-width: 22ch; margin-inline: auto; }
.cl-section-head.align-left h2 { margin-inline: 0; }
.cl-section-head p {
  color: var(--cl-body);
  font-size: 1.05rem;
  max-width: 55ch;
  margin: 0 auto;
  line-height: 1.6;
}
.cl-section-head.align-left p { margin: 0; }

.cl-split {
  display: grid;
  grid-template-columns: 1fr 1.4fr;
  gap: 5rem;
  align-items: start;
}
.cl-content .cl-lead {
  font-size: 1.1rem;
  line-height: 1.7;
  color: var(--cl-body);
  margin-bottom: 1.25rem;
}
.cl-content .cl-lead:first-child {
  font-size: 1.35rem;
  font-weight: 500;
  color: var(--cl-black);
  font-family: var(--cl-font);
  line-height: 1.5;
}

/* Grids */
.cl-grid { display: grid; gap: 1.5rem; }
.cl-grid-3 { grid-template-columns: repeat(3, 1fr); }
.cl-grid-4 { grid-template-columns: repeat(4, 1fr); }

/* Cards */
.cl-card {
  background-image: none !important;
  border: 1px solid rgba(5, 150, 105, 0.14);
  border-radius: 22px;
  padding: 2rem 1.75rem;
  transition: all 0.3s var(--cl-ease);
  position: relative;
  display: flex;
  flex-direction: column;
  box-shadow: 0 10px 30px rgba(10, 10, 11, 0.06);
  overflow: hidden;
}
.cl-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 45px rgba(10, 10, 11, 0.12);
  border-color: rgba(5, 150, 105, 0.32);
}

.cl-card-icon {
  width: 56px;
  height: 56px;
  border-radius: 17px;
  background-image: none !important;
  color: var(--cl-white);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.35rem;
  transition: all 0.3s var(--cl-ease);
  box-shadow: none;
}
.cl-card:hover .cl-card-icon {
  background-image: none !important;
  color: var(--cl-white);
  transform: rotate(-4deg) scale(1.05);
  box-shadow: none;
}
.cl-card-icon svg { width: 27px; height: 27px; stroke-width: 2; }

.cl-card h3 {
  margin-bottom: 0.6rem;
  color: var(--cl-black);
}
.cl-card p {
  font-size: 0.95rem;
  color: var(--cl-body);
  line-height: 1.65;
}

.cl-card-link {
  margin-top: 1.35rem;
  font-family: var(--cl-font);
  font-size: 0.92rem;
  font-weight: 600;
  color: var(--cl-green);
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  transition: gap 0.25s var(--cl-ease);
  text-decoration: none;
}
.cl-card-link:hover { gap: 0.65rem; color: var(--cl-green-dark); }
.cl-card-link svg { width: 16px; height: 16px; stroke-width: 2.5; }


/* Approach showcase — industry-specific writing */
.cl-approach-showcase {
  background-image: none !important;
  padding: 6.5rem 0;
  position: relative;
  overflow: hidden;
}
.cl-approach-showcase::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: none !important;
  background-size: 54px 54px;
  background-image: none !important;
  pointer-events: none;
}
.cl-approach-showcase .cl-container {
  position: relative;
  z-index: 1;
}
.cl-approach-head {
  display: grid;
  grid-template-columns: 1.08fr 0.92fr;
  gap: 4rem;
  align-items: start;
  margin-bottom: 4rem;
}
.cl-approach-symbol-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.9rem;
}
.cl-approach-symbol {
  width: 56px;
  height: 56px;
  border-radius: 16px;
  background: var(--cl-white);
  color: var(--cl-green);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: none;
  border: 1px solid rgba(5, 150, 105, 0.15);
  flex-shrink: 0;
}
.cl-approach-symbol svg {
  width: 28px;
  height: 28px;
  stroke-width: 2.2;
}
.cl-approach-symbol-row::after {
  content: '';
  flex: 1;
  max-width: 360px;
  border-top: 0;
}
.cl-approach-title h2 {
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(2.25rem, 4.4vw, 3.65rem);
  line-height: 0.98;
  letter-spacing: -0.055em;
  max-width: 13ch;
  color: var(--cl-black);
}
.cl-approach-copy {
  padding-top: 1.3rem;
}
.cl-approach-copy p {
  color: var(--cl-dark);
  font-size: 1rem;
  line-height: 1.72;
  max-width: 43ch;
  margin-bottom: 1.6rem;
}
.cl-approach-copy .cl-btn {
  border-radius: 8px;
  padding: 0.85rem 1.25rem;
  box-shadow: none;
}
.cl-approach-stage {
  display: grid;
  grid-template-columns: 44px minmax(0, 1fr) 44px;
  align-items: center;
  gap: 1.05rem;
}
.cl-approach-arrow {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  border: 1px solid rgba(5, 150, 105, 0.20);
  background: rgba(255, 255, 255, 0.90);
  color: var(--cl-black);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.25s var(--cl-ease);
  box-shadow: 0 8px 20px rgba(10, 10, 11, 0.06);
}
.cl-approach-arrow:hover,
.cl-approach-arrow:focus {
  background: var(--cl-green);
  color: var(--cl-white);
  border-color: var(--cl-green);
  transform: translateY(-2px);
}
.cl-approach-arrow svg {
  width: 20px;
  height: 20px;
  stroke-width: 2.35;
}
.cl-approach-cards {
  display: grid;
  grid-template-columns: 0.92fr 1.08fr 0.92fr;
  gap: 0.35rem;
  align-items: center;
  max-width: 850px;
  margin: 0 auto;
}
.cl-approach-card {
  min-height: 360px;
  border-radius: 18px;
  padding: 1.05rem 1.05rem 1.7rem;
  background: rgba(255, 255, 255, 0.48);
  border: 1px solid rgba(5, 150, 105, 0.13);
  display: flex;
  flex-direction: column;
  text-align: center;
  opacity: 0.58;
  transition: all 0.3s var(--cl-ease);
  box-shadow: 0 10px 28px rgba(10, 10, 11, 0.04);
}
.cl-approach-card:hover {
  opacity: 1;
  transform: translateY(-4px);
}
.cl-approach-card.is-featured {
  background: var(--cl-white);
  opacity: 1;
  min-height: 398px;
  transform: translateY(-12px);
  border-color: rgba(5, 150, 105, 0.25);
  box-shadow: 0 24px 58px rgba(10, 10, 11, 0.12);
  z-index: 2;
}
.cl-approach-card.is-featured:hover {
  transform: translateY(-16px);
}
.cl-approach-visual {
  min-height: 178px;
  border-radius: 14px;
  background-image: none !important;
  border: 1px solid rgba(5, 150, 105, 0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.45rem;
  position: relative;
  overflow: hidden;
}
.cl-approach-visual::before,
.cl-approach-visual::after {
  content: '';
  position: absolute;
  border-radius: 999px;
  background: rgba(5, 150, 105, 0.12);
}
.cl-approach-visual::before {
  width: 150px;
  height: 13px;
  top: 30px;
  left: 28px;
}
.cl-approach-visual::after {
  width: 98px;
  height: 13px;
  bottom: 32px;
  right: 28px;
}
.cl-approach-card-icon {
  width: 62px;
  height: 62px;
  border-radius: 18px;
  background: var(--cl-green);
  color: var(--cl-white);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  position: relative;
  z-index: 1;
  box-shadow: none;
}
.cl-approach-card-icon svg {
  width: 30px;
  height: 30px;
  stroke-width: 2.1;
}
.cl-approach-card h3 {
  color: var(--cl-black);
  font-size: 1.18rem;
  line-height: 1.25;
  margin-bottom: 0.6rem;
}
.cl-approach-card p {
  color: var(--cl-body);
  font-size: 0.92rem;
  line-height: 1.58;
  max-width: 30ch;
  margin-inline: auto;
  flex: 1;
}
.cl-approach-link {
  align-self: center;
  margin-top: 1rem;
  color: var(--cl-black) !important;
  font-family: var(--cl-font);
  font-size: 0.86rem;
  font-weight: 800;
  text-decoration: none;
  border-bottom: 2px solid var(--cl-green);
  padding-bottom: 0.15rem;
  transition: color 0.25s var(--cl-ease);
}
.cl-approach-link:hover,
.cl-approach-link:focus {
  color: var(--cl-green-darker) !important;
}
.cl-approach-dots {
  display: flex;
  justify-content: center;
  margin-top: 2rem;
}
.cl-approach-dot {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background: var(--cl-white);
  color: var(--cl-black);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 8px 20px rgba(10, 10, 11, 0.06);
}
.cl-approach-dot svg {
  width: 13px;
  height: 13px;
  fill: currentColor;
}
@media (max-width: 968px) {
  .cl-approach-head { grid-template-columns: 1fr; gap: 1.8rem; }
  .cl-approach-copy { padding-top: 0; }
  .cl-approach-cards {
    grid-auto-flow: column;
    grid-auto-columns: minmax(250px, 48%);
    grid-template-columns: none;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    padding: 1rem 0.3rem 1.2rem;
    scrollbar-width: none;
  }
  .cl-approach-cards::-webkit-scrollbar { display: none; }
  .cl-approach-card { scroll-snap-align: center; opacity: 1; }
  .cl-approach-card.is-featured { transform: none; min-height: 360px; }
  .cl-approach-card.is-featured:hover { transform: translateY(-4px); }
}
@media (max-width: 640px) {
  .cl-approach-showcase { padding: 4.5rem 0; }
  .cl-approach-stage { grid-template-columns: 1fr; }
  .cl-approach-arrow { display: none; }
  .cl-approach-cards { grid-auto-columns: 86%; }
  .cl-approach-title h2 { max-width: 12ch; }
}

/* Industry services — HubSpot-style cards */
.cl-services-section {
  background: #F7F6F1;
  padding: 6.5rem 0;
  position: relative;
  overflow: visible;
  scroll-margin-top: 140px;
}
.cl-services-section .cl-container {
  position: relative;
  z-index: 1;
}
.cl-industry-layout {
  display: grid;
  grid-template-columns: minmax(260px, 0.92fr) minmax(0, 1.7fr);
  gap: 2.75rem;
  align-items: start;
}
.cl-industry-aside {
  position: sticky;
  top: 8rem;
  padding-right: 2.4rem;
}
.cl-industry-kicker {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 2rem;
}
.cl-industry-kicker .cl-eyebrow {
  margin-bottom: 0;
  background: var(--cl-white);
  border-color: var(--cl-border);
  color: var(--cl-black);
  box-shadow: 0 1px 2px rgba(10, 10, 11, 0.04);
}
.cl-industry-kicker::after {
  content: '';
  height: 1px;
  flex: 1;
  border-top: 0;
}
.cl-industry-aside h2 {
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(2.35rem, 4vw, 3.45rem);
  line-height: 0.96;
  letter-spacing: -0.05em;
  color: var(--cl-black);
  max-width: 9.5ch;
  margin: 0 0 1.65rem;
}
.cl-industry-aside p {
  max-width: 34ch;
  color: var(--cl-dark);
  font-size: 0.98rem;
  line-height: 1.65;
}
.cl-industry-actions {
  display: flex;
  gap: 0.85rem;
  flex-wrap: wrap;
  margin-top: 2.25rem;
}
.cl-industry-actions .cl-btn {
  border-radius: 8px;
  padding: 0.9rem 1.25rem;
  font-size: 0.88rem;
}
.cl-industry-actions .cl-btn-secondary {
  background: transparent;
  color: var(--cl-green-darker) !important;
  border-color: var(--cl-green);
}
.cl-industry-actions .cl-btn-secondary:hover,
.cl-industry-actions .cl-btn-secondary:focus {
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker) !important;
  border-color: var(--cl-green-dark);
}
.cl-industry-cards {
  border-left: 0 !important;
  padding-left: 0;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1.3rem;
}
.cl-industry-card {
  min-height: 230px;
  background: rgba(255, 255, 255, 0.72);
  border: 1px solid #D8D5CC;
  border-radius: 14px;
  padding: 1.55rem 1.55rem 1.25rem;
  display: flex;
  flex-direction: column;
  box-shadow: none;
  transition: background 0.25s var(--cl-ease), border-color 0.25s var(--cl-ease), box-shadow 0.25s var(--cl-ease), transform 0.25s var(--cl-ease);
}
.cl-industry-card:hover {
  background: #EFEDE8;
  border-color: #C8C4BA;
  transform: translateY(-2px);
  box-shadow: 0 10px 24px rgba(10, 10, 11, 0.06);
}
.cl-industry-card-head {
  display: flex;
  align-items: center;
  gap: 0.7rem;
  padding-bottom: 0.95rem;
  border-bottom: 0;
  margin-bottom: 1rem;
}
.cl-industry-icon {
  width: 24px;
  height: 24px;
  color: var(--cl-green);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.cl-industry-icon svg {
  width: 24px;
  height: 24px;
  stroke-width: 2.1;
  display: block;
}
.cl-industry-card h3 {
  color: var(--cl-black) !important;
  font-family: var(--cl-font);
  font-size: 1.05rem;
  font-weight: 800;
  line-height: 1.25;
  letter-spacing: -0.02em;
  margin: 0;
}
.cl-industry-points {
  list-style: none;
  margin: 0;
  padding: 0 0 1.25rem;
  display: flex;
  flex-direction: column;
  gap: 0.72rem;
  flex: 1;
}
.cl-industry-points li {
  display: grid;
  grid-template-columns: 16px minmax(0, 1fr);
  gap: 0.65rem;
  color: var(--cl-black) !important;
  font-size: 0.86rem;
  line-height: 1.45;
}
.cl-industry-points li::before {
  content: '✓';
  color: var(--cl-green);
  font-size: 0.95rem;
  line-height: 1.2;
  font-weight: 800;
}
.cl-industry-link {
  border-top: 0;
  padding-top: 0.95rem;
  margin-top: auto;
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  color: var(--cl-black) !important;
  font-family: var(--cl-font);
  font-size: 0.84rem;
  font-weight: 800;
  text-decoration: none;
}
.cl-industry-link svg {
  width: 15px;
  height: 15px;
  transition: transform 0.22s var(--cl-ease);
}
.cl-industry-link:hover,
.cl-industry-link:focus {
  color: var(--cl-green-darker) !important;
}
.cl-industry-link:hover svg,
.cl-industry-link:focus svg {
  transform: translateX(4px);
}
@media (max-width: 968px) {
  .cl-industry-layout { grid-template-columns: 1fr; gap: 2.5rem; }
  .cl-industry-aside { position: relative; top: auto; padding-right: 0; }
  .cl-industry-aside h2 { max-width: 12ch; }
  .cl-industry-cards { border-left: 0; padding-left: 0; }
}
@media (max-width: 720px) {
  .cl-services-section { padding: 4.5rem 0; }
  .cl-industry-cards { grid-template-columns: 1fr; }
  .cl-industry-actions .cl-btn { width: 100%; }
}


/* Optimization — image + card process */
.cl-optimization-section {
  background-image: none !important;
  position: relative;
  overflow: hidden;
  padding: 6.25rem 0;
}
.cl-optimization-section::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: none !important;
  background-size: 22px 22px;
  opacity: 0.32;
  background-image: none !important;
  pointer-events: none;
}
.cl-optimization-section .cl-container {
  position: relative;
  z-index: 1;
}
.cl-opt-head {
  max-width: 760px;
  margin: 0 auto 4.25rem;
  text-align: center;
}
.cl-opt-head h2 {
  max-width: 18ch;
  margin: 0 auto 1rem;
}
.cl-opt-head p {
  max-width: 58ch;
  margin: 0 auto;
  font-size: 1.02rem;
  line-height: 1.65;
  color: var(--cl-body);
}
.cl-opt-steps {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 3.75rem;
}
.cl-opt-step {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  gap: 3.5rem;
  align-items: center;
  width: 100%;
}
.cl-opt-step.is-reverse .cl-opt-visual-wrap { order: 2; }
.cl-opt-step.is-reverse .cl-opt-card { order: 1; text-align: left; }
.cl-opt-visual-wrap {
  display: flex;
  justify-content: stretch;
  width: 100%;
}
.cl-opt-image-card {
  width: 100%;
  min-height: 350px;
  border-radius: 22px;
  padding: 0;
  background: var(--cl-white);
  box-shadow: 0 22px 48px rgba(10, 10, 11, 0.13);
  position: relative;
  overflow: hidden;
  border: 1px solid rgba(5, 150, 105, 0.14);
}
.cl-opt-image-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: none !important;
  pointer-events: none;
  z-index: 2;
}
.cl-opt-screen {
  position: relative;
  z-index: 1;
  min-height: 198px;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.08);
  padding: 1rem;
}
.cl-opt-browser {
  display: flex;
  gap: 0.35rem;
  margin-bottom: 1rem;
}
.cl-opt-browser span {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.35);
}
.cl-opt-screen-title {
  font-family: var(--cl-font);
  font-size: 0.86rem;
  font-weight: 800;
  color: var(--cl-white);
  margin-bottom: 0.9rem;
}
.cl-opt-lines {
  display: flex;
  flex-direction: column;
  gap: 0.55rem;
}
.cl-opt-line {
  height: 10px;
  border-radius: 100px;
  background: rgba(255, 255, 255, 0.18);
}
.cl-opt-line.short { width: 48%; }
.cl-opt-line.medium { width: 70%; }
.cl-opt-line.long { width: 92%; }
.cl-opt-chip-row {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  margin-top: 1.1rem;
}
.cl-opt-chip {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  padding: 0.45rem 0.65rem;
  border-radius: 100px;
  background: rgba(5, 150, 105, 0.22);
  color: #D1FAE5;
  font-family: var(--cl-font);
  font-size: 0.72rem;
  font-weight: 700;
}
.cl-opt-checklist {
  display: grid;
  gap: 0.65rem;
  margin-top: 0.9rem;
}
.cl-opt-checkitem {
  display: flex;
  align-items: center;
  gap: 0.55rem;
  color: rgba(255, 255, 255, 0.78);
  font-size: 0.78rem;
}
.cl-opt-checkitem::before {
  content: '✓';
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: rgba(5, 150, 105, 0.28);
  color: #D1FAE5;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  flex-shrink: 0;
}
.cl-opt-card {
  max-width: none;
  padding: 0 1rem;
}
.cl-opt-step.is-reverse .cl-opt-card { justify-self: stretch; }
.cl-opt-label {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  font-family: var(--cl-font);
  color: var(--cl-green);
  font-size: 0.9rem;
  font-weight: 800;
  margin-bottom: 0.8rem;
}
.cl-opt-label::before {
  content: '';
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: currentColor;
}
.cl-opt-card h3 {
  font-size: clamp(1.35rem, 2vw, 1.65rem);
  margin-bottom: 0.85rem;
  color: var(--cl-black);
}
.cl-opt-card p {
  color: var(--cl-body);
  font-size: 0.98rem;
  line-height: 1.7;
}
@media (max-width: 860px) {
  .cl-opt-step,
  .cl-opt-step.is-reverse {
    grid-template-columns: 1fr;
    gap: 1.6rem;
  }
  .cl-opt-step.is-reverse .cl-opt-visual-wrap,
  .cl-opt-step.is-reverse .cl-opt-card {
    order: initial;
    text-align: left;
    justify-self: auto;
  }
  .cl-opt-card {
    max-width: none;
  }
}
@media (max-width: 600px) {
  .cl-optimization-section { padding: 4.5rem 0; }
  .cl-opt-head { margin-bottom: 3rem; }
  .cl-opt-steps { gap: 2.7rem; }
  .cl-opt-image-card { min-height: 230px; }
  .cl-opt-image-card img { min-height: 230px; }
}



/* What We Write — showcase carousel */
.cl-write-section {
  background-image: none !important;
  position: relative;
  overflow: hidden;
  padding: 6.25rem 0;
}
.cl-write-section::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: none !important;
  background-size: 52px 52px;
  background-image: none !important;
  pointer-events: none;
}
.cl-write-section .cl-container {
  position: relative;
  z-index: 1;
}
.cl-write-head {
  display: grid;
  grid-template-columns: 1.1fr 0.9fr;
  gap: 4rem;
  align-items: start;
  margin-bottom: 3.5rem;
}
.cl-write-title-wrap {
  position: relative;
}
.cl-write-symbol-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.8rem;
}
.cl-write-symbol {
  width: 54px;
  height: 54px;
  border-radius: 16px;
  background: var(--cl-white);
  color: var(--cl-green);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: none;
  border: 1px solid rgba(5, 150, 105, 0.14);
}
.cl-write-symbol svg {
  width: 26px;
  height: 26px;
  stroke-width: 2.2;
}
.cl-write-symbol-row::after {
  content: '';
  flex: 1;
  max-width: 360px;
  border-top: 0;
}
.cl-write-head h2 {
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(2.25rem, 4.3vw, 3.6rem);
  line-height: 0.98;
  letter-spacing: -0.055em;
  max-width: 10ch;
}
.cl-write-copy {
  padding-top: 1.15rem;
}
.cl-write-copy p {
  color: var(--cl-dark);
  font-size: 1rem;
  line-height: 1.72;
  max-width: 42ch;
  margin-bottom: 1.55rem;
}
.cl-write-copy .cl-btn {
  border-radius: 8px;
  padding: 0.82rem 1.25rem;
  box-shadow: none;
}
.cl-write-stage {
  position: relative;
  display: grid;
  grid-template-columns: 44px minmax(0, 1fr) 44px;
  align-items: center;
  gap: 1.1rem;
}
.cl-write-arrow {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  border: 1px solid rgba(5, 150, 105, 0.20);
  background: rgba(255, 255, 255, 0.88);
  color: var(--cl-black);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.25s var(--cl-ease);
  box-shadow: 0 8px 20px rgba(10, 10, 11, 0.06);
}
.cl-write-arrow:hover,
.cl-write-arrow:focus {
  background: var(--cl-green);
  color: var(--cl-white);
  border-color: var(--cl-green);
  transform: translateY(-2px);
}
.cl-write-arrow svg {
  width: 20px;
  height: 20px;
  stroke-width: 2.3;
}
.cl-write-cards {
  display: grid;
  grid-auto-flow: column;
  grid-auto-columns: minmax(255px, 31.5%);
  gap: 1.25rem;
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  scroll-behavior: smooth;
  padding: 0.8rem 0.35rem 1.1rem;
  scrollbar-width: none;
}
.cl-write-cards::-webkit-scrollbar { display: none; }
.cl-write-card {
  scroll-snap-align: center;
  min-height: 315px;
  border-radius: 18px;
  padding: 1.25rem;
  background: rgba(255, 255, 255, 0.72);
  border: 1px solid rgba(5, 150, 105, 0.16);
  display: flex;
  flex-direction: column;
  text-align: center;
  transition: all 0.3s var(--cl-ease);
  box-shadow: 0 12px 30px rgba(10, 10, 11, 0.055);
}
.cl-write-card:hover {
  transform: translateY(-5px);
  border-color: rgba(5, 150, 105, 0.34);
  box-shadow: 0 18px 42px rgba(10, 10, 11, 0.10);
}
.cl-write-card.is-featured {
  background: var(--cl-white);
  transform: translateY(-10px);
  border-color: rgba(5, 150, 105, 0.28);
  box-shadow: 0 24px 55px rgba(10, 10, 11, 0.12);
}
.cl-write-card.is-featured:hover { transform: translateY(-14px); }
.cl-write-visual {
  min-height: 135px;
  border-radius: 14px;
  background-image: none !important;
  border: 1px solid rgba(5, 150, 105, 0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.35rem;
  position: relative;
  overflow: hidden;
}
.cl-write-visual::before,
.cl-write-visual::after {
  content: '';
  position: absolute;
  border-radius: 999px;
  background: rgba(5, 150, 105, 0.12);
}
.cl-write-visual::before {
  width: 145px;
  height: 12px;
  top: 28px;
  left: 28px;
}
.cl-write-visual::after {
  width: 96px;
  height: 12px;
  bottom: 30px;
  right: 28px;
}
.cl-write-card-icon {
  width: 58px;
  height: 58px;
  border-radius: 17px;
  background: var(--cl-green);
  color: var(--cl-white);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  position: relative;
  z-index: 1;
  box-shadow: none;
}
.cl-write-card-icon svg {
  width: 28px;
  height: 28px;
  stroke-width: 2.1;
}
.cl-write-card h3 {
  font-size: 1.15rem;
  line-height: 1.25;
  margin-bottom: 0.55rem;
  color: var(--cl-black);
}
.cl-write-card p {
  color: var(--cl-body);
  font-size: 0.9rem;
  line-height: 1.55;
  max-width: 28ch;
  margin-inline: auto;
  flex: 1;
}
.cl-write-link {
  align-self: center;
  margin-top: 1rem;
  color: var(--cl-black) !important;
  font-family: var(--cl-font);
  font-size: 0.86rem;
  font-weight: 800;
  text-decoration: none;
  border-bottom: 2px solid var(--cl-green);
  padding-bottom: 0.15rem;
  transition: color 0.25s var(--cl-ease);
}
.cl-write-link:hover,
.cl-write-link:focus {
  color: var(--cl-green-darker) !important;
}
@media (max-width: 968px) {
  .cl-write-head { grid-template-columns: 1fr; gap: 1.75rem; }
  .cl-write-copy { padding-top: 0; }
  .cl-write-cards { grid-auto-columns: minmax(250px, 48%); }
}
@media (max-width: 640px) {
  .cl-write-section { padding: 4.5rem 0; }
  .cl-write-stage { grid-template-columns: 1fr; }
  .cl-write-arrow { display: none; }
  .cl-write-cards { grid-auto-columns: 86%; }
  .cl-write-head h2 { max-width: 12ch; }
}

/* Numbered process cards */
.cl-process { counter-reset: step; }
.cl-process .cl-card { counter-increment: step; padding-top: 4rem; }
.cl-process .cl-card::before {
  content: counter(step);
  position: absolute;
  top: 1.5rem;
  left: 1.75rem;
  font-family: var(--cl-font);
  font-size: 0.9rem;
  font-weight: 800;
  color: var(--cl-white);
  background: var(--cl-green);
  width: 38px;
  height: 38px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s var(--cl-ease);
}
.cl-process .cl-card:hover::before {
  transform: rotate(-6deg) scale(1.08);
  background: var(--cl-green-dark);
}
.cl-process .cl-card .cl-card-icon {
  position: absolute;
  top: 1.5rem;
  right: 1.75rem;
  width: 38px;
  height: 38px;
  border-radius: 10px;
  margin-bottom: 0;
}
.cl-process .cl-card .cl-card-icon svg { width: 20px; height: 20px; }

/* Why us section — image + cards */
.cl-why-grid {
  display: grid;
  grid-template-columns: 1fr 1.15fr;
  gap: 3.5rem;
  align-items: center;
}
.cl-why-image {
  border-radius: var(--cl-radius-xl);
  overflow: hidden;
  aspect-ratio: 4/5;
  background: var(--cl-gray-100);
  box-shadow: var(--cl-shadow-lg);
  position: relative;
}
.cl-why-image img { width: 100%; height: 100%; object-fit: cover; display: block; }
.cl-why-image::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: none !important;
  z-index: 1;
}
.cl-why-stats { display: none; }
.cl-why-cards { display: flex; flex-direction: column; gap: 1rem; }
.cl-why-cards .cl-card { padding: 1.5rem 1.5rem; flex-direction: row; align-items: flex-start; gap: 1.15rem; }
.cl-why-cards .cl-card-icon { margin-bottom: 0; flex-shrink: 0; }



/* Case studies — proof section */
.cl-case-section {
  background: var(--cl-white);
  padding: 6rem 0;
  position: relative;
  overflow: hidden;
}
.cl-case-section .cl-container {
  position: relative;
  z-index: 1;
}
.cl-case-top {
  display: grid;
  grid-template-columns: 1.1fr 0.9fr;
  gap: 4rem;
  align-items: start;
  margin-bottom: 2.6rem;
}
.cl-case-label-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 2rem;
}
.cl-case-label-row .cl-eyebrow {
  margin-bottom: 0;
  background: var(--cl-white);
  box-shadow: var(--cl-shadow-sm);
}
.cl-case-label-row::after {
  content: '';
  flex: 1;
  border-top: 0;
}
.cl-case-title h2 {
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(2rem, 3.8vw, 3.2rem);
  line-height: 1.02;
  letter-spacing: -0.045em;
  max-width: 16ch;
}
.cl-case-copy {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 1.55rem;
  padding-top: 0.25rem;
}
.cl-case-copy p {
  color: var(--cl-black);
  font-size: 1rem;
  line-height: 1.7;
  max-width: 43ch;
}
.cl-case-copy .cl-btn {
  border-radius: 7px;
  padding: 0.78rem 1.35rem;
  box-shadow: none;
}
.cl-case-tabs {
  display: flex;
  justify-content: center;
  gap: 2rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}
.cl-case-tab {
  border: 0;
  background: transparent;
  color: var(--cl-body);
  font-family: var(--cl-font);
  font-size: 0.92rem;
  font-weight: 800;
  padding: 0 0 0.65rem;
  cursor: default;
  position: relative;
}
.cl-case-tab.is-active {
  color: var(--cl-black);
}
.cl-case-tab.is-active::after {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  height: 3px;
  background: var(--cl-green);
  border-radius: 999px;
}
.cl-case-card {
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 14px;
  padding: 1.6rem 1.6rem 1.25rem;
  box-shadow: 0 10px 30px rgba(10, 10, 11, 0.05);
}
.cl-case-main {
  display: grid;
  grid-template-columns: 1.2fr 0.85fr;
  gap: 2.2rem;
  align-items: stretch;
}
.cl-case-image {
  border-radius: 4px;
  overflow: hidden;
  min-height: 330px;
  background: var(--cl-gray-100);
}
.cl-case-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.cl-case-story {
  padding: 1.2rem 0.8rem 0.8rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
}
.cl-case-quote {
  font-size: 1rem;
  color: var(--cl-black);
  line-height: 1.7;
  margin-bottom: 1.7rem;
}
.cl-case-person strong {
  display: block;
  font-family: var(--cl-font);
  color: var(--cl-black);
  font-size: 0.92rem;
  margin-bottom: 0.1rem;
}
.cl-case-person span {
  display: block;
  color: var(--cl-body);
  font-size: 0.84rem;
  line-height: 1.4;
  margin-bottom: 0.55rem;
}
.cl-case-link {
  color: var(--cl-black);
  font-family: var(--cl-font);
  font-size: 0.9rem;
  font-weight: 800;
  text-decoration: none;
  border-bottom: 2px solid var(--cl-green);
  display: inline-flex;
  align-self: flex-start;
  transition: color 0.2s var(--cl-ease);
}
.cl-case-link:hover,
.cl-case-link:focus {
  color: var(--cl-green-darker);
}
.cl-case-stats {
  display: grid;
  grid-template-columns: 1fr 1px 1fr;
  align-items: center;
  margin-top: 1.45rem;
}
.cl-case-stat {
  text-align: center;
  padding: 0.1rem 1.5rem;
}
.cl-case-stat strong {
  display: block;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(2rem, 3vw, 2.55rem);
  line-height: 1;
  color: var(--cl-black);
  font-weight: 700;
  margin-bottom: 0.35rem;
}
.cl-case-stat span {
  color: var(--cl-black);
  font-size: 0.88rem;
  line-height: 1.45;
}
.cl-case-stat-divider {
  width: 1px;
  height: 58px;
  background: var(--cl-border);
}
@media (max-width: 968px) {
  .cl-case-section { padding: 4.5rem 0; }
  .cl-case-top { grid-template-columns: 1fr; gap: 1.5rem; }
  .cl-case-copy { padding-top: 0; }
  .cl-case-main { grid-template-columns: 1fr; }
  .cl-case-image { min-height: 280px; }
}
@media (max-width: 600px) {
  .cl-case-card { padding: 1rem; }
  .cl-case-tabs { justify-content: flex-start; gap: 1.2rem; }
  .cl-case-stats { grid-template-columns: 1fr; gap: 1.2rem; }
  .cl-case-stat-divider { display: none; }
  .cl-case-stat { padding: 0; }
}

/* FAQ */
.cl-faq {
  max-width: 820px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}
.cl-faq details {
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: var(--cl-radius);
  transition: all 0.25s var(--cl-ease);
}
.cl-faq details:hover { border-color: var(--cl-green); }
.cl-faq details[open] {
  border-color: var(--cl-green);
  box-shadow: var(--cl-shadow);
}
.cl-faq summary {
  padding: 1.5rem 3.75rem 1.5rem 1.75rem;
  font-family: var(--cl-font);
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--cl-black);
  cursor: pointer;
  list-style: none;
  position: relative;
  transition: color 0.2s var(--cl-ease);
}
.cl-faq summary::-webkit-details-marker { display: none; }
.cl-faq summary:hover { color: var(--cl-green); }
.cl-faq summary::after {
  content: '';
  position: absolute;
  right: 1.5rem;
  top: 50%;
  transform: translateY(-50%);
  width: 32px;
  height: 32px;
  background: var(--cl-green-ultra);
  color: var(--cl-green);
  border-radius: 50%;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23059669' stroke-width='2.5' stroke-linecap='round'%3E%3Cpath d='M12 5v14M5 12h14'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: center;
  transition: all 0.3s var(--cl-ease);
}
.cl-faq details[open] summary::after {
  background-color: var(--cl-green);
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='2.5' stroke-linecap='round'%3E%3Cpath d='M5 12h14'/%3E%3C/svg%3E");
  transform: translateY(-50%) rotate(180deg);
}
.cl-faq details p {
  padding: 0 1.75rem 1.5rem;
  color: var(--cl-body);
  font-size: 0.98rem;
  line-height: 1.7;
}

/* CTA — rich green (not black, since footer is black) */
.cl-cta {
  background-image: none !important;
  color: var(--cl-white);
  padding: 5.5rem 0;
  position: relative;
  overflow: hidden;
}
.cl-cta::before {
  content: '';
  position: absolute;
  top: -180px;
  right: -100px;
  width: 500px;
  height: 500px;
  background-image: none !important;
  border-radius: 50%;
  pointer-events: none;
}
.cl-cta::after {
  content: '';
  position: absolute;
  bottom: -220px;
  left: -150px;
  width: 600px;
  height: 600px;
  background-image: none !important;
  border-radius: 50%;
  pointer-events: none;
}
.cl-cta .cl-container {
  display: grid;
  grid-template-columns: 1.5fr 1fr;
  gap: 3rem;
  align-items: center;
  position: relative;
  z-index: 1;
}
.cl-cta h2 { color: var(--cl-white); margin-bottom: 1rem; max-width: 22ch; }
.cl-cta p { color: rgba(255, 255, 255, 0.88); font-size: 1.05rem; max-width: 42ch; }
.cl-cta .cl-actions { margin-top: 0; justify-content: flex-end; }
.cl-cta .cl-btn-primary {
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  border-color: var(--cl-white);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
}
.cl-cta .cl-btn-primary:hover,
.cl-cta .cl-btn-primary:focus {
  background: var(--cl-green-tint);
  color: var(--cl-green-darker) !important;
  border-color: var(--cl-green-tint);
  transform: translateY(-2px);
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.22);
}
.cl-cta .cl-btn-primary svg { color: var(--cl-green-darker); }
.cl-cta .cl-btn-primary:hover svg,
.cl-cta .cl-btn-primary:focus svg { color: var(--cl-green-darker); }

/* Responsive */
@media (max-width: 968px) {
  .cl-hero { padding: 4.5rem 0 4rem; }
  .cl-hero::after { background-image: none !important; }
  .cl-hero-grid { grid-template-columns: 1fr; gap: 3.5rem; }
  .cl-section { padding: 4.5rem 0; }
  .cl-section-head { margin-bottom: 2.5rem; }
  .cl-split { grid-template-columns: 1fr; gap: 2.5rem; }
  .cl-why-grid { grid-template-columns: 1fr; gap: 2.5rem; }
  .cl-grid-3, .cl-grid-4 { grid-template-columns: repeat(2, 1fr); }
  .cl-cta { padding: 4rem 0; }
  .cl-cta .cl-container { grid-template-columns: 1fr; gap: 2rem; text-align: center; }
  .cl-cta h2, .cl-cta p { max-width: none; margin-inline: auto; }
  .cl-cta .cl-actions { justify-content: center; }
}
@media (max-width: 600px) {
  .cl-container { padding: 0 1.25rem; }
  .cl-hero::before { background-position: 58% center; }
  .cl-hero::after { background: rgba(249, 250, 251, 0.82); }
  .cl-grid-3, .cl-grid-4 { grid-template-columns: 1fr; }
  .cl-card { padding: 1.75rem 1.5rem; }
  .cl-hero h1 { font-size: 2.25rem; }
  .cl-hero-badge, .cl-hero-badge-top { position: static; margin-top: 1rem; max-width: none; }
  .cl-why-cards .cl-card { flex-direction: column; }
}


/* === Final fixes from latest feedback === */
.cl-industry-cards {
  border-left: 0 !important;
  padding-left: 0 !important;
}

.cl-opt-image-card {
  padding: 0 !important;
  min-height: 250px;
  background: var(--cl-gray-100) !important;
  border: 1px solid rgba(5, 150, 105, 0.16) !important;
  box-shadow: 0 18px 42px rgba(10, 10, 11, 0.12) !important;
}
.cl-opt-image-card::before { display: none !important; }
.cl-opt-image-card img {
  width: 100%;
  height: 100%;
  min-height: 350px;
  object-fit: cover;
  display: block;
}
.cl-opt-step.is-reverse .cl-opt-card { text-align: left; }

.cl-process .cl-card {
  padding-top: 4rem;
  counter-increment: none !important;
}
.cl-process .cl-card::before { display: none !important; }
.cl-process-number {
  position: absolute;
  top: 1.5rem;
  left: 1.75rem;
  font-family: var(--cl-font);
  font-size: 0.9rem;
  font-weight: 800;
  color: var(--cl-white);
  background: var(--cl-green);
  width: 38px;
  height: 38px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s var(--cl-ease), background 0.3s var(--cl-ease);
}
.cl-process .cl-card:hover .cl-process-number {
  transform: rotate(-6deg) scale(1.08);
  background: var(--cl-green-dark);
}

.cl-case-tab { cursor: pointer; }
.cl-case-card[hidden] { display: none !important; }
.cl-case-company-logo {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 52px;
  max-width: 190px;
  margin-bottom: 1rem;
  padding: 0.65rem 0.85rem;
  border: 1px solid var(--cl-border);
  border-radius: 12px;
  background: var(--cl-white);
}
.cl-case-company-logo img {
  display: block;
  max-width: 155px;
  max-height: 34px;
  object-fit: contain;
}
.cl-case-link { display: none !important; }

/* === Latest requested fixes === */
:root {
  --cl-font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.cl-hero, .cl-section, .cl-cta,
.cl-hero *, .cl-section *, .cl-cta * {
  font-family: var(--cl-font) !important;
}
.cl-approach-title h2,
.cl-industry-aside h2,
.cl-write-head h2,
.cl-case-title h2,
.cl-case-stat strong {
  font-family: var(--cl-font) !important;
  letter-spacing: -0.045em;
}
.cl-approach-cards {
  display: grid !important;
  grid-auto-flow: column !important;
  grid-auto-columns: minmax(250px, 31.5%) !important;
  grid-template-columns: none !important;
  gap: 1rem !important;
  max-width: 930px !important;
  overflow-x: auto !important;
  scroll-snap-type: x mandatory;
  scroll-behavior: smooth;
  padding: 1.2rem 0.45rem 1.7rem;
  scrollbar-width: none;
}
.cl-approach-cards::-webkit-scrollbar { display: none; }
.cl-approach-card {
  scroll-snap-align: center;
  opacity: 0.78;
}
.cl-approach-card.is-featured {
  opacity: 1;
}
.cl-opt-image-card img {
  width: 100%;
  height: 100%;
  min-height: 350px;
  object-fit: cover;
  display: block;
}
.cl-case-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
@media (max-width: 968px) {
  .cl-approach-cards { grid-auto-columns: minmax(250px, 48%) !important; }
}
@media (max-width: 640px) {
  .cl-approach-cards { grid-auto-columns: 86% !important; }
}


/* === Requested design cleanup: no gradients + service-style approach cards === */
.cl-hero::after {
  background: rgba(249, 250, 251, 0.72) !important;
}
.cl-hero-image::after,
.cl-why-image::before,
.cl-services-section::before,
.cl-services-section::after,
.cl-approach-showcase::before,
.cl-write-section::before,
.cl-optimization-section::before,
.cl-cta::before,
.cl-cta::after {
  display: none !important;
}
.cl-section-soft,
.cl-section-warm,
.cl-services-section,
.cl-approach-showcase,
.cl-write-section,
.cl-optimization-section {
  background: #F7F6F1 !important;
  background-image: none !important;
}
.cl-trust,
.cl-section-white,
.cl-case-section {
  background: var(--cl-white) !important;
  background-image: none !important;
}
.cl-cta {
  background: var(--cl-green-darker) !important;
  background-image: none !important;
}
.cl-card,
.cl-service-card,
.cl-write-card,
.cl-approach-card,
.cl-industry-card,
.cl-case-card,
.cl-logo-img,
.cl-faq details {
  background: var(--cl-white) !important;
  background-image: none !important;
}
.cl-card-icon,
.cl-service-icon,
.cl-write-card-icon,
.cl-approach-card-icon,
.cl-hero-badge-icon {
  background: var(--cl-green) !important;
  background-image: none !important;
  color: var(--cl-white) !important;
}
.cl-card:hover .cl-card-icon,
.cl-service-card:hover .cl-service-icon,
.cl-write-card:hover .cl-write-card-icon,
.cl-approach-card:hover .cl-approach-card-icon {
  background: var(--cl-green-dark) !important;
  background-image: none !important;
  color: var(--cl-white) !important;
}
.cl-service-card::before,
.cl-service-card::after {
  display: none !important;
}
.cl-approach-showcase {
  padding: 6.25rem 0 !important;
  overflow: hidden !important;
}
.cl-approach-head {
  margin-bottom: 3rem !important;
}
.cl-approach-cards {
  display: grid !important;
  grid-auto-flow: column !important;
  grid-auto-columns: minmax(300px, 31.5%) !important;
  grid-template-columns: none !important;
  gap: 1.25rem !important;
  max-width: 100% !important;
  overflow-x: auto !important;
  scroll-snap-type: x mandatory !important;
  scroll-behavior: smooth !important;
  padding: 0.75rem 0.35rem 1.35rem !important;
  scrollbar-width: none !important;
}
.cl-approach-cards::-webkit-scrollbar {
  display: none !important;
}
.cl-approach-card,
.cl-approach-card.is-featured {
  scroll-snap-align: center !important;
  min-height: 330px !important;
  height: 100% !important;
  opacity: 1 !important;
  transform: none !important;
  text-align: left !important;
  border: 1px solid #D8D5CC !important;
  border-radius: 14px !important;
  padding: 1.55rem 1.55rem 1.25rem !important;
  box-shadow: none !important;
  display: flex !important;
  flex-direction: column !important;
  transition: background 0.25s var(--cl-ease), border-color 0.25s var(--cl-ease), box-shadow 0.25s var(--cl-ease), transform 0.25s var(--cl-ease) !important;
}
.cl-approach-card:hover,
.cl-approach-card.is-featured:hover {
  background: #EFEDE8 !important;
  border-color: #C8C4BA !important;
  transform: translateY(-2px) !important;
  box-shadow: 0 10px 24px rgba(10, 10, 11, 0.06) !important;
}
.cl-approach-visual {
  min-height: 0 !important;
  height: auto !important;
  border: 0 !important;
  border-radius: 0 !important;
  background: transparent !important;
  background-image: none !important;
  display: flex !important;
  justify-content: flex-start !important;
  align-items: center !important;
  margin: 0 0 1rem !important;
  padding: 0 0 0.95rem !important;
  border-bottom: 0;
  overflow: visible !important;
}
.cl-approach-visual::before,
.cl-approach-visual::after {
  display: none !important;
}
.cl-approach-card-icon {
  width: 42px !important;
  height: 42px !important;
  border-radius: 12px !important;
  box-shadow: none !important;
}
.cl-approach-card-icon svg {
  width: 22px !important;
  height: 22px !important;
}
.cl-approach-card h3 {
  font-size: 1.08rem !important;
  font-weight: 800 !important;
  line-height: 1.25 !important;
  color: var(--cl-black) !important;
  margin: 0 0 0.75rem !important;
}
.cl-approach-card p {
  color: var(--cl-black) !important;
  font-size: 0.9rem !important;
  line-height: 1.55 !important;
  max-width: none !important;
  margin: 0 !important;
  flex: 1 !important;
}
.cl-approach-link {
  align-self: flex-start !important;
  margin-top: 1.15rem !important;
  border-top: 0;
  border-bottom: 0 !important;
  width: 100% !important;
  padding-top: 0.95rem !important;
  color: var(--cl-black) !important;
}
.cl-approach-dot {
  background: var(--cl-white) !important;
}
.cl-write-visual,
.cl-approach-symbol,
.cl-write-symbol {
  background: var(--cl-white) !important;
  background-image: none !important;
}
.cl-write-visual::before,
.cl-write-visual::after {
  background: rgba(5, 150, 105, 0.12) !important;
}
.cl-write-card.is-featured {
  transform: none !important;
}
.cl-write-card.is-featured:hover {
  transform: translateY(-5px) !important;
}
.cl-hero h1 .cl-highlight::after {
  background: var(--cl-green-light) !important;
  background-image: none !important;
}
@media (max-width: 968px) {
  .cl-approach-cards { grid-auto-columns: minmax(280px, 48%) !important; }
}
@media (max-width: 640px) {
  .cl-approach-cards { grid-auto-columns: 86% !important; }
}


/* === Final update: improved intro + alternating solid sections + remove play icon === */
.cl-intro-section,
.cl-alt-white-section,
.cl-services-section,
.cl-write-section,
.cl-why-section,
.cl-faq-section {
  background: var(--cl-white) !important;
  background-image: none !important;
}
.cl-approach-showcase,
.cl-alt-soft-section,
.cl-optimization-section,
.cl-process-section,
.cl-case-section {
  background: #F7F6F1 !important;
  background-image: none !important;
}
.cl-intro-section {
  padding: 6rem 0 !important;
}
.cl-intro-panel {
  display: grid;
  grid-template-columns: minmax(0, 0.88fr) minmax(0, 1.12fr);
  gap: 3.25rem;
  align-items: stretch;
  padding: 3rem;
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 28px;
  box-shadow: 0 18px 48px rgba(10, 10, 11, 0.07);
}
.cl-intro-title {
  display: flex;
  flex-direction: column;
  justify-content: center;
}
.cl-intro-title h2 {
  max-width: 14ch;
  font-size: clamp(2rem, 3.8vw, 3rem);
  line-height: 1.08;
  letter-spacing: -0.045em;
}
.cl-intro-copy-card {
  position: relative;
  background: #F7F6F1;
  border: 1px solid #E2DED4;
  border-radius: 22px;
  padding: 2.15rem 2.15rem 2rem;
  overflow: hidden;
}
.cl-intro-copy-card::before {
  content: '';
  position: absolute;
  left: 0;
  top: 2rem;
  bottom: 2rem;
  width: 4px;
  border-radius: 0 999px 999px 0;
  background: var(--cl-green);
}
.cl-intro-lead {
  color: var(--cl-black) !important;
  font-family: var(--cl-font) !important;
  font-size: clamp(1.15rem, 2vw, 1.45rem) !important;
  font-weight: 700 !important;
  line-height: 1.52 !important;
  letter-spacing: -0.025em;
  margin: 0 0 1rem !important;
}
.cl-intro-note {
  color: var(--cl-body) !important;
  font-size: 1rem !important;
  line-height: 1.7 !important;
  margin: 0 !important;
  max-width: 58ch;
}
.cl-intro-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 0.65rem;
  margin-top: 1.55rem;
  padding-top: 1.25rem;
  border-top: 0;
}
.cl-intro-tags span {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.55rem 0.78rem;
  background: var(--cl-white);
  border: 1px solid #E2DED4;
  border-radius: 999px;
  color: var(--cl-black);
  font-family: var(--cl-font);
  font-size: 0.82rem;
  font-weight: 800;
  line-height: 1;
}
.cl-intro-tags span::before {
  content: '';
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: var(--cl-green);
}
.cl-approach-dots,
.cl-approach-dot {
  display: none !important;
}
@media (max-width: 968px) {
  .cl-intro-section { padding: 4.5rem 0 !important; }
  .cl-intro-panel {
    grid-template-columns: 1fr;
    gap: 1.75rem;
    padding: 2rem;
  }
  .cl-intro-title h2 { max-width: 18ch; }
}
@media (max-width: 600px) {
  .cl-intro-panel {
    padding: 1.35rem;
    border-radius: 22px;
  }
  .cl-intro-copy-card {
    padding: 1.6rem 1.35rem 1.45rem;
    border-radius: 18px;
  }
  .cl-intro-copy-card::before {
    top: 1.4rem;
    bottom: 1.4rem;
  }
}


/* === Final hero update: centered text + colorful green abstract background, no image === */
.cl-hero {
  background-image: none !important;

  padding: 6.5rem 0 5.5rem !important;
  position: relative !important;
  overflow: hidden !important;
  isolation: isolate !important;
}
.cl-hero::before {
  content: '' !important;
  position: absolute !important;
  width: 720px !important;
  height: 720px !important;
  top: -280px !important;
  left: -140px !important;
  inset: auto !important;
  background: rgba(5, 150, 105, 0.10) !important;
  background-image: none !important;
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58% !important;
  transform: rotate(-18deg) !important;
  filter: none !important;
  opacity: 1 !important;
  pointer-events: none !important;
  z-index: 0 !important;
}
.cl-hero::after {
  content: '' !important;
  position: absolute !important;
  width: 620px !important;
  height: 620px !important;
  right: -180px !important;
  bottom: -240px !important;
  inset: auto !important;
  background: rgba(16, 185, 129, 0.12) !important;
  background-image: none !important;
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56% !important;
  transform: rotate(24deg) !important;
  opacity: 1 !important;
  pointer-events: none !important;
  z-index: 0 !important;
}
.cl-hero-grid {
  display: grid !important;
  grid-template-columns: 1fr !important;
  gap: 0 !important;
  align-items: center !important;
  justify-items: center !important;
  position: relative !important;
  z-index: 1 !important;
  text-align: center !important;
}
.cl-hero-grid > div {
  max-width: 900px !important;
  width: 100% !important;
  margin: 0 auto !important;
}
.cl-hero h1 {
  margin: 0 auto 1.35rem !important;
  max-width: 14ch !important;
}
.cl-hero p {
  font-size: 1.08rem !important;
  color: var(--cl-body) !important;
  max-width: 52ch !important;
  margin: 0 auto !important;
  line-height: 1.7 !important;
}
.cl-hero .cl-eyebrow {
  margin-left: auto !important;
  margin-right: auto !important;
}
.cl-hero .cl-actions {
  display: flex !important;
  justify-content: center !important;
  gap: 0.85rem !important;
  flex-wrap: wrap !important;
  margin-top: 2.25rem !important;
}
.cl-hero .cl-social-proof {
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 1rem !important;
  margin-top: 2rem !important;
  flex-wrap: wrap !important;
}
.cl-hero .cl-rating {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 0.4rem !important;
  margin-top: 1rem !important;
  width: 100% !important;
}
.cl-hero .cl-proof-list {
  list-style: none !important;
  padding: 0 !important;
  margin: 2.2rem 0 0 !important;
  display: flex !important;
  flex-wrap: wrap !important;
  justify-content: center !important;
  gap: 1rem 1.5rem !important;
}
@media (max-width: 968px) {
  .cl-hero {
    padding: 4.8rem 0 4.3rem !important;
  }
  .cl-hero h1 {
    max-width: 15ch !important;
  }
  .cl-hero p {
    max-width: 44ch !important;
  }
}
@media (max-width: 600px) {
  .cl-hero {
    padding: 4rem 0 3.8rem !important;
  }
  .cl-hero::before {
    width: 420px !important;
    height: 420px !important;
    top: -140px !important;
    left: -120px !important;
  }
  .cl-hero::after {
    width: 360px !important;
    height: 360px !important;
    right: -120px !important;
    bottom: -140px !important;
  }
  .cl-hero h1 {
    font-size: 2.2rem !important;
  }
  .cl-hero p {
    font-size: 1rem !important;
  }
}

/* === Final approach fix: exactly 3 static cards, no carousel/swipe === */
.cl-approach-stage {
  display: block !important;
}

.cl-approach-arrow {
  display: none !important;
}

.cl-approach-cards {
  display: grid !important;
  grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
  grid-auto-flow: unset !important;
  grid-auto-columns: unset !important;
  gap: 1.35rem !important;
  max-width: 100% !important;
  margin: 0 !important;
  padding: 0 !important;
  overflow: visible !important;
  scroll-snap-type: none !important;
  scroll-behavior: auto !important;
  scrollbar-width: auto !important;
  align-items: stretch !important;
}

.cl-approach-card,
.cl-approach-card.is-featured {
  width: 100% !important;
  min-height: 330px !important;
  height: auto !important;
  scroll-snap-align: initial !important;
  opacity: 1 !important;
  transform: none !important;
}

.cl-approach-card:hover,
.cl-approach-card.is-featured:hover {
  transform: translateY(-2px) !important;
}

@media (max-width: 900px) {
  .cl-approach-cards {
    grid-template-columns: 1fr !important;
  }
}



/* ============================================================
   copylume interactive SEO / AEO / GEO experience
   Cognism-inspired tab layout using the copylume design system
   ============================================================ */
.cl-content-experience {
  background: var(--cl-white) !important;
  padding: 3.5rem 0 6.75rem !important;
  overflow: hidden;
}
.cl-content-experience * {
  box-sizing: border-box;
}
.cl-experience-head {
  max-width: 760px;
  margin: 0 auto 3.1rem;
  text-align: center;
}
.cl-experience-kicker {
  display: block;
  margin-bottom: 0.7rem;
  color: var(--cl-green);
  font-family: var(--cl-font);
  font-size: 0.84rem;
  font-weight: 800;
  line-height: 1.2;
}
.cl-experience-head h2 {
  margin: 0;
  color: var(--cl-black);
  font-family: var(--cl-font);
  font-size: clamp(2rem, 4vw, 3.25rem);
  font-weight: 800;
  line-height: 1.07;
  letter-spacing: -0.045em;
}
.cl-experience-shell {
  position: relative;
  padding-top: 1.4rem;
}
.cl-experience-tabs {
  position: relative;
  z-index: 4;
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  width: min(620px, calc(100% - 32px));
  margin: 0 auto -1.45rem;
  padding: 0.28rem;
  border: 1px solid #D8DEE0;
  border-radius: 999px;
  background: var(--cl-white);
  box-shadow: 0 8px 24px rgba(10, 10, 11, 0.07);
}
.cl-experience-tab {
  min-height: 46px;
  padding: 0.75rem 1rem;
  border: 0;
  border-radius: 999px;
  background: transparent;
  color: #30373D;
  font-family: var(--cl-font);
  font-size: 0.88rem;
  font-weight: 800;
  line-height: 1.2;
  cursor: pointer;
  transition: background-color 0.22s var(--cl-ease), color 0.22s var(--cl-ease), box-shadow 0.22s var(--cl-ease);
}
.cl-experience-tab:hover,
.cl-experience-tab:focus-visible {
  color: var(--cl-green-darker);
  outline: none;
}
.cl-experience-tab.is-active {
  background: var(--cl-green);
  color: var(--cl-white);
  box-shadow: none;
}
.cl-experience-panel {
  display: grid;
  grid-template-columns: minmax(0, 1.03fr) minmax(390px, 0.97fr);
  gap: clamp(2.2rem, 5vw, 5rem);
  align-items: center;
  min-height: 430px;
  padding: 4.2rem clamp(2rem, 4vw, 3.75rem) 3.25rem;
  border: 1px solid #DDEAE4;
  border-radius: 28px;
  background: #F3FBF7;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
}
.cl-experience-panel[hidden] {
  display: none !important;
}
.cl-experience-copy h3 {
  margin: 0 0 0.45rem;
  color: var(--cl-black);
  font-family: var(--cl-font);
  font-size: clamp(1.65rem, 3vw, 2.15rem);
  font-weight: 800;
  line-height: 1.16;
  letter-spacing: -0.035em;
}
.cl-experience-subhead {
  margin: 0 0 1.25rem !important;
  color: var(--cl-black) !important;
  font-size: 0.98rem !important;
  font-weight: 700 !important;
  line-height: 1.55 !important;
}
.cl-experience-points {
  display: grid;
  gap: 0.95rem;
  margin: 0;
  padding: 0;
  list-style: none;
}
.cl-experience-points li {
  position: relative;
  padding-left: 1.35rem;
  color: var(--cl-black);
  font-size: 0.95rem;
  line-height: 1.6;
}
.cl-experience-points li::before {
  content: '';
  position: absolute;
  top: 0.68rem;
  left: 0;
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #34D399;
}
.cl-experience-points strong {
  font-weight: 800;
}
.cl-experience-note {
  max-width: 56ch;
  margin: 1.2rem 0 0 !important;
  color: #26332D !important;
  font-size: 0.94rem !important;
  line-height: 1.65 !important;
}
.cl-experience-cta {
  display: inline-flex;
  min-height: 46px;
  align-items: center;
  justify-content: center;
  gap: 0.6rem;
  margin-top: 1.35rem;
  padding: 0.8rem 1.25rem;
  border: 2px solid var(--cl-black);
  border-radius: 999px;
  background: var(--cl-black);
  color: var(--cl-white) !important;
  font-family: var(--cl-font);
  font-size: 0.86rem;
  font-weight: 800;
  line-height: 1;
  text-decoration: none;
  transition: transform 0.22s var(--cl-ease), background-color 0.22s var(--cl-ease), border-color 0.22s var(--cl-ease);
}
.cl-experience-cta:hover,
.cl-experience-cta:focus {
  border-color: var(--cl-green-darker);
  background: var(--cl-green-darker);
  color: var(--cl-white) !important;
  transform: translateY(-2px);
}
.cl-experience-cta svg {
  width: 17px;
  height: 17px;
  stroke-width: 2.5;
}

/* Abstract Content Performance Hub */
.cl-hub {
  position: relative;
  min-height: 330px;
}
.cl-hub::before {
  content: '';
  position: absolute;
  inset: 12% 4% 5% 7%;
  border-radius: 32px;
  background: rgba(5, 150, 105, 0.07);
  filter: blur(2px);
}
.cl-hub-card {
  position: absolute;
  border: 1px solid #D9E8E1;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: none;
}
.cl-hub-main {
  z-index: 2;
  top: 62px;
  left: 19%;
  width: 58%;
  min-height: 222px;
  padding: 1rem;
  background: var(--cl-white);
}
.cl-hub-topline {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
  padding-bottom: 0.7rem;
  border-bottom: 1px solid #ECF0EE;
}
.cl-hub-brand {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  color: var(--cl-black);
  font-size: 0.74rem;
  font-weight: 800;
}
.cl-hub-brand::before {
  content: '';
  width: 20px;
  height: 20px;
  border-radius: 6px;
  background: var(--cl-green);
  box-shadow: inset 0 0 0 6px rgba(255,255,255,0.86);
}
.cl-hub-status {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  padding: 0.35rem 0.5rem;
  border-radius: 999px;
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  font-size: 0.62rem;
  font-weight: 800;
}
.cl-hub-status::before {
  content: '';
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--cl-green);
}
.cl-hub-score-row {
  display: grid;
  grid-template-columns: 0.75fr 1.25fr;
  gap: 0.75rem;
  margin-top: 0.85rem;
}
.cl-hub-score {
  padding: 0.78rem;
  border-radius: 10px;
  background: var(--cl-green-ultra);
}
.cl-hub-score small,
.cl-hub-chart small {
  display: block;
  color: var(--cl-muted);
  font-size: 0.58rem;
  font-weight: 700;
}
.cl-hub-score strong {
  display: block;
  margin-top: 0.25rem;
  color: var(--cl-green-darker);
  font-size: 1.45rem;
  line-height: 1;
}
.cl-hub-chart {
  position: relative;
  overflow: hidden;
  padding: 0.78rem;
  border-radius: 10px;
  background: #F8FAF9;
}
.cl-hub-bars {
  display: flex;
  height: 54px;
  align-items: end;
  gap: 5px;
  margin-top: 0.3rem;
}
.cl-hub-bars span {
  flex: 1;
  min-width: 5px;
  border-radius: 4px 4px 2px 2px;
  background: #A7F3D0;
}
.cl-hub-bars span:nth-child(1) { height: 28%; }
.cl-hub-bars span:nth-child(2) { height: 41%; }
.cl-hub-bars span:nth-child(3) { height: 34%; }
.cl-hub-bars span:nth-child(4) { height: 60%; }
.cl-hub-bars span:nth-child(5) { height: 74%; }
.cl-hub-bars span:nth-child(6) { height: 92%; background: var(--cl-green); }
.cl-hub-document {
  margin-top: 0.8rem;
  padding: 0.8rem;
  border: 1px solid #ECF0EE;
  border-radius: 10px;
  background: #FCFDFC;
}
.cl-hub-document-title {
  width: 62%;
  height: 8px;
  border-radius: 999px;
  background: var(--cl-black);
  opacity: 0.85;
}
.cl-hub-document-lines {
  display: grid;
  gap: 6px;
  margin-top: 0.7rem;
}
.cl-hub-document-lines span {
  display: block;
  height: 6px;
  border-radius: 999px;
  background: #DDE5E1;
}
.cl-hub-document-lines span:nth-child(2) { width: 87%; }
.cl-hub-document-lines span:nth-child(3) { width: 72%; }
.cl-hub-document-lines span:nth-child(4) { width: 91%; background: #A7F3D0; }
.cl-hub-float {
  z-index: 3;
  padding: 0.75rem;
}
.cl-hub-float strong {
  display: block;
  color: var(--cl-black);
  font-size: 0.67rem;
  line-height: 1.35;
}
.cl-hub-float span {
  display: block;
  margin-top: 0.28rem;
  color: var(--cl-muted);
  font-size: 0.56rem;
  line-height: 1.35;
}
.cl-hub-float-a {
  top: 28px;
  left: 0;
  width: 34%;
}
.cl-hub-float-b {
  top: 19px;
  right: 0;
  width: 34%;
}
.cl-hub-float-c {
  right: 0;
  bottom: 15px;
  width: 38%;
}
.cl-hub-float-d {
  bottom: 8px;
  left: 2%;
  width: 31%;
}
.cl-hub-mini-label {
  display: inline-flex;
  align-items: center;
  gap: 0.25rem;
  margin-top: 0.45rem;
  padding: 0.25rem 0.4rem;
  border-radius: 999px;
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  font-size: 0.52rem;
  font-weight: 800;
}
.cl-hub-mini-label::before {
  content: '✓';
  font-size: 0.5rem;
}
.cl-hub-connector {
  position: absolute;
  z-index: 1;
  border: 0;
  pointer-events: none;
}
.cl-hub-connector-a {
  top: 85px;
  left: 21%;
  width: 54px;
  height: 54px;
  border-right: 0;
  border-bottom: 0;
  border-radius: 18px 0 0 0;
}
.cl-hub-connector-b {
  right: 22%;
  bottom: 56px;
  width: 62px;
  height: 48px;
  border-left: 0;
  border-top: 0;
  border-radius: 0 0 18px 0;
}
.cl-hub[data-mode="aeo"] .cl-hub-score {
  background: #EFFAF5;
}
.cl-hub[data-mode="aeo"] .cl-hub-score strong::after {
  content: ' words';
  font-size: 0.58rem;
  color: var(--cl-muted);
}
.cl-hub[data-mode="geo"] .cl-hub-main {
  background: #FCFFFD;
}
.cl-hub[data-mode="geo"] .cl-hub-bars span:nth-child(1),
.cl-hub[data-mode="geo"] .cl-hub-bars span:nth-child(2),
.cl-hub[data-mode="geo"] .cl-hub-bars span:nth-child(3) {
  background: #D1FAE5;
}

/* Exact FAQ-page CTA treatment */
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
  display: block !important;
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
  color: var(--cl-green-light);
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}
.cl-final-cta-label::before {
  content: '';
  width: 18px;
  height: 3px;
  border-radius: 100px;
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
  border-radius: 999px;
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
  font-family: var(--cl-font);
  font-size: 0.95rem;
  font-weight: 700;
  line-height: 1;
  text-decoration: none;
  white-space: nowrap;
  transition: all 0.25s var(--cl-ease);
}
.cl-final-cta-button:hover,
.cl-final-cta-button:focus {
  border-color: var(--cl-green-tint);
  background: var(--cl-green-tint);
  color: var(--cl-green-darker) !important;
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.22);
  transform: translateY(-2px);
}

@media (max-width: 968px) {
  .cl-content-experience {
    padding: 3.25rem 0 5rem !important;
  }
  .cl-experience-panel {
    grid-template-columns: 1fr;
    gap: 2.5rem;
  }
  .cl-hub {
    width: min(100%, 620px);
    margin: 0 auto;
  }
  .cl-final-cta {
    grid-template-columns: 1fr;
    text-align: center;
  }
  .cl-final-cta h2,
  .cl-final-cta p {
    margin-inline: auto;
  }
  .cl-final-cta-button {
    justify-self: center;
  }
}
@media (max-width: 680px) {
  .cl-content-experience {
    padding: 2.75rem 0 4.25rem !important;
  }
  .cl-experience-head {
    margin-bottom: 2.3rem;
  }
  .cl-experience-tabs {
    width: calc(100% - 20px);
  }
  .cl-experience-tab {
    min-height: 42px;
    padding: 0.65rem 0.45rem;
    font-size: 0.72rem;
  }
  .cl-experience-panel {
    min-height: 0;
    padding: 3.7rem 1.25rem 1.6rem;
    border-radius: 22px;
  }
  .cl-experience-copy h3 {
    font-size: 1.55rem;
  }
  .cl-hub {
    min-height: 300px;
    transform: scale(0.94);
    transform-origin: center top;
    margin-bottom: -16px;
  }
  .cl-hub-main {
    left: 16%;
    width: 66%;
  }
  .cl-hub-float-a,
  .cl-hub-float-b {
    width: 37%;
  }
  .cl-hub-float-c {
    width: 42%;
  }
  .cl-hub-float-d {
    width: 36%;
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


/* ============================================================
   Homepage "What We Write" — 3-card center-focus carousel
   ============================================================ */
.cl-home-write-section {
  position: relative;
  overflow: hidden;
  padding: 6.5rem 0;
  background: #E9F8F1 !important;
  font-family: var(--cl-font);
}

.cl-home-write-section::before,
.cl-home-write-section::after {
  content: '';
  position: absolute;
  border-radius: 50%;
  background: rgba(5, 150, 105, 0.07);
  pointer-events: none;
}

.cl-home-write-section::before {
  top: -220px;
  left: -180px;
  width: 520px;
  height: 520px;
}

.cl-home-write-section::after {
  right: -190px;
  bottom: -250px;
  width: 560px;
  height: 560px;
}

.cl-home-write-section .cl-container {
  position: relative;
  z-index: 1;
}

.cl-home-write-top {
  display: grid;
  grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
  gap: 4rem;
  align-items: start;
  margin-bottom: 3.2rem;
}

.cl-home-write-symbol-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.7rem;
}

.cl-home-write-symbol {
  display: grid;
  width: 54px;
  height: 54px;
  flex: 0 0 auto;
  place-items: center;
  border: 1px solid rgba(5, 150, 105, 0.16);
  border-radius: 16px;
  background: var(--cl-white);
  color: var(--cl-green);
  box-shadow: none;
}

.cl-home-write-symbol svg {
  display: block;
  width: 26px;
  height: 26px;
  stroke-width: 2.2;
}

.cl-home-write-symbol-row::after {
  content: '';
  flex: 1;
  max-width: 390px;
  border-top: 0;
}

.cl-home-write-title h2 {
  max-width: 10ch;
  margin: 0;
  color: var(--cl-black);
  font-size: clamp(2.4rem, 4.5vw, 3.7rem);
  font-weight: 800;
  line-height: 0.98;
  letter-spacing: -0.055em;
}

.cl-home-write-copy {
  padding-top: 1rem;
}

.cl-home-write-copy p {
  max-width: 43ch;
  margin: 0 0 1.5rem;
  color: var(--cl-dark);
  font-size: 1rem;
  line-height: 1.72;
}

.cl-home-write-copy .cl-btn {
  min-height: 48px;
  padding: 0.82rem 1.25rem;
  border-radius: 8px;
  box-shadow: none;
}

.cl-home-write-stage {
  display: grid;
  grid-template-columns: 48px minmax(0, 1fr) 48px;
  gap: 1rem;
  align-items: center;
}

.cl-home-write-arrow {
  display: grid;
  width: 48px;
  height: 48px;
  place-items: center;
  border: 1px solid rgba(5, 150, 105, 0.18);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.94);
  color: var(--cl-black);
  box-shadow: 0 9px 22px rgba(10, 10, 11, 0.07);
  cursor: pointer;
  transition: all 0.22s var(--cl-ease);
}

.cl-home-write-arrow:hover,
.cl-home-write-arrow:focus {
  border-color: var(--cl-green);
  background: var(--cl-green);
  color: var(--cl-white);
  outline: none;
  transform: translateY(-2px);
}

.cl-home-write-arrow svg {
  display: block;
  width: 21px;
  height: 21px;
  stroke-width: 2.35;
}

.cl-home-write-track {
  --cl-drag-x: 0px;
  position: relative;
  min-width: 0;
  min-height: 430px;
  overflow: hidden;
  cursor: grab;
  touch-action: pan-y;
  user-select: none;
}

.cl-home-write-track.is-dragging {
  cursor: grabbing;
}

.cl-home-write-card {
  --cl-card-x: 210%;
  --cl-card-scale: 0.88;
  --cl-card-opacity: 0;
  position: absolute;
  top: 50%;
  left: 50%;
  z-index: 0;
  display: flex;
  width: min(36%, 390px);
  min-width: 270px;
  min-height: 350px;
  flex-direction: column;
  padding: 1rem 1rem 1.35rem;
  border: 1px solid rgba(5, 150, 105, 0.15);
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.72);
  box-shadow: 0 12px 30px rgba(10, 10, 11, 0.05);
  opacity: var(--cl-card-opacity);
  transform:
    translate(-50%, -50%)
    translateX(calc(var(--cl-card-x) + var(--cl-drag-x)))
    scale(var(--cl-card-scale));
  pointer-events: none;
  will-change: transform, opacity;
  transition:
    transform 560ms cubic-bezier(0.22, 1, 0.36, 1),
    opacity 440ms ease,
    min-height 560ms cubic-bezier(0.22, 1, 0.36, 1),
    padding 560ms cubic-bezier(0.22, 1, 0.36, 1),
    background-color 360ms ease,
    box-shadow 440ms ease,
    border-color 360ms ease;
}

.cl-home-write-track.is-dragging .cl-home-write-card {
  transition: none;
}

.cl-home-write-card.is-before {
  --cl-card-x: -210%;
}

.cl-home-write-card.is-left {
  --cl-card-x: -96%;
  --cl-card-scale: 0.89;
  --cl-card-opacity: 0.54;
  z-index: 1;
  pointer-events: auto;
}

.cl-home-write-card.is-active {
  --cl-card-x: 0%;
  --cl-card-scale: 1;
  --cl-card-opacity: 1;
  min-height: 415px;
  padding: 1.15rem 1.15rem 1.55rem;
  border-color: rgba(5, 150, 105, 0.30);
  background: var(--cl-white);
  box-shadow: 0 24px 56px rgba(10, 10, 11, 0.13);
  z-index: 3;
  pointer-events: auto;
}

.cl-home-write-card.is-right {
  --cl-card-x: 96%;
  --cl-card-scale: 0.89;
  --cl-card-opacity: 0.54;
  z-index: 1;
  pointer-events: auto;
}

.cl-home-write-card.is-after {
  --cl-card-x: 210%;
}

.cl-home-write-card.is-left:hover,
.cl-home-write-card.is-right:hover {
  --cl-card-scale: 0.92;
  --cl-card-opacity: 0.82;
  border-color: rgba(5, 150, 105, 0.30);
  cursor: pointer;
}

.cl-home-write-visual {
  position: relative;
  display: grid;
  min-height: 155px;
  place-items: center;
  margin-bottom: 1.25rem;
  overflow: hidden;
  border: 1px solid rgba(5, 150, 105, 0.12);
  border-radius: 14px;
  background: #F3FBF7;
}

.cl-home-write-card.is-active .cl-home-write-visual {
  min-height: 195px;
}

.cl-home-write-visual::before,
.cl-home-write-visual::after {
  content: '';
  position: absolute;
  height: 11px;
  border-radius: 999px;
  background: rgba(5, 150, 105, 0.11);
}

.cl-home-write-visual::before {
  top: 30px;
  left: 26px;
  width: 125px;
}

.cl-home-write-visual::after {
  right: 26px;
  bottom: 30px;
  width: 92px;
}

.cl-home-write-illustration {
  position: relative;
  z-index: 1;
  display: block;
  width: min(76%, 210px);
  color: var(--cl-green);
}

.cl-home-write-illustration svg {
  display: block;
  width: 100%;
  height: auto;
}

.cl-home-write-card.is-active .cl-home-write-illustration {
  width: min(80%, 230px);
}

.cl-home-write-card h3 {
  margin: 0 0 0.55rem;
  color: var(--cl-black);
  font-size: 1.08rem;
  font-weight: 800;
  line-height: 1.25;
  text-align: center;
}

.cl-home-write-card.is-active h3 {
  font-size: 1.22rem;
}

.cl-home-write-card p {
  max-width: 30ch;
  margin: 0 auto;
  color: var(--cl-body);
  font-size: 0.86rem;
  line-height: 1.58;
  text-align: center;
}

.cl-home-write-card.is-active p {
  font-size: 0.93rem;
}

.cl-home-write-link {
  align-self: center;
  margin-top: auto;
  padding-top: 1rem;
  border-bottom: 0;
  color: var(--cl-black) !important;
  font-size: 0.84rem;
  font-weight: 800;
  line-height: 1.2;
  text-decoration: none !important;
}

.cl-home-write-link:hover,
.cl-home-write-link:focus,
.cl-home-write-link:visited {
  border-bottom: 0;
  text-decoration: none !important;
}

.cl-home-write-meta {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.7rem;
  margin-top: 1.6rem;
}

.cl-home-write-count {
  color: var(--cl-green-darker);
  font-size: 0.78rem;
  font-weight: 800;
}

.cl-home-write-dots {
  display: flex;
  align-items: center;
  gap: 0.38rem;
}

.cl-home-write-dot {
  width: 7px;
  height: 7px;
  padding: 0;
  border: 0;
  border-radius: 50%;
  background: rgba(5, 150, 105, 0.25);
  cursor: pointer;
  transition: all 0.2s ease;
}

.cl-home-write-dot.is-active {
  width: 22px;
  border-radius: 999px;
  background: var(--cl-green);
}

@media (max-width: 968px) {
  .cl-home-write-section {
    padding: 5rem 0;
  }

  .cl-home-write-top {
    grid-template-columns: 1fr;
    gap: 1.8rem;
  }

  .cl-home-write-copy {
    padding-top: 0;
  }

  .cl-home-write-track {
    min-height: 430px;
  }

  .cl-home-write-card {
    width: min(42%, 390px);
  }
}

@media (max-width: 720px) {
  .cl-home-write-section {
    padding: 4.5rem 0;
  }

  .cl-home-write-stage {
    grid-template-columns: 42px minmax(0, 1fr) 42px;
    gap: 0.55rem;
  }

  .cl-home-write-arrow {
    width: 42px;
    height: 42px;
  }

  .cl-home-write-track {
    min-height: 410px;
    overflow: hidden;
  }

  .cl-home-write-card {
    width: calc(100% - 12px);
    min-width: 0;
    min-height: 380px;
  }

  .cl-home-write-card.is-left {
    --cl-card-x: -112%;
    --cl-card-opacity: 0;
    pointer-events: none;
  }

  .cl-home-write-card.is-right {
    --cl-card-x: 112%;
    --cl-card-opacity: 0;
    pointer-events: none;
  }

  .cl-home-write-card.is-active {
    min-height: 390px;
  }

  .cl-home-write-title h2 {
    max-width: 12ch;
  }
}

/* === Shared sizing and icon treatment from the pricing page === */
.cl-hero {
  height: 960px !important;
  min-height: 960px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  padding: 0 !important;
}

.cl-hero > .cl-container {
  width: 100% !important;
}

.cl-card-icon,
.cl-approach-card-icon,
.cl-write-card-icon,
.cl-home-write-card-icon,
.cl-hero-badge-icon {
  background: transparent !important;
  background-image: none !important;
  color: #35B455 !important;
  border: 0 !important;
  border-radius: 0 !important;
  box-shadow: none !important;
  transform: none !important;
}

.cl-card:hover .cl-card-icon,
.cl-approach-card:hover .cl-approach-card-icon,
.cl-write-card:hover .cl-write-card-icon,
.cl-home-write-card:hover .cl-home-write-card-icon {
  background: transparent !important;
  background-image: none !important;
  color: #35B455 !important;
  box-shadow: none !important;
  transform: none !important;
}

.cl-card-icon svg,
.cl-approach-card-icon svg,
.cl-write-card-icon svg,
.cl-home-write-card-icon svg {
  width: 42px !important;
  height: 42px !important;
  stroke-width: 1.8 !important;
}

.cl-industry-icon {
  width: 44px !important;
  height: 44px !important;
  color: #35B455 !important;
}

.cl-industry-icon svg {
  width: 40px !important;
  height: 40px !important;
  stroke-width: 1.8 !important;
}

/* === Pricing-page visual system: exact hero, centered content and square UI === */
.cl-hero {
  box-sizing: border-box !important;
  height: 960px !important;
  min-height: 960px !important;
  padding: 0 !important;
  background-image: none !important;
  border-bottom: 1px solid var(--cl-border) !important;
}

.cl-hero::before {
  inset: auto !important;
  width: 720px !important;
  height: 720px !important;
  top: -280px !important;
  left: -140px !important;
  background: rgba(5, 150, 105, 0.10) !important;
  background-image: none !important;
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58% !important;
  transform: rotate(-18deg) !important;
  filter: none !important;
  opacity: 1 !important;
}

.cl-hero::after {
  inset: auto !important;
  width: 620px !important;
  height: 620px !important;
  right: -180px !important;
  bottom: -240px !important;
  background: rgba(16, 185, 129, 0.12) !important;
  background-image: none !important;
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56% !important;
  transform: rotate(24deg) !important;
  opacity: 1 !important;
}

.cl-hero-grid {
  min-height: 100% !important;
  display: flex !important;
  flex-direction: column !important;
  align-items: center !important;
  justify-content: center !important;
  text-align: center !important;
  transform: translateY(-70px);
}

.cl-hero-grid > div {
  display: flex !important;
  width: min(100%, 930px) !important;
  max-width: 930px !important;
  flex-direction: column !important;
  align-items: center !important;
  justify-content: center !important;
  margin: 0 auto !important;
  text-align: center !important;
}

.cl-hero h1,
.cl-hero p {
  margin-left: auto !important;
  margin-right: auto !important;
  text-align: center !important;
}

.cl-hero .cl-actions,
.cl-hero .cl-social-proof,
.cl-hero .cl-rating {
  justify-content: center !important;
}

/* Preserve intentionally circular avatars, dots and decorative artwork. */
.cl-eyebrow,
.cl-btn,
.cl-final-cta-button,
.cl-analysis-modal-close,
.cl-friction-cta-submit,
.cl-friction-cta-field input,
.cl-friction-cta-field select,
.cl-card,
.cl-intro-panel,
.cl-intro-copy-card,
.cl-experience-tabs,
.cl-experience-tab,
.cl-experience-panel,
.cl-approach-card,
.cl-approach-visual,
.cl-industry-aside,
.cl-industry-card,
.cl-opt-image-card,
.cl-opt-card,
.cl-write-card,
.cl-write-visual,
.cl-why-image,
.cl-case-tab,
.cl-case-card,
.cl-case-image,
.cl-faq details,
.cl-home-write-card,
.cl-home-write-visual,
.cl-friction-cta-card,
.cl-analysis-modal-card {
  border-radius: 0 !important;
}

.cl-btn,
.cl-final-cta-button,
.cl-analysis-modal-close,
.cl-friction-cta-submit {
  box-shadow: none !important;
}

@media (max-width: 700px) {
  .cl-hero-grid {
    transform: translateY(-45px);
  }

  .cl-hero::before {
    width: 420px !important;
    height: 420px !important;
    top: -140px !important;
    left: -120px !important;
  }

  .cl-hero::after {
    width: 360px !important;
    height: 360px !important;
    right: -120px !important;
    bottom: -140px !important;
  }
}
</style>

<style id="copylume-solid-system-excluding-hero-cta">
/* ============================================================
   FINAL SOLID-COLOR SYSTEM — ORIGINAL HERO AND CTA EXCLUDED
   - H1-H4 use title-case source text
   - Descriptive copy stays sentence case
   - No gradients or green glow shadows
   - More varied but controlled accent colors
   - Original hero and final CTA remain unchanged
   ============================================================ */
:root {
  --cl-navy: #17324D;
  --cl-blue: #2563EB;
  --cl-amber: #D97706;
  --cl-coral: #C2415B;
  --cl-slate: #334155;
  --cl-copy: #5D6B78;
  --cl-soft-blue: #EEF4FF;
  --cl-soft-amber: #FFF7E6;
  --cl-soft-coral: #FFF1F3;
  --cl-solid-green: #0B7A55;
  --cl-solid-mint: #EAF7F1;
}

/* Heading hierarchy and text color. */
.cl-hero h1,
.cl-section h1,
.cl-section h2,
.cl-section h3,
.cl-section h4,
.cl-cta h1,
.cl-cta h2,
.cl-cta h3,
.cl-cta h4,
.cl-final-cta-section h1,
.cl-final-cta-section h2,
.cl-final-cta-section h3,
.cl-final-cta-section h4 {
  text-transform: none !important;
}

.cl-section h2,
.cl-content-experience h2,
.cl-home-write-section h2 { color: var(--cl-navy) !important; }
.cl-section h3,
.cl-content-experience h3,
.cl-home-write-section h3 { color: var(--cl-slate) !important; }
.cl-section h4 { color: #475569 !important; }

.cl-hero p,
.cl-section p,
.cl-section li,
.cl-content-experience p,
.cl-home-write-section p,
.cl-case-person span,
.cl-case-stat span {
  color: var(--cl-copy) !important;
  text-transform: none !important;
}

/* Solid section backgrounds only. */
.cl-content-experience,
.cl-services-section,
.cl-why-section,
.cl-faq-section {
  background: #FFFFFF !important;
  background-image: none !important;
}

.cl-approach-showcase,
.cl-process-section,
.cl-case-section {
  background: #F4F7F9 !important;
  background-image: none !important;
}

.cl-optimization-section {
  background: var(--cl-solid-mint) !important;
  background-image: none !important;
}

.cl-home-write-section {
  background: var(--cl-soft-blue) !important;
  background-image: none !important;
}

.cl-cta {
  background: var(--cl-navy) !important;
  background-image: none !important;
}


/* Remove decorative blobs, grids and visual glow layers from page sections. */
.cl-approach-showcase::before,
.cl-approach-showcase::after,
.cl-services-section::before,
.cl-services-section::after,
.cl-optimization-section::before,
.cl-optimization-section::after,
.cl-write-section::before,
.cl-write-section::after,
.cl-home-write-section::before,
.cl-home-write-section::after,
.cl-case-section::before,
.cl-case-section::after,
.cl-cta::before,
.cl-cta::after,
.cl-hub::before {
  display: none !important;
}

/* Solid cards and controls. */
.cl-card,
.cl-approach-card,
.cl-industry-card,
.cl-opt-image-card,
.cl-write-card,
.cl-home-write-card,
.cl-case-card,
.cl-faq details,
.cl-experience-panel,
.cl-experience-tabs,
.cl-hub-card,
.cl-intro-panel,
.cl-intro-copy-card {
  background: #FFFFFF !important;
  background-image: none !important;
  box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08) !important;
}

.cl-card:hover,
.cl-approach-card:hover,
.cl-industry-card:hover,
.cl-write-card:hover,
.cl-home-write-card:hover,
.cl-case-card:hover {
  box-shadow: 0 16px 34px rgba(15, 23, 42, 0.12) !important;
}

.cl-experience-panel {
  border-color: #D7E2EA !important;
  background: #F7FAFC !important;
}

.cl-experience-tab.is-active,
.cl-btn-primary,
.cl-process-number,
.cl-hub-brand::before,
.cl-hub-status::before,
.cl-experience-points li::before {
  background: var(--cl-solid-green) !important;
  background-image: none !important;
}

.cl-btn,
.cl-experience-cta,
.cl-home-write-arrow,
.cl-approach-arrow,
.cl-case-tab,
.cl-experience-tab {
  box-shadow: none !important;
}

/* Controlled accent variety: green remains primary, other colors improve hierarchy. */
.cl-approach-card:nth-child(2) .cl-approach-card-icon,
.cl-industry-card:nth-child(4n + 2) .cl-industry-icon,
.cl-process .cl-card:nth-child(3n + 2) .cl-card-icon,
.cl-why-cards .cl-card:nth-child(2) .cl-card-icon {
  color: var(--cl-blue) !important;
}

.cl-approach-card:nth-child(3) .cl-approach-card-icon,
.cl-industry-card:nth-child(4n + 3) .cl-industry-icon,
.cl-process .cl-card:nth-child(3n + 3) .cl-card-icon,
.cl-why-cards .cl-card:nth-child(3) .cl-card-icon {
  color: var(--cl-amber) !important;
}

.cl-industry-card:nth-child(4n) .cl-industry-icon,
.cl-home-write-card:nth-child(4n) .cl-home-write-illustration {
  color: var(--cl-coral) !important;
}

.cl-approach-card:nth-child(1) { border-top: 4px solid var(--cl-solid-green) !important; }
.cl-approach-card:nth-child(2) { border-top: 4px solid var(--cl-blue) !important; }
.cl-approach-card:nth-child(3) { border-top: 4px solid var(--cl-amber) !important; }
</style>

<style id="copylume-sticky-industry-layout">
/* === Reliable service-page-style sticky industry layout === */
@media (min-width: 969px) {
  html,
  body.copylume-theme.copylume-home-reference,
  body.copylume-theme.copylume-home-reference .copylume-page,
  body.copylume-theme.copylume-home-reference main {
    overflow-x: clip !important;
    overflow-y: visible !important;
  }

  .cl-services-section,
  .cl-services-section > .cl-container,
  .cl-industry-layout {
    overflow: visible !important;
  }

  .cl-industry-layout {
    align-items: start !important;
  }

  .cl-industry-aside {
    position: -webkit-sticky !important;
    position: sticky !important;
    top: 120px !important;
    align-self: start !important;
    height: max-content !important;
    max-height: none !important;
    padding-right: 2.4rem !important;
    overflow: visible !important;
    z-index: 2;
  }

  .cl-industry-aside-sticky {
    position: static !important;
    top: auto !important;
  }
}

@media (max-width: 968px) {
  .cl-industry-aside,
  .cl-industry-aside-sticky {
    position: static !important;
    top: auto !important;
    height: auto !important;
  }
}
</style>

<!-- ================== HERO — COPYLUME EDITORIAL GRID ================== -->
<style id="copylume-editorial-grid-hero">
@import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&family=IBM+Plex+Mono:wght@400;500&display=swap');

.cl-v2-hero {
  --v2-paper: #FFFFFF;
  --v2-accent: #0F7A56;
  position: relative;
  min-height: 0;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  isolation: isolate;
  margin: 0 !important;
  padding: 0 !important;
  background: var(--v2-paper);
  color: #14120F;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
}
.cl-v2-hero, .cl-v2-hero * { box-sizing: border-box; }
.cl-v2-hero a { color: #14120F; text-decoration: none; }
.cl-v2-hero a:hover { color: var(--v2-accent); }
.cl-v2-sr-only { position: absolute !important; width: 1px !important; height: 1px !important; padding: 0 !important; margin: -1px !important; overflow: hidden !important; clip: rect(0,0,0,0) !important; white-space: nowrap !important; border: 0 !important; }

.cl-v2-ticker {
  position: relative;
  z-index: 24;
  overflow: hidden;
  border-top: 0;
  border-bottom: 1px solid #E5E7EB;
  background: #FFFFFF;
  color: #14120F;
}
.cl-v2-ticker-track {
  display: flex;
  width: max-content;
  animation: clV2Tick 30s linear infinite;
}
.cl-v2-ticker-set {
  display: flex;
  align-items: center;
  gap: 30px;
  padding: 8px 30px 8px 0;
  font-family: 'IBM Plex Mono', monospace;
  font-size: 11px;
  letter-spacing: .1em;
  text-transform: uppercase;
}
.cl-v2-ticker-set span { white-space: nowrap; }
.cl-v2-ticker-set a {
  color: #14120F !important;
  text-decoration: none !important;
  white-space: nowrap;
  transition: color .2s ease;
}
.cl-v2-ticker-set a:hover,
.cl-v2-ticker-set a:focus-visible {
  color: var(--v2-accent) !important;
}
.cl-v2-ticker-set .is-accent { color: var(--v2-accent); }

.cl-v2-brandbar {
  position: relative;
  z-index: 20;
  display: block;
  padding: 0;
  border-bottom: 0;
  background: #FFFFFF;
  animation: clV2In .6s ease both;
}

/* Homepage only: place the site's existing header/menu inside the hero. */
#cl-v2-header-slot {
  width: 100%;
  min-height: 1px;
  position: relative;
  z-index: 21;
  background: #FFFFFF;
}
#cl-v2-header-slot > header,
#cl-v2-header-slot > .site-header,
#cl-v2-header-slot > .main-header,
#cl-v2-header-slot > #site-header,
#cl-v2-header-slot > [data-cl-v2-moved-header] {
  position: relative !important;
  top: auto !important;
  right: auto !important;
  bottom: auto !important;
  left: auto !important;
  width: 100% !important;
  max-width: none !important;
  margin: 0 !important;
  transform: none !important;
  z-index: 22 !important;
}
#cl-v2-header-slot [data-cl-v2-moved-header],
#cl-v2-header-slot [data-cl-v2-moved-header] * {
  box-sizing: border-box;
}

.cl-v2-main {
  position: relative;
  z-index: 1;
  flex: 0 0 auto;
  display: flex;
  align-items: center;
  width: 100%;
  min-height: 760px;
  overflow: hidden;
  margin-bottom: 0;
  background: #0B7A55;
}
.cl-v2-main::before {
  display: none;
}
/* Service-page-style white curve. Keep it shallow so the green hero runs
   lower while the next section begins immediately after the hero. */
.cl-v2-main::after {
  content: '';
  position: absolute;
  left: -7%;
  right: -7%;
  bottom: -88px;
  height: 128px;
  border-radius: 50% 50% 0 0 / 100% 100% 0 0;
  background: #FFFFFF;
  pointer-events: none;
  z-index: 4;
}
.cl-v2-inner {
  position: relative;
  z-index: 2;
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(420px, 1fr);
  gap: clamp(32px, 3.2vw, 52px);
  align-items: center;
  width: min(100% - 64px, 1160px);
  margin: 0 auto;
  padding: clamp(54px, 6vh, 76px) 0 clamp(74px, 7vh, 92px);
}
.cl-v2-copy {
  position: relative;
  z-index: 3;
  width: 100%;
  min-width: 0;
  margin: 0;
  padding: 0;
  border: 0;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  justify-content: center;
  text-align: left;
}
.cl-v2-title {
  margin: 0 !important;
  color: #FFFFFF !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-weight: 800 !important;
  font-size: clamp(42px, 4.65vw, 70px) !important;
  line-height: .98 !important;
  letter-spacing: -.045em !important;
  text-transform: none !important;
  max-width: 720px !important;
  text-align: left !important;
  text-wrap: balance;
  text-shadow: none;
}
.cl-v2-line { display: block; overflow: hidden; }
.cl-v2-line > span {
  display: block;
  animation: clV2Line .85s cubic-bezier(.16,.9,.24,1) both;
}
.cl-v2-line:nth-child(1) > span { animation-delay: .1s; }
.cl-v2-line:nth-child(2) > span { animation-delay: .22s; }
.cl-v2-line:nth-child(3) > span { animation-delay: .34s; }
.cl-v2-roll-window {
  display: inline-block;
  height: 1.16em;
  overflow: hidden;
  vertical-align: bottom;
  position: relative;
  top: .13em;
  color: #D1FAE5;
}
.cl-v2-roll {
  display: block;
  animation: clV2Roll 11s cubic-bezier(.7,0,.2,1) 1.4s infinite both;
}
.cl-v2-roll span { display: block; height: 1.16em; line-height: 1.16; white-space: nowrap; }

.cl-v2-description {
  margin: clamp(22px, 3vh, 30px) 0 0 !important;
  color: #E8F3EE !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: clamp(14.5px, 1.05vw, 16.5px) !important;
  line-height: 1.62 !important;
  font-weight: 450 !important;
  text-align: left !important;
  max-width: 650px !important;
  text-wrap: pretty;
}
.cl-v2-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-start;
  gap: 10px;
  margin-top: clamp(22px, 3vh, 30px);
  animation: clV2In .8s ease .5s both;
}
.cl-v2-action {
  display: inline-flex;
  align-items: center;
  min-height: 50px;
  padding: 14px 21px;
  border: 1px solid #14120F;
  border-radius: 0 !important;
  box-shadow: none !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: 14.5px;
  font-weight: 600;
  line-height: 1.2;
  letter-spacing: -.015em;
  transition: background .2s ease, color .2s ease;
}
.cl-v2-action-primary {
  gap: 34px;
  padding-left: 24px;
  padding-right: 20px;
  background: #14120F;
  color: #FFFFFF !important;
}
.cl-v2-action-primary:hover,
.cl-v2-action-primary:focus { background: #2B2A27; color: #FFFFFF !important; border-color: #2B2A27; }
.cl-v2-action-secondary { background: rgba(255, 255, 255, 0.72); color: #14120F !important; border-color: #14120F; }
.cl-v2-action-secondary:hover,
.cl-v2-action-secondary:focus { background: #14120F; color: #FFFFFF !important; border-color: #14120F; }
.cl-v2-action-arrow { font-family: 'IBM Plex Mono', monospace; font-size: 15px; }

.cl-v2-trust {
  list-style: none;
  margin: 20px 0 0;
  padding: 0;
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-start;
  align-items: center;
  gap: 10px 22px;
  color: #F0FDF4;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: 12.75px;
  font-weight: 600;
  line-height: 1.4;
}
.cl-v2-trust li {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  white-space: nowrap;
}
.cl-v2-trust li::before {
  content: '✓';
  color: #A7F3D0;
  font-family: 'IBM Plex Mono', monospace;
  font-size: 12px;
  font-weight: 700;
}


/* Right-side transparent hero artwork. The bottom fade blends the PNG into
   the solid green hero so the image never looks abruptly cut off. */
.cl-v2-visual {
  position: relative;
  z-index: 2;
  min-width: 0;
  min-height: 520px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.cl-v2-image-wrap {
  position: relative;
  width: min(100%, 620px);
  min-height: 500px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.cl-v2-image-wrap::before {
  content: '';
  position: absolute;
  left: 14%;
  right: 4%;
  bottom: 46px;
  height: 54px;
  background: rgba(2, 44, 32, 0.28);
  filter: blur(28px);
  border-radius: 50%;
  pointer-events: none;
  z-index: 0;
}
.cl-v2-image-wrap::after {
  content: '';
  position: absolute;
  left: 0;
  right: -2%;
  bottom: 0;
  height: 150px;
  background: linear-gradient(to bottom, rgba(11, 122, 85, 0) 0%, rgba(11, 122, 85, 0.76) 62%, #0B7A55 100%);
  pointer-events: none;
  z-index: 2;
}
.cl-v2-hero-image {
  position: relative;
  z-index: 1;
  display: block;
  width: 100%;
  max-width: 620px;
  height: auto;
  max-height: 590px;
  object-fit: contain;
  object-position: center;
  filter: drop-shadow(0 22px 30px rgba(2, 44, 32, 0.20));
}

@keyframes clV2Line { from { clip-path: inset(0 0 108% 0); } to { clip-path: inset(0 0 -12% 0); } }
@keyframes clV2Rule { from { transform: scaleX(0); } to { transform: scaleX(1); } }
@keyframes clV2In { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
@keyframes clV2Tick { from { transform: translateX(0); } to { transform: translateX(-50%); } }
@keyframes clV2Caret { 0%, 48% { opacity: 1; } 49%, 100% { opacity: 0; } }
@keyframes clV2Roll {
  0%, 19% { transform: translateY(0); }
  22%, 44% { transform: translateY(-20%); }
  47%, 69% { transform: translateY(-40%); }
  72%, 94% { transform: translateY(-60%); }
  97%, 100% { transform: translateY(-80%); }
}

@media (max-width: 980px) {
  .cl-v2-hero { min-height: auto; }
  .cl-v2-main { min-height: 0; }
  .cl-v2-inner {
    grid-template-columns: 1fr;
    gap: 14px;
    width: min(100% - 40px, 760px);
    padding: 58px 0 78px;
  }
  .cl-v2-copy {
    align-items: center;
    text-align: center;
  }
  .cl-v2-title,
  .cl-v2-description {
    text-align: center !important;
    margin-left: auto !important;
    margin-right: auto !important;
  }
  .cl-v2-actions,
  .cl-v2-trust {
    justify-content: center;
  }
  .cl-v2-visual {
    min-height: 390px;
    justify-content: center;
  }
  .cl-v2-image-wrap {
    width: min(100%, 620px);
    min-height: 390px;
  }
  .cl-v2-hero-image {
    max-width: 620px;
    max-height: 470px;
  }
  .cl-v2-image-wrap::after {
    height: 120px;
  }
}
@media (max-width: 700px) {
  .cl-v2-main {
    min-height: 0;
    margin-bottom: 0;
    overflow: hidden;
  }
  .cl-v2-inner {
    width: min(100% - 32px, 620px);
    gap: 6px;
    padding: 46px 0 62px;
  }
  .cl-v2-main::before {
    display: none;
  }
  .cl-v2-main::after {
    bottom: -58px;
    height: 82px;
  }
  .cl-v2-title {
    font-size: clamp(38px, 11.4vw, 54px) !important;
    line-height: 1 !important;
    max-width: 11.5ch !important;
    text-align: center !important;
  }
  .cl-v2-description {
    margin-top: 22px !important;
    max-width: 34rem !important;
    text-align: center !important;
  }
  .cl-v2-actions { align-items: stretch; }
  .cl-v2-action { width: 100%; justify-content: space-between; }
  .cl-v2-action-secondary { justify-content: center; }
  .cl-v2-trust { margin-top: 20px; gap: 9px 18px; }
  .cl-v2-trust li { white-space: normal; justify-content: center; }
  .cl-v2-visual {
    min-height: 300px;
    margin-top: 4px;
  }
  .cl-v2-image-wrap {
    min-height: 300px;
  }
  .cl-v2-hero-image {
    width: 112%;
    max-width: 560px;
    max-height: 380px;
  }
  .cl-v2-image-wrap::before {
    bottom: 30px;
    height: 40px;
  }
  .cl-v2-image-wrap::after {
    left: -6%;
    right: -6%;
    height: 95px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .cl-v2-hero * { animation-duration: .001s !important; }
  .cl-v2-ticker-track { transform: none !important; }
  .cl-v2-caret { opacity: 1 !important; }
}
</style>

<section class="cl-v2-hero" aria-labelledby="cl-v2-title">
  <div class="cl-v2-ticker" aria-label="Featured Copylume pages">
    <div class="cl-v2-ticker-track">
      <div class="cl-v2-ticker-set">
        <a href="<?= copylume_url('tools/autopilot') ?>">Autopilot</a><span class="is-accent" aria-hidden="true">◆</span>
        <a href="<?= copylume_url('tools/content-optimizer') ?>">Content Optimizer</a><span class="is-accent" aria-hidden="true">◆</span>
        <a href="<?= copylume_url('blog') ?>">Latest Blog</a><span class="is-accent" aria-hidden="true">◆</span>
        <a href="<?= copylume_url('services') ?>">B2B Content Writing Services</a><span class="is-accent" aria-hidden="true">◆</span>
        <a href="<?= copylume_url('services/seo-content-writing-services') ?>">SEO Content Writing</a><span class="is-accent" aria-hidden="true">◆</span>
        <a href="<?= copylume_url('services') ?>#industries">Industry Content Services</a><span class="is-accent" aria-hidden="true">◆</span>
      </div>
      <div class="cl-v2-ticker-set" aria-hidden="true">
        <a href="<?= copylume_url('tools/autopilot') ?>" tabindex="-1">Autopilot</a><span class="is-accent">◆</span>
        <a href="<?= copylume_url('tools/content-optimizer') ?>" tabindex="-1">Content Optimizer</a><span class="is-accent">◆</span>
        <a href="<?= copylume_url('blog') ?>" tabindex="-1">Latest Blog</a><span class="is-accent">◆</span>
        <a href="<?= copylume_url('services') ?>" tabindex="-1">B2B Content Writing Services</a><span class="is-accent">◆</span>
        <a href="<?= copylume_url('services/seo-content-writing-services') ?>" tabindex="-1">SEO Content Writing</a><span class="is-accent">◆</span>
        <a href="<?= copylume_url('services') ?>#industries" tabindex="-1">Industry Content Services</a><span class="is-accent">◆</span>
      </div>
    </div>
  </div>

  <div class="cl-v2-brandbar" aria-label="Site navigation area">
    <div id="cl-v2-header-slot"></div>
  </div>

  <div class="cl-v2-main">
    <div class="cl-v2-inner">
      <div class="cl-v2-copy">
      <h1 class="cl-v2-title" id="cl-v2-title">
        <span class="cl-v2-line"><span>Drive more leads</span></span>
        <span class="cl-v2-line"><span>with <span class="cl-v2-roll-window"><span class="cl-v2-roll" aria-hidden="true"><span>high-impact</span><span>search-ready</span><span>lead-driving</span><span>AI-citable</span><span>high-impact</span></span><span class="cl-v2-sr-only">high-impact</span></span></span></span>
        <span class="cl-v2-line"><span>SEO, AEO & GEO focused B2B content.</span></span>
      </h1>

      <p class="cl-v2-description">Copylume writes SEO, AEO, and GEO-focused B2B content — service pages and search-ready assets for SaaS, tech, cybersecurity, FinTech, and industry-specific companies that need words designed to deliver results.</p>

      <div class="cl-v2-actions">
        <a class="cl-v2-action cl-v2-action-primary cl-content-audit-open" href="#clAnalysisPopup">Get a free content audit <span class="cl-v2-action-arrow">↗</span></a>
        <a class="cl-v2-action cl-v2-action-secondary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Book free consultation</a>
      </div>

      <ul class="cl-v2-trust" aria-label="Content quality trust signals">
        <li>100% Human-Reviewed Content</li>
        <li>SEO &amp; Conversion-Focused Writing</li>
        <li>Industry-Specific Expertise</li>
      </ul>
      </div>

      <div class="cl-v2-visual">
        <div class="cl-v2-image-wrap">
          <img
            class="cl-v2-hero-image"
            src="https://copylume.com/assets/images/uploads/hero_image.png"
            alt="Copylume B2B content writing and search performance visual"
            decoding="async"
            fetchpriority="high"
          >
        </div>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  'use strict';

  var slot = document.getElementById('cl-v2-header-slot');
  if (!slot) return;

  function normalizedText(el) {
    return (el && el.textContent ? el.textContent : '')
      .replace(/\s+/g, ' ')
      .trim()
      .toLowerCase();
  }

  function looksLikeMainMenu(el) {
    if (!el || slot.contains(el)) return false;
    var t = normalizedText(el);
    var required = ['home', 'services', 'about', 'pricing', 'contact'];
    var hits = required.filter(function (item) { return t.indexOf(item) !== -1; }).length;
    return hits >= 4 && el.querySelectorAll('a').length >= 5;
  }

  /* Find the real menu generated by includes/header.php without depending
     on a specific class name from the global header template. */
  var nav = Array.prototype.slice.call(document.querySelectorAll('nav')).find(looksLikeMainMenu);

  if (!nav) {
    nav = Array.prototype.slice.call(document.querySelectorAll('header, [class*="header"], [id*="header"], [class*="nav"], [id*="nav"]'))
      .find(looksLikeMainMenu);
  }

  if (!nav) return;

  /* Prefer the actual <header>. If the template does not use one, climb to
     the smallest wrapper that also contains the logo / action buttons. */
  var existingHeader = nav.closest('header');

  if (!existingHeader) {
    var node = nav;
    while (node.parentElement && node.parentElement !== document.body) {
      var parent = node.parentElement;
      var txt = normalizedText(parent);
      var linkCount = parent.querySelectorAll('a').length;
      var hasMenu = ['home', 'services', 'pricing', 'contact'].filter(function (item) {
        return txt.indexOf(item) !== -1;
      }).length >= 3;
      var hasHeaderExtras = txt.indexOf('sign in') !== -1 || linkCount >= nav.querySelectorAll('a').length + 1;

      if (hasMenu && hasHeaderExtras) {
        node = parent;
      } else {
        break;
      }
    }
    existingHeader = node;
  }

  if (!existingHeader || existingHeader === document.body || slot.contains(existingHeader)) return;

  existingHeader.setAttribute('data-cl-v2-moved-header', 'true');

  /* This homepage hero must start at the very top. Some header versions add
     hero/header clearance globally; remove that clearance only here. */
  var hero = document.querySelector('.cl-v2-hero');
  if (hero) {
    hero.style.setProperty('padding-top', '0', 'important');
    hero.style.setProperty('margin-top', '0', 'important');
  }

  /* Neutralize fixed/sticky positioning only on the moved header itself so
     it occupies the red-marked brandbar area instead of staying at page top. */
  ['position', 'top', 'right', 'bottom', 'left', 'width', 'max-width', 'margin', 'transform', 'z-index'].forEach(function (prop) {
    existingHeader.style.removeProperty(prop);
  });
  existingHeader.style.setProperty('position', 'relative', 'important');
  existingHeader.style.setProperty('top', 'auto', 'important');
  existingHeader.style.setProperty('right', 'auto', 'important');
  existingHeader.style.setProperty('bottom', 'auto', 'important');
  existingHeader.style.setProperty('left', 'auto', 'important');
  existingHeader.style.setProperty('width', '100%', 'important');
  existingHeader.style.setProperty('max-width', 'none', 'important');
  existingHeader.style.setProperty('margin', '0', 'important');
  existingHeader.style.setProperty('transform', 'none', 'important');
  existingHeader.style.setProperty('z-index', '22', 'important');

  var originalParent = existingHeader.parentElement;
  slot.appendChild(existingHeader);

  /* If the header lived inside a dedicated wrapper, moving it can leave an
     empty block above the ticker. Collapse only wrappers that are truly empty. */
  var cleanup = originalParent;
  while (cleanup && cleanup !== document.body && cleanup !== document.documentElement && cleanup !== hero) {
    var meaningful = Array.prototype.slice.call(cleanup.children).filter(function (child) {
      return !['SCRIPT', 'STYLE', 'NOSCRIPT', 'TEMPLATE'].includes(child.tagName);
    });
    var hasText = (cleanup.textContent || '').replace(/\s+/g, '').length > 0;
    if (meaningful.length === 0 && !hasText) {
      cleanup.style.setProperty('display', 'none', 'important');
      cleanup.style.setProperty('height', '0', 'important');
      cleanup.style.setProperty('min-height', '0', 'important');
      cleanup.style.setProperty('padding', '0', 'important');
      cleanup.style.setProperty('margin', '0', 'important');
      cleanup = cleanup.parentElement;
    } else {
      break;
    }
  }
})();
</script>



<!-- The content-analysis form is now loaded globally from includes/footer.php. -->

<!-- ================== INTERACTIVE CONTENT EXPERIENCE ================== -->
<section class="cl-section cl-content-experience" id="content-system">
  <div class="cl-container">
    <div class="cl-experience-head">
      <span class="cl-experience-kicker">SEO · AEO · GEO</span>
      <h2>How copylume Builds Search-Ready B2B Content</h2>
      <p>One clear system for matching buyer intent, answering real questions and giving search and AI systems enough context to understand the page.</p>
    </div>

    <div class="cl-experience-shell">
      <div class="cl-experience-tabs" role="tablist" aria-label="copylume content optimization services">
        <button class="cl-experience-tab is-active" id="cl-tab-seo" type="button" role="tab" aria-selected="true" aria-controls="cl-panel-seo" data-experience-tab="seo">SEO Content</button>
        <button class="cl-experience-tab" id="cl-tab-aeo" type="button" role="tab" aria-selected="false" aria-controls="cl-panel-aeo" data-experience-tab="aeo" tabindex="-1">AEO Answers</button>
        <button class="cl-experience-tab" id="cl-tab-geo" type="button" role="tab" aria-selected="false" aria-controls="cl-panel-geo" data-experience-tab="geo" tabindex="-1">GEO Visibility</button>
      </div>

      <article class="cl-experience-panel" id="cl-panel-seo" role="tabpanel" aria-labelledby="cl-tab-seo" data-experience-panel="seo">
        <div class="cl-experience-copy">
          <h3>SEO Content Built Around Buyer Intent</h3>
          <p class="cl-experience-subhead">We map each page to one search need, one buyer stage and one clear job in your content system.</p>

          <div class="cl-experience-benefits">
            <div><strong>Intent Mapping</strong><span>Match the keyword with the real buyer question and decision stage.</span></div>
            <div><strong>Topical Structure</strong><span>Connect service, industry and supporting content through useful internal links.</span></div>
            <div><strong>Conversion Path</strong><span>Move qualified visitors from answer to proof to the next step.</span></div>
          </div>

          <a class="cl-experience-cta schedule-meeting-open" href="<?= copylume_url('contact') ?>">Plan Your SEO Content <span aria-hidden="true">→</span></a>
        </div>

        <div class="cl-page-plan" aria-label="Example SEO page plan">
          <div class="cl-page-plan-head">
            <span>SEO PAGE PLAN</span>
            <strong>From search intent to final draft</strong>
          </div>
          <ol class="cl-page-plan-list">
            <li><span>01</span><div><small>Primary search</small><strong>B2B content writing service</strong></div></li>
            <li><span>02</span><div><small>Buyer intent</small><strong>Commercial · Decision stage</strong></div></li>
            <li><span>03</span><div><small>Page structure</small><strong>Service scope · proof · buyer questions</strong></div></li>
            <li><span>04</span><div><small>Internal links</small><strong>Service · industry · supporting blog</strong></div></li>
          </ol>
          <div class="cl-page-plan-foot"><span>✓</span> Human-reviewed before delivery</div>
        </div>
      </article>

      <article class="cl-experience-panel" id="cl-panel-aeo" role="tabpanel" aria-labelledby="cl-tab-aeo" data-experience-panel="aeo" hidden>
        <div class="cl-experience-copy">
          <h3>AEO Content That Answers Before It Explains</h3>
          <p class="cl-experience-subhead">We organize key sections around direct answers, clear definitions and the questions buyers actually ask.</p>

          <div class="cl-experience-benefits">
            <div><strong>Direct Answers</strong><span>Lead with the useful answer before adding supporting detail.</span></div>
            <div><strong>Question Coverage</strong><span>Use headings and supporting sections that reflect real buyer questions.</span></div>
            <div><strong>Extractable Structure</strong><span>Keep important sections focused, self-contained and easy to understand.</span></div>
          </div>

          <a class="cl-experience-cta schedule-meeting-open" href="<?= copylume_url('contact') ?>">Build Your AEO Plan <span aria-hidden="true">→</span></a>
        </div>

        <div class="cl-page-plan" aria-label="Example AEO answer plan">
          <div class="cl-page-plan-head">
            <span>ANSWER PAGE PLAN</span>
            <strong>Make the useful answer easy to find</strong>
          </div>
          <ol class="cl-page-plan-list">
            <li><span>01</span><div><small>Core question</small><strong>What is B2B content writing?</strong></div></li>
            <li><span>02</span><div><small>Direct answer</small><strong>Short definition in plain language</strong></div></li>
            <li><span>03</span><div><small>Supporting depth</small><strong>Examples · scope · proof · next questions</strong></div></li>
            <li><span>04</span><div><small>Page structure</small><strong>Headings · lists · related questions</strong></div></li>
          </ol>
          <div class="cl-page-plan-foot"><span>✓</span> Clear for people and machine-readable systems</div>
        </div>
      </article>

      <article class="cl-experience-panel" id="cl-panel-geo" role="tabpanel" aria-labelledby="cl-tab-geo" data-experience-panel="geo" hidden>
        <div class="cl-experience-copy">
          <h3>GEO Content With Clear Entities and Source Context</h3>
          <p class="cl-experience-subhead">We make your service, audience, proof and expertise easier to interpret without writing for bots.</p>

          <div class="cl-experience-benefits">
            <div><strong>Entity Clarity</strong><span>Keep your company, services, industries and buyer roles consistently defined.</span></div>
            <div><strong>Evidence Context</strong><span>Place useful claims, examples and source context where they support the answer.</span></div>
            <div><strong>Connected Authority</strong><span>Link related pages so the wider service and topic relationship stays clear.</span></div>
          </div>

          <a class="cl-experience-cta schedule-meeting-open" href="<?= copylume_url('contact') ?>">Plan Your GEO Content <span aria-hidden="true">→</span></a>
        </div>

        <div class="cl-page-plan" aria-label="Example GEO context plan">
          <div class="cl-page-plan-head">
            <span>GEO CONTEXT PLAN</span>
            <strong>Make the service relationship clear</strong>
          </div>
          <ol class="cl-page-plan-list">
            <li><span>01</span><div><small>Core entity</small><strong>copylume · B2B content writing</strong></div></li>
            <li><span>02</span><div><small>Audience context</small><strong>SaaS · technology · B2B service companies</strong></div></li>
            <li><span>03</span><div><small>Evidence</small><strong>Sources · examples · expert context</strong></div></li>
            <li><span>04</span><div><small>Connections</small><strong>Services · industries · related resources</strong></div></li>
          </ol>
          <div class="cl-page-plan-foot"><span>✓</span> Built for people first with clear machine context</div>
        </div>
      </article>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-experience-tab]'));
  var panels = Array.prototype.slice.call(document.querySelectorAll('[data-experience-panel]'));

  if (!tabs.length || !panels.length) return;

  function activateExperienceTab(tab) {
    var target = tab.getAttribute('data-experience-tab');

    tabs.forEach(function (item) {
      var isActive = item === tab;
      item.classList.toggle('is-active', isActive);
      item.setAttribute('aria-selected', isActive ? 'true' : 'false');
      item.setAttribute('tabindex', isActive ? '0' : '-1');
    });

    panels.forEach(function (panel) {
      panel.hidden = panel.getAttribute('data-experience-panel') !== target;
    });
  }

  tabs.forEach(function (tab, index) {
    tab.addEventListener('click', function () {
      activateExperienceTab(tab);
    });

    tab.addEventListener('keydown', function (event) {
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
      event.preventDefault();
      var direction = event.key === 'ArrowRight' ? 1 : -1;
      var nextIndex = (index + direction + tabs.length) % tabs.length;
      tabs[nextIndex].focus();
      activateExperienceTab(tabs[nextIndex]);
    });
  });
});
</script>

<!-- ================== INDUSTRY SERVICES ================== -->
<section class="cl-section cl-services-section cl-alt-white-section">
  <div class="cl-container cl-industry-layout">
    <aside class="cl-industry-aside">
      <div class="cl-industry-aside-sticky">
        <div class="cl-industry-kicker">
          <span class="cl-eyebrow">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 15.09 8.26 22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            Industry Expertise
          </span>
        </div>
        <h2>Content That Speaks Your Buyer's Language</h2>
        <p>Generic copy misses the details buyers use to judge expertise. We write around the language, risks, use cases and questions that matter inside each market.</p>
        <div class="cl-industry-actions">
          <a class="cl-btn cl-btn-primary schedule-meeting-open" href="<?= copylume_url('contact') ?>">Plan your content</a>
          <a class="cl-btn cl-btn-secondary" href="<?= copylume_url('services') ?>#industries">View all industries</a>
        </div>
      </div>
    </aside>

    <?php
      /*
       * Keep the homepage focused with a curated set of industries.
       * The complete 49-industry directory lives on /services#industries.
       */
      $industryServices = [
        [
          'name' => 'SaaS Content Writing Services',
          'description' => 'Product, feature and use-case content built around how SaaS buyers compare solutions and make decisions.',
          'core_assets' => 'Product pages, use-case pages and comparison content',
          'slug' => 'saas-content-writing-services',
          'link_label' => 'Explore SaaS content writing'
        ],
        [
          'name' => 'Cybersecurity Content Writing Services',
          'description' => 'Clear content that connects technical risks, security controls and compliance requirements with business priorities.',
          'core_assets' => 'Solution pages, compliance guides and technical blogs',
          'slug' => 'cybersecurity-content-writing-services',
          'link_label' => 'Explore cybersecurity content writing'
        ],
        [
          'name' => 'AI Content Writing Services',
          'description' => 'Practical content that explains AI capabilities, workflows and use cases without vague claims or unnecessary jargon.',
          'core_assets' => 'Solution pages, capability explainers and workflow guides',
          'slug' => 'ai-content-writing-services',
          'link_label' => 'Explore AI content writing'
        ],
        [
          'name' => 'FinTech Content Writing Services',
          'description' => 'Accurate content that explains financial products, payment workflows, integrations and trust requirements.',
          'core_assets' => 'Product pages, integration content and payment guides',
          'slug' => 'fintech-content-writing-services',
          'link_label' => 'Explore FinTech content writing'
        ]
      ];

      $industryIcons = [
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M7 8h.01M10 8h.01M13 8h.01"/><path d="M8 13h3l2-3 3 6h2"/><path d="M8 21h8"/><path d="M12 18v3"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 20 6v5c0 5-3.4 8.6-8 10-4.6-1.4-8-5-8-10V6l8-3Z"/><path d="M9 12l2 2 4-4"/><path d="M8.5 11V9.5A3.5 3.5 0 0 1 12 6a3.5 3.5 0 0 1 3.5 3.5V11"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3a3 3 0 0 0-3 3v1a3 3 0 0 0-2 5 3 3 0 0 0 2 5v1a3 3 0 0 0 5 2.2V3.8A3 3 0 0 0 9 3Z"/><path d="M15 3a3 3 0 0 1 3 3v1a3 3 0 0 1 2 5 3 3 0 0 1-2 5v1a3 3 0 0 1-5 2.2V3.8A3 3 0 0 1 15 3Z"/><path d="M8 9h3M13 9h3M8 15h3M13 15h3"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18"/><path d="M5 10V8l7-4 7 4v2"/><path d="M6 10v8M10 10v8M14 10v8M18 10v8"/><path d="M4 18h16M3 21h18"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-4.4-9.3-9.1C1.1 8.5 3.3 5 6.8 5c2 0 3.3 1.1 4.2 2.4C11.9 6.1 13.2 5 15.2 5c3.5 0 5.7 3.5 4.1 6.9C17 16.6 12 21 12 21Z"/><path d="M9 12h6M12 9v6"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18"/><path d="M5 6h14"/><path d="M7 6l-4 7h8L7 6Z"/><path d="M17 6l-4 7h8l-4-7Z"/><path d="M8 21h8"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V9l6 4V9l6 4V5h4v16H3Z"/><path d="M7 17h2M12 17h2M17 17h2"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M9 20v-6h6v6"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M6 21V8l6-4 6 4v13"/><path d="M3 21h18"/><path d="M9 21v-6h6v6"/><path d="M8 10h8"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 18H8a5 5 0 1 1 1.1-9.9A6 6 0 0 1 20 11a3.5 3.5 0 0 1-2.5 7Z"/><path d="M8 21h8M12 18v3"/></svg>'
      ];
    ?>

    <div class="cl-industry-cards">
      <?php $industryNumber = 1; foreach ($industryServices as $service): ?>
        <?php
          $serviceSlug = trim((string)($service['slug'] ?? 'contact'));
          $serviceName = trim((string)($service['name'] ?? 'Industry Content Writing Services'));
          $serviceSubtitle = trim((string)($service['description'] ?? 'Built around buyer questions, industry terms and search-ready page structure.'));
          $serviceCoreAssets = trim((string)($service['core_assets'] ?? ''));
          $serviceLinkLabel = trim((string)($service['link_label'] ?? ('Explore ' . $serviceName)));
          $industryIcon = $industryIcons[($industryNumber - 1) % count($industryIcons)];
        ?>
        <article class="cl-industry-card">
          <div class="cl-industry-card-head">
            <span class="cl-industry-icon"><?= $industryIcon ?></span>
            <h3><?= sanitize($serviceName) ?></h3>
          </div>
          <ul class="cl-industry-points">
            <li><?= sanitize($serviceSubtitle) ?></li>
            <?php if ($serviceCoreAssets !== ''): ?>
              <li><span><strong>Core Assets:</strong> <?= sanitize($serviceCoreAssets) ?></span></li>
            <?php endif; ?>
          </ul>
          <a class="cl-industry-link" href="<?= copylume_url('services/' . $serviceSlug) ?>">
            <?= sanitize($serviceLinkLabel) ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </article>
      <?php $industryNumber++; endforeach; ?>
    </div>
  </div>
</section>

<!-- ================== CONTENT TYPES — CLEAN SERVICE INDEX ================== -->
<section class="cl-content-index-section" aria-labelledby="cl-content-index-title">
  <div class="cl-container">
    <div class="cl-content-index-layout">
      <div class="cl-content-index-intro">
        <span class="cl-eyebrow">Writing Services</span>
        <h2 id="cl-content-index-title">What We Write</h2>
        <p>Choose the format that matches the job — explain the offer, build search visibility, educate buyers or support a sales conversation.</p>
        <a class="cl-content-index-all" href="<?= copylume_url('services') ?>#writing-services">
          View all writing services <span aria-hidden="true">→</span>
        </a>
      </div>

      <?php
        $contentTypes = [
          [
            'name' => 'Service Pages',
            'desc' => 'Explain what you do, who it is for and why the offer matters.',
            'url' => 'services/website-content-writing-services'
          ],
          [
            'name' => 'Website Copy',
            'desc' => 'Shape home, about and core pages around positioning and conversion.',
            'url' => 'services/website-content-writing-services'
          ],
          [
            'name' => 'SEO Blogs',
            'desc' => 'Answer real search questions and build topical depth around your services.',
            'url' => 'services/blog-writing-services'
          ],
          [
            'name' => 'Technical Content',
            'desc' => 'Turn complex products, workflows and ideas into clear buyer-facing content.',
            'url' => 'services/technical-content-writing-services'
          ],
          [
            'name' => 'Thought Leadership',
            'desc' => 'Turn expertise and strong points of view into useful market guidance.',
            'url' => 'services/ghostwriting-services'
          ],
          [
            'name' => 'Industry Pages',
            'desc' => 'Speak to buyer roles, use cases, risks and terminology in each market.',
            'url' => 'services#industries'
          ]
        ];
      ?>

      <div class="cl-content-index-list">
        <?php foreach ($contentTypes as $i => $type): ?>
          <a class="cl-content-index-item" href="<?= copylume_url($type['url']) ?>">
            <span class="cl-content-index-number"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <span class="cl-content-index-copy">
              <strong><?= sanitize($type['name']) ?></strong>
              <span><?= sanitize($type['desc']) ?></span>
            </span>
            <span class="cl-content-index-arrow" aria-hidden="true">↗</span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ================== FREE TOOLS ================== -->
<section class="cl-section cl-home-tools-section" aria-labelledby="cl-home-tools-title">
  <div class="cl-container">
    <div class="cl-home-tools-head">
      <div>
        <span class="cl-eyebrow">Free Content &amp; SEO Tools</span>
        <h2 id="cl-home-tools-title">Useful Tools Before You Publish</h2>
      </div>
      <div class="cl-home-tools-intro">
        <p>Plan, check and improve content with practical Copylume tools. Use them free, then bring us in when you need strategy, writing or a full content system.</p>
        <a class="cl-btn cl-btn-secondary" href="<?= copylume_url('tools') ?>">Explore all free tools</a>
      </div>
    </div>

    <div class="cl-home-tools-grid">
      <a class="cl-home-tool-card" href="<?= copylume_url('tools/content-optimizer') ?>">
        <span class="cl-home-tool-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16M4 12h10M4 19h7"/><circle cx="17" cy="12" r="3"/><path d="m19.2 14.2 2.3 2.3"/></svg>
        </span>
        <h3>Content Optimizer</h3>
        <p>Check headings, SEO structure and keyword coverage before publishing.</p>
        <span class="cl-home-tool-link">Open tool <span aria-hidden="true">→</span></span>
      </a>

      <a class="cl-home-tool-card" href="<?= copylume_url('tools/wordpress-optimizer') ?>">
        <span class="cl-home-tool-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M7 8.5h2l3.2 8 2.2-5.4M14.5 8.5h2"/></svg>
        </span>
        <h3>WordPress Content Optimizer</h3>
        <p>Review a WordPress post for structure, readability and on-page SEO before it goes live.</p>
        <span class="cl-home-tool-link">Open tool <span aria-hidden="true">→</span></span>
      </a>

      <a class="cl-home-tool-card" href="<?= copylume_url('tools/seo-content-brief-generator') ?>">
        <span class="cl-home-tool-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l3 3v15H6z"/><path d="M14 3v4h4M9 11h6M9 15h6M9 19h4"/></svg>
        </span>
        <h3>Content Brief Generator</h3>
        <p>Turn a topic into a focused SEO, AEO and GEO content brief.</p>
        <span class="cl-home-tool-link">Open tool <span aria-hidden="true">→</span></span>
      </a>

      <a class="cl-home-tool-card" href="<?= copylume_url('tools/internal-link-finder') ?>">
        <span class="cl-home-tool-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.5.5l2-2a5 5 0 0 0-7-7l-1.1 1.1"/><path d="M14 11a5 5 0 0 0-7.5-.5l-2 2a5 5 0 0 0 7 7l1.1-1.1"/></svg>
        </span>
        <h3>Internal Link Finder</h3>
        <p>Find relevant contextual links that connect pages and strengthen topic coverage.</p>
        <span class="cl-home-tool-link">Open tool <span aria-hidden="true">→</span></span>
      </a>
    </div>
  </div>
</section>

<!-- ================== DECODES FRAMEWORK ================== -->
<section class="cl-section cl-decodes-section" aria-labelledby="cl-decodes-title">
  <div class="cl-container">
    <div class="cl-decodes-head">
      <div>
        <span class="cl-eyebrow">The DECODES Framework™</span>
        <h2 id="cl-decodes-title">Seven Stages From Search Demand to Measured Results</h2>
      </div>
      <div class="cl-decodes-intro">
        <p>Every Copylume page moves through the same seven-stage method, from choosing the right search opportunity to reviewing how the finished page performs.</p>
        <a class="cl-decodes-link" href="<?= copylume_url('decodes-framework') ?>">Explore the full DECODES Framework <span aria-hidden="true">→</span></a>
      </div>
    </div>

    <div class="cl-decodes-rail" aria-label="DECODES Framework stages">
      <article class="cl-decodes-stage">
        <span class="cl-decodes-index">01</span>
        <strong class="cl-decodes-letter" aria-hidden="true">D</strong>
        <h3>Demand</h3>
        <p>Select and score the target query before committing resources to the page.</p>
      </article>

      <article class="cl-decodes-stage">
        <span class="cl-decodes-index">02</span>
        <strong class="cl-decodes-letter" aria-hidden="true">E</strong>
        <h3>Examine</h3>
        <p>Read the SERP, study the existing answers and define the reader's real job.</p>
      </article>

      <article class="cl-decodes-stage cl-decodes-stage--claim">
        <span class="cl-decodes-index">03</span>
        <strong class="cl-decodes-letter" aria-hidden="true">C</strong>
        <h3>Claim</h3>
        <p>Identify the original evidence, experience or point of view the existing corpus cannot supply.</p>
        <span class="cl-decodes-gate">No claim, no draft</span>
      </article>

      <article class="cl-decodes-stage">
        <span class="cl-decodes-index">04</span>
        <strong class="cl-decodes-letter" aria-hidden="true">O</strong>
        <h3>Outline</h3>
        <p>Build the page as a question tree so every section earns its place.</p>
      </article>

      <article class="cl-decodes-stage">
        <span class="cl-decodes-index">05</span>
        <strong class="cl-decodes-letter" aria-hidden="true">D</strong>
        <h3>Draft</h3>
        <p>Write the complete answer in one focused pass from the approved structure.</p>
      </article>

      <article class="cl-decodes-stage">
        <span class="cl-decodes-index">06</span>
        <strong class="cl-decodes-letter" aria-hidden="true">E</strong>
        <h3>Edit</h3>
        <p>Run ordered editing passes, tighten the page and complete the on-page layer.</p>
      </article>

      <article class="cl-decodes-stage">
        <span class="cl-decodes-index">07</span>
        <strong class="cl-decodes-letter" aria-hidden="true">S</strong>
        <h3>Ship &amp; Score</h3>
        <p>Publish, distribute and judge the page against its purpose at the 90-day mark.</p>
      </article>
    </div>
  </div>
</section>

<!-- ================== WHY US ================== -->
<section class="cl-section cl-why-section cl-why-section--green" aria-labelledby="cl-why-title">
  <div class="cl-container">
    <div class="cl-why-green-grid">
      <div class="cl-why-green-copy">
        <span class="cl-why-green-kicker">Why copylume</span>
        <h2 id="cl-why-title">Strategy First. Industry-Specific. Written for B2B Buyers.</h2>
        <p class="cl-why-green-lead">We do the thinking before the drafting so every page has a clear buyer, search purpose and reason to exist.</p>

        <div class="cl-why-green-points">
          <div class="cl-why-green-point">
            <span class="cl-why-green-label">Buyer clarity</span>
            <div>
              <h3>Write for the decision, not the word count.</h3>
              <p>Questions, risks, objections and outcomes shape the page around what a serious B2B buyer needs to understand next.</p>
            </div>
          </div>

          <div class="cl-why-green-point">
            <span class="cl-why-green-label">Search strategy</span>
            <div>
              <h3>Give every page a job before the draft starts.</h3>
              <p>We map intent, page structure, supporting topics and internal-link opportunities before writing begins.</p>
            </div>
          </div>

          <div class="cl-why-green-point">
            <span class="cl-why-green-label">Industry context</span>
            <div>
              <h3>Keep your market inside the copy.</h3>
              <p>Your terminology, use cases, buyer roles and service details stay visible so the page feels informed rather than interchangeable.</p>
            </div>
          </div>
        </div>

        <a class="cl-why-green-link" href="<?= copylume_url('case-studies') ?>">
          See how we apply it in real projects <span aria-hidden="true">→</span>
        </a>
      </div>

      <figure class="cl-why-green-visual">
        <img src="assets/images/uploads/clients-chat-head.webp" alt="copylume content team reviewing B2B content">
      </figure>
    </div>
  </div>
</section>


<!-- ================== CASE STUDIES ================== -->
<section class="cl-section cl-case-section cl-alt-soft-section">
  <div class="cl-container">
    <div class="cl-case-top">
      <div class="cl-case-title">
        <div class="cl-case-label-row">
          <span class="cl-eyebrow">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-7"/></svg>
            Case Studies
          </span>
        </div>
        <h2>Real Content Work Across Different B2B Markets</h2>
      </div>
      <div class="cl-case-copy">
        <p>Three examples of how copylume turns complex services into clearer content systems, service pages and search-ready buyer education.</p>
        <a class="cl-btn cl-btn-secondary" href="<?= copylume_url('contact') ?>">Discuss your project</a>
      </div>
    </div>

    <div class="cl-case-tabs" aria-label="Case studies">
      <button class="cl-case-tab is-active" type="button" data-case="callingagency">CallingAgency</button>
      <button class="cl-case-tab" type="button" data-case="seo-funeral">SEO for Funeral Homes</button>
      <button class="cl-case-tab" type="button" data-case="meaningful">Meaningful Beginnings</button>
    </div>

    <div class="cl-case-card" data-case-panel="callingagency">
      <div class="cl-case-main">
        <div class="cl-case-image">
          <img src="assets/images/uploads/case-study-1.webp" alt="CallingAgency case study project visual">
        </div>
        <div class="cl-case-story">
          <span class="cl-case-company-logo"><img src="assets/images/uploads/CallingAgency.webp" alt="CallingAgency"></span>
          <p class="cl-case-quote">“Copylume built clear service and industry content around cold calling, appointment setting and lead generation topics so buyers could understand the offer faster.”</p>
          <div class="cl-case-person">
            <strong>CallingAgency</strong>
            <span>B2B lead generation and appointment setting content project</span>
          </div>
        </div>
      </div>
      <div class="cl-case-stats">
        <div class="cl-case-stat">
          <strong>12+</strong>
          <span>service and industry pages structured around buyer intent</span>
        </div>
        <span class="cl-case-stat-divider" aria-hidden="true"></span>
        <div class="cl-case-stat">
          <strong>5</strong>
          <span>content groups mapped across services, industries and FAQs</span>
        </div>
      </div>
    </div>

    <div class="cl-case-card" data-case-panel="seo-funeral" hidden>
      <div class="cl-case-main">
        <div class="cl-case-image">
          <img src="assets/images/uploads/case-study-2.webp" alt="SEO for Funeral Homes case study project visual">
        </div>
        <div class="cl-case-story">
          <span class="cl-case-company-logo"><img src="assets/images/uploads/SEOforFuneralHomes.webp" alt="SEO for Funeral Homes"></span>
          <p class="cl-case-quote">“The content focused on funeral home SEO, local search, Google Business Profile visibility and directory strategy in a way funeral directors could understand.”</p>
          <div class="cl-case-person">
            <strong>SEO for Funeral Homes</strong>
            <span>Industry-specific SEO service page and buyer education project</span>
          </div>
        </div>
      </div>
      <div class="cl-case-stats">
        <div class="cl-case-stat">
          <strong>1</strong>
          <span>focused industry service page built around search intent</span>
        </div>
        <span class="cl-case-stat-divider" aria-hidden="true"></span>
        <div class="cl-case-stat">
          <strong>8</strong>
          <span>buyer questions answered across service, GBP and E-E-A-T sections</span>
        </div>
      </div>
    </div>

    <div class="cl-case-card" data-case-panel="meaningful" hidden>
      <div class="cl-case-main">
        <div class="cl-case-image">
          <img src="assets/images/uploads/case-study-3.webp" alt="Meaningful Beginnings case study project visual">
        </div>
        <div class="cl-case-story">
          <span class="cl-case-company-logo"><img src="assets/images/uploads/Meaningful-Beginnings.webp" alt="Meaningful Beginnings"></span>
          <p class="cl-case-quote">“Copylume shaped warm, clear and service-focused content so the brand could explain sensitive services with more trust, clarity and structure.”</p>
          <div class="cl-case-person">
            <strong>Meaningful Beginnings</strong>
            <span>Brand content, service messaging and website copy project</span>
          </div>
        </div>
      </div>
      <div class="cl-case-stats">
        <div class="cl-case-stat">
          <strong>6</strong>
          <span>core content sections organized for clarity and conversion</span>
        </div>
        <span class="cl-case-stat-divider" aria-hidden="true"></span>
        <div class="cl-case-stat">
          <strong>3</strong>
          <span>main buyer concerns answered with clear service messaging</span>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var tabs = document.querySelectorAll('.cl-case-tab[data-case]');
  var panels = document.querySelectorAll('.cl-case-card[data-case-panel]');
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var target = tab.getAttribute('data-case');
      tabs.forEach(function (item) { item.classList.remove('is-active'); });
      panels.forEach(function (panel) { panel.hidden = panel.getAttribute('data-case-panel') !== target; });
      tab.classList.add('is-active');
    });
  });
});
</script>

<!-- ================== CTA ================== -->
<section class="cl-final-cta-section">
  <div class="cl-container">
    <div class="cl-final-cta">
      <div>
        <span class="cl-final-cta-label">Start your content project</span>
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
/* Open the global content-audit popup from explicit CTA clicks, even after the one-time automatic display has been recorded. */
document.addEventListener('click', function (event) {
  var trigger = event.target.closest('.cl-content-audit-open');
  if (!trigger) return;

  event.preventDefault();

  var popup = document.getElementById('clAnalysisPopup');
  if (!popup || !popup.hidden) return;

  try {
    window.localStorage.setItem('copylume_custom_pricing_popup_seen_v1', '1');
  } catch (storageError) {}

  document.cookie = 'copylume_custom_pricing_popup_seen=1; path=/; max-age=31536000; SameSite=Lax';
  popup.hidden = false;
  popup.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';

  window.requestAnimationFrame(function () {
    popup.classList.add('is-open');
    window.setTimeout(function () {
      var firstField = popup.querySelector('input:not([type="hidden"]), select, textarea, button');
      if (firstField) firstField.focus();
    }, 100);
  });
});
</script>



<style id="copylume-homepage-cohesion-v1">
/* Keep the successful hero intact while making the rest of the homepage feel like the same brand. */
.cl-content-experience,
.cl-home-write-section,
.cl-services-section,
.cl-home-tools-section,
.cl-home-process-section,
.cl-decodes-section,
.cl-why-section,
.cl-case-section,
.cl-faq-section,
.cl-final-cta-section {
  --cl-home-ink: #14120F;
  --cl-home-green: #0F7A56;
  --cl-home-soft: #F6F7F4;
}

.cl-content-experience h2,
.cl-content-experience h3,
.cl-home-write-section h2,
.cl-home-write-section h3,
.cl-services-section h2,
.cl-services-section h3,
.cl-home-tools-section h2,
.cl-home-tools-section h3,
.cl-home-process-section h2,
.cl-home-process-section h3,
.cl-decodes-section h2,
.cl-decodes-section h3,
.cl-why-section h2,
.cl-why-section h3,
.cl-case-section h2,
.cl-case-section h3,
.cl-faq-section h2,
.cl-final-cta-section h2 {
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  letter-spacing: -0.035em !important;
  color: var(--cl-home-ink);
}

.cl-content-experience p,
.cl-home-write-section p,
.cl-services-section p,
.cl-home-tools-section p,
.cl-home-process-section p,
.cl-decodes-section p,
.cl-why-section p,
.cl-case-section p,
.cl-faq-section p,
.cl-final-cta-section p,
.cl-home-process-list li,
.cl-industry-points li {
  font-family: 'Inter', system-ui, sans-serif !important;
}

/* Shorter sections create a faster, more premium homepage rhythm. */
.cl-content-experience,
.cl-home-write-section,
.cl-services-section,
.cl-home-tools-section,
.cl-home-process-section,
.cl-decodes-section,
.cl-why-section,
.cl-case-section,
.cl-faq-section {
  padding-top: 5rem !important;
  padding-bottom: 5rem !important;
}

.cl-content-experience,
.cl-services-section,
.cl-home-process-section,
.cl-decodes-section,
.cl-case-section {
  background: #FFFFFF !important;
}

.cl-home-write-section,
.cl-home-tools-section,
.cl-why-section,
.cl-faq-section {
  background: var(--cl-home-soft) !important;
}

/* Reduce oversized editorial headings below the hero and keep line lengths readable. */
.cl-home-write-title h2,
.cl-industry-aside h2,
.cl-case-title h2 {
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: clamp(2rem, 3.5vw, 3rem) !important;
  line-height: 1.02 !important;
  max-width: 14ch !important;
}

.cl-home-write-symbol-row {
  display: none !important;
}

/* Industry cards: less copy, less visual weight. */
.cl-industry-layout {
  grid-template-columns: minmax(250px, .82fr) minmax(0, 1.6fr) !important;
  gap: 3rem !important;
}
.cl-industry-cards {
  gap: 1rem !important;
}
.cl-industry-card {
  min-height: 0 !important;
  padding: 1.45rem !important;
  border-radius: 16px !important;
  background: #FFFFFF !important;
  box-shadow: none !important;
}
.cl-industry-card:hover {
  transform: translateY(-3px) !important;
  box-shadow: 0 14px 30px rgba(15, 23, 42, .08) !important;
}
.cl-industry-points {
  gap: .6rem !important;
  padding-bottom: .75rem !important;
}
.cl-industry-points li {
  font-size: .88rem !important;
  color: #34413B !important;
}

/* Free tools: compact, useful and easy to scan. */
.cl-home-tools-head,
.cl-home-process-head {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(320px, .82fr);
  gap: 4rem;
  align-items: end;
  margin-bottom: 2.75rem;
}
.cl-home-tools-head h2,
.cl-home-process-head h2 {
  margin: 0;
  font-size: clamp(2rem, 3.4vw, 3.1rem);
  line-height: 1.02;
  max-width: 14ch;
}
.cl-home-tools-intro p,
.cl-home-process-head > p {
  margin: 0 0 1.35rem;
  color: #4B5563;
  line-height: 1.7;
}
.cl-home-tools-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1rem;
}
.cl-home-tool-card {
  display: flex;
  flex-direction: column;
  min-height: 245px;
  padding: 1.45rem;
  border: 1px solid #DDE3DE;
  border-radius: 18px;
  background: #FFFFFF;
  color: var(--cl-home-ink) !important;
  text-decoration: none !important;
  transition: transform .22s ease, border-color .22s ease, box-shadow .22s ease;
}
.cl-home-tool-card:hover,
.cl-home-tool-card:focus-visible {
  transform: translateY(-4px);
  border-color: rgba(15, 122, 86, .42);
  box-shadow: 0 16px 34px rgba(15, 23, 42, .09);
}
.cl-home-tool-icon {
  width: 44px;
  height: 44px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.2rem;
  border-radius: 13px;
  background: #EAF6F1;
  color: var(--cl-home-green);
}
.cl-home-tool-icon svg { width: 22px; height: 22px; stroke-width: 2; }
.cl-home-tool-card h3 { margin: 0 0 .6rem; font-size: 1.1rem; }
.cl-home-tool-card p { margin: 0; color: #5B635F; font-size: .9rem; line-height: 1.6; }
.cl-home-tool-link {
  margin-top: auto;
  padding-top: 1.1rem;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: .88rem;
  font-weight: 700;
  color: var(--cl-home-green);
}

/* Process: one clean timeline instead of another grid of cards. */
.cl-home-process-head > p { margin-bottom: 0; }
.cl-home-process-list {
  list-style: none;
  margin: 0;
  padding: 0;
  border-top: 1px solid #DDE3DE;
}
.cl-home-process-list li {
  display: grid;
  grid-template-columns: 74px minmax(0, 1fr);
  gap: 1.25rem;
  padding: 1.45rem 0;
  border-bottom: 1px solid #DDE3DE;
  align-items: start;
}
.cl-home-process-number {
  font-family: 'IBM Plex Mono', monospace;
  color: var(--cl-home-green);
  font-size: .8rem;
  letter-spacing: .08em;
  padding-top: .28rem;
}
.cl-home-process-list h3 {
  margin: 0 0 .35rem;
  font-size: 1.12rem;
}
.cl-home-process-list p {
  margin: 0;
  color: #56615C;
  line-height: 1.62;
  max-width: 72ch;
}


/* DECODES Framework: keep the original seven-stage rail, with more breathing room and a clearer visual path. */
.cl-decodes-section {
  background: #F8FAF8 !important;
  overflow: hidden;
  padding-top: clamp(5rem, 8vw, 7rem) !important;
  padding-bottom: clamp(5rem, 8vw, 7rem) !important;
}
.cl-decodes-head {
  display: grid;
  grid-template-columns: minmax(0, 1.08fr) minmax(300px, .72fr);
  gap: clamp(2.5rem, 6vw, 5.5rem);
  align-items: end;
  margin-bottom: clamp(2.7rem, 5vw, 4rem);
}
.cl-decodes-head .cl-eyebrow {
  margin-bottom: 1.1rem;
  background: #FFFFFF;
  border-color: #D9E5DE;
  color: var(--cl-home-green, #0F7A56);
}
.cl-decodes-head h2 {
  margin: 0;
  max-width: 16ch;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: clamp(2.25rem, 3.9vw, 3.55rem);
  line-height: .99;
  letter-spacing: -.048em !important;
  color: var(--cl-home-ink, #14120F);
}
.cl-decodes-intro {
  padding-bottom: .2rem;
}
.cl-decodes-intro p {
  margin: 0 0 1.35rem;
  max-width: 48ch;
  color: #4F5A55;
  font-size: 1rem;
  line-height: 1.72;
}
.cl-decodes-link {
  display: inline-flex;
  align-items: center;
  gap: .55rem;
  color: var(--cl-home-green, #0F7A56) !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: .94rem;
  font-weight: 750;
  text-decoration: none !important;
}
.cl-decodes-link span { transition: transform .2s ease; }
.cl-decodes-link:hover span,
.cl-decodes-link:focus-visible span { transform: translateX(4px); }

.cl-decodes-rail {
  --cl-decodes-line-y: 72px;
  position: relative;
  display: grid;
  grid-template-columns: repeat(7, minmax(0, 1fr));
  border-top: 1px solid #D8E2DC;
  border-bottom: 1px solid #D8E2DC;
  background: rgba(255,255,255,.5);
}
.cl-decodes-rail::before {
  content: '';
  position: absolute;
  left: 3%;
  right: 3%;
  top: var(--cl-decodes-line-y);
  height: 1px;
  background: #BFD2C8;
  pointer-events: none;
  z-index: 0;
}
.cl-decodes-stage {
  position: relative;
  z-index: 1;
  min-width: 0;
  min-height: 238px;
  padding: 1.2rem 1.05rem 1.55rem;
  border-right: 1px solid #E1E8E3;
  background: transparent;
  transition: background-color .2s ease;
}
.cl-decodes-stage:hover {
  background: rgba(255,255,255,.72);
}
.cl-decodes-stage:first-child { padding-left: 1.2rem; }
.cl-decodes-stage:last-child {
  padding-right: 1.2rem;
  border-right: 0;
}
.cl-decodes-index {
  display: block;
  margin-bottom: .85rem;
  color: #76827C;
  font-family: 'IBM Plex Mono', monospace;
  font-size: .63rem;
  font-weight: 500;
  letter-spacing: .09em;
}
.cl-decodes-letter {
  position: relative;
  z-index: 2;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  margin-bottom: 1.35rem;
  border: 1px solid #AFCDBF;
  border-radius: 50%;
  background: #F8FAF8;
  color: var(--cl-home-green, #0F7A56);
  box-shadow: 0 0 0 7px #F8FAF8;
  font-family: 'IBM Plex Mono', monospace;
  font-size: .95rem;
  font-weight: 650;
}
.cl-decodes-stage h3 {
  margin: 0 0 .58rem;
  color: var(--cl-home-ink, #14120F);
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: 1.05rem;
  line-height: 1.15;
  letter-spacing: -.025em !important;
}
.cl-decodes-stage p {
  margin: 0;
  color: #5A6560;
  font-family: 'Inter', system-ui, sans-serif !important;
  font-size: .8rem;
  line-height: 1.62;
}
.cl-decodes-stage--claim {
  background: #EDF7F2;
}
.cl-decodes-stage--claim:hover {
  background: #E7F3ED;
}
.cl-decodes-stage--claim::before {
  content: '';
  position: absolute;
  top: -1px;
  left: 0;
  right: 0;
  height: 3px;
  background: var(--cl-home-green, #0F7A56);
}
.cl-decodes-stage--claim .cl-decodes-letter {
  border-color: var(--cl-home-green, #0F7A56);
  background: var(--cl-home-green, #0F7A56);
  color: #FFFFFF;
  box-shadow: 0 0 0 7px #EDF7F2;
}
.cl-decodes-gate {
  display: inline-flex;
  margin-top: .95rem;
  padding: .38rem .55rem;
  border: 1px solid #B9D8C9;
  border-radius: 999px;
  color: #0A6245;
  background: rgba(255,255,255,.65);
  font-family: 'IBM Plex Mono', monospace;
  font-size: .6rem;
  font-weight: 600;
  letter-spacing: .025em;
  text-transform: uppercase;
}

@media (max-width: 1080px) {
  .cl-decodes-rail {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }
  .cl-decodes-rail::before { display: none; }
  .cl-decodes-stage {
    min-height: 220px;
    border-bottom: 1px solid #E1E8E3;
  }
  .cl-decodes-stage:nth-child(4n) { border-right: 0; }
  .cl-decodes-stage:nth-child(n+5) { border-bottom: 0; }
  .cl-decodes-stage:last-child { border-right: 1px solid #E1E8E3; }
}

@media (max-width: 760px) {
  .cl-decodes-head {
    grid-template-columns: 1fr;
    gap: 1.35rem;
    margin-bottom: 2.25rem;
  }
  .cl-decodes-head h2 { max-width: 18ch; }

  .cl-decodes-rail {
    display: flex;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
    border-bottom: 0;
    margin-right: -1.5rem;
    padding-right: 1.5rem;
    background: transparent;
  }
  .cl-decodes-rail::-webkit-scrollbar { display: none; }
  .cl-decodes-stage,
  .cl-decodes-stage:first-child,
  .cl-decodes-stage:last-child {
    flex: 0 0 min(79vw, 300px);
    min-height: 230px;
    padding: 1.15rem 1.2rem 1.45rem;
    border-right: 1px solid #DFE7E1;
    border-bottom: 1px solid #D8E2DC;
    background: rgba(255,255,255,.62);
    scroll-snap-align: start;
  }
  .cl-decodes-stage--claim,
  .cl-decodes-stage--claim:hover {
    background: #EDF7F2;
  }
  .cl-decodes-stage p { font-size: .86rem; }
  .cl-decodes-letter { box-shadow: none; }
}

/* Why copylume: full-surface green with high-contrast copy and an unobstructed image. */
.cl-why-section--green {
  position: relative;
  overflow: hidden;
  background: #075F46 !important;
  color: #FFFFFF !important;
  padding-top: clamp(5.5rem, 8vw, 7.25rem) !important;
  padding-bottom: clamp(5.5rem, 8vw, 7.25rem) !important;
}
.cl-why-section--green::before {
  display: none !important;
}
.cl-why-section--green .cl-container {
  position: relative;
  z-index: 1;
}
.cl-why-green-grid {
  display: grid;
  grid-template-columns: minmax(0, 1.05fr) minmax(360px, .95fr);
  gap: clamp(3.25rem, 6vw, 6.5rem);
  align-items: center;
}
.cl-why-green-copy {
  max-width: 720px;
}
.cl-why-green-kicker {
  display: inline-flex;
  align-items: center;
  margin-bottom: 1.3rem;
  color: #A7F3D0 !important;
  font-family: 'IBM Plex Mono', monospace;
  font-size: .72rem;
  font-weight: 700;
  letter-spacing: .10em;
  text-transform: uppercase;
}
.cl-why-green-kicker::before {
  content: '';
  width: 32px;
  height: 2px;
  margin-right: .65rem;
  background: #A7F3D0;
}
.cl-why-green-copy h2,
.cl-why-section--green #cl-why-title {
  margin: 0;
  max-width: 14ch;
  color: #FFFFFF !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: clamp(2.5rem, 4.55vw, 4.2rem) !important;
  font-weight: 800 !important;
  line-height: 1.01 !important;
  letter-spacing: -.05em !important;
  text-wrap: balance;
}
.cl-why-green-lead,
.cl-why-section--green .cl-why-green-lead {
  max-width: 54ch;
  margin: 1.45rem 0 2.4rem !important;
  color: #F0FDF4 !important;
  font-family: 'Inter', system-ui, sans-serif !important;
  font-size: 1.03rem !important;
  font-weight: 450;
  line-height: 1.72;
}
.cl-why-green-points {
  border-top: 1px solid rgba(255,255,255,.32);
}
.cl-why-green-point {
  display: grid;
  grid-template-columns: 126px minmax(0, 1fr);
  gap: 1.35rem;
  padding: 1.3rem 0 1.35rem;
  border-bottom: 1px solid rgba(255,255,255,.32);
}
.cl-why-green-label {
  padding-top: .18rem;
  color: #BBF7D0 !important;
  font-family: 'IBM Plex Mono', monospace !important;
  font-size: .7rem !important;
  font-weight: 700 !important;
  line-height: 1.4;
  letter-spacing: .065em;
  text-transform: uppercase;
}
.cl-why-green-point h3,
.cl-why-section--green .cl-why-green-point h3 {
  margin: 0 0 .42rem !important;
  color: #FFFFFF !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: 1.16rem !important;
  font-weight: 700 !important;
  line-height: 1.24 !important;
  letter-spacing: -.02em !important;
}
.cl-why-green-point p,
.cl-why-section--green .cl-why-green-point p {
  max-width: 58ch;
  margin: 0 !important;
  color: #E7F8F0 !important;
  font-family: 'Inter', system-ui, sans-serif !important;
  font-size: .93rem !important;
  font-weight: 400;
  line-height: 1.65;
}
.cl-why-green-link {
  display: inline-flex;
  align-items: center;
  gap: .55rem;
  margin-top: 1.75rem;
  padding-bottom: .18rem;
  border-bottom: 1px solid rgba(255,255,255,.72);
  color: #FFFFFF !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: .95rem;
  font-weight: 700;
  text-decoration: none !important;
}
.cl-why-green-link span {
  color: #A7F3D0 !important;
  transition: transform .2s ease;
}
.cl-why-green-link:hover span,
.cl-why-green-link:focus-visible span {
  transform: translateX(4px);
}
.cl-why-green-visual {
  position: relative;
  margin: 0;
  padding: 8px;
  overflow: hidden;
  border: 1px solid rgba(255,255,255,.42);
  border-radius: 26px;
  background: #FFFFFF;
  box-shadow: 0 24px 58px rgba(0, 35, 25, .22);
}
.cl-why-green-visual img {
  display: block;
  width: 100%;
  height: auto;
  max-height: 590px;
  object-fit: contain;
  object-position: center;
  border-radius: 19px;
  background: #FFFFFF;
  filter: none;
}
.cl-why-green-visual figcaption {
  display: none !important;
}

@media (max-width: 980px) {
  .cl-why-green-grid {
    grid-template-columns: 1fr;
    gap: 2.8rem;
  }
  .cl-why-green-copy {
    max-width: 800px;
  }
  .cl-why-green-copy h2,
  .cl-why-section--green #cl-why-title {
    max-width: 16ch;
  }
  .cl-why-green-visual {
    max-width: 800px;
  }
}

@media (max-width: 640px) {
  .cl-why-section--green {
    padding-top: 4.25rem !important;
    padding-bottom: 4.25rem !important;
  }
  .cl-why-green-copy h2,
  .cl-why-section--green #cl-why-title {
    max-width: 13ch;
    font-size: clamp(2.2rem, 11vw, 3rem) !important;
  }
  .cl-why-green-lead {
    margin-bottom: 1.9rem !important;
  }
  .cl-why-green-point {
    grid-template-columns: 1fr;
    gap: .48rem;
    padding: 1.15rem 0 1.2rem;
  }
  .cl-why-green-label {
    padding-top: 0;
  }
  .cl-why-green-visual {
    padding: 6px;
    border-radius: 20px;
  }
  .cl-why-green-visual img {
    max-height: none;
    border-radius: 14px;
  }
}

/* Keep case studies prominent but visually calmer. */
.cl-case-card {
  box-shadow: none !important;
  border: 1px solid #DDE3DE !important;
}
.cl-case-tabs { margin-bottom: 1.25rem !important; }

/* Footer CTA stays strong and close to the hero green. */
.cl-final-cta-section { padding-top: 4.5rem !important; padding-bottom: 4.5rem !important; }
.cl-final-cta { background: #0B7A55 !important; }

@media (max-width: 980px) {
  .cl-why-editorial { grid-template-columns: 1fr; gap: 2.5rem; }
  .cl-why-editorial-image { max-width: 760px; width: 100%; }
  .cl-why-editorial-copy h2 { max-width: 16ch; }
  .cl-home-tools-head,
  .cl-home-process-head { grid-template-columns: 1fr; gap: 1.4rem; align-items: start; }
  .cl-home-tools-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .cl-industry-layout { grid-template-columns: 1fr !important; }
  .cl-industry-aside { position: static !important; padding-right: 0 !important; }
}

@media (max-width: 640px) {
  .cl-why-editorial { gap: 1.9rem; }
  .cl-why-editorial-image { border-radius: 20px; aspect-ratio: 5 / 4; }
  .cl-why-editorial-copy h2 { max-width: 17ch; font-size: clamp(2rem, 10vw, 2.7rem) !important; }
  .cl-why-editorial-lead { margin-bottom: 1.45rem !important; }
  .cl-why-reason { grid-template-columns: 38px minmax(0, 1fr); gap: .85rem; padding: 1.15rem 0; }
  .cl-content-experience,
  .cl-home-write-section,
  .cl-services-section,
  .cl-home-tools-section,
  .cl-home-process-section,
  .cl-why-section,
  .cl-case-section,
  .cl-faq-section { padding-top: 3.6rem !important; padding-bottom: 3.6rem !important; }
  .cl-home-tools-grid { grid-template-columns: 1fr; }
  .cl-home-tool-card { min-height: 0; }
  .cl-home-process-list li { grid-template-columns: 48px minmax(0, 1fr); gap: .85rem; }
  .cl-home-tools-head h2,
  .cl-home-process-head h2 { max-width: 18ch; }
}
</style>


<style id="copylume-homepage-refinement-v2">
/* ============================================================
   What We Write — editorial service index
   No carousel, no counters, no decorative SVG illustrations.
   ============================================================ */
.cl-content-index-section {
  padding: 5.4rem 0;
  background: #F7F7F3;
  color: #14120F;
  font-family: 'Inter', system-ui, sans-serif;
}

.cl-content-index-layout {
  display: grid;
  grid-template-columns: minmax(250px, .72fr) minmax(0, 1.38fr);
  gap: clamp(3rem, 7vw, 7rem);
  align-items: start;
}

.cl-content-index-intro {
  position: sticky;
  top: 7.5rem;
}

.cl-content-index-intro .cl-eyebrow {
  margin-bottom: 1.25rem;
  background: transparent;
  border-color: #D9DED9;
  color: #0F7A56;
}

.cl-content-index-intro h2 {
  margin: 0;
  max-width: 8ch;
  color: #14120F;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: clamp(2.6rem, 4.4vw, 4.15rem);
  font-weight: 800;
  line-height: .95;
  letter-spacing: -.055em;
}

.cl-content-index-intro p {
  max-width: 36ch;
  margin: 1.4rem 0 0;
  color: #525A56;
  font-size: .98rem;
  line-height: 1.72;
}

.cl-content-index-all {
  display: inline-flex;
  align-items: center;
  gap: .55rem;
  margin-top: 1.75rem;
  padding-bottom: .18rem;
  border-bottom: 1px solid #0F7A56;
  color: #0F7A56 !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: .92rem;
  font-weight: 700;
  text-decoration: none !important;
}

.cl-content-index-all span {
  transition: transform .2s ease;
}

.cl-content-index-all:hover span,
.cl-content-index-all:focus-visible span {
  transform: translateX(4px);
}

.cl-content-index-list {
  border-top: 1px solid #D8DDD8;
}

.cl-content-index-item {
  display: grid;
  grid-template-columns: 52px minmax(0, 1fr) 38px;
  gap: 1.15rem;
  align-items: center;
  min-height: 104px;
  padding: 1.2rem .25rem;
  border-bottom: 1px solid #D8DDD8;
  color: #14120F !important;
  text-decoration: none !important;
  transition: padding .22s ease, background-color .22s ease;
}

.cl-content-index-item:hover,
.cl-content-index-item:focus-visible {
  padding-left: .8rem;
  padding-right: .8rem;
  background: #EEF5F1;
  outline: none;
}

.cl-content-index-number {
  color: #0F7A56;
  font-family: 'IBM Plex Mono', ui-monospace, monospace;
  font-size: .72rem;
  font-weight: 500;
  letter-spacing: .08em;
}

.cl-content-index-copy {
  display: grid;
  grid-template-columns: minmax(150px, .62fr) minmax(0, 1fr);
  gap: 1.5rem;
  align-items: baseline;
}

.cl-content-index-copy strong {
  color: #14120F;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: clamp(1.08rem, 1.45vw, 1.35rem);
  font-weight: 700;
  letter-spacing: -.025em;
}

.cl-content-index-copy > span {
  max-width: 48ch;
  color: #5B635F;
  font-size: .9rem;
  line-height: 1.55;
}

.cl-content-index-arrow {
  display: grid;
  width: 34px;
  height: 34px;
  place-items: center;
  justify-self: end;
  border: 1px solid #CFD8D2;
  border-radius: 50%;
  color: #0F7A56;
  font-size: 1rem;
  line-height: 1;
  transition: transform .2s ease, background-color .2s ease, color .2s ease, border-color .2s ease;
}

.cl-content-index-item:hover .cl-content-index-arrow,
.cl-content-index-item:focus-visible .cl-content-index-arrow {
  border-color: #0F7A56;
  background: #0F7A56;
  color: #FFFFFF;
  transform: translate(2px, -2px);
}

/* ============================================================
   Final CTA — restore contrast and spacing after cohesion rules.
   ============================================================ */
.cl-final-cta-section {
  padding: 5rem 0 !important;
  background: #075D45 !important;
  color: #FFFFFF !important;
}

.cl-final-cta-section::before,
.cl-final-cta-section::after {
  display: block !important;
  background: rgba(255, 255, 255, .055) !important;
}

.cl-final-cta {
  background: transparent !important;
}

.cl-final-cta-section .cl-final-cta-label {
  color: #B7F2D8 !important;
}

.cl-final-cta-section .cl-final-cta-label::before {
  background: #53D69F !important;
}

.cl-final-cta-section .cl-final-cta h2 {
  color: #FFFFFF !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: clamp(2rem, 3.5vw, 3.15rem) !important;
  line-height: 1.02 !important;
  letter-spacing: -.045em !important;
  max-width: 18ch !important;
}

.cl-final-cta-section .cl-final-cta p {
  color: rgba(255, 255, 255, .82) !important;
  font-family: 'Inter', system-ui, sans-serif !important;
  max-width: 52ch !important;
}

.cl-final-cta-section .cl-final-cta-button {
  min-height: 56px;
  padding: .95rem 1.6rem;
  border-color: #FFFFFF !important;
  background: #FFFFFF !important;
  color: #075D45 !important;
  box-shadow: none !important;
}

.cl-final-cta-section .cl-final-cta-button:hover,
.cl-final-cta-section .cl-final-cta-button:focus-visible {
  border-color: #EAF8F2 !important;
  background: #EAF8F2 !important;
  color: #075D45 !important;
  transform: translateY(-2px);
}

@media (max-width: 900px) {
  .cl-content-index-layout {
    grid-template-columns: 1fr;
    gap: 2.5rem;
  }

  .cl-content-index-intro {
    position: static;
  }

  .cl-content-index-intro h2 {
    max-width: none;
  }
}

@media (max-width: 640px) {
  .cl-content-index-section {
    padding: 4rem 0;
  }

  .cl-content-index-item {
    grid-template-columns: 38px minmax(0, 1fr) 34px;
    gap: .75rem;
    min-height: 0;
    padding: 1.15rem 0;
  }

  .cl-content-index-copy {
    grid-template-columns: 1fr;
    gap: .35rem;
  }

  .cl-content-index-copy > span {
    font-size: .86rem;
  }

  .cl-content-index-item:hover,
  .cl-content-index-item:focus-visible {
    padding-left: .35rem;
    padding-right: .35rem;
  }

  .cl-final-cta-section {
    padding: 4rem 0 !important;
  }

  .cl-final-cta-section .cl-final-cta {
    grid-template-columns: 1fr !important;
    gap: 1.8rem !important;
  }

  .cl-final-cta-section .cl-final-cta-button {
    justify-self: start !important;
    width: auto !important;
  }
}
</style>


<style id="copylume-content-experience-v3">
/* Content Experience v3 — clear editorial workflow instead of a fake analytics dashboard. */
.cl-content-experience {
  padding: 5.4rem 0 !important;
  background: #FFFFFF !important;
}

.cl-experience-head {
  max-width: 820px !important;
  margin: 0 auto 2.5rem !important;
  text-align: center;
}

.cl-experience-kicker {
  margin-bottom: .8rem !important;
  color: #0F7A56 !important;
  font-family: 'IBM Plex Mono', ui-monospace, monospace !important;
  font-size: .76rem !important;
  font-weight: 600 !important;
  letter-spacing: .12em;
  text-transform: uppercase;
}

.cl-experience-head h2 {
  max-width: 17ch;
  margin: 0 auto !important;
  color: #14120F !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: clamp(2.25rem, 4vw, 3.55rem) !important;
  line-height: .98 !important;
  letter-spacing: -.05em !important;
}

.cl-experience-head > p {
  max-width: 66ch;
  margin: 1.15rem auto 0 !important;
  color: #56615C !important;
  font-family: 'Inter', system-ui, sans-serif !important;
  font-size: 1rem !important;
  line-height: 1.7 !important;
}

.cl-experience-shell { padding-top: 0 !important; }

.cl-experience-tabs {
  width: fit-content !important;
  max-width: 100%;
  margin: 0 auto 1.35rem !important;
  padding: .28rem !important;
  border: 1px solid #DCE2DE !important;
  border-radius: 12px !important;
  background: #F7F8F6 !important;
  box-shadow: none !important;
}

.cl-experience-tab {
  min-width: 142px;
  min-height: 44px !important;
  border-radius: 9px !important;
  color: #44504A !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: .9rem !important;
  font-weight: 700 !important;
}

.cl-experience-tab.is-active {
  background: #0F7A56 !important;
  color: #FFFFFF !important;
  box-shadow: none !important;
}

.cl-experience-panel {
  grid-template-columns: minmax(0, 1.02fr) minmax(360px, .98fr) !important;
  gap: clamp(2.4rem, 5vw, 5.5rem) !important;
  min-height: 0 !important;
  padding: clamp(2rem, 4vw, 3.6rem) !important;
  border: 1px solid #DCE2DE !important;
  border-radius: 22px !important;
  background: #F8F8F5 !important;
  box-shadow: none !important;
}

.cl-experience-copy h3 {
  max-width: 15ch;
  margin: 0 0 .85rem !important;
  color: #14120F !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: clamp(1.9rem, 3vw, 2.8rem) !important;
  line-height: 1.02 !important;
  letter-spacing: -.045em !important;
}

.cl-experience-subhead {
  max-width: 56ch;
  margin: 0 0 1.65rem !important;
  color: #4F5B55 !important;
  font-family: 'Inter', system-ui, sans-serif !important;
  font-size: .98rem !important;
  font-weight: 400 !important;
  line-height: 1.7 !important;
}

.cl-experience-benefits {
  border-top: 1px solid #D7DEDA;
}

.cl-experience-benefits > div {
  display: grid;
  grid-template-columns: minmax(120px, .42fr) minmax(0, 1fr);
  gap: 1rem;
  padding: 1rem 0;
  border-bottom: 1px solid #D7DEDA;
}

.cl-experience-benefits strong {
  color: #14120F;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: .98rem;
  line-height: 1.4;
}

.cl-experience-benefits span {
  color: #5A645F;
  font-family: 'Inter', system-ui, sans-serif;
  font-size: .9rem;
  line-height: 1.55;
}

.cl-experience-cta {
  min-height: 0 !important;
  margin-top: 1.55rem !important;
  padding: 0 0 .22rem !important;
  border: 0 !important;
  border-bottom: 1px solid #0F7A56 !important;
  border-radius: 0 !important;
  background: transparent !important;
  color: #0F7A56 !important;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif !important;
  font-size: .94rem !important;
  font-weight: 700 !important;
  text-decoration: none !important;
}

.cl-experience-cta:hover,
.cl-experience-cta:focus-visible {
  background: transparent !important;
  color: #075D45 !important;
  transform: none !important;
}

.cl-page-plan {
  overflow: hidden;
  border: 1px solid #D4DCD7;
  border-radius: 18px;
  background: #FFFFFF;
  box-shadow: 0 18px 40px rgba(20, 18, 15, .06);
}

.cl-page-plan-head {
  padding: 1.35rem 1.4rem 1.2rem;
  border-bottom: 1px solid #E3E7E4;
}

.cl-page-plan-head > span {
  display: block;
  margin-bottom: .45rem;
  color: #0F7A56;
  font-family: 'IBM Plex Mono', ui-monospace, monospace;
  font-size: .67rem;
  font-weight: 600;
  letter-spacing: .11em;
}

.cl-page-plan-head strong {
  display: block;
  color: #14120F;
  font-family: 'Bricolage Grotesque', system-ui, sans-serif;
  font-size: 1.22rem;
  line-height: 1.3;
}

.cl-page-plan-list {
  list-style: none;
  margin: 0;
  padding: 0 1.4rem;
}

.cl-page-plan-list li {
  display: grid;
  grid-template-columns: 34px minmax(0, 1fr);
  gap: .85rem;
  align-items: start;
  padding: 1rem 0;
  border-bottom: 1px solid #E8ECE9;
}

.cl-page-plan-list li > span {
  padding-top: .18rem;
  color: #0F7A56;
  font-family: 'IBM Plex Mono', ui-monospace, monospace;
  font-size: .68rem;
  letter-spacing: .06em;
}

.cl-page-plan-list small {
  display: block;
  margin-bottom: .22rem;
  color: #78827D;
  font-family: 'Inter', system-ui, sans-serif;
  font-size: .7rem;
  line-height: 1.3;
}

.cl-page-plan-list strong {
  display: block;
  color: #202420;
  font-family: 'Inter', system-ui, sans-serif;
  font-size: .9rem;
  font-weight: 600;
  line-height: 1.5;
}

.cl-page-plan-foot {
  display: flex;
  align-items: center;
  gap: .55rem;
  padding: 1rem 1.4rem;
  background: #EDF7F2;
  color: #285B48;
  font-family: 'Inter', system-ui, sans-serif;
  font-size: .8rem;
  font-weight: 600;
}

.cl-page-plan-foot > span {
  display: grid;
  width: 20px;
  height: 20px;
  place-items: center;
  border-radius: 50%;
  background: #0F7A56;
  color: #FFFFFF;
  font-size: .7rem;
}

@media (max-width: 900px) {
  .cl-experience-panel {
    grid-template-columns: 1fr !important;
    gap: 2rem !important;
  }

  .cl-experience-copy h3 { max-width: 20ch; }
}

@media (max-width: 640px) {
  .cl-content-experience { padding: 4rem 0 !important; }
  .cl-experience-head { margin-bottom: 2rem !important; }
  .cl-experience-head h2 { max-width: 18ch; }

  .cl-experience-tabs {
    width: 100% !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
  }

  .cl-experience-tab {
    min-width: 0;
    padding: .72rem .5rem !important;
    font-size: .78rem !important;
  }

  .cl-experience-panel {
    padding: 1.35rem !important;
    border-radius: 17px !important;
  }

  .cl-experience-benefits > div {
    grid-template-columns: 1fr;
    gap: .32rem;
  }

  .cl-page-plan-list { padding: 0 1.1rem; }
  .cl-page-plan-head,
  .cl-page-plan-foot { padding-left: 1.1rem; padding-right: 1.1rem; }
}
</style>

<?php include 'includes/footer.php'; ?>
