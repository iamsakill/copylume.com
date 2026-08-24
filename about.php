<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/service-data.php';

$meta = [
  'title' => "About copylume | B2B Content Writing Service",
  'description' => "Learn about copylume, a B2B content writing service helping companies create SEO, AEO and GEO-ready content for search visibility, AI answers and buyer trust.",
  'keywords' => "About copylume, B2B content writing service, SEO content writing, AEO content writing, GEO content writing",
  'url' => SITE_URL . "/about",
  'canonical' => SITE_URL . "/about"
];

$aboutSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'AboutPage',
  'name' => 'About copylume',
  'url' => SITE_URL . '/about',
  'description' => 'copylume is a B2B content writing service for SEO, AEO, GEO, service pages, blogs and website copy.'
];

$orgSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'Organization',
  '@id' => SITE_URL . '/#organization',
  'name' => 'copylume',
  'url' => SITE_URL . '/',
  'description' => 'copylume helps B2B companies create SEO, AEO and GEO-ready content for search visibility and buyer education.'
];

$teamSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'ItemList',
  'name' => 'copylume Team',
  'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Md Shakil Ahamed', 'description' => 'Founder & CEO, Content Strategist & Research Specialist'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Md Srabon', 'description' => 'Head of SEO']
  ]
];

$schema_markup = json_encode([$aboutSchema, $orgSchema, $teamSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$whatWeWrite = [
  ['Service Pages', 'Clear service pages that explain what you offer, who it helps and why buyers should trust your solution.'],
  ['SEO Blog Posts', 'Search-focused blog posts built around buyer questions, keyword intent and practical B2B education.'],
  ['Website Copy', 'Homepage, about, landing page and core website copy written with simple positioning and clear page flow.'],
  ['Industry Pages', 'Industry-specific content that speaks to buyer roles, pain points, use cases and service fit.'],
  ['SaaS Content', 'Product, feature, comparison and use-case content for SaaS companies that need clearer explanation.'],
  ['Technical Content', 'Technical writing that simplifies complex services without removing the important details.'],
  ['AEO Content', 'Answer-first content structured for featured snippets, AI answers and direct buyer questions.'],
  ['GEO Content', 'Generative engine optimized content that helps AI systems understand your service, expertise and relevance.']
];

$whatWeWriteIcons = [
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4M8 11h6M11 8v6"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="14"/><path d="M8 21h8M12 17v4M3 8h18"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-6h6v6"/><path d="M9 10h.01M15 10h.01"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.7-9h1.8a4.5 4.5 0 0 1 0 9Z"/><path d="M12 12v6M9 15h6"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/><line x1="14" y1="4" x2="10" y2="20"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="m8 11 2 2 5-5"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg>'
];

$processSteps = [
  ['01', 'Understand the Offer', 'We review your service, audience, competitors, page goal and the search intent behind the content.'],
  ['02', 'Plan the Structure', 'We map headings, page flow, FAQs, keyword placement and the answer-first sections before writing.'],
  ['03', 'Write With Context', 'We write in clear B2B language with buyer roles, industry terms and practical service details.'],
  ['04', 'Optimize the Page', 'We polish the content for SEO, AEO, GEO, readability and stronger buyer understanding.']
];

$values = [
  ['Clear Before Clever', 'Your buyers should understand your offer quickly. We avoid vague agency language and write with direct meaning.'],
  ['Industry Context Matters', 'B2B content works better when it reflects the actual buyer, service, problem and decision process.'],
  ['Search Needs Structure', 'Good content needs clean headings, direct answers, internal link opportunities and useful FAQ sections.']
];

$valueIcons = [
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4"/><path d="M8.5 14.5A7 7 0 1 1 15.5 14.5c-1 .8-1.5 1.5-1.5 2.5h-4c0-1-.5-1.7-1.5-2.5Z"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/></svg>',
  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4M11 8v6M8 11h6"/></svg>'
];

$teamMembers = [
  [
    'name' => 'MD Shakil Ahamed',
    'role' => 'Founder & CEO',
    'specialty' => 'Content Strategist & Research Specialist',
    'img' => '/assets/images/uploads/md%20shakil%20ahamed.webp',
    'linkedin' => 'https://www.linkedin.com/in/md-shakil-ahamed-b58978198/',
    'author_url' => copylume_url('author/md-shakil-ahamed'),
    'bio' => 'Leads copylume, content strategy, industry research, buyer intent mapping and quality standards across client projects.'
  ],
  [
    'name' => 'Md Srabon',
    'role' => 'Head of SEO',
    'specialty' => 'SEO Strategy & Link Building',
    'img' => '/assets/images/uploads/md%20srabon.webp',
    'linkedin' => 'https://www.linkedin.com/in/mdsrabon/',
    'bio' => 'Leads keyword research, on-page SEO, technical checks, search intent planning and link-building direction across copylume projects.'
  ]
];

$teamStats = [
  ['50+', 'Employees', 'A hybrid and in-house team supporting content, search, design and publishing workflows.'],
  ['20+', 'Writers', 'Hybrid and in-house writers covering B2B, SaaS, technical and industry content.'],
  ['10+', 'SEO Experts & Link Builders', 'Specialists working across research, optimization, technical SEO and authority building.'],
  ['5', 'Graphic Designers', 'Designers creating branded blog visuals, website graphics and supporting content assets.']
];

include 'includes/header.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap');

:root {
  --cl-green: #059669;
  --cl-green-dark: #047857;
  --cl-green-darker: #065F46;
  --cl-green-light: #D1FAE5;
  --cl-green-ultra: #ECFDF5;
  --cl-black: #0A0A0B;
  --cl-body: #4B5563;
  --cl-muted: #6B7280;
  --cl-white: #FFFFFF;
  --cl-gray-50: #F9FAFB;
  --cl-border: #E5E7EB;
  --cl-shadow: 0 4px 20px rgba(10, 10, 11, 0.06);
  --cl-shadow-lg: 0 12px 40px rgba(10, 10, 11, 0.10);
  --cl-shadow-green: 0 8px 24px rgba(5, 150, 105, 0.25);
  --cl-radius-xl: 20px;
  --cl-ease: cubic-bezier(0.2, 0.8, 0.2, 1);
  --cl-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  --cl-font-body: 'Inter', -apple-system, sans-serif;
}

.copylume-about-page,
.copylume-about-page * {
  box-sizing: border-box;
}

.copylume-about-page {
  font-family: var(--cl-font-body);
  color: var(--cl-body);
  background: var(--cl-white);
  overflow: hidden;
}

.copylume-about-page h1,
.copylume-about-page h2,
.copylume-about-page h3 {
  font-family: var(--cl-font);
  color: var(--cl-black);
  letter-spacing: -0.025em;
  line-height: 1.15;
  margin: 0;
  font-weight: 700;
}

.cl-container {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.cl-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.45rem 0.9rem;
  background: rgba(255,255,255,.78);
  color: var(--cl-green-darker);
  font-family: var(--cl-font);
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.03em;
  text-transform: uppercase;
  border-radius: 100px;
  border: 1px solid rgba(5,150,105,.14);
  margin-bottom: 1.25rem;
}

.cl-eyebrow svg {
  width: 14px;
  height: 14px;
  stroke-width: 2.5;
}

.cl-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.95rem 1.75rem;
  font-family: var(--cl-font);
  font-size: 0.95rem;
  font-weight: 700;
  border-radius: 100px;
  border: 2px solid transparent;
  cursor: pointer;
  transition: all 0.25s var(--cl-ease);
  text-decoration: none;
}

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
}

