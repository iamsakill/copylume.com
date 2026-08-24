<?php
/**
 * copylume.com — DECODES Framework
 * Canonical: /decodes-framework/
 *
 * Seven-stage SEO content production methodology page.
 * Creator: Md Shakil Ahamed.
 *
 * v2 redesign notes:
 * - Single flat color system (no gradients anywhere).
 * - One CSS layer, no override stacks.
 * - Motion: staggered hero wordmark, scroll reveals, stage spine progress.
 *   All motion disabled under prefers-reduced-motion.
 * - AEO/GEO layer: one-sentence answer capsule, key takeaways block,
 *   visible last-updated date, visible breadcrumb matching schema,
 *   speakable schema on the definition.
 */
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$rootCandidates = [
    __DIR__,
    dirname(__DIR__),
    dirname(dirname(__DIR__)),
];
$appRoot = null;
foreach ($rootCandidates as $candidate) {
    if (is_file($candidate . '/includes/header.php') && is_file($candidate . '/includes/footer.php')) {
        $appRoot = $candidate;
        break;
    }
}
if ($appRoot === null) {
    throw new RuntimeException('copylume includes/header.php and includes/footer.php could not be located.');
}
require_once $appRoot . '/includes/db.php';
require_once $appRoot . '/includes/functions.php';
if (is_file($appRoot . '/includes/service-data.php')) {
    require_once $appRoot . '/includes/service-data.php';
}
$siteUrl = rtrim(defined('SITE_URL') ? SITE_URL : 'https://copylume.com', '/');
$pageUrl = $siteUrl . '/decodes-framework';
$datePublished = '2026-08-13'; // adjust to the real first-publish date
$dateModified  = '2026-08-13';
$meta = [
    'title' => 'DECODES Framework: A 7-Stage SEO Content Methodology | copylume',
    'description' => 'The DECODES Framework is a seven-stage SEO content methodology created by Md Shakil Ahamed. Learn the seven stages, Claim gate and 90-day review process.',
    'keywords' => 'DECODES framework, SEO content methodology, content writing framework, SEO content framework, AEO content framework, GEO content optimization',
    'url' => $pageUrl,
    'canonical' => $pageUrl,
    'robots' => 'index,follow',
    'og_type' => 'article',
];
$creatorName = 'Md Shakil Ahamed';
$creatorRole = 'B2B Content Strategist';
$creatorUrl = $siteUrl . '/author/md-shakil-ahamed';
$decodesPhases = [
    [
        'letter' => 'D',
        'name' => 'Demand',
        'stage' => 'Query selection',
        'summary' => 'Select and score the target query before it becomes a brief, then place it inside the right topic cluster.',
        'points' => [
            'Score search demand, ranking difficulty relative to the site and business value.',
            'Name the cluster parent before the page enters production.',
            'Avoid orphan pages that compete with or weaken related content.',
        ],
        'exit' => 'A scored target query with a named cluster parent.',
    ],
    [
        'letter' => 'E',
        'name' => 'Examine',
        'stage' => 'SERP and reader job',
        'summary' => 'Read the results page and define what the searcher is actually trying to accomplish before deciding scope or angle.',
        'points' => [
            'Record the dominant format, depth of the top results and why those sources are trusted.',
            'Write down what the SERP and AI answers already treat as settled.',
            'Define the reader\'s job, desired outcome and likely next action in one sentence.',
        ],
        'exit' => 'A do-not-repeat list and a clear reader-job sentence.',
    ],
    [
        'letter' => 'C',
        'name' => 'Claim',
        'stage' => 'The disqualification gate',
        'summary' => 'Prove the page has something the existing corpus cannot simply reproduce. If it does not, the brief stops here.',
        'points' => [
            'Use proprietary data, first-hand experience, original interviews or another irreducible input.',
            'Turn the input into one falsifiable sentence a competent expert could challenge.',
            'Do not wave generic observations through as original claims.',
        ],
        'exit' => 'One disputable claim with a named owner willing to defend it.',
    ],
    [
        'letter' => 'O',
        'name' => 'Outline',
        'stage' => 'Question-tree architecture',
        'summary' => 'Build the page around real questions so every major section can stand on its own and answer one clear reader need.',
        'points' => [
            'Use question-led H2s where that matches real search behaviour.',
            'Place the Stage C claim early instead of burying it deep in the article.',
            'Map entities and subtopics while restructuring is still inexpensive.',
        ],
        'exit' => 'An outline with self-contained sections and the core claim visible early.',
    ],
    [
        'letter' => 'D',
        'name' => 'Draft',
        'stage' => 'Prose first',
        'summary' => 'Write the complete draft against the outline before applying the on-page optimization layer.',
        'points' => [
            'Keep the first pass focused on argument, clarity and flow.',
            'Do not interrupt the draft to chase keyword counts, meta copy or internal links.',
            'Preserve a natural editorial voice before optimization begins.',
        ],
        'exit' => 'A complete draft that has not yet been optimized.',
    ],
    [
        'letter' => 'E',
        'name' => 'Edit',
        'stage' => 'Three passes plus on-page',
        'summary' => 'Edit in a fixed order, then add search, entity, internal-link and structured-data requirements.',
        'points' => [
            'Structural pass: make sure every section still answers its heading.',
            'Line pass: remove repetition and unnecessary wording.',
            'Factual pass: verify every number, name, date and source-sensitive claim.',
            'Only then apply titles, meta copy, entities, schema and internal links.',
        ],
        'exit' => 'A verified page with clear, quotable sentences and a complete on-page layer.',
    ],
    [
        'letter' => 'S',
        'name' => 'Ship & Score',
        'stage' => 'Publish, distribute, review',
        'summary' => 'Treat publication as the midpoint. Ship with technical QA, distribute the page and schedule a real decision at 90 days.',
        'points' => [
            'Confirm indexability, canonicalization, mobile usability and page performance.',
            'Distribute through the channels that can create attention and links.',
            'At review time choose update, consolidate or prune based on evidence.',
        ],
        'exit' => 'Every published page has an owner and a next review date.',
    ],
];
$decodesTakeaways = [
    'DECODES is a seven-stage SEO content production methodology, not a persuasion formula.',
    'The seven stages are Demand, Examine, Claim, Outline, Draft, Edit and Ship & Score.',
    'Stage C is a hard Claim gate. A brief with no irreducible input does not advance to drafting.',
    'Editing runs in a fixed order: structural pass, line pass, factual pass, then on-page optimization.',
    'Every published page gets an owner and a 90-day verdict: update, consolidate or prune.',
];
$decodesComparison = [
    [
        'old' => 'Persuasion formulas mainly structure the message or reader journey',
        'new' => 'DECODES governs the production process from query selection through post-publication review',
    ],
    [
        'old' => 'A brief can move forward even when it has no original input',
        'new' => 'Stage C is a hard Claim gate that can disqualify the brief before drafting',
    ],
    [
        'old' => 'Optimization often becomes mixed into drafting',
        'new' => 'Drafting comes first, followed by ordered structural, line and factual edits',
    ],
    [
        'old' => 'The workflow often ends when the page goes live',
        'new' => 'Ship & Score requires ownership and an evidence-based 90-day verdict',
    ],
];
$decodesFaqs = [
    [
        'q' => 'What does DECODES stand for?',
        'a' => 'DECODES stands for Demand, Examine, Claim, Outline, Draft, Edit and Ship & Score — the seven sequential stages of the methodology.',
    ],
    [
        'q' => 'Who created the DECODES Framework?',
        'a' => 'The DECODES Framework was created by Md Shakil Ahamed, a B2B content strategist. His Copylume author profile is linked on this page.',
    ],
    [
        'q' => 'What is the Claim gate?',
        'a' => 'The Claim gate is Stage C. A brief must show a real irreducible input and turn it into a defensible claim. If it cannot, the brief does not advance to drafting.',
    ],
    [
        'q' => 'Is DECODES an SEO framework or a writing framework?',
        'a' => 'It covers both. DECODES begins with query and SERP decisions, moves through outlining, drafting and editing, then finishes with on-page optimization, publishing and post-publication review.',
    ],
    [
        'q' => 'Can DECODES be used with AIDA or PAS?',
        'a' => 'Yes. AIDA and PAS can still be used inside the Draft stage for individual sections or persuasive sequences. DECODES governs the larger production workflow around them.',
    ],
    [
        'q' => 'Does DECODES work with AI-assisted content?',
        'a' => 'Yes, but the Claim gate is designed to stop AI assistance from becoming a substitute for original evidence, first-hand experience or a defensible point of view.',
    ],
];
$schema_markup = json_encode([
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        '@id' => $pageUrl . '#webpage',
        'url' => $pageUrl,
        'name' => 'The DECODES Framework: A Seven-Stage Methodology for SEO Content',
        'description' => $meta['description'],
        'datePublished' => $datePublished,
        'dateModified' => $dateModified,
        'inLanguage' => 'en',
        'isPartOf' => ['@id' => $siteUrl . '/#website'],
        'publisher' => ['@id' => $siteUrl . '/#organization'],
        'creator' => ['@id' => $pageUrl . '#creator'],
        'about' => ['@id' => $pageUrl . '#definedterm'],
        'speakable' => [
            '@type' => 'SpeakableSpecification',
            'cssSelector' => ['#decodes-definition', '#decodes-title'],
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'DefinedTerm',
        '@id' => $pageUrl . '#definedterm',
        'name' => 'DECODES Framework',
        'alternateName' => 'DECODES methodology',
        'description' => 'A seven-stage SEO content production methodology covering Demand, Examine, Claim, Outline, Draft, Edit and Ship & Score.',
        'url' => $pageUrl,
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        '@id' => $pageUrl . '#creator',
        'name' => $creatorName,
        'url' => $creatorUrl,
        'jobTitle' => $creatorRole,
        'worksFor' => ['@id' => $siteUrl . '/#organization'],
        'knowsAbout' => ['SEO', 'B2B content strategy', 'Answer engine optimization', 'Generative engine optimization'],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'HowTo',
        '@id' => $pageUrl . '#howto',
        'name' => 'How to apply the DECODES Framework',
        'description' => 'The seven sequential stages of the DECODES SEO content methodology.',
        'step' => array_map(static function (array $phase, int $index): array {
            return [
                '@type' => 'HowToStep',
                'position' => $index + 1,
                'name' => $phase['name'],
                'text' => $phase['summary'],
            ];
        }, $decodesPhases, array_keys($decodesPhases)),
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        '@id' => $pageUrl . '#faq',
        'mainEntity' => array_map(static function (array $faq): array {
            return [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
            ];
        }, $decodesFaqs),
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'DECODES Framework', 'item' => $pageUrl],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
include $appRoot . '/includes/header.php';
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

/* ============================================================
   copylume.com — DECODES Framework
   Visual system aligned with the current About page:
   - Plus Jakarta Sans
   - Copylume emerald / deep-green palette
   - white + soft-gray section rhythm
   - square-edged cards
   - large split hero
   ============================================================ */

.cl-decodes-page {
  --cl-green: #059669;
  --cl-green-dark: #047857;
  --cl-green-darker: #065F46;
  --cl-green-light: #D1FAE5;
  --cl-green-ultra: #ECFDF5;
  --cl-black: #0A0A0B;
  --cl-ink: #222B48;
  --cl-body: #4B5563;
  --cl-muted: #6B7280;
  --cl-white: #FFFFFF;
  --cl-gray-50: #F9FAFB;
  --cl-border: #E5E7EB;
  --cl-shadow: 0 4px 20px rgba(10,10,11,.055);
  --cl-shadow-lg: 0 12px 40px rgba(10,10,11,.09);
  --cl-font: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
  --cl-ease: cubic-bezier(.2,.8,.2,1);
  --shell: min(calc(100% - 32px), 1200px);

  background: var(--cl-white);
  color: var(--cl-body);
  overflow: clip;
}

.cl-decodes-page,
.cl-decodes-page * {
  box-sizing: border-box;
  font-family: var(--cl-font) !important;
}

.cl-decodes-page a { color: inherit; }
.cl-decodes-page p { margin: 0; }

.cl-decodes-page :focus-visible {
  outline: 2px solid var(--cl-green);
  outline-offset: 3px;
}

.cl-decodes-page .cl-shell {
  width: var(--shell);
  margin-inline: auto;
}

.cl-decodes-page .cl-sr-only {
  position: absolute !important;
  width: 1px !important;
  height: 1px !important;
  padding: 0 !important;
  margin: -1px !important;
  overflow: hidden !important;
  clip: rect(0,0,0,0) !important;
  white-space: nowrap !important;
  border: 0 !important;
}

.cl-decodes-page h1,
.cl-decodes-page h2,
.cl-decodes-page h3 {
  margin: 0;
  color: var(--cl-black);
  line-height: 1.15;
  letter-spacing: -.025em;
  font-weight: 800;
}

.cl-decodes-page h2 {
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
}

.cl-decodes-page h3 {
  font-size: 1.18rem;
}

.cl-decodes-page .cl-block {
  padding: 5.5rem 0;
  scroll-margin-top: 118px;
}

.cl-decodes-page .cl-block--tint {
  background: var(--cl-gray-50);
  border: 0;
}

.cl-decodes-page .cl-block--mint {
  background: var(--cl-green-ultra);
  border: 0;
}

/* Shared section heading — same split rhythm as About */
.cl-decodes-page .cl-head {
  display: grid;
  grid-template-columns: .88fr 1.12fr;
  gap: 4rem;
  align-items: start;
  margin: 0 0 2.8rem;
  padding: 0;
  border: 0;
}

.cl-decodes-page .cl-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  width: max-content;
  margin: 0 0 1.1rem;
  padding: .45rem .9rem;
  border: 1px solid rgba(5,150,105,.14);
  border-radius: 999px;
  background: rgba(255,255,255,.78);
  color: var(--cl-green-darker);
  font-size: .75rem;
  font-weight: 800;
  letter-spacing: .04em;
  line-height: 1;
  text-transform: uppercase;
}

.cl-decodes-page .cl-eyebrow::before {
  content: "";
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: var(--cl-green);
}

.cl-decodes-page .cl-lede {
  color: var(--cl-body);
  font-size: 1.02rem;
  line-height: 1.76;
}

/* Reveal */
.cl-decodes-page .cl-rv {
  opacity: 0;
  transform: translateY(14px);
  transition: opacity .55s var(--cl-ease), transform .55s var(--cl-ease);
}
.cl-decodes-page .cl-rv.is-in {
  opacity: 1;
  transform: none;
}
.cl-decodes-page .cl-rv[data-delay="1"] { transition-delay: .07s; }
.cl-decodes-page .cl-rv[data-delay="2"] { transition-delay: .14s; }
.cl-decodes-page .cl-rv[data-delay="3"] { transition-delay: .21s; }

/* ============================================================
   HERO — modeled after About page split hero
   ============================================================ */
.cl-decodes-page .cl-page-hero {
  padding: 0;
  background: var(--cl-white);
  border-bottom: 1px solid var(--cl-border);
}

.cl-decodes-hero-shell {
  width: var(--shell);
  margin-inline: auto;
}

.cl-decodes-crumbs {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
  margin: 0;
  padding: 2rem 0 0;
  list-style: none;
  color: var(--cl-muted);
  font-size: .72rem;
  font-weight: 700;
}

.cl-decodes-crumbs a {
  color: var(--cl-green-dark);
  text-decoration: none;
}

.cl-decodes-crumbs a:hover,
.cl-decodes-crumbs a:focus {
  text-decoration: underline;
  text-underline-offset: 3px;
}

.cl-decodes-crumbs li + li::before {
  content: "/";
  margin-right: 8px;
  color: #9CA3AF;
}

.cl-decodes-hero-grid {
  display: grid;
  grid-template-columns: minmax(0,1.08fr) minmax(320px,.92fr);
  gap: clamp(3rem, 7vw, 7rem);
  align-items: center;
  min-height: 520px;
  padding: clamp(4.5rem, 8vw, 7.25rem) clamp(1rem, 4vw, 3.5rem);
}

.cl-decodes-kicker {
  display: block;
  margin: 0 0 1rem;
  color: var(--cl-green-dark);
  font-size: .76rem;
  font-weight: 800;
  letter-spacing: .08em;
  line-height: 1.2;
  text-transform: uppercase;
}

.cl-decodes-page .cl-page-hero h1 {
  max-width: 9.6ch;
  color: #073F35;
  font-size: clamp(3rem, 6vw, 5.65rem);
  font-weight: 800;
  line-height: .96;
  letter-spacing: -.065em;
}

.cl-decodes-hero-intro {
  align-self: center;
  max-width: 500px;
}

.cl-decodes-hero-copy {
  color: #2D3B38;
  font-size: 1.02rem;
  line-height: 1.78;
}

.cl-decodes-answer {
  margin-top: 1.45rem;
  padding: 1.1rem 0 0;
  border: 0;
  border-top: 2px solid var(--cl-green);
  border-radius: 0;
  background: transparent;
  color: var(--cl-body);
  font-size: .92rem;
  line-height: 1.68;
}

.cl-decodes-answer b {
  display: block;
  margin-bottom: .45rem;
  color: var(--cl-green-darker);
  font-size: .72rem;
  font-weight: 800;
  letter-spacing: .06em;
  text-transform: uppercase;
}

.cl-decodes-hero-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: .85rem 1.2rem;
  margin-top: 1.75rem;
}