.cl-btn-secondary {
  background: #111827;
  color: var(--cl-white) !important;
  border-color: #111827;
}

.cl-btn-secondary:hover,
.cl-btn-secondary:focus {
  background: var(--cl-black);
  color: var(--cl-white) !important;
  transform: translateY(-2px);
}

/* Hero like homepage screenshot */
/* Hero like pricing page */
.cl-hero {
  position: relative;
  padding: 7rem 0 5.5rem;
  background:
    radial-gradient(circle at 14% 18%, rgba(16, 185, 129, 0.22) 0%, transparent 25%),
    radial-gradient(circle at 88% 18%, rgba(5, 150, 105, 0.18) 0%, transparent 28%),
    linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 38%, #F0FDF4 72%, #FFFFFF 100%);
  isolation: isolate;
  overflow: hidden;
}

.cl-hero::before,
.cl-hero::after {
  content: '';
  position: absolute;
  border-radius: 42% 58% 62% 38% / 50% 42% 58% 50%;
  background: rgba(5, 150, 105, 0.10);
  z-index: 0;
  pointer-events: none;
}

.cl-hero::before {
  width: 680px;
  height: 680px;
  top: -280px;
  left: -160px;
  transform: rotate(-16deg);
}

.cl-hero::after {
  width: 540px;
  height: 540px;
  right: -170px;
  bottom: -220px;
  transform: rotate(22deg);
}

.cl-hero-inner {
  position: relative;
  z-index: 1;
  max-width: 780px;
  margin: 0 auto;
  text-align: center;
}

.cl-hero h1 {
  font-size: clamp(2.65rem, 5.6vw, 4.75rem);
  font-weight: 800;
  line-height: 1.02;
  margin: 0 auto 1.35rem;
  max-width: 12.8ch;
}

.cl-hero h1 .cl-highlight {
  color: var(--cl-green);
}

.cl-hero p {
  font-size: 1.1rem;
  color: #40544d;
  max-width: 58ch;
  line-height: 1.72;
  margin: 0 auto;
}

.cl-actions {
  display: flex;
  justify-content: center;
  gap: 0.85rem;
  flex-wrap: wrap;
  margin-top: 2.2rem;
}

.cl-proof-list {
  list-style: none;
  padding: 0;
  margin: 2.6rem 0 0;
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 1rem 1.5rem;
}

.cl-proof-list li {
  font-size: 0.92rem;
  color: var(--cl-black);
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-family: var(--cl-font);
}
.cl-proof-list li::before,
.cl-proof-list li::after {
  content: none !important;
  display: none !important;
}

.cl-proof-list li svg {
  width: 20px;
  height: 20px;
  color: var(--cl-green);
  flex-shrink: 0;
  stroke-width: 2.5;
}

.cl-section {
  padding: 5.5rem 0;
  position: relative;
}

.cl-section-white {
  background: var(--cl-white);
}

.cl-section-soft {
  background: var(--cl-gray-50);
}

.cl-section-green {
  background: var(--cl-green-darker);
  color: var(--cl-white);
}

.cl-section-green h2,
.cl-section-green h3 {
  color: var(--cl-white);
}

.cl-section-green p {
  color: rgba(255,255,255,.82);
}

.cl-split {
  display: grid;
  grid-template-columns: .88fr 1.12fr;
  gap: 4rem;
  align-items: start;
}

.cl-section-head {
  max-width: 760px;
  margin: 0 auto 3rem;
  text-align: center;
}

.cl-section-head.align-left {
  text-align: left;
  margin: 0;
}

.cl-section h2 {
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
  font-weight: 800;
}

.cl-section h3 {
  font-size: 1.2rem;
  font-weight: 800;
  letter-spacing: -0.015em;
}

.cl-lead {
  font-size: 1.08rem;
  line-height: 1.75;
  color: var(--cl-body);
  margin: 0 0 1.1rem;
}

.cl-section-green .cl-lead {
  color: rgba(255,255,255,.84);
}

.cl-grid-4 {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1.2rem;
}

.cl-grid-3 {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1.25rem;
}

.cl-card {
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: var(--cl-radius-xl);
  padding: 1.6rem;
  box-shadow: var(--cl-shadow);
  transition: all 0.25s var(--cl-ease);
}

.cl-card:hover {
  transform: translateY(-4px);
  border-color: var(--cl-green-light);
  box-shadow: var(--cl-shadow-lg);
}

.cl-card h3 {
  margin: 0 0 .6rem;
}

.cl-card p {
  margin: 0;
  color: var(--cl-body);
  line-height: 1.65;
}

.cl-green-card {
  background: rgba(255,255,255,.08);
  border: 1px solid rgba(255,255,255,.14);
  border-radius: var(--cl-radius-xl);
  padding: 1.75rem;
}

.cl-green-card strong {
  display: block;
  font-family: var(--cl-font);
  color: var(--cl-white);
  font-size: 2rem;
  line-height: 1;
  margin-bottom: .75rem;
}

.cl-green-card span {
  color: rgba(255,255,255,.82);
  line-height: 1.6;
}

.cl-team-overview {
  position: relative;
  margin-bottom: 3rem;
  padding: 2rem;
  overflow: hidden;
  background: var(--cl-green-darker);
  border: 1px solid rgba(255,255,255,.12);
}

.cl-team-overview::before {
  content: '';
  position: absolute;
  width: 360px;
  height: 360px;
  top: -220px;
  right: -110px;
  border-radius: 50%;
  background: rgba(255,255,255,.06);
  pointer-events: none;
}

.cl-team-stats {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1px;
  background: rgba(255,255,255,.15);
}

.cl-team-stat {
  min-height: 210px;
  padding: 1.6rem;
  background: var(--cl-green-darker);
}

.cl-team-stat-number {
  display: block;
  margin-bottom: 1rem;
  color: var(--cl-white);
  font-family: var(--cl-font);
  font-size: clamp(2.4rem, 4vw, 3.6rem);
  font-weight: 800;
  line-height: 1;
  letter-spacing: -0.055em;
}

.cl-team-stat h3 {
  margin: 0 0 .65rem;
  color: var(--cl-white);
  font-size: 1.05rem;
  line-height: 1.35;
}

.cl-team-stat p {
  margin: 0;
  color: rgba(255,255,255,.76);
  font-size: .9rem;
  line-height: 1.65;
}

.cl-leadership-head {
  display: flex;
  align-items: end;
  justify-content: space-between;
  gap: 2rem;
  margin-bottom: 1.35rem;
}

.cl-leadership-head h3 {
  font-size: clamp(1.5rem, 2.6vw, 2rem);
}

.cl-leadership-head p {
  max-width: 560px;
  margin: 0;
  line-height: 1.7;
}

.cl-team-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1.25rem;
}

.cl-team-card {
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: 24px;
  padding: 1.55rem;
  box-shadow: var(--cl-shadow);
  transition: all 0.25s var(--cl-ease);
}

.cl-team-card:hover {
  transform: translateY(-5px);
  box-shadow: var(--cl-shadow-lg);
  border-color: var(--cl-green-light);
}

.cl-team-top {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.15rem;
}

.cl-team-img {
  width: 72px;
  height: 72px;
  border-radius: 22px;
  object-fit: cover;
  border: 4px solid var(--cl-green-ultra);
  flex-shrink: 0;
}

.cl-team-info {
  flex: 1;
  min-width: 0;
}

.cl-team-card h3 {
  margin: 0 0 .25rem;
  font-size: 1.15rem;
}

.cl-team-role {
  display: block;
  color: var(--cl-green-darker);
  font-family: var(--cl-font);
  font-size: .84rem;
  font-weight: 800;
  line-height: 1.35;
}

.cl-team-specialty {
  display: block;
  margin-top: .2rem;
  color: var(--cl-muted);
  font-family: var(--cl-font);
  font-size: .76rem;
  font-weight: 600;
  line-height: 1.4;
}

.cl-team-name-link {
  color: var(--cl-black);
  text-decoration: none;
  transition: color .2s var(--cl-ease);
}

.cl-team-name-link:hover {
  color: var(--cl-green);
}

.cl-linkedin {
  width: 38px;
  height: 38px;
  border-radius: 12px;
  background: var(--cl-green);
  color: var(--cl-white) !important;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  flex: 0 0 auto;
  transition: all 0.25s var(--cl-ease);
}

.cl-linkedin:hover,
.cl-linkedin:focus {
  background: var(--cl-black);
  color: var(--cl-white) !important;
  transform: translateY(-2px);
}

.cl-linkedin svg {
  width: 18px;
  height: 18px;
  fill: currentColor;
}

.cl-team-card p {
  margin: 0;
  color: var(--cl-body);
  line-height: 1.68;
}

@media (max-width: 968px) {
  .cl-team-stats {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .cl-leadership-head {
    align-items: flex-start;
    flex-direction: column;
    gap: .75rem;
  }
}

@media (max-width: 640px) {
  .cl-team-overview {
    padding: 1rem;
  }

  .cl-team-stats {
    grid-template-columns: 1fr;
  }

  .cl-team-stat {
    min-height: auto;
  }
}

.cl-feature-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1.25rem;
  margin-top: 2.2rem;
}

.cl-step-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1.2rem;
  margin-top: 2.4rem;
}

.cl-step-card {
  background: var(--cl-white);
  border: 1px solid var(--cl-border);
  border-radius: var(--cl-radius-xl);
  padding: 1.55rem;
  box-shadow: var(--cl-shadow);
}

.cl-step-number {
  width: 44px;
  height: 44px;
  border-radius: 14px;
  background: var(--cl-green);
  color: var(--cl-white);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-family: var(--cl-font);
  font-weight: 800;
  margin-bottom: 1rem;
}

.cl-step-card h3 {
  margin-bottom: .6rem;
}

.cl-step-card p {
  margin: 0;
  line-height: 1.65;
}

/* CTA — identical to the FAQ page */
.copylume-about-page .faq-cta-section {
  position: relative;
  overflow: hidden;
  padding: 5.5rem 0;
  background: var(--cl-green-darker);
  color: var(--cl-white);
  font-family: var(--cl-font);
}

.copylume-about-page .faq-cta-section::before,
.copylume-about-page .faq-cta-section::after {
  content: '';
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.06);
  pointer-events: none;
}

.copylume-about-page .faq-cta-section::before {
  top: -220px;
  right: -120px;
  width: 520px;
  height: 520px;
}

.copylume-about-page .faq-cta-section::after {
  bottom: -260px;
  left: -170px;
  width: 600px;
  height: 600px;
}

.copylume-about-page .faq-cta {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) minmax(220px, 0.5fr);
  gap: 3rem;
  align-items: center;
}

.copylume-about-page .faq-cta-label {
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

.copylume-about-page .faq-cta-label::before {
  content: '';
  width: 18px;
  height: 3px;
  border-radius: 100px;
  background: #34D399;
}

.copylume-about-page .faq-cta h2 {
  max-width: 22ch;
  margin: 0;
  color: var(--cl-white);
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
  font-weight: 700;
  line-height: 1.15;
  letter-spacing: -0.035em;
}

.copylume-about-page .faq-cta p {
  max-width: 46ch;
  margin: 1rem 0 0;
  color: rgba(255, 255, 255, 0.86);
  font-size: 1rem;
  line-height: 1.7;
}

.copylume-about-page .faq-cta-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  min-height: 54px;
  padding: 0.95rem 1.75rem;
  border: 2px solid var(--cl-white);
  border-radius: 100px;
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
  font-size: 0.95rem;
  font-weight: 700;
  line-height: 1;
  text-decoration: none;
  white-space: nowrap;
  justify-self: end;
  transition: all 0.25s var(--cl-ease);
}