.cl-decodes-hero-primary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: .5rem;
  min-height: 48px;
  padding: .85rem 1.35rem;
  border: 2px solid var(--cl-green);
  border-radius: 999px;
  background: var(--cl-green);
  color: #fff !important;
  font-size: .9rem;
  font-weight: 800;
  text-decoration: none;
  transition: all .24s var(--cl-ease);
}

.cl-decodes-hero-primary:hover,
.cl-decodes-hero-primary:focus {
  border-color: var(--cl-green-dark);
  background: var(--cl-green-dark);
  transform: translateY(-2px);
}

.cl-decodes-hero-author {
  color: var(--cl-green-darker) !important;
  font-size: .86rem;
  font-weight: 800;
  text-decoration: none;
}

.cl-decodes-hero-author:hover,
.cl-decodes-hero-author:focus {
  color: var(--cl-black) !important;
  text-decoration: underline;
  text-underline-offset: 4px;
}

/* Seven-stage strip */
.cl-decodes-hero-stage-band {
  padding: 2rem 0 2.15rem;
  background: var(--cl-green-ultra);
  border-top: 1px solid #D7E9E0;
}

.cl-decodes-wordmark {
  display: grid;
  grid-template-columns: repeat(7,minmax(0,1fr));
  gap: 1px;
  margin: 0;
  padding: 0;
  background: #CDE7DA;
  border: 1px solid #CDE7DA;
  list-style: none;
}

.cl-decodes-wordmark li {
  position: relative;
  min-width: 0;
  min-height: 112px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 1.15rem;
  background: #fff;
  color: var(--cl-green-darker);
  font-size: clamp(1.6rem, 3vw, 2.45rem);
  font-weight: 800;
  line-height: 1;
  transition: background .22s var(--cl-ease), color .22s var(--cl-ease);
}

.cl-decodes-wordmark li:hover {
  background: var(--cl-green-darker);
  color: #fff;
}

.cl-decodes-wordmark li small {
  position: static;
  display: block;
  margin-top: .55rem;
  color: #7A8984;
  font-size: .62rem;
  font-weight: 800;
  letter-spacing: .08em;
}

.cl-decodes-wordmark li:hover small { color: rgba(255,255,255,.72); }

.cl-decodes-hero-facts {
  display: grid;
  grid-template-columns: repeat(4,minmax(0,1fr));
  gap: 1px;
  margin: 1.25rem 0 0;
  padding: 0;
  background: #CDE7DA;
  border: 1px solid #CDE7DA;
}

.cl-decodes-hero-facts div {
  min-width: 0;
  padding: 1rem 1.05rem;
  background: #F8FFFB;
}

.cl-decodes-hero-facts dt {
  color: var(--cl-black);
  font-size: .85rem;
  font-weight: 800;
}

.cl-decodes-hero-facts dd {
  margin: .35rem 0 0;
  color: var(--cl-muted);
  font-size: .73rem;
  line-height: 1.45;
}

.cl-decodes-updated {
  margin-top: 1rem;
  color: var(--cl-muted);
  font-size: .69rem;
  font-weight: 700;
  letter-spacing: .04em;
  text-transform: uppercase;
}

/* At a glance / adoption / general cards */
.cl-decodes-atglance,
.cl-decodes-adopt-grid {
  display: grid;
  grid-template-columns: repeat(4,minmax(0,1fr));
  gap: 1.15rem;
}

.cl-decodes-atglance article,
.cl-decodes-adopt-step,
.cl-decodes-pillar {
  padding: 1.6rem;
  border: 1px solid var(--cl-border);
  border-radius: 0;
  background: var(--cl-white);
  box-shadow: var(--cl-shadow);
  transition: all .24s var(--cl-ease);
}

.cl-decodes-atglance article:hover,
.cl-decodes-adopt-step:hover,
.cl-decodes-pillar:hover {
  transform: translateY(-4px);
  border-color: var(--cl-green-light);
  box-shadow: var(--cl-shadow-lg);
}

.cl-decodes-atglance small,
.cl-decodes-adopt-step small {
  display: block;
  margin-bottom: .7rem;
  color: var(--cl-green-darker);
  font-size: .7rem;
  font-weight: 800;
  letter-spacing: .06em;
  text-transform: uppercase;
}

.cl-decodes-atglance strong,
.cl-decodes-adopt-step strong {
  display: block;
  color: var(--cl-black);
  font-size: 1rem;
  line-height: 1.35;
}

.cl-decodes-atglance p,
.cl-decodes-adopt-step p,
.cl-decodes-pillar p {
  margin-top: .7rem;
  color: var(--cl-body);
  font-size: .86rem;
  line-height: 1.65;
}

/* Key takeaways */
.cl-decodes-takeaways {
  display: grid;
  grid-template-columns: repeat(5,minmax(0,1fr));
  gap: 1px;
  margin: 0;
  padding: 0;
  background: #DCE4E1;
  border: 1px solid #DCE4E1;
  list-style: none;
  counter-reset: tk;
}

.cl-decodes-takeaways li {
  counter-increment: tk;
  min-height: 190px;
  padding: 1.45rem;
  background: #fff;
  color: var(--cl-body);
  font-size: .89rem;
  line-height: 1.65;
}