.copylume-about-page .faq-cta-button:hover,
.copylume-about-page .faq-cta-button:focus {
  border-color: #F0FDF4;
  background: #F0FDF4;
  color: var(--cl-green-darker) !important;
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.22);
  transform: translateY(-2px);
}

@media (max-width: 990px) {
  .copylume-about-page .faq-cta {
    grid-template-columns: 1fr;
    text-align: center;
  }

  .copylume-about-page .faq-cta h2,
  .copylume-about-page .faq-cta p {
    margin-inline: auto;
  }

  .copylume-about-page .faq-cta-button {
    justify-self: center;
  }
}

@media (max-width: 680px) {
  .copylume-about-page .faq-cta-section {
    padding: 4rem 0;
  }

  .copylume-about-page .faq-cta-button {
    width: 100%;
    white-space: normal;
    text-align: center;
  }
}

@media (max-width: 968px) {
  .cl-hero {
    min-height: auto;
    padding: 5.2rem 0 4.5rem;
    background:
      radial-gradient(circle at 10% 56%, rgba(90, 211, 170, .18) 0 0, rgba(90, 211, 170, .18) 0 220px, transparent 221px),
      radial-gradient(circle at 20% 108%, rgba(62, 198, 154, .16) 0 0, rgba(62, 198, 154, .16) 0 210px, transparent 211px),
      linear-gradient(180deg, #c8f5e3 0%, #eafbf3 62%, #f8fffb 100%);
  }

  .cl-split,
  .cl-cta-box {
    grid-template-columns: 1fr;
    gap: 2.5rem;
  }

  .cl-section-head.align-left {
    margin-bottom: 0;
  }

  .cl-grid-4,
  .cl-step-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .cl-grid-3,
  .cl-team-grid,
  .cl-feature-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .cl-cta .cl-actions {
    justify-content: flex-start;
  }
}

@media (max-width: 640px) {
  .cl-container {
    padding: 0 1.25rem;
  }

  .cl-hero {
    padding: 4.5rem 0 4rem;
    background:
      radial-gradient(circle at 0% 52%, rgba(90, 211, 170, .16) 0 0, rgba(90, 211, 170, .16) 0 175px, transparent 176px),
      linear-gradient(180deg, #c8f5e3 0%, #eafbf3 65%, #f8fffb 100%);
  }

  .cl-hero h1 {
    font-size: 2.45rem;
    max-width: 12ch;
  }

  .cl-hero p {
    font-size: 1rem;
  }

  .cl-actions {
    flex-direction: column;
  }

  .cl-btn {
    width: 100%;
  }

  .cl-proof-list {
    align-items: center;
    flex-direction: column;
  }

  .cl-section {
    padding: 4.2rem 0;
  }

  .cl-grid-4,
  .cl-grid-3,
  .cl-team-grid,
  .cl-feature-grid,
  .cl-step-grid {
    grid-template-columns: 1fr;
  }

  .cl-card,
  .cl-team-card,
  .cl-step-card,
  .cl-green-card {
    border-radius: 18px;
    padding: 1.35rem;
  }

  .cl-team-img {
    width: 64px;
    height: 64px;
    border-radius: 18px;
  }

  .cl-cta {
    padding: 4.2rem 0;
  }

  .cl-cta-box {
    border-radius: 22px;
  }
}

/* Final homepage-aligned visual system */
.copylume-about-page,
.copylume-about-page * {
  font-family: var(--cl-font) !important;
}

.copylume-about-page .cl-container {
  width: min(calc(100% - 32px), 1200px);
  padding: 0;
}

.copylume-about-page .cl-eyebrow,
.copylume-about-page .cl-btn,
.copylume-about-page .cl-card,
.copylume-about-page .cl-green-card,
.copylume-about-page .cl-team-card,
.copylume-about-page .cl-team-img,
.copylume-about-page .cl-linkedin,
.copylume-about-page .cl-step-card,
.copylume-about-page .cl-step-number,
.copylume-about-page .faq-cta-button {
  border-radius: 0 !important;
}

.copylume-about-page .cl-hero {
  position: relative;
  box-sizing: border-box;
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
  isolation: isolate;
  overflow: hidden;
}

.copylume-about-page .cl-hero::before,
.copylume-about-page .cl-hero::after {
  content: '';
  position: absolute;
  z-index: 0;
  pointer-events: none;
}

.copylume-about-page .cl-hero::before {
  width: 720px;
  height: 720px;
  top: -280px;
  left: -140px;
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58%;
  background: rgba(5, 150, 105, 0.10);
  transform: rotate(-18deg);
}

.copylume-about-page .cl-hero::after {
  width: 620px;
  height: 620px;
  right: -180px;
  bottom: -240px;
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56%;
  background: rgba(16, 185, 129, 0.12);
  transform: rotate(24deg);
}

.copylume-about-page .cl-hero-inner {
  width: 100%;
  max-width: 930px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  transform: translateY(-70px);
}

.copylume-about-page .cl-hero h1 {
  max-width: 15ch;
  margin: 0 auto 1.35rem;
  color: var(--cl-black);
  font-size: clamp(2.5rem, 5.2vw, 4rem);
  line-height: 1.1;
  letter-spacing: -0.04em;
  font-weight: 800;
}

.copylume-about-page .cl-hero p {
  max-width: 58ch;
  margin: 0 auto;
  color: var(--cl-body);
  font-size: 1.05rem;
  line-height: 1.65;
}

.copylume-about-page .cl-btn {
  padding: 0.95rem 1.65rem;
  box-shadow: none !important;
}

.copylume-about-page .cl-btn-primary:hover,
.copylume-about-page .cl-btn-primary:focus,
.copylume-about-page .cl-btn-primary:focus-visible {
  color: var(--cl-white) !important;
  background: var(--cl-green-dark);
  border-color: var(--cl-green-dark);
}

.copylume-about-page .cl-btn-secondary {
  color: var(--cl-black) !important;
  background: transparent;
  border-color: var(--cl-black);
}

.copylume-about-page .cl-btn-secondary:hover,
.copylume-about-page .cl-btn-secondary:focus,
.copylume-about-page .cl-btn-secondary:focus-visible {
  color: var(--cl-white) !important;
  background: var(--cl-black);
  border-color: var(--cl-black);
}

.copylume-about-page .cl-card-icon {
  width: 48px;
  height: 48px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.1rem;
  border: 0;
  border-radius: 0;
  background: transparent;
  color: #35B455;
  box-shadow: none;
}

.copylume-about-page .cl-card-icon svg {
  width: 42px;
  height: 42px;
  stroke-width: 1.8;
}

.copylume-about-page .cl-card:hover .cl-card-icon {
  border: 0;
  background: transparent;
  color: #35B455;
  box-shadow: none;
  transform: none;
}

.copylume-about-page .faq-cta-button {
  box-shadow: none;
}

.copylume-about-page .faq-cta-button:hover,
.copylume-about-page .faq-cta-button:focus,
.copylume-about-page .faq-cta-button:focus-visible {
  border-color: #F0FDF4;
  background: #F0FDF4;
  color: var(--cl-green-darker) !important;
  box-shadow: none;
}

@media (max-width: 700px) {
  .copylume-about-page .cl-container {
    width: min(calc(100% - 28px), 1200px);
  }

  .copylume-about-page .cl-hero {
    height: 960px;
    min-height: 960px;
    padding: 0;
  }

  .copylume-about-page .cl-hero-inner {
    transform: translateY(-45px);
  }

  .copylume-about-page .cl-hero::before {
    width: 420px;
    height: 420px;
    top: -140px;
    left: -120px;
  }

  .copylume-about-page .cl-hero::after {
    width: 360px;
    height: 360px;
    right: -120px;
    bottom: -140px;
  }

  .copylume-about-page .cl-hero h1 {
    max-width: 13ch;
    font-size: 2.2rem;
  }

  .copylume-about-page .cl-card,
  .copylume-about-page .cl-team-card,
  .copylume-about-page .cl-step-card,
  .copylume-about-page .cl-green-card,
  .copylume-about-page .cl-team-img {
    border-radius: 0 !important;
  }
}


/* ============================================================
   About intro — reference-inspired split hero, wide image and mission
   Uses /assets/images/uploads/about.webp. All later sections stay unchanged.
   ============================================================ */
.copylume-about-page .cl-about-reference {
  padding: 0;
  background: #FFFFFF;
}

.copylume-about-page .cl-about-reference-shell {
  width: min(calc(100% - 32px), 1200px);
  margin: 0 auto;
  overflow: hidden;
  background: #FFFFFF;
  border: 0;
}

.copylume-about-page .cl-about-reference-hero {
  display: grid;
  grid-template-columns: minmax(0, 1.08fr) minmax(320px, 0.92fr);
  gap: clamp(3rem, 7vw, 7rem);
  align-items: center;
  min-height: 390px;
  padding: clamp(4.5rem, 8vw, 7.5rem) clamp(2rem, 6vw, 5.75rem);
  background: #FFFFFF;
}

.copylume-about-page .cl-about-reference-title {
  min-width: 0;
}

.copylume-about-page .cl-about-reference-kicker {
  display: block;
  margin: 0 0 1rem;
  color: #047857;
  font-size: 0.76rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  line-height: 1.2;
  text-transform: uppercase;
}

.copylume-about-page .cl-about-reference-hero h1 {
  max-width: 10ch;
  margin: 0;
  color: #073F35;
  font-size: clamp(3rem, 6vw, 5.8rem);
  font-weight: 800;
  line-height: 0.96;
  letter-spacing: -0.065em;
}

.copylume-about-page .cl-about-reference-intro {
  align-self: center;
  max-width: 470px;
}

.copylume-about-page .cl-about-reference-intro p {
  margin: 0;
  color: #2D3B38;
  font-size: 1rem;
  line-height: 1.76;
}

.copylume-about-page .cl-about-reference-intro .cl-btn {
  width: auto;
  min-height: 48px;
  margin-top: 1.65rem;
  padding: 0.85rem 1.35rem;
  border-radius: 999px !important;
  box-shadow: none !important;
}

.copylume-about-page .cl-about-reference-image {
  width: 100%;
  height: clamp(430px, 48vw, 650px);
  margin: 0;
  overflow: hidden;
  background: #E8ECEA;
}

.copylume-about-page .cl-about-reference-image img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
}

/* ============================================================
   Refined mission section – now matches the rest of the page
   ============================================================ */
.copylume-about-page .cl-about-mission-grid {
  display: grid;
  grid-template-columns: minmax(200px, 0.5fr) minmax(0, 1.5fr);
  gap: 4rem;
  align-items: start;
}

.copylume-about-page .cl-about-mission-tabs {
  display: flex;
  flex-direction: column;
  gap: 0.55rem;
  position: sticky;
  top: 120px;
}

.copylume-about-page .cl-about-mission-tab {
  appearance: none;
  width: auto;
  min-height: 36px;
  padding: 0.5rem 0.75rem;
  border: 0;
  border-left: 3px solid transparent;
  border-radius: 0;
  background: transparent;
  color: var(--cl-black);
  font-family: var(--cl-font);
  font-size: 0.9rem;
  font-weight: 700;
  line-height: 1.3;
  text-align: left;
  cursor: pointer;
  transition: color 0.2s var(--cl-ease), background-color 0.2s var(--cl-ease), border-color 0.2s var(--cl-ease);
}

.copylume-about-page .cl-about-mission-tab:hover,
.copylume-about-page .cl-about-mission-tab:focus-visible {
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  outline: none;
}

.copylume-about-page .cl-about-mission-tab.is-active {
  border-left-color: var(--cl-green);
  background: var(--cl-green-light);
  color: var(--cl-green-darker);
}

.copylume-about-page .cl-about-mission-panels {
  min-width: 0;
}

.copylume-about-page .cl-about-mission-panel[hidden] {
  display: none !important;
}

.copylume-about-page .cl-about-mission-panel h2 {
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
  font-weight: 800;
  line-height: 1.15;
  letter-spacing: -0.025em;
  margin: 0;
}

.copylume-about-page .cl-about-mission-body {
  display: grid;
  gap: 1.25rem;
}

.copylume-about-page .cl-about-mission-body p {
  margin: 0;
  color: var(--cl-body);
  font-size: 0.98rem;
  line-height: 1.78;
}

.copylume-about-page .cl-about-mission-body .cl-lead {
  font-size: 1.08rem;
  line-height: 1.75;
  color: var(--cl-body);
  margin: 0;
}

/* Responsive for mission */
@media (max-width: 900px) {
  .copylume-about-page .cl-about-mission-grid {
    grid-template-columns: 1fr;
    gap: 2.5rem;
  }

  .copylume-about-page .cl-about-mission-tabs {
    position: static;
    flex-direction: row;
    flex-wrap: wrap;
    gap: 0.4rem;
  }

  .copylume-about-page .cl-about-mission-tab {
    border-left: 0;
    border-bottom: 3px solid transparent;
    padding: 0.4rem 0.65rem;
    font-size: 0.85rem;
  }

  .copylume-about-page .cl-about-mission-tab.is-active {
    border-bottom-color: var(--cl-green);
    border-left-color: transparent;
  }
}

@media (max-width: 640px) {
  .copylume-about-page .cl-about-mission-grid {
    gap: 2rem;
  }

  .copylume-about-page .cl-about-mission-tabs {
    flex-wrap: nowrap;
    overflow-x: auto;
    padding-bottom: 0.35rem;
    scrollbar-width: none;
  }

  .copylume-about-page .cl-about-mission-tabs::-webkit-scrollbar {
    display: none;
  }

  .copylume-about-page .cl-about-mission-tab {
    flex: 0 0 auto;
    white-space: nowrap;
  }
}


/* Hero title spacing matched to Contact page */
.copylume-about-page .cl-about-reference-hero {
  padding-top: 10.25rem !important;
}

@media (max-width: 700px) {
  .copylume-about-page .cl-about-reference-hero {
    padding-top: 4.75rem !important;
  }
}

</style>

<main class="copylume-about-page">

<section class="cl-about-reference" aria-labelledby="about-page-title">
  <div class="cl-about-reference-shell">
    <div class="cl-about-reference-hero">
      <div class="cl-about-reference-title">
    
        <h1 id="about-page-title">Content Designed for Modern B2B Teams</h1>
      </div>

      <div class="cl-about-reference-intro">
        <p>
          copylume is a B2B content writing studio that helps growing companies explain complex services, build search visibility and give buyers the clarity they need before starting a conversation.
        </p>
        <a class="cl-btn cl-btn-primary schedule-meeting-open" href="<?= copylume_url('contact') ?>">
          Book a Free Consultation
          <span aria-hidden="true">→</span>
        </a>
      </div>
    </div>

    <figure class="cl-about-reference-image">
      <img
        src="/assets/images/uploads/about.webp"
        alt="The copylume content team collaborating in a modern workspace"
        width="1600"
        height="900"
        loading="eager"
        fetchpriority="high"
      >
    </figure>

  </div>
</section>

<!-- REFINED MISSION SECTION -->
<section class="cl-section cl-section-soft" aria-label="About Copylume">
  <div class="cl-container">
    <div class="cl-about-mission-grid">
      <!-- Left: Tabs -->
      <div class="cl-about-mission-tabs" role="tablist" aria-label="About Copylume Sections">
        <button class="cl-about-mission-tab is-active" id="cl-about-tab-mission" type="button" role="tab" aria-selected="true" aria-controls="cl-about-panel-mission" data-about-tab="mission">Our Mission</button>
        <button class="cl-about-mission-tab" id="cl-about-tab-vision" type="button" role="tab" aria-selected="false" aria-controls="cl-about-panel-vision" data-about-tab="vision" tabindex="-1">Our Vision</button>
        <button class="cl-about-mission-tab" id="cl-about-tab-approach" type="button" role="tab" aria-selected="false" aria-controls="cl-about-panel-approach" data-about-tab="approach" tabindex="-1">Our Approach</button>
        <button class="cl-about-mission-tab" id="cl-about-tab-standards" type="button" role="tab" aria-selected="false" aria-controls="cl-about-panel-standards" data-about-tab="standards" tabindex="-1">Our Standards</button>
        <button class="cl-about-mission-tab" id="cl-about-tab-team" type="button" role="tab" aria-selected="false" aria-controls="cl-about-panel-team" data-about-tab="team" tabindex="-1">Our Team</button>
        <button class="cl-about-mission-tab" id="cl-about-tab-promise" type="button" role="tab" aria-selected="false" aria-controls="cl-about-panel-promise" data-about-tab="promise" tabindex="-1">Our Promise</button>
      </div>

      <!-- Right: Panels -->
      <div class="cl-about-mission-panels">
        <article class="cl-about-mission-panel" id="cl-about-panel-mission" role="tabpanel" aria-labelledby="cl-about-tab-mission" data-about-panel="mission">
          <div class="cl-section-head align-left" style="margin-bottom:1.5rem;">
            <span class="cl-eyebrow">About Copylume</span>
            <h2>Our Mission</h2>
          </div>
          <div class="cl-about-mission-body">
            <p class="cl-lead">Our mission is to help B2B companies turn complex ideas into clear content that supports real business growth. We create content that helps the right people discover a brand, understand its services and feel confident enough to take the next step.</p>
            <p>Every project begins with research. We study the industry, target audience, search behaviour and competitive landscape before writing. This allows us to create content that sounds informed rather than generic.</p>
            <p>We also believe strong content should serve more than one purpose. It should answer buyer questions, improve search visibility, strengthen brand authority and support the sales process. That is why we combine SEO strategy, industry knowledge and persuasive writing within every piece.</p>
            <p>Copylume exists to give growing companies a dependable content partner. Our goal is not to fill websites with words. We want every page, article and campaign to contribute to a clearer brand and a stronger customer journey.</p>
          </div>
        </article>

        <article class="cl-about-mission-panel" id="cl-about-panel-vision" role="tabpanel" aria-labelledby="cl-about-tab-vision" data-about-panel="vision" hidden>
          <div class="cl-section-head align-left" style="margin-bottom:1.5rem;">
            <span class="cl-eyebrow">About Copylume</span>
            <h2>Our Vision</h2>
          </div>
          <div class="cl-about-mission-body">
            <p class="cl-lead">Our vision is to build a content agency that B2B companies can trust with their most important ideas, services and customer conversations. We want professional content creation to feel structured, transparent and closely connected to business outcomes.</p>
            <p>The way people search for information is changing. Buyers now discover companies through traditional search engines, AI-generated answers, social platforms and industry publications. Copylume helps businesses build content that remains useful across these different discovery channels.</p>
            <p>We envision a future where companies no longer publish content simply to maintain a schedule. Instead, every piece should have a clear audience, search purpose and role within the customer journey.</p>
            <p>Our long-term goal is to become a trusted content partner for ambitious businesses across complex industries. We want to help brands explain what makes them different, establish genuine authority and turn their knowledge into a valuable business asset that continues attracting and educating potential customers over time.</p>
          </div>
        </article>

        <article class="cl-about-mission-panel" id="cl-about-panel-approach" role="tabpanel" aria-labelledby="cl-about-tab-approach" data-about-panel="approach" hidden>
          <div class="cl-section-head align-left" style="margin-bottom:1.5rem;">
            <span class="cl-eyebrow">About Copylume</span>
            <h2>Our Approach</h2>
          </div>
          <div class="cl-about-mission-body">
            <p class="cl-lead">Our approach combines research, strategy and writing within one connected process. Before creating content, we first identify who the audience is, what they are searching for and what information they need before making a decision.</p>
            <p>We map topics and keywords to real customer problems, service categories and buying stages. This keeps each page focused and prevents content from becoming repetitive or keyword-stuffed. We also review competitors, existing website content and search results to find meaningful gaps.</p>
            <p>Once the direction is clear, our writers turn the research into natural and useful content. Every section is written to answer a specific question, explain a service or guide the reader towards the next step.</p>
            <p>The work does not end with the first draft. We review the structure, clarity, search intent and brand voice before delivery. This process helps us produce content that feels human, supports SEO and gives sales teams stronger material for educating potential customers.</p>
          </div>
        </article>

        <article class="cl-about-mission-panel" id="cl-about-panel-standards" role="tabpanel" aria-labelledby="cl-about-tab-standards" data-about-panel="standards" hidden>
          <div class="cl-section-head align-left" style="margin-bottom:1.5rem;">
            <span class="cl-eyebrow">About Copylume</span>
            <h2>Our Standards</h2>
          </div>
          <div class="cl-about-mission-body">
            <p class="cl-lead">Quality at Copylume means more than correct grammar and polished sentences. Every piece of content must be accurate, useful, easy to understand and relevant to the people reading it.</p>
            <p>We do not rely on empty statements, unnecessary jargon or generic advice. Our writers research the subject carefully and use language that reflects how real customers and industry professionals discuss the topic. When a claim requires evidence, we look for credible sources and avoid presenting assumptions as facts.</p>
            <p>We also maintain clear standards for structure and readability. Headings should guide the reader, paragraphs should remain focused and every section should contribute something meaningful.</p>
            <p>Search optimisation is handled with the same level of care. Keywords are used naturally and only where they support the subject. We prioritise user intent over repetition.</p>
            <p>These standards allow us to create content that represents each client professionally. The final result should feel credible to customers, useful to search engines and consistent with the company’s wider brand.</p>
          </div>
        </article>

        <article class="cl-about-mission-panel" id="cl-about-panel-team" role="tabpanel" aria-labelledby="cl-about-tab-team" data-about-panel="team" hidden>
          <div class="cl-section-head align-left" style="margin-bottom:1.5rem;">
            <span class="cl-eyebrow">About Copylume</span>
            <h2>Our Team</h2>
          </div>
          <div class="cl-about-mission-body">
            <p class="cl-lead">Copylume brings together strategists, researchers, writers and editors who understand that strong content requires more than writing ability. It requires curiosity, industry research and a clear understanding of how businesses attract and convert customers.</p>
            <p>Our team works collaboratively throughout each project. Strategists define the content direction and search opportunity. Researchers examine the market, competitors and customer questions. Writers turn those findings into clear and engaging content while editors improve accuracy, structure and consistency.</p>
            <p>We also take the time to understand each client’s services, audience and internal knowledge. This helps us create content that sounds like it belongs to the business rather than something produced from a generic template.</p>
            <p>Every team member follows the same commitment to clarity and usefulness. We ask questions, challenge weak ideas and refine content until it communicates the message properly.</p>
            <p>This connected approach allows Copylume to provide dependable quality across website pages, SEO articles, thought leadership and complete content campaigns.</p>
          </div>
        </article>

        <article class="cl-about-mission-panel" id="cl-about-panel-promise" role="tabpanel" aria-labelledby="cl-about-tab-promise" data-about-panel="promise" hidden>
          <div class="cl-section-head align-left" style="margin-bottom:1.5rem;">
            <span class="cl-eyebrow">About Copylume</span>
            <h2>Our Promise</h2>
          </div>
          <div class="cl-about-mission-body">
            <p class="cl-lead">Our promise is simple: every piece of content will be created with a clear purpose and treated as an important part of your business.</p>
            <p>We will take the time to understand your company, audience and goals before writing. We will communicate clearly throughout the project and keep the process organised from research to final delivery. When something in the brief feels unclear or inaccurate, we will raise it rather than quietly filling the gap with assumptions.</p>
            <p>We also promise to protect the quality of your brand. That means avoiding generic writing, unsupported claims and content created only to reach a word count. Every page should give the reader useful information and every article should have a defined role within your wider content strategy.</p>
            <p>Deadlines, feedback and revisions will be handled professionally. Our goal is to become a content partner you can depend on as your business grows.</p>
            <p>With Copylume, you receive thoughtful content built around your audience, expertise and long-term visibility.</p>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-about-tab]'));
  var panels = Array.prototype.slice.call(document.querySelectorAll('[data-about-panel]'));

  if (!tabs.length || !panels.length) return;

  function activateAboutTab(tab) {
    var target = tab.getAttribute('data-about-tab');

    tabs.forEach(function (item) {
      var active = item === tab;
      item.classList.toggle('is-active', active);
      item.setAttribute('aria-selected', active ? 'true' : 'false');
      item.setAttribute('tabindex', active ? '0' : '-1');
    });

    panels.forEach(function (panel) {
      panel.hidden = panel.getAttribute('data-about-panel') !== target;
    });
  }

  tabs.forEach(function (tab, index) {
    tab.addEventListener('click', function () {
      activateAboutTab(tab);
    });

    tab.addEventListener('keydown', function (event) {
      if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp' && event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
      event.preventDefault();
      var direction = (event.key === 'ArrowDown' || event.key === 'ArrowRight') ? 1 : -1;
      var nextIndex = (index + direction + tabs.length) % tabs.length;
      tabs[nextIndex].focus();
      activateAboutTab(tabs[nextIndex]);
    });
  });
});
</script>