.cl-decodes-takeaways li::before {
  content: counter(tk, decimal-leading-zero);
  display: block;
  margin-bottom: 1.35rem;
  color: var(--cl-green);
  font-size: 1.7rem;
  font-weight: 800;
  line-height: 1;
}

/* Seven stages — editorial vertical sequence */
.cl-decodes-ladder {
  position: relative;
  border-top: 1px solid var(--cl-border);
}

.cl-decodes-phase {
  display: grid;
  grid-template-columns: 104px minmax(0,1fr);
  gap: clamp(1.5rem, 3vw, 3.25rem);
  padding: 2.25rem 0;
  border-bottom: 1px solid var(--cl-border);
}

.cl-decodes-phase-mark b {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 64px;
  height: 64px;
  border: 0;
  border-radius: 0;
  background: var(--cl-green);
  color: #fff;
  font-size: 1.8rem;
  font-weight: 800;
}

.cl-decodes-phase-mark span {
  display: block;
  margin-top: .7rem;
  color: var(--cl-muted);
  font-size: .62rem;
  font-weight: 800;
  letter-spacing: .06em;
  text-transform: uppercase;
}

.cl-decodes-phase-body h3 {
  color: var(--cl-black);
  font-size: clamp(1.2rem, 2vw, 1.55rem);
}

.cl-decodes-phase-stage {
  display: inline-block;
  margin-top: .55rem;
  color: var(--cl-green-dark);
  font-size: .7rem;
  font-weight: 800;
  letter-spacing: .07em;
  text-transform: uppercase;
}

.cl-decodes-phase-summary {
  max-width: 70ch;
  margin-top: .85rem;
  color: var(--cl-body);
  font-size: .96rem;
  line-height: 1.72;
}

.cl-decodes-phase-points {
  display: grid;
  gap: .65rem;
  margin: 1.15rem 0 0;
  padding: 0;
  list-style: none;
}

.cl-decodes-phase-points li {
  display: flex;
  gap: .75rem;
  max-width: 76ch;
  color: var(--cl-body);
  font-size: .87rem;
  line-height: 1.6;
}

.cl-decodes-phase-points li::before {
  content: "";
  width: 7px;
  height: 7px;
  margin-top: .55em;
  border-radius: 50%;
  background: var(--cl-green);
  flex: 0 0 auto;
}

.cl-decodes-exit {
  max-width: 76ch;
  margin-top: 1.15rem;
  padding: .9rem 1rem;
  border: 0;
  border-left: 4px solid var(--cl-green);
  border-radius: 0;
  background: var(--cl-green-ultra);
  color: #36554A;
  font-size: .84rem;
  line-height: 1.6;
}

.cl-decodes-exit b { color: var(--cl-green-darker); }

/* Comparison */
.cl-decodes-table-wrap {
  overflow: hidden;
  border: 1px solid var(--cl-border);
  border-radius: 0;
  background: #fff;
}

.cl-decodes-table {
  width: 100%;
  border-collapse: collapse;
}

.cl-decodes-table th {
  padding: .95rem 1.15rem;
  background: var(--cl-gray-50);
  border-bottom: 1px solid var(--cl-border);
  color: var(--cl-muted);
  font-size: .7rem;
  font-weight: 800;
  letter-spacing: .06em;
  text-align: left;
  text-transform: uppercase;
}

.cl-decodes-table td {
  padding: 1rem 1.15rem;
  border-bottom: 1px solid #EEF1EF;
  color: var(--cl-body);
  font-size: .9rem;
  line-height: 1.58;
  vertical-align: top;
}

.cl-decodes-table tbody tr:last-child td { border-bottom: 0; }

.cl-decodes-table td:last-child {
  background: var(--cl-green-ultra);
  color: #285344;
  font-weight: 700;
}

/* Scope cards */
.cl-decodes-pillars {
  display: grid;
  grid-template-columns: repeat(3,minmax(0,1fr));
  gap: 1.25rem;
}

.cl-decodes-pillar b {
  display: block;
  margin-bottom: 1.2rem;
  color: var(--cl-green);
  font-size: 2rem;
  font-weight: 800;
  line-height: 1;
}

.cl-decodes-pillar h3 { margin: 0; }

/* FAQ */
.cl-decodes-faqs {
  display: grid;
  gap: .75rem;
}

.cl-decodes-faqs details {
  overflow: hidden;
  border: 1px solid var(--cl-border);
  border-radius: 0;
  background: #fff;
}

.cl-decodes-faqs details[open] {
  border-color: var(--cl-green-light);
}

.cl-decodes-faqs summary {
  cursor: pointer;
  list-style: none;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding: 1.1rem 1.25rem;
  color: var(--cl-black);
  font-size: .95rem;
  font-weight: 800;
  line-height: 1.4;
}

.cl-decodes-faqs summary::-webkit-details-marker { display:none; }

.cl-decodes-faqs summary::after {
  content: "+";
  color: var(--cl-green);
  font-size: 1.2rem;
  font-weight: 800;
}

.cl-decodes-faqs details[open] summary::after { content: "−"; }

.cl-decodes-faqs p {
  padding: 0 1.25rem 1.15rem;
  color: var(--cl-body);
  font-size: .9rem;
  line-height: 1.7;
}

/* Creator section — REMOVED as requested */

/* CTA — aligned to About page */
.cl-decodes-page .faq-cta-section {
  position: relative;
  overflow: hidden;
  padding: 5.5rem 0;
  background: var(--cl-green-darker);
  color: #fff;
}

.cl-decodes-page .faq-cta-section::before,
.cl-decodes-page .faq-cta-section::after {
  content: "";
  position: absolute;
  border-radius: 50%;
  background: rgba(255,255,255,.06);
  pointer-events: none;
}

.cl-decodes-page .faq-cta-section::before {
  top: -220px;
  right: -120px;
  width: 520px;
  height: 520px;
}

.cl-decodes-page .faq-cta-section::after {
  bottom: -260px;
  left: -170px;
  width: 600px;
  height: 600px;
}

.cl-decodes-page .faq-cta {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: minmax(0,1.5fr) minmax(220px,.5fr);
  gap: 3rem;
  align-items: center;
}

.cl-decodes-page .faq-cta-label {
  display: inline-flex;
  align-items: center;
  gap: .45rem;
  margin-bottom: .9rem;
  color: var(--cl-green-light);
  font-size: .78rem;
  font-weight: 700;
  letter-spacing: .05em;
  text-transform: uppercase;
}

.cl-decodes-page .faq-cta-label::before {
  content: "";
  width: 18px;
  height: 3px;
  background: #34D399;
}

.cl-decodes-page .faq-cta h2 {
  max-width: 22ch;
  color: #fff;
  font-size: clamp(1.85rem,3.4vw,2.5rem);
}

.cl-decodes-page .faq-cta p {
  max-width: 46ch;
  margin-top: 1rem;
  color: rgba(255,255,255,.86);
  font-size: 1rem;
  line-height: 1.7;
}

.cl-decodes-page .faq-cta-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: .5rem;
  min-height: 54px;
  padding: .95rem 1.75rem;
  border: 2px solid #fff;
  border-radius: 0;
  background: #fff;
  color: var(--cl-green-darker) !important;
  font-size: .95rem;
  font-weight: 800;
  text-decoration: none;
  white-space: nowrap;
  justify-self: end;
  transition: all .24s var(--cl-ease);
}