<section class="cl-section cl-section-green">
  <div class="cl-container">
    <div class="cl-split">
      <div class="cl-section-head align-left">
        <span class="cl-eyebrow">Built for Modern Search</span>
        <h2>SEO, AEO and GEO-Ready Content From the Start</h2>
      </div>

      <div>
        <p class="cl-lead">
          Search is no longer only about keywords. Buyers now use Google, AI search tools, comparison pages, answer engines and industry-specific questions before they choose a provider.
        </p>

        <p class="cl-lead">
          copylume structures content so search engines, AI systems and human buyers can understand the page clearly.
        </p>
      </div>
    </div>

    <div class="cl-grid-3" style="margin-top:2.4rem;">
      <div class="cl-green-card">
        <strong>SEO</strong>
        <span>Content planned around search intent, useful headings, keyword placement and topic relevance.</span>
      </div>

      <div class="cl-green-card">
        <strong>AEO</strong>
        <span>Answer-first sections that help pages respond directly to buyer questions and snippet-style searches.</span>
      </div>

      <div class="cl-green-card">
        <strong>GEO</strong>
        <span>Clear context that helps generative AI systems understand your service, audience and expertise.</span>
      </div>
    </div>
  </div>
</section>

<section class="cl-section cl-section-soft">
  <div class="cl-container">
    <div class="cl-section-head">
      <span class="cl-eyebrow">What We Write</span>
      <h2>Content Built for B2B Pages and Buying Journeys</h2>
      <p class="cl-lead" style="max-width:760px;margin:1rem auto 0;">
        Every content type has a different job. Some pages explain your offer. Some build search visibility. Some answer buyer objections before sales begins.
      </p>
    </div>

    <div class="cl-grid-4">
      <?php foreach ($whatWeWrite as $index => $item): ?>
        <div class="cl-card">
          <span class="cl-card-icon" aria-hidden="true"><?= $whatWeWriteIcons[$index] ?></span>
          <h3><?= sanitize($item[0]) ?></h3>
          <p><?= sanitize($item[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cl-section cl-section-white">
  <div class="cl-container">
    <div class="cl-section-head">
      <span class="cl-eyebrow">Our Team</span>
      <h2>A 50+ Person Content and Search Team</h2>
      <p class="cl-lead" style="max-width:760px;margin:1rem auto 0;">
        Copylume combines hands-on leadership with a hybrid team of writers, SEO experts, link builders and graphic designers supporting the full content workflow.
      </p>
    </div>

    <div class="cl-team-overview">
      <div class="cl-team-stats">
        <?php foreach ($teamStats as $stat): ?>
          <article class="cl-team-stat">
            <span class="cl-team-stat-number"><?= sanitize($stat[0]) ?></span>
            <h3><?= sanitize($stat[1]) ?></h3>
            <p><?= sanitize($stat[2]) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="cl-leadership-head">
      <h3>Leadership</h3>
      <p>Meet the people responsible for content direction, research standards, search strategy and quality across Copylume projects.</p>
    </div>

    <div class="cl-team-grid">
      <?php foreach ($teamMembers as $member): ?>
        <div class="cl-team-card">
          <div class="cl-team-top">
            <img class="cl-team-img" src="<?= sanitize($member['img']) ?>" alt="<?= sanitize($member['name']) ?>">

            <div class="cl-team-info">
              <h3>
                <?php if (!empty($member['author_url'])): ?>
                  <a class="cl-team-name-link" href="<?= sanitize($member['author_url']) ?>">
                    <?= sanitize($member['name']) ?>
                  </a>
                <?php else: ?>
                  <?= sanitize($member['name']) ?>
                <?php endif; ?>
              </h3>
              <span class="cl-team-role"><?= sanitize($member['role']) ?></span>
              <span class="cl-team-specialty"><?= sanitize($member['specialty']) ?></span>
            </div>

            <?php if (!empty($member['linkedin'])): ?>
              <a class="cl-linkedin" href="<?= sanitize($member['linkedin']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= sanitize($member['name']) ?> LinkedIn">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.95v5.66H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.32 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.1 20.45H3.54V9H7.1v11.45zM22.23 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.46c.98 0 1.77-.77 1.77-1.72V1.72C24 .77 23.21 0 22.23 0z"/>
                </svg>
              </a>
            <?php endif; ?>
          </div>

          <p><?= sanitize($member['bio']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cl-section cl-section-soft">
  <div class="cl-container">
    <div class="cl-split">
      <div class="cl-section-head align-left">
        <span class="cl-eyebrow">Our Approach</span>
        <h2>Clear Copy Without Empty Agency Language</h2>
      </div>

      <div>
        <p class="cl-lead">
          B2B content should not sound like every other website. It should show that you understand the buyer’s problem, the industry context and the service outcome.
        </p>

        <p class="cl-lead">
          copylume keeps the writing simple, structured and specific so your website can educate visitors and support stronger search visibility.
        </p>
      </div>
    </div>

    <div class="cl-feature-grid">
      <?php foreach ($values as $index => $value): ?>
        <div class="cl-card">
          <span class="cl-card-icon" aria-hidden="true"><?= $valueIcons[$index] ?></span>
          <h3><?= sanitize($value[0]) ?></h3>
          <p><?= sanitize($value[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cl-section cl-section-white">
  <div class="cl-container">
    <div class="cl-section-head">
      <span class="cl-eyebrow">How We Work</span>
      <h2>A Simple Content Process From Brief to Optimized Page</h2>
      <p class="cl-lead" style="max-width:760px;margin:1rem auto 0;">
        The goal is not just to fill a page with words. The goal is to create content that explains the offer, matches search intent and helps buyers move forward.
      </p>
    </div>

    <div class="cl-step-grid">
      <?php foreach ($processSteps as $step): ?>
        <div class="cl-step-card">
          <div class="cl-step-number"><?= sanitize($step[0]) ?></div>
          <h3><?= sanitize($step[1]) ?></h3>
          <p><?= sanitize($step[2]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="faq-cta-section">
  <div class="cl-container">
    <div class="faq-cta">
      <div>
        <span class="faq-cta-label">Start Your Content Project</span>
        <h2>Ready for Content That Ranks and Gets Understood by AI?</h2>
        <p>
          Tell copylume what you sell, who you sell to and which pages you need first. We'll review your site and recommend where to start.
        </p>
      </div>

      <a class="faq-cta-button schedule-meeting-open" href="<?= copylume_url('contact') ?>">
        Book a Free Consultation
        <span aria-hidden="true">→</span>
      </a>
    </div>
  </div>
</section>

</main>

<?php include 'includes/footer.php'; ob_end_flush(); ?>