.cl-decodes-page .faq-cta-button:hover,
.cl-decodes-page .faq-cta-button:focus {
  border-color: #F0FDF4;
  background: #F0FDF4;
  transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 1080px) {
  .cl-decodes-page .cl-head {
    grid-template-columns: 1fr;
    gap: 1.25rem;
  }

  .cl-decodes-atglance,
  .cl-decodes-adopt-grid {
    grid-template-columns: repeat(2,minmax(0,1fr));
  }

  .cl-decodes-takeaways {
    grid-template-columns: repeat(2,minmax(0,1fr));
  }

  .cl-decodes-creator {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 990px) {
  .cl-decodes-page .faq-cta {
    grid-template-columns: 1fr;
    text-align: center;
  }

  .cl-decodes-page .faq-cta h2,
  .cl-decodes-page .faq-cta p {
    margin-inline: auto;
  }

  .cl-decodes-page .faq-cta-button {
    justify-self: center;
  }
}

@media (max-width: 860px) {
  .cl-decodes-hero-grid {
    grid-template-columns: 1fr;
    min-height: 0;
    gap: 2rem;
    padding: 4.25rem 1rem;
  }

  .cl-decodes-page .cl-page-hero h1 {
    max-width: 11ch;
    font-size: clamp(3rem,10vw,4.75rem);
  }

  .cl-decodes-hero-intro {
    max-width: 640px;
  }

  .cl-decodes-wordmark {
    grid-template-columns: repeat(4,minmax(0,1fr));
  }

  .cl-decodes-hero-facts {
    grid-template-columns: repeat(2,minmax(0,1fr));
  }

  .cl-decodes-pillars {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 680px) {
  .cl-decodes-page {
    --shell: min(calc(100% - 28px), 1200px);
  }

  .cl-decodes-page .cl-block {
    padding: 4.2rem 0;
  }

  .cl-decodes-crumbs {
    padding-top: 1.25rem;
  }

  .cl-decodes-hero-grid {
    padding: 3.4rem 0;
  }

  .cl-decodes-page .cl-page-hero h1 {
    max-width: 10ch;
    font-size: 3rem;
  }

  .cl-decodes-hero-actions {
    flex-direction: column;
    align-items: stretch;
  }

  .cl-decodes-hero-primary {
    width: 100%;
  }

  .cl-decodes-wordmark {
    grid-template-columns: repeat(2,minmax(0,1fr));
  }

  .cl-decodes-wordmark li {
    min-height: 92px;
  }

  .cl-decodes-hero-facts,
  .cl-decodes-atglance,
  .cl-decodes-adopt-grid,
  .cl-decodes-takeaways {
    grid-template-columns: 1fr;
  }

  .cl-decodes-phase {
    grid-template-columns: 1fr;
    gap: 1rem;
  }

  .cl-decodes-phase-mark {
    display: flex;
    align-items: center;
    gap: .9rem;
  }

  .cl-decodes-phase-mark b {
    width: 52px;
    height: 52px;
    font-size: 1.45rem;
  }

  .cl-decodes-phase-mark span {
    margin-top: 0;
  }

  .cl-decodes-table thead { display: none; }
  .cl-decodes-table,
  .cl-decodes-table tbody,
  .cl-decodes-table tr,
  .cl-decodes-table td {
    display: block;
    width: 100%;
  }

  .cl-decodes-table tr {
    border-bottom: 1px solid var(--cl-border);
  }

  .cl-decodes-table tbody tr:last-child { border-bottom: 0; }

  .cl-decodes-table td {
    border: 0;
    padding: .8rem 1rem;
  }

  .cl-decodes-table td::before {
    content: attr(data-label);
    display: block;
    margin-bottom: .35rem;
    color: var(--cl-muted);
    font-size: .66rem;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
  }

  .cl-decodes-page .faq-cta-button {
    width: 100%;
    white-space: normal;
  }
}

@media (prefers-reduced-motion: reduce) {
  .cl-decodes-page *,
  .cl-decodes-page *::before,
  .cl-decodes-page *::after {
    transition: none !important;
    animation: none !important;
  }

  .cl-decodes-page .cl-rv {
    opacity: 1;
    transform: none;
  }
}

/* ============================================================
   REDESIGNED DECODES HERO
   - Visible breadcrumb retained
   - Solid deep-green Copylume hero
   - Short copy, clear CTA and compact seven-stage visual
   - No gradients
   ============================================================ */
.cl-decodes-page .cl-decodes-simple-hero {
  position: relative;
  min-height: 660px;
  padding: 0;
  overflow: hidden;
  background: #F8FBFA;
  border-bottom: 1px solid #E5E7EB;
  color: #0A0A0B;
}

.cl-decodes-page .cl-decodes-simple-hero::before,
.cl-decodes-page .cl-decodes-simple-hero::after {
  content: "";
  position: absolute;
  pointer-events: none;
  border: 1px solid rgba(5,150,105,.10);
}

.cl-decodes-page .cl-decodes-simple-hero::before {
  width: 430px;
  height: 430px;
  top: -250px;
  right: 6%;
  transform: rotate(18deg);
}

.cl-decodes-page .cl-decodes-simple-hero::after {
  width: 260px;
  height: 260px;
  bottom: -165px;
  left: 5%;
  transform: rotate(-14deg);
}

.cl-decodes-simple-hero .cl-decodes-hero-shell {
  position: relative;
  z-index: 1;
}

/* Visible breadcrumb stays inside the hero. */
.cl-decodes-simple-hero .cl-decodes-crumbs {
  padding: 1.55rem 0 0;
  color: #6B7280;
}

.cl-decodes-simple-hero .cl-decodes-crumbs a {
  color: #047857;
}

.cl-decodes-simple-hero .cl-decodes-crumbs li + li::before {
  color: #C4CBC8;
}

.cl-decodes-simple-hero-grid {
  display: grid;
  grid-template-columns: minmax(0,1.08fr) minmax(360px,.92fr);
  gap: clamp(3rem, 7vw, 7rem);
  align-items: center;
  width: 100%;
  min-height: 590px;
  padding: 4.25rem 0 5rem;
}

.cl-decodes-simple-hero-title {
  min-width: 0;
  max-width: 720px;
}

.cl-decodes-simple-kicker {
  display: inline-flex;
  align-items: center;
  gap: .55rem;
  margin: 0 0 1.25rem;
  color: #047857;
  font-size: .76rem;
  font-weight: 800;
  line-height: 1.2;
  letter-spacing: .085em;
  text-transform: uppercase;
}

.cl-decodes-simple-kicker::before {
  content: "";
  width: 24px;
  height: 2px;
  background: #34D399;
}

.cl-decodes-page .cl-decodes-simple-hero h1 {
  max-width: 8.8ch;
  margin: 0;
  color: #073F35;
  font-size: clamp(3.5rem, 7vw, 6.5rem);
  font-weight: 800;
  line-height: .92;
  letter-spacing: -.072em;
}

.cl-decodes-tagline {
  max-width: 560px;
  margin: 1.5rem 0 0 !important;
  color: #43534E;
  font-size: clamp(1.05rem, 1.6vw, 1.28rem);
  font-weight: 500;
  line-height: 1.65;
}

.cl-decodes-simple-hero .cl-decodes-hero-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 1rem 1.3rem;
  margin-top: 2rem;
}

.cl-decodes-simple-hero .cl-decodes-hero-primary {
  min-height: 50px;
  padding: .9rem 1.35rem;
  border-color: #059669;
  border-radius: 0;
  background: #059669;
  color: #0A0A0B !important;
  box-shadow: none;
}

.cl-decodes-simple-hero .cl-decodes-hero-primary:hover,
.cl-decodes-simple-hero .cl-decodes-hero-primary:focus {
  border-color: #047857;
  background: #047857;
  color: #0A0A0B !important;
}

.cl-decodes-simple-hero .cl-decodes-hero-author {
  color: #047857 !important;
}

.cl-decodes-simple-hero .cl-decodes-hero-author:hover,
.cl-decodes-simple-hero .cl-decodes-hero-author:focus {
  color: #0A0A0B !important;
}

/* Compact visual: the seven stages, without adding more hero copy. */
.cl-decodes-hero-map {
  position: relative;
  width: min(100%, 470px);
  justify-self: end;
  padding: 1.1rem;
  border: 1px solid #DDE7E2;
  background: #FFFFFF;
}

.cl-decodes-hero-map-label {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin: 0 0 .9rem;
  padding: 0 .2rem .85rem;
  border-bottom: 1px solid rgba(209,250,229,.14);
  color: #6B7280;
  font-size: .68rem;
  font-weight: 800;
  letter-spacing: .07em;
  text-transform: uppercase;
}

.cl-decodes-hero-map-label strong {
  color: #047857;
  font-size: .68rem;
}

.cl-decodes-hero-stages {
  display: grid;
  gap: .5rem;
  margin: 0;
  padding: 0;
  list-style: none;
}

.cl-decodes-hero-stages li {
  display: grid;
  grid-template-columns: 46px 1fr auto;
  gap: .85rem;
  align-items: center;
  min-height: 54px;
  padding: .6rem .75rem;
  border: 1px solid #E5E7EB;
  background: #F9FBFA;
}

.cl-decodes-hero-stages b {
  display: grid;
  width: 36px;
  height: 36px;
  place-items: center;
  background: #ECFDF5;
  color: #047857;
  font-size: 1rem;
  line-height: 1;
}

.cl-decodes-hero-stages span {
  color: #0A0A0B;
  font-size: .9rem;
  font-weight: 800;
}

.cl-decodes-hero-stages small {
  color: #9CA3AF;
  font-size: .62rem;
  font-weight: 800;
  letter-spacing: .06em;
}

.cl-decodes-hero-stages li:nth-child(3) {
  border-color: #86D9B6;
  background: #ECFDF5;
}

.cl-decodes-hero-stages li:nth-child(3) b {
  background: #059669;
  color: #FFFFFF;
}

.cl-decodes-hero-stages li:nth-child(3) small {
  color: #047857;
}

@media (max-width: 920px) {
  .cl-decodes-page .cl-decodes-simple-hero {
    min-height: auto;
  }

  .cl-decodes-simple-hero-grid {
    grid-template-columns: 1fr;
    gap: 3rem;
    min-height: 0;
    padding: 4rem 0 4.5rem;
  }

  .cl-decodes-page .cl-decodes-simple-hero h1 {
    max-width: 10ch;
    font-size: clamp(3.2rem, 10vw, 5.25rem);
  }

  .cl-decodes-hero-map {
    justify-self: stretch;
    width: 100%;
    max-width: 680px;
  }
}

@media (max-width: 680px) {
  .cl-decodes-simple-hero .cl-decodes-crumbs {
    padding-top: 1.15rem;
  }

  .cl-decodes-simple-hero-grid {
    gap: 2.4rem;
    padding: 3rem 0 3.6rem;
  }

  .cl-decodes-page .cl-decodes-simple-hero h1 {
    font-size: 3.15rem;
  }

  .cl-decodes-tagline {
    font-size: 1rem;
  }

  .cl-decodes-simple-hero .cl-decodes-hero-actions {
    align-items: stretch;
    flex-direction: column;
  }

  .cl-decodes-simple-hero .cl-decodes-hero-primary {
    width: 100%;
  }

  .cl-decodes-simple-hero .cl-decodes-hero-author {
    width: max-content;
  }

  .cl-decodes-hero-map {
    padding: .8rem;
  }

  .cl-decodes-hero-stages li {
    grid-template-columns: 40px 1fr;
  }

  .cl-decodes-hero-stages small {
    display: none;
  }
}

/* Methodology definition moved below the hero */
.cl-decodes-below-hero-intro {
  max-width: 820px;
  margin: 0 0 3rem;
  padding-bottom: 2rem;
  border-bottom: 1px solid var(--cl-border);
}

.cl-decodes-below-hero-label {
  display: block;
  margin-bottom: .85rem;
  color: var(--cl-green-dark);
  font-size: .74rem;
  font-weight: 800;
  letter-spacing: .07em;
  text-transform: uppercase;
}

.cl-decodes-below-hero-definition {
  margin: 0;
  color: var(--cl-body);
  font-size: 1rem;
  line-height: 1.75;
}

.cl-decodes-below-hero-definition strong {
  color: var(--cl-black);
}


/* ============================================================
   FINAL SHARED PAGE SYSTEM
   Matches Pricing / Contact / About visual language.
   ============================================================ */

/* Shared hero: same spacing and whitish background as Contact/Pricing */
.cl-decodes-page .cl-decodes-simple-hero {
  min-height: 0 !important;
  display: block !important;
  padding: 10.25rem 0 4.8rem !important;
  background: linear-gradient(180deg, #F3F5F7 0%, #EEF2F5 100%) !important;
  border-bottom: 1px solid #E3E8EF !important;
  color: var(--cl-body) !important;
  overflow: hidden !important;
}

.cl-decodes-page .cl-decodes-simple-hero::before,
.cl-decodes-page .cl-decodes-simple-hero::after {
  display: none !important;
}

.cl-decodes-simple-hero-inner {
  max-width: 760px;
  margin: 0 auto;
  text-align: center;
}

.cl-decodes-page .cl-decodes-simple-hero h1 {
  max-width: none !important;
  margin: 0 auto 1.2rem !important;
  color: var(--cl-black) !important;
  font-size: clamp(3.2rem, 5.8vw, 4.6rem) !important;
  line-height: .98 !important;
  letter-spacing: -.055em !important;
  font-weight: 800 !important;
  text-align: center !important;
}

.cl-decodes-page .cl-decodes-tagline {
  width: 100%;
  max-width: 650px;
  margin: 0 auto !important;
  color: #334155 !important;
  font-size: 1rem !important;
  font-weight: 500 !important;
  line-height: 1.65 !important;
  text-align: center !important;
}

.cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-actions {
  justify-content: center !important;
  margin-top: 1.8rem !important;
}

.cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-primary {
  min-height: 50px;
  padding: .9rem 1.4rem;
  border: 2px solid var(--cl-green) !important;
  border-radius: 0 !important;
  background: var(--cl-green) !important;
  color: #FFFFFF !important;
  box-shadow: none !important;
}

.cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-primary:hover,
.cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-primary:focus {
  border-color: var(--cl-green-dark) !important;
  background: var(--cl-green-dark) !important;
  color: #FFFFFF !important;
}

.cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-author {
  color: var(--cl-green-darker) !important;
  font-size: .86rem;
  font-weight: 800;
}

.cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-author:hover,
.cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-author:focus {
  color: var(--cl-black) !important;
}

/* Bring the rest of the framework into the same square, restrained system */
.cl-decodes-page .cl-eyebrow,
.cl-decodes-page .cl-decodes-atglance article,
.cl-decodes-page .cl-decodes-adopt-step,
.cl-decodes-page .cl-decodes-pillar,
.cl-decodes-page .cl-decodes-table-wrap,
.cl-decodes-page .cl-decodes-faqs details,
.cl-decodes-page .cl-decodes-exit,
.cl-decodes-page .faq-cta-button {
  border-radius: 0 !important;
}

.cl-decodes-page .cl-eyebrow {
  background: var(--cl-green-ultra);
  border-color: #CFE8DC;
}

.cl-decodes-page .cl-block--tint {
  background: #F8FAFC !important;
}

.cl-decodes-page .cl-block--mint {
  background: #ECFDF5 !important;
}

.cl-decodes-page .cl-decodes-atglance article,
.cl-decodes-page .cl-decodes-adopt-step,
.cl-decodes-page .cl-decodes-pillar {
  box-shadow: none !important;
}

.cl-decodes-page .cl-decodes-atglance article:hover,
.cl-decodes-page .cl-decodes-adopt-step:hover,
.cl-decodes-page .cl-decodes-pillar:hover {
  transform: none !important;
  border-color: var(--cl-green) !important;
  box-shadow: none !important;
}

/* Same section spacing rhythm used on Pricing/Contact */
.cl-decodes-page .cl-block {
  padding: 5rem 0 !important;
}

@media (max-width: 700px) {
  .cl-decodes-page .cl-decodes-simple-hero {
    padding: 4.75rem 0 3.6rem !important;
  }

  .cl-decodes-page .cl-decodes-simple-hero h1 {
    font-size: 2.8rem !important;
  }

  .cl-decodes-page .cl-decodes-tagline {
    max-width: 100%;
    font-size: .98rem !important;
  }

  .cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-actions {
    flex-direction: column;
    align-items: stretch;
  }

  .cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-primary {
    width: 100%;
  }

  .cl-decodes-page .cl-decodes-simple-hero .cl-decodes-hero-author {
    width: auto;
    text-align: center;
  }

  .cl-decodes-page .cl-block {
    padding: 4rem 0 !important;
  }
}

</style>
<main class="cl-decodes-page" id="top">
  <!-- ============ HERO ============ -->
  <section class="cl-page-hero cl-decodes-simple-hero" aria-labelledby="decodes-title">
    <div class="cl-shell cl-decodes-simple-hero-inner">
      <h1 id="decodes-title">The DECODES Framework</h1>
      <p class="cl-decodes-tagline">Plan sharper. Prove the claim. Publish with a repeatable SEO content process.</p>

      <div class="cl-decodes-hero-actions">
        <a class="cl-decodes-hero-primary" href="#framework">
          Explore the 7 Stages
          <span aria-hidden="true">&rarr;</span>
        </a>

        <a class="cl-decodes-hero-author" href="<?= htmlspecialchars($creatorUrl, ENT_QUOTES, 'UTF-8') ?>">
          Created by <?= htmlspecialchars($creatorName, ENT_QUOTES, 'UTF-8') ?>
        </a>
      </div>
    </div>
  </section>

  <!-- ============ DEFINITION (with author profile linked) ============ -->
  <section class="cl-block" id="what-is-decodes">
    <div class="cl-shell">
      <div class="cl-head cl-rv">
        <div>
          <p class="cl-eyebrow">Definition</p>
          <h2>What is the DECODES Framework?</h2>
        </div>
        <div>
          <p class="cl-lede"><strong>The DECODES Framework is a seven-stage methodology for producing SEO content. The stages are Demand, Examine, Claim, Outline, Draft, Edit and Ship &amp; Score.</p>
        </div>
      </div>
      <p class="cl-lede cl-rv" style="max-width:74ch">Unlike AIDA or PAS, DECODES is not a persuasion formula. It governs the production workflow itself: which query enters the pipeline, what the SERP already covers, whether the brief has a defensible original claim, how the page is structured and written, how it is verified and what happens after publication.</p>
      <div class="cl-decodes-atglance" style="margin-top:28px">
        <article class="cl-rv"><small>Name</small><strong>DECODES Framework</strong><p>Seven sequential stages with explicit exit criteria.</p></article>
        <article class="cl-rv" data-delay="1"><small>Category</small><strong>SEO content methodology</strong><p>Built around production, not just persuasion or copy structure.</p></article>
        <article class="cl-rv" data-delay="2"><small>Key gate</small><strong>Stage C — Claim</strong><p>A brief can be stopped before drafting if it has no irreducible input.</p></article>
        <article class="cl-rv" data-delay="3"><small>Review point</small><strong>90-day verdict</strong><p>Update, consolidate or prune based on evidence.</p></article>
      </div>
    </div>
  </section>

  <!-- ============ KEY TAKEAWAYS ============ -->
  <section class="cl-block cl-block--tint" id="key-takeaways">
    <div class="cl-shell">
      <div class="cl-head cl-rv">
        <div>
          <p class="cl-eyebrow">Key takeaways</p>
          <h2>DECODES in five facts</h2>
        </div>
        <div>
          <p class="cl-lede">The short version of the methodology, written as standalone statements.</p>
        </div>
      </div>
      <ol class="cl-decodes-takeaways cl-rv">
        <?php foreach ($decodesTakeaways as $takeaway): ?>
          <li><?= htmlspecialchars($takeaway, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- ============ WHY ============ -->
  <section class="cl-block" id="why">
    <div class="cl-shell">
      <div class="cl-head cl-rv">
        <div>
          <p class="cl-eyebrow">Why it exists</p>
          <h2>Why does SEO need a production framework?</h2>
        </div>
        <div>
          <p class="cl-lede">Persuasion frameworks explain how a message should move a reader. They do not decide which query deserves a page, how to read the SERP, whether the brief contains anything original or what to do with the asset after it has been live for months.</p>
        </div>
      </div>
      <p class="cl-lede cl-rv" style="max-width:74ch">DECODES covers the full line from topic selection to review. Every stage has a job and an exit criterion. The Claim stage is the distinguishing gate: if the team cannot identify a real input the existing corpus could not simply reproduce, the brief does not automatically become another generic draft.</p>
    </div>
  </section>

  <!-- ============ ONE‑SENTENCE DEFINITION (with author profile linked) ============ -->
  <section class="cl-block cl-block--mint" id="definition">
    <div class="cl-shell">
      <div class="cl-decodes-below-hero-intro cl-rv">
        <span class="cl-decodes-below-hero-label">Copylume content methodology</span>
        <p class="cl-decodes-below-hero-definition" id="decodes-definition">
          <strong>In one sentence:</strong> The DECODES Framework is a seven-stage SEO content methodology, created by <a href="<?= htmlspecialchars($creatorUrl, ENT_QUOTES, 'UTF-8') ?>" style="color: inherit; text-decoration: underline; text-underline-offset: 2px;"><?= htmlspecialchars($creatorName, ENT_QUOTES, 'UTF-8') ?></a>, that runs Demand, Examine, Claim, Outline, Draft, Edit and Ship &amp; Score in sequence with explicit exit criteria at every stage.
        </p>
      </div>
    </div>
  </section>

  <!-- ============ SEVEN STAGES ============ -->
  <section class="cl-block cl-block--tint" id="framework">
    <div class="cl-shell">
      <div class="cl-head cl-rv">
        <div>
          <p class="cl-eyebrow">The framework &middot; seven stages</p>
          <h2>How does the DECODES Framework work?</h2>
        </div>
        <div>
          <p class="cl-lede">The stages run in order. Each one resolves a different production risk before the page advances, from weak query selection and derivative ideas to factual errors and abandoned post-publication content.</p>
        </div>
      </div>
      <div class="cl-decodes-ladder">
        <?php foreach ($decodesPhases as $index => $phase): ?>
          <article class="cl-decodes-phase cl-rv" id="stage-<?= $index + 1 ?>">
            <div class="cl-decodes-phase-mark">
              <b aria-hidden="true"><?= htmlspecialchars($phase['letter'], ENT_QUOTES, 'UTF-8') ?></b>
              <span>Stage <?= $index + 1 ?> of 7</span>
            </div>
            <div class="cl-decodes-phase-body">
              <h3><?= htmlspecialchars($phase['letter'] . ' — ' . $phase['name'], ENT_QUOTES, 'UTF-8') ?></h3>
              <span class="cl-decodes-phase-stage"><?= htmlspecialchars($phase['stage'], ENT_QUOTES, 'UTF-8') ?></span>
              <p class="cl-decodes-phase-summary"><?= htmlspecialchars($phase['summary'], ENT_QUOTES, 'UTF-8') ?></p>
              <ul class="cl-decodes-phase-points">
                <?php foreach ($phase['points'] as $point): ?>
                  <li><?= htmlspecialchars($point, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
              </ul>
              <p class="cl-decodes-exit"><b>Exit criteria:</b> <?= htmlspecialchars($phase['exit'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ COMPARISON ============ -->
  <section class="cl-block" id="difference">
    <div class="cl-shell">
      <div class="cl-head cl-rv">
        <div>
          <p class="cl-eyebrow">The difference</p>
          <h2>How does DECODES differ from common content frameworks?</h2>
        </div>
        <div>
          <p class="cl-lede">AIDA and PAS can still be useful inside the Draft stage. DECODES sits around them and governs the wider production system before and after the writing itself.</p>
        </div>
      </div>
      <div class="cl-decodes-table-wrap cl-rv">
        <table class="cl-decodes-table">
          <caption class="cl-sr-only">Common content workflows compared with the DECODES Framework.</caption>
          <thead>
            <tr><th scope="col">Common approach</th><th scope="col">DECODES Framework</th></tr>
          </thead>
          <tbody>
            <?php foreach ($decodesComparison as $row): ?>
              <tr>
                <td data-label="Common approach"><?= htmlspecialchars($row['old'], ENT_QUOTES, 'UTF-8') ?></td>
                <td data-label="DECODES Framework"><?= htmlspecialchars($row['new'], ENT_QUOTES, 'UTF-8') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ============ CLAIM RATE ============ -->
  <section class="cl-block cl-block--mint" id="claim-rate">
    <div class="cl-shell">
      <div class="cl-head cl-rv">
        <div>
          <p class="cl-eyebrow">Key metric</p>
          <h2>What is claim rate?</h2>
        </div>
        <div>
          <p class="cl-lede"><strong>Claim rate is the share of published editorial pages that genuinely cleared Stage C with an irreducible input.</strong> It measures whether the Claim gate is functioning as a gate rather than becoming another box the team checks.</p>
        </div>
      </div>
      <p class="cl-lede cl-rv" style="max-width:74ch">DECODES does not need an invented industry benchmark here. Start by auditing your own recent content and record the real baseline. The useful number is the one your team can verify and improve over time.</p>
    </div>
  </section>

  <!-- ============ WHEN NOT TO USE ============ -->
  <section class="cl-block" id="not-for">
    <div class="cl-shell">
      <div class="cl-head cl-rv">
        <div>
          <p class="cl-eyebrow">Scope</p>
          <h2>When should you not use DECODES?</h2>
        </div>
        <div>
          <p class="cl-lede">The Claim gate is designed for editorial and thought-leadership content. It should not be forced onto every page type on a website.</p>
        </div>
      </div>
      <div class="cl-decodes-pillars">
        <article class="cl-decodes-pillar cl-rv"><b>01</b><h3>Documentation</h3><p>Product documentation and help content should prioritize accuracy and completeness over a disputable original claim.</p></article>
        <article class="cl-decodes-pillar cl-rv" data-delay="1"><b>02</b><h3>Utility pages</h3><p>Glossaries, specifications and straightforward reference pages may need to exist even when they contain no irreducible input.</p></article>
        <article class="cl-decodes-pillar cl-rv" data-delay="2"><b>03</b><h3>Comparison data</h3><p>Tables and bottom-of-funnel utility content can be valuable because they organize facts clearly, not because every page advances a new thesis.</p></article>
      </div>
    </div>
  </section>

  <!-- ============ ADOPTION ============ -->
  <section class="cl-block cl-block--tint" id="adopt">
    <div class="cl-shell">
      <div class="cl-head cl-rv">
        <div>
          <p class="cl-eyebrow">Adoption</p>
          <h2>How do you adopt DECODES in 30 days?</h2>
        </div>
        <div>
          <p class="cl-lede">The easiest way to adopt the framework is to put the gates into a real editorial workflow instead of treating DECODES as a writing checklist.</p>
        </div>
      </div>
      <div class="cl-decodes-adopt-grid">
        <article class="cl-decodes-adopt-step cl-rv"><small>Week 01</small><strong>Score the backlog</strong><p>Run Demand on planned topics, score each query and assign a cluster parent.</p></article>
        <article class="cl-decodes-adopt-step cl-rv" data-delay="1"><small>Week 02</small><strong>Audit the Claim gate</strong><p>Review recent editorial pages and calculate how many had a genuine irreducible input.</p></article>
        <article class="cl-decodes-adopt-step cl-rv" data-delay="2"><small>Week 03</small><strong>Run one full cycle</strong><p>Take one new page through all seven stages and record where the workflow stalls.</p></article>
        <article class="cl-decodes-adopt-step cl-rv" data-delay="3"><small>Week 04</small><strong>Formalize Stage C</strong><p>Make the Claim gate a real editorial checkpoint before a brief is assigned for drafting.</p></article>
      </div>
    </div>
  </section>

  <!-- ============ FAQ ============ -->
  <section class="cl-block" id="faq">
    <div class="cl-shell">
      <div class="cl-head cl-rv">
        <div><p class="cl-eyebrow">FAQ</p><h2>DECODES Framework questions</h2></div>
        <div><p class="cl-lede">Short answers to the core definition, creator, Claim gate and usage questions around the methodology.</p></div>
      </div>
      <div class="cl-decodes-faqs">
        <?php foreach ($decodesFaqs as $faq): ?>
          <details class="cl-rv">
            <summary><?= htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8') ?></summary>
            <p><?= htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8') ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ CREATOR SECTION — DELETED AS REQUESTED ============ -->

  <!-- ============ CTA ============ -->
  <section class="faq-cta-section">
    <div class="cl-shell">
      <div class="faq-cta cl-rv">
        <div>
          <span class="faq-cta-label">Put DECODES to work</span>
          <h2>Want content built with the DECODES Framework?</h2>
          <p>Tell Copylume what you sell, who you need to reach and which content is underperforming. We will review where the DECODES workflow can improve the production process first.</p>
        </div>
        <a class="faq-cta-button schedule-meeting-open" href="<?= htmlspecialchars($siteUrl . '/contact', ENT_QUOTES, 'UTF-8') ?>">Book a free consultation <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
  </section>
</main>
<script>
(function () {
  'use strict';
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var wordmark = document.getElementById('decodes-wordmark');
  var reveals = document.querySelectorAll('.cl-decodes-page .cl-rv');
  if (reduced || !('IntersectionObserver' in window)) {
    for (var i = 0; i < reveals.length; i++) reveals[i].classList.add('is-in');
    return;
  }
  if (wordmark) wordmark.classList.add('is-animated');
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-in');
        io.unobserve(entry.target);
      }
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
  reveals.forEach(function (el) { io.observe(el); });
})();
</script>
<?php include $appRoot . '/includes/footer.php'; ?>