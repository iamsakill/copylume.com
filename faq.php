<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/service-data.php';

$meta = [
  'title' => 'B2B Content Writing FAQs: SEO, AEO & GEO | copylume',
  'description' => "Get direct answers about copylume's B2B content writing services, pricing, process, SEO, AEO, GEO, revisions, timelines, deliverables and project requirements.",
  'keywords' => 'B2B content writing FAQ, SEO content questions, AEO content writing, GEO content writing, copylume FAQ',
  'url' => SITE_URL . '/faq',
];

$groups = [
  'General Questions About copylume' => [
    [
      'What is copylume?',
      'copylume is a B2B content writing agency that creates search-ready website copy, service pages, blogs, technical content and industry pages for companies that sell to other businesses.'
    ],
    [
      'What is a B2B content writing service?',
      'A B2B content writing service creates content for companies selling to other companies, with more emphasis on buyer research, technical clarity, proof, search intent and longer decision cycles.'
    ],
    [
      'What makes copylume different from a general content agency?',
      'copylume focuses on B2B writing for modern search. Projects combine buyer-focused writing with SEO, answer-first AEO structure and clear entity and topic context for GEO.'
    ],
    [
      'Is copylume a freelancer or an agency?',
      'copylume is an agency with content strategy, research, writing, SEO and editing responsibilities handled as part of a structured production process.'
    ],
    [
      'Who does copylume work with?',
      'copylume works with B2B companies that need clearer website content, stronger search visibility, better buyer education or a repeatable content production system.'
    ],
    [
      'Does copylume only work with technology companies?',
      'No. Technology is a major focus, but copylume also writes for healthcare, legal, manufacturing, real estate, construction, logistics, HR, recruitment, consulting and other B2B sectors.'
    ],
    [
      'Where is copylume based?',
      'copylume has a USA office in Charlotte, North Carolina and a Bangladesh office in Dhaka, and serves clients internationally.'
    ],
    [
      'Can copylume work with companies outside the USA?',
      'Yes. copylume serves clients worldwide and can manage content projects remotely across time zones.'
    ],
    [
      'What language does copylume write content in?',
      'copylume currently provides its B2B content writing in English. The team can communicate with inquiries in English and Bengali.'
    ],
    [
      'Can I book a free consultation before ordering?',
      'Yes. The site offers a free consultation so you can share your website, target buyers, priority pages and project goals before deciding what to order.'
    ],
    [
      'Does copylume offer a free content audit?',
      'Yes. The site offers a free content audit intended to review the current site and identify useful content opportunities or priority pages to address first.'
    ],
    [
      'Can copylume help me decide what content I actually need?',
      'Yes. copylume can review your offer, existing site, target buyers and search opportunity, then recommend which pages or content types should be prioritized.'
    ],
    [
      'Can I hire copylume for one project instead of ongoing work?',
      'Yes. copylume can handle individual content needs as well as larger or ongoing content programs. The exact scope is agreed before work begins.'
    ],
    [
      'Can copylume support an in-house marketing or content team?',
      'Yes. copylume can provide writing and research capacity around defined pages, topics or content plans while your internal team keeps ownership of the wider strategy and approvals.'
    ],
  ],

  'Content Writing Services and Deliverables' => [
    [
      'What types of content does copylume write?',
      'copylume writes SEO content, blog posts, website copy, service pages, landing pages, industry pages, SaaS content, technical content, case studies, white papers, comparison content and other B2B buyer-education assets.'
    ],
    [
      'Does copylume write SEO content?',
      'Yes. SEO content writing is a core service and includes search intent, keyword focus, useful structure, internal link opportunities and meta title and description suggestions where relevant.'
    ],
    [
      'Does copylume offer blog writing services?',
      'Yes. copylume writes search-focused blog posts that answer buyer questions and build topical authority around your services or products.'
    ],
    [
      'Does copylume write website content?',
      'Yes. copylume writes homepage, about, service, landing and other core website copy for B2B companies.'
    ],
    [
      'Can copylume write service pages?',
      'Yes. Service pages are written to explain the offer, target buyer, problem, scope, proof and next step while supporting organic search and AI understanding.'
    ],
    [
      'Can copylume write landing pages?',
      'Yes. Landing pages are available as website-page content and can be structured around a specific offer, audience and conversion goal.'
    ],
    [
      'Can copylume write homepage and about page copy?',
      'Yes. copylume writes foundational website copy including homepage and about-page content, with positioning and page flow shaped around your actual offer and buyers.'
    ],
    [
      'Does copylume write product or feature pages for SaaS companies?',
      'Yes. copylume writes SaaS product, feature and use-case content that explains technical capabilities in clear buyer language.'
    ],
    [
      'Does copylume write comparison and alternative pages?',
      'Yes. copylume writes comparison and alternatives content that helps buyers evaluate options with clear criteria instead of unsupported competitor claims.'
    ],
    [
      'Does copylume write industry pages?',
      'Yes. copylume writes industry-specific pages around buyer roles, pain points, use cases, terminology and how your offer fits that market.'
    ],
    [
      'Does copylume write case studies?',
      'Yes. Case study writing is one of the writing services listed by copylume and can be built around the client situation, work completed and supported results.'
    ],
    [
      'Does copylume write white papers?',
      'Yes. White paper writing is listed as a copylume writing service for longer-form B2B education and research-led assets.'
    ],
    [
      'Does copylume offer white-label content writing?',
      'Yes. White-label content writing is listed as a copylume service for agencies or partners that need writing capacity behind their own client relationships.'
    ],
    [
      'Can copylume write technical content?',
      'Yes. copylume writes technical B2B content with the goal of preserving important detail while making the topic understandable to the intended buyer.'
    ],
    [
      'Can copylume write pillar pages?',
      'Yes. Pillar and topic-hub content can be scoped when a broader page needs to organize related questions, subtopics and supporting pages around one theme.'
    ],
    [
      'Can copylume write FAQ content?',
      'Yes. copylume can turn real buyer questions, objections and search queries into focused FAQ sections or standalone FAQ resources.'
    ],
    [
      'Can copylume write glossary or definition pages?',
      'Yes. Definition and reference-style content can be scoped when clear terminology, entities and answer-first explanations support the topic strategy.'
    ],
    [
      'Can copylume create statistics or research-library pages?',
      'Yes. copylume maintains its own source-led statistics library and can scope research-led statistics or reference content when that format fits the project.'
    ],
    [
      'Can copylume update or rewrite old content?',
      'Yes. Existing pages and blog posts can be reviewed and rewritten to improve clarity, structure, search intent, factual freshness and alignment with current services.'
    ],
    [
      'Can copylume expand thin pages without adding filler?',
      'Yes. The goal is to add useful buyer, service and search context rather than stretch a page to an arbitrary word count.'
    ],
    [
      'Will I receive meta title and meta description suggestions?',
      'For the published blog and website-page pricing, meta title and description suggestions are included where appropriate.'
    ],
    [
      'Does copylume provide internal link suggestions?',
      'Yes. SEO-ready content can include internal link opportunities so related service pages, supporting articles and topic clusters connect logically.'
    ],
    [
      'Can copylume write a full website instead of one page at a time?',
      'Yes. Multi-page website content can be scoped as one project so page roles, terminology, internal links and calls to action stay consistent across the site.'
    ],
  ],

  'Industries and Subject-Matter Fit' => [
    [
      'Which industries does copylume write for?',
      'copylume covers SaaS, cybersecurity, AI, FinTech, healthcare, legal, manufacturing, real estate, construction, IT services, logistics, enterprise software, cloud computing, HR, recruitment, business consulting and other B2B markets.'
    ],
    [
      'Does copylume write for SaaS companies?',
      'Yes. SaaS content can cover products, features, use cases, comparisons, buyer education and supporting search content for technical and non-technical audiences.'
    ],
    [
      'Does copylume write cybersecurity content?',
      'Yes. copylume writes for cybersecurity firms, MSSPs, MSPs, security SaaS platforms and compliance-focused companies that need technically credible buyer content.'
    ],
    [
      'Does copylume write for AI companies?',
      'Yes. AI content can cover products, workflows, automation, analytics and business use cases without relying on vague hype.'
    ],
    [
      'Does copylume write FinTech content?',
      'Yes. FinTech is one of the industries explicitly covered by copylume.'
    ],
    [
      'Does copylume write healthcare content?',
      'Yes. Healthcare is one of the site\'s featured industry services. Technical or regulated claims should be reviewed against client-approved information before publication.'
    ],
    [
      'Does copylume write legal content?',
      'Yes. Legal is included in copylume\'s industry coverage, with factual and jurisdiction-sensitive claims handled carefully and reviewed against approved information.'
    ],
    [
      'Does copylume write manufacturing content?',
      'Yes. copylume can write manufacturing content around products, capabilities, applications, industries served and technical buyer questions.'
    ],
    [
      'Does copylume write for IT services and MSPs?',
      'Yes. IT services, MSPs, cloud computing and enterprise software are within copylume\'s B2B industry coverage.'
    ],
    [
      'Does copylume write real estate, construction or logistics content?',
      'Yes. Real estate, construction and logistics are all included in copylume\'s industry-specific content coverage.'
    ],
    [
      'Does copylume write HR, recruitment or consulting content?',
      'Yes. HR, recruitment and business consulting are included in the industries copylume serves.'
    ],
    [
      'Can copylume work in a niche that is not listed on the website?',
      'Often, yes. Share the niche, buyers and content requirement during the consultation and copylume can confirm fit before the project starts.'
    ],
    [
      'How does copylume learn a complex industry?',
      'Projects begin with research into the company, audience, industry, search behavior, competitors and materials supplied by the client before the writing is finalized.'
    ],
    [
      'What if my industry uses terminology that cannot be simplified?',
      'copylume can preserve necessary technical terminology while adding definitions and context so the intended reader can still follow the page accurately.'
    ],
    [
      'Can my subject-matter expert review the content?',
      'Yes. Client or SME review can be part of the approval process, especially when technical, legal, healthcare or product-specific accuracy matters.'
    ],
  ],

  'SEO Questions' => [
    [
      'What does SEO content writing mean at copylume?',
      'It means writing around the real search intent behind a page while using useful headings, keyword and topic coverage, internal links, clear answers and metadata suggestions without turning the copy into keyword stuffing.'
    ],
    [
      'Does copylume do keyword research?',
      'Yes. Keyword and search-intent research can be part of the standard planning for SEO blogs, service pages and other search-focused content.'
    ],
    [
      'How does copylume choose a target keyword?',
      'copylume considers the service or topic, buyer intent, search demand, competing pages, existing site coverage and the business value of the query before assigning a page target.'
    ],
    [
      'Does copylume map search intent before writing?',
      'Yes. Search intent is used to decide what job the page must do, what format fits and which questions or sections need to be answered.'
    ],
    [
      'Does copylume plan topic clusters?',
      'Yes. Related service pages and supporting content can be mapped into topic clusters so each page has a distinct role and useful internal links.'
    ],
    [
      'Can copylume help prevent keyword cannibalization?',
      'Yes. Existing or planned pages can be reviewed for overlapping intent, then separated, merged or retargeted where necessary so multiple URLs do not compete for the same job.'
    ],
    [
      'Can copylume audit an existing page before rewriting it?',
      'Yes. An existing page can be reviewed for intent, structure, clarity, current positioning and overlap with other site content before the rewrite begins.'
    ],
    [
      'Can copylume preserve SEO value when rewriting a page?',
      'The rewrite can preserve useful topic coverage, important terms and page intent while improving weak sections, but no rewrite can guarantee that rankings or traffic will remain unchanged.'
    ],
    [
      'Does copylume add internal links?',
      'copylume can identify internal link opportunities and connect related service, industry and educational pages where those links help the reader and site structure.'
    ],
    [
      'Does copylume provide a content brief or outline?',
      'Yes. Search-focused projects can begin with a page plan or outline based on target intent, buyer questions, structure and the role of the page in the wider site.'
    ],
    [
      'Will copylume guarantee a first-page Google ranking?',
      'No. copylume does not guarantee a specific ranking because results also depend on competition, site authority, technical SEO, backlinks, search changes and other factors outside the writing itself.'
    ],
    [
      'How long does SEO content take to rank?',
      'There is no fixed ranking timeline. Some pages show movement sooner than others, while competitive topics may take months and can require stronger site authority, links, technical SEO or content updates.'
    ],
    [
      'Does longer content automatically rank better?',
      'No. copylume does not treat word count as a ranking target. The page should be long enough to satisfy its job and answer the relevant buyer and search questions without padding.'
    ],
    [
      'Do you write for search engines or humans first?',
      'The content is written for people first, then structured so search engines and AI systems can interpret the topic, page purpose and important answers clearly.'
    ],
    [
      'Does copylume handle technical SEO?',
      'The writing service focuses on content and on-page structure. Site-wide technical SEO work should be confirmed separately if it is required for the project.'
    ],
    [
      'Does copylume build backlinks?',
      'Backlink acquisition is not automatically included with a writing order. If off-page SEO is needed, confirm the available scope separately.'
    ],
    [
      'Can copylume write local SEO pages?',
      'Location and market-specific pages can be scoped when they represent real service coverage and contain useful local context rather than duplicated location templates.'
    ],
    [
      'Can copylume write SEO content without sounding robotic?',
      'Yes. Keywords and topic terms are used where they make sense, while the copy remains focused on buyer understanding and natural language.'
    ],
  ],

  'AEO Questions (Answer Engine Optimization)' => [
    [
      'What is AEO in content writing?',
      'AEO stands for Answer Engine Optimization. It structures content so important questions receive direct, clear answers that can be understood by readers, featured snippets and answer systems.'
    ],
    [
      'Why does AEO matter for B2B content?',
      'B2B buyers often research specific questions before contacting a vendor. Clear answer-first sections help them understand the offer faster and make the page easier for answer systems to extract.'
    ],
    [
      'How does copylume structure AEO content?',
      'Relevant sections typically use descriptive or question-style headings, direct opening answers, supporting explanation and clear definitions instead of hiding the answer deep in the paragraph.'
    ],
    [
      'Does every page need an FAQ section for AEO?',
      'No. AEO is a writing and structure principle, not a requirement to add an FAQ block to every page.'
    ],
    [
      'Does copylume write for featured snippets?',
      'copylume can structure suitable questions with concise answer-first passages, although no agency can guarantee that Google will select a specific page for a featured snippet.'
    ],
    [
      'Does copylume write for People Also Ask questions?',
      'Yes. Relevant buyer and search questions can be incorporated naturally into the page when they support the page intent.'
    ],
    [
      'Can AEO and SEO be used on the same page?',
      'Yes. A page can target organic search intent while also giving direct answers to the questions people ask during research.'
    ],
    [
      'Does AEO require FAQ schema?',
      'No. Structured data can provide machine-readable context where appropriate, but clear page content and useful answers matter independently of FAQ schema.'
    ],
    [
      'Can copylume turn sales objections into answer-first content?',
      'Yes. Repeated buyer questions and objections can be turned into focused sections or FAQs when they help a prospect understand scope, fit, risk or next steps.'
    ],
    [
      'Will AEO make the content sound repetitive?',
      'It should not. The answer-first sentence handles the immediate question, then the rest of the section adds context, evidence or detail instead of restating the same point.'
    ],
    [
      'Can copylume improve existing pages for AEO?',
      'Yes. Existing pages can be restructured so important questions are easier to find and the key answer appears earlier and more clearly.'
    ],
  ],

  'GEO and AI Search Questions' => [
    [
      'What is GEO in content writing?',
      'GEO stands for Generative Engine Optimization. It focuses on making the page, entities, facts, definitions and relationships clear enough for generative search systems to interpret and potentially cite correctly.'
    ],
    [
      'How is GEO different from SEO?',
      'SEO focuses primarily on visibility in traditional search results. GEO focuses on how content is understood, summarized and referenced inside generative answers. The two can be used together.'
    ],
    [
      'How is GEO different from AEO?',
      'AEO emphasizes direct answers to specific questions. GEO additionally emphasizes entity clarity, factual consistency, context, sources and the way information can be understood across generative systems.'
    ],
    [
      'Does copylume optimize content for ChatGPT?',
      'copylume can structure content so definitions, entities, facts and supporting context are easier for generative systems such as ChatGPT to understand, but inclusion or citation cannot be guaranteed.'
    ],
    [
      'Does copylume optimize content for Google AI Overviews?',
      'Yes. The same clear definitions, source-backed claims, useful sections and strong topic context that support GEO can be applied to pages intended for AI-search visibility.'
    ],
    [
      'Does copylume optimize content for Perplexity and other AI search tools?',
      'GEO principles are not limited to one platform. The goal is to create clear, well-supported web content that multiple generative search systems can interpret.'
    ],
    [
      'Can copylume guarantee that an AI engine will cite my website?',
      'No. AI systems decide what to retrieve and cite, and those systems change frequently. copylume can improve citation readiness but cannot promise selection.'
    ],
    [
      'What makes a page easier for AI systems to cite?',
      'Clear definitions, consistent entities, specific claims, trustworthy sources, useful tables or structured facts and a page that answers the query directly can make information easier to extract and verify.'
    ],
    [
      'Are statistics and research pages useful for GEO?',
      'They can be. Source-led statistics and reference pages contain explicit facts and citations that can make the page useful as a research destination when the information is accurate and well maintained.'
    ],
    [
      'Does GEO require special schema markup?',
      'Schema can reinforce page meaning, but GEO is not solved by schema alone. The visible content still needs clear facts, entities, sources and useful explanations.'
    ],
    [
      'Can copylume improve old content for AI citation readiness?',
      'Yes. Existing content can be updated to make definitions, facts, headings, sources and entity references clearer and more consistent.'
    ],
    [
      'Should GEO content still be written for humans?',
      'Yes. Clear human-readable writing is the foundation. Making the content easier for AI systems to interpret should not make it awkward for the buyer.'
    ],
    [
      'Does copylume track AI search trends?',
      'copylume maintains a research library covering AI search, AEO, GEO, AI content and related search behavior so its public methodology can be reviewed against current evidence.'
    ],
  ],

  'Content Strategy and the DECODES Framework' => [
    [
      'What is the DECODES Framework?',
      'DECODES is copylume\'s seven-stage SEO content methodology: Demand, Examine, Claim, Outline, Draft, Edit and Ship & Score.'
    ],
    [
      'Who created the DECODES Framework?',
      'The current copylume methodology page identifies Md Shakil Ahamed, a B2B content strategist, as the creator of the DECODES Framework.'
    ],
    [
      'What does DECODES stand for?',
      'DECODES stands for Demand, Examine, Claim, Outline, Draft, Edit and Ship & Score.'
    ],
    [
      'What happens in the Demand stage?',
      'The target query is evaluated for search demand, realistic difficulty, business value and its place inside the wider topic cluster before it becomes a content brief.'
    ],
    [
      'What happens in the Examine stage?',
      'The search results and reader job are examined so the page format, angle, depth and important questions are based on what the searcher is actually trying to do.'
    ],
    [
      'What is the Claim gate in DECODES?',
      'Claim is the hard gate before drafting. The brief needs a defensible input or useful angle rather than simply repeating information already available everywhere.'
    ],
    [
      'Why does DECODES have a Claim gate?',
      'The gate is intended to stop a brief from becoming another generic page when there is no useful evidence, experience, perspective or other reason for the content to exist.'
    ],
    [
      'What happens in the Outline stage?',
      'The page is organized before drafting so its questions, sections, evidence and internal role are clear enough for the writer to execute consistently.'
    ],
    [
      'What happens in Draft and Edit?',
      'Draft creates the page, then Edit applies ordered structural, line-level and factual review before the final on-page layer is prepared.'
    ],
    [
      'What does Ship & Score mean?',
      'Ship & Score covers publication and post-publication review, including a later decision about whether the page should be updated, consolidated or pruned based on evidence.'
    ],
    [
      'Does every copylume project use every DECODES step at the same depth?',
      'The framework describes copylume\'s published content methodology, but the depth of research, review and post-publication work depends on the project scope.'
    ],
    [
      'Can DECODES be used with AIDA or PAS?',
      'Yes. Persuasion frameworks such as AIDA or PAS can be used inside a section or draft while DECODES governs the wider production workflow.'
    ],
    [
      'Can DECODES be used with AI-assisted content?',
      'Yes. The framework allows tools in the workflow but uses the Claim gate and review stages to prevent AI assistance from replacing original evidence, judgment or factual checking.'
    ],
    [
      'Can copylume plan a content roadmap before writing?',
      'Yes. Priority pages, topic clusters, buyer questions and the role of each page can be mapped before production begins.'
    ],
    [
      'Can copylume tell me which page should own each keyword?',
      'Yes. Intent mapping can be used to assign distinct keyword and topic roles to service pages, industry pages, blogs, comparisons and other content types.'
    ],
  ],

  'Research, Accuracy and Quality Questions' => [
    [
      'How much research happens before copylume writes?',
      'Every project begins by understanding the company, audience, industry, search behavior, competitive landscape and relevant materials before the final copy is produced.'
    ],
    [
      'Does copylume research competitors?',
      'Yes. Competitive pages and the wider search landscape can be reviewed to understand common coverage, gaps, terminology and what the new page must do differently.'
    ],
    [
      'Does copylume use sources in content?',
      'When a claim needs support, copylume can use credible sources and keep the source context clear rather than presenting unsupported numbers or statements as facts.'
    ],
    [
      'Can I provide approved sources for the writer to use?',
      'Yes. Client-approved research, product documentation, policies, studies and other source material can be used as the factual base for the project.'
    ],
    [
      'Can I provide internal product or sales material?',
      'Yes. Existing website copy, product documentation, sales material, brand guidelines and project notes can be used to understand the offer and maintain consistency.'
    ],
    [
      'How does copylume avoid unsupported claims?',
      'If a brief contains something unclear or potentially inaccurate, the team\'s stated approach is to raise the issue instead of silently filling the gap with an assumption.'
    ],
    [
      'How does copylume handle technical accuracy?',
      'Technical content is researched against the client\'s real product or service information and should be reviewed against approved technical facts before publication when the subject is sensitive.'
    ],
    [
      'How does copylume handle regulated industries?',
      'copylume can write for regulated industries, but legal, medical, financial or compliance-sensitive claims should be reviewed and approved by the client or qualified subject-matter reviewer.'
    ],
    [
      'Does copylume fact-check statistics?',
      'Research-led pages are built around source-labeled figures, and claims should preserve the population, date and context of the underlying study rather than combining unrelated statistics as if they came from one dataset.'
    ],
    [
      'Does copylume check content for originality?',
      'Yes. copylume states that client content is written for the specific project and checked for originality.'
    ],
    [
      'Does copylume use AI to write content?',
      'Writers may use research and structure tools, but copylume\'s stated process requires human writing and review rather than auto-generating a draft and shipping it unedited.'
    ],
    [
      'How does copylume reduce AI hallucinations?',
      'The practical safeguards are source-based research, specific client information, clear claims, human review and raising uncertain facts instead of presenting them as certain.'
    ],
    [
      'Will the content match my brand voice?',
      'copylume reviews the existing site, tone, audience and examples you provide so new content can stay consistent with the brand.'
    ],
    [
      'Can I give copylume examples of writing I like?',
      'Yes. Examples, reference pages and brand guidelines can be shared with the brief so the team understands the expected tone, structure and level of detail.'
    ],
    [
      'Will copylume add filler just to reach a word count?',
      'No. copylume\'s published standards reject content created only to reach a word count. Length should follow the page purpose and information needed.'
    ],
    [
      'What happens if the brief is unclear?',
      'copylume\'s stated approach is to flag unclear or inaccurate parts of the brief and resolve them rather than making hidden assumptions.'
    ],
  ],

  'Process and Collaboration Questions' => [
    [
      'How do we get started with copylume?',
      'Book a free consultation or send a project brief with your website, content type, target buyer, priority pages, notes and any useful examples.'
    ],
    [
      'What information should I send before writing starts?',
      'Useful inputs include the website URL, target service or product, target buyers, page type, target topic or keyword, competitors, existing materials, important claims and any brand or formatting requirements.'
    ],
    [
      'Do I need a finished content brief?',
      'No. You can provide a detailed brief or start with the core business information and let copylume help shape the page plan.'
    ],
    [
      'Will copylume create an outline before the full draft?',
      'For projects where an outline adds value, copylume can plan the structure, target intent and key sections before drafting.'
    ],
    [
      'Can I review the outline before writing starts?',
      'Yes. Outline review can be included when the project needs stakeholder approval on direction, terminology or coverage before the full draft.'
    ],
    [
      'What happens after I send the topic?',
      'The current pricing workflow is: share the topic and context, copylume writes the draft, you review it and request small edits if needed, then publishing support can be added where applicable.'
    ],
    [
      'Who will I communicate with during the project?',
      'copylume uses a defined point of contact for project communication so research, drafts and revisions stay organized.'
    ],
    [
      'Can multiple people from my company review the content?',
      'Yes. Multiple stakeholders can review, but it is best to consolidate feedback so the final revision does not receive conflicting instructions.'
    ],
    [
      'How long does a content project take?',
      'Turnaround depends on page count, research depth, technical complexity, review requirements and current workload. The project timeline should be confirmed with the scope.'
    ],
    [
      'Can copylume handle rush work?',
      'Rush availability depends on current capacity and the size of the request. Share the deadline before the project is accepted.'
    ],
    [
      'Can copylume handle a large batch of pages?',
      'Yes. Multi-page projects can be planned in batches so page roles, terminology and internal links remain consistent across the site.'
    ],
    [
      'Can copylume work across different time zones?',
      'Yes. copylume serves clients internationally and can manage projects remotely.'
    ],
    [
      'Can we work asynchronously by email and documents?',
      'The exact collaboration setup can be agreed during onboarding. Remote projects can be managed through written briefs, document review and normal project communication.'
    ],
    [
      'Can copylume work with our existing content calendar?',
      'Yes. Topics and page priorities can be aligned with an existing editorial calendar when you provide the schedule and goals.'
    ],
    [
      'Can copylume work alongside our SEO agency?',
      'Yes. copylume can write from an approved SEO strategy, keyword map or brief supplied by another partner while keeping the content itself clear and buyer-focused.'
    ],
    [
      'Can copylume work alongside our internal writers?',
      'Yes. copylume can take defined pages or content types while your internal team handles the rest, provided roles and editorial standards are clear.'
    ],
    [
      'Do I have to accept every recommendation?',
      'No. Recommendations are there to explain the reasoning behind the page plan. Final project decisions remain part of the agreed client scope and approval process.'
    ],
  ],

  'Pricing and Commercial Questions' => [
    [
      'How much does copylume charge for a 1,000-word SEO blog post?',
      'The current published price is $10 for a 1,000-word SEO blog post.'
    ],
    [
      'How much does copylume charge for a 1,000-word service page?',
      'The current published price is $15 for a 1,000-word service page.'
    ],
    [
      'How much does a 1,000-word landing page or website page cost?',
      'The current published price is $15 for a 1,000-word landing page or website page.'
    ],
    [
      'What currency are copylume prices shown in?',
      'The published pricing schema lists the writing and add-on prices in USD.'
    ],
    [
      'What is included in the SEO blog price?',
      'The published blog price includes search-intent and keyword focus, SEO blog structure, H2 and H3 flow, answer-first AEO sections, GEO-friendly entity context and meta title and description suggestions.'
    ],
    [
      'What is included in the service or website page price?',
      'The published website-page price includes buyer-focused writing plus an SEO, AEO and GEO-friendly structure.'
    ],
    [
      'Does keyword and intent planning cost extra?',
      'Keyword and intent focus is listed as part of the standard content deliverable for the published writing options.'
    ],
    [
      'Does AEO or GEO optimization cost extra?',
      'The published blog and website-page offers already include AEO and GEO-friendly structure rather than listing them as separate add-ons.'
    ],
    [
      'How much does blog publishing cost?',
      'The current published add-on is $5 per blog post when you provide the required website access and publishing instructions.'
    ],
    [
      'How much does it cost to add images and alt text to a blog post?',
      'The current published add-on is $5 per blog post for relevant image support, placement, basic formatting and descriptive alt text.'
    ],
    [
      'Are case studies, white papers and other special formats priced the same?',
      'The public pricing page specifically lists rates for SEO blogs and website-style pages. Special formats or unusual research requirements should be scoped separately.'
    ],
    [
      'Does copylume charge per word or per project?',
      'The current public rates use per-1,000-word pricing for common blog and website-page work. Larger or specialized scopes can still be quoted as a project.'
    ],
    [
      'Is there a minimum order?',
      'The current public pricing source does not state one universal minimum for every project. Confirm the minimum, if any, for the specific request before ordering.'
    ],
    [
      'Do you offer bulk discounts?',
      'No universal bulk-discount schedule is stated on the current public pricing source. Ask for a project quote if you need a larger recurring or multi-page volume.'
    ],
    [
      'Can I get a fixed quote before work starts?',
      'Yes. For work outside the simple published rates, the scope and price should be confirmed before production begins.'
    ],
    [
      'Are revisions included?',
      'The current workflow includes client review and small edits when needed. Larger revision requirements should be defined in the project scope.'
    ],
    [
      'Do you require a long-term contract?',
      'The public writing rates do not state a mandatory long-term contract for every order. Any ongoing commitment should be written into the project terms before you agree.'
    ],
    [
      'What are the payment terms?',
      'Payment timing and method should be confirmed in the quote or project terms for the specific order; the current public FAQ source does not publish one universal payment schedule.'
    ],
    [
      'What is the cancellation or refund policy?',
      'Cancellation or refund terms should be confirmed before payment because the current public writing pages do not state one universal policy for every type of project.'
    ],
    [
      'Can pricing change if the research is unusually complex?',
      'Special research, technical review, custom formats or unusual delivery requirements can change the scope, so those items should be agreed before work starts.'
    ],
  ],

  'Publishing, Images and CMS Questions' => [
    [
      'Can copylume publish blog posts to my website?',
      'Yes. Blog publishing is available as a published add-on when you provide website access and publishing instructions.'
    ],
    [
      'How much does blog publishing cost?',
      'The current listed price is $5 per blog post.'
    ],
    [
      'Can copylume add images to blog posts?',
      'Yes. Relevant image support is available as an add-on for blog posts.'
    ],
    [
      'Does the image add-on include alt text?',
      'Yes. The current image add-on includes descriptive alt text along with placement and basic formatting.'
    ],
    [
      'How much does the blog image add-on cost?',
      'The current listed price is $5 per blog post.'
    ],
    [
      'Do I have to give copylume admin access to my website?',
      'Only if publishing or another website-level task requires it. Provide the minimum access needed for the agreed work and remove or change access when appropriate.'
    ],
    [
      'Can copylume deliver the content without publishing it?',
      'Yes. Clean, edited copy can be delivered for your own team to review and publish.'
    ],
    [
      'Will the copy be formatted for easy publishing?',
      'Clean delivery is part of the published service standard, with headings and page structure prepared so the copy is easier to review and upload.'
    ],
    [
      'Can copylume add internal links during publishing?',
      'Internal link opportunities can be included in the content. If you want the links inserted directly in the CMS, make that part of the publishing scope.'
    ],
    [
      'Will copylume fill in the meta title and description in my CMS?',
      'Meta suggestions can be provided with the content. Direct CMS entry should be included explicitly if you want copylume to publish those fields for you.'
    ],
    [
      'Can copylume work with WordPress?',
      'If your publishing project uses WordPress, provide the necessary access and instructions and confirm the publishing scope before work begins.'
    ],
    [
      'Can copylume work with another CMS?',
      'Potentially, yes. CMS support depends on access, workflow and the agreed publishing scope, so confirm your platform before ordering publishing help.'
    ],
  ],

  'White-Label and Agency Partnership Questions' => [
    [
      'Does copylume offer white-label content writing?',
      'Yes. White-label content writing is listed among copylume\'s writing services.'
    ],
    [
      'Who is white-label writing for?',
      'It is suited to agencies, consultants or service providers that need additional writing capacity while keeping the client relationship under their own brand.'
    ],
    [
      'Can copylume follow my agency\'s content templates?',
      'Yes. Provide the template, style guide, required sections and approval process so the writing can fit your existing delivery system.'
    ],
    [
      'Can copylume match different client voices under one agency account?',
      'Yes. Each project should include the relevant client voice, audience and examples so different accounts do not collapse into one generic style.'
    ],
    [
      'Can copylume handle multiple client industries for an agency?',
      'Yes. The site covers a broad B2B industry set, and additional niches can be evaluated before accepting the work.'
    ],
    [
      'Can white-label work include SEO, AEO and GEO structure?',
      'Yes. The same search-intent, answer-first and entity-context principles can be applied when the content is delivered through an agency partner.'
    ],
    [
      'Will copylume communicate directly with my end client?',
      'That depends on the partnership model. Decide during onboarding whether copylume stays behind the scenes or participates in client communication.'
    ],
    [
      'Can white-label projects be delivered in batches?',
      'Yes. Batch delivery can be scoped when the page list, briefs, deadlines and review workflow are defined in advance.'
    ],
    [
      'Can my agency request an NDA?',
      'If an NDA or special confidentiality term is required, raise it during scoping so it can be reviewed and agreed before sensitive client information is shared.'
    ],
    [
      'Can copylume work from an agency-provided keyword map?',
      'Yes. copylume can write from a keyword map or content brief supplied by your team while following the intended page role and editorial requirements.'
    ],
  ],

  'Revisions, Rights, Privacy and Confidentiality' => [
    [
      'What happens if I am not happy with the first draft?',
      'Use the review stage to explain what is off-target. copylume can make agreed edits so the content aligns more closely with the approved brief and goals.'
    ],
    [
      'How many revision rounds are included?',
      'The current public workflow confirms review and small edits but does not publish one universal revision count for every service. Confirm the revision allowance in the project scope.'
    ],
    [
      'Can I request a complete change of direction after the draft?',
      'A major change that replaces the approved brief, audience or page goal may be a scope change rather than a normal revision. Confirm the impact before the rewrite begins.'
    ],
    [
      'Who owns the final content?',
      'Ownership and usage rights should be stated in the project terms. If full transfer, licensing or white-label rights matter to your project, confirm them before work begins rather than assuming.'
    ],
    [
      'Will copylume reuse my content for another client?',
      'Client work is written for the specific brief. Any separate right to reuse, display or publish client material should follow the agreed project and privacy terms.'
    ],
    [
      'Can copylume sign an NDA?',
      'If an NDA is required, request it during scoping so the terms can be reviewed and agreed before you send confidential material.'
    ],
    [
      'How should I share confidential product information?',
      'Share only what is necessary for the project and flag any material that has special confidentiality, access or retention requirements before sending it.'
    ],
    [
      'How does copylume handle inquiry data?',
      'The privacy policy says inquiry information may be used to understand requests, respond, prepare recommendations or quotes and manage service communication.'
    ],
    [
      'Does copylume sell contact form submissions as leads?',
      'No. The privacy policy explicitly says copylume does not sell contact form submissions as lead lists.'
    ],
    [
      'Can I ask copylume to correct or delete my inquiry information?',
      'Yes. The privacy policy says you can request correction or deletion where possible, subject to legitimate business, legal or security retention needs.'
    ],
    [
      'Is information submitted to the website completely secure?',
      'No online system can promise complete security. copylume states that it uses reasonable website, hosting and administrative measures while acknowledging the limits of online transmission.'
    ],
    [
      'Does copylume share inquiry information with third parties?',
      'The privacy policy says limited information may be shared with service providers supporting hosting, email, analytics, forms or security, with internal team members who need it or where legally required.'
    ],
    [
      'Can I ask for special data-handling requirements for a project?',
      'Yes. Raise them before onboarding so copylume can confirm whether the requested access, storage, deletion or confidentiality process can be supported.'
    ],
  ],

  'Results, Measurement and Content Updates' => [
    [
      'What results should I expect from content writing?',
      'Content can support search visibility, buyer understanding, brand authority and the sales process, but the outcome depends on the offer, site, competition, distribution and other factors beyond the words themselves.'
    ],
    [
      'Does copylume guarantee traffic or leads?',
      'No. copylume can improve the quality and search readiness of the content, but it cannot guarantee a fixed amount of traffic, leads or revenue.'
    ],
    [
      'Does copylume guarantee AI citations?',
      'No. GEO can improve clarity and citation readiness, but AI systems decide which sources they retrieve, summarize and cite.'
    ],
    [
      'How should I measure whether a page is working?',
      'Useful measures depend on the page goal and can include impressions, rankings, organic visits, engagement, conversions, assisted conversions and the quality of inquiries generated.'
    ],
    [
      'Does copylume review content after publication?',
      'The published DECODES methodology includes a Ship & Score stage with a later evidence-based review, but post-publication monitoring should be included explicitly in the client scope if you want copylume to perform it.'
    ],
    [
      'What is the 90-day review in DECODES?',
      'The DECODES methodology uses a 90-day verdict to decide whether a page should be updated, consolidated or pruned based on evidence instead of leaving every published page untouched forever.'
    ],
    [
      'Can copylume refresh content that has lost traffic?',
      'Yes. Existing content can be reviewed for stale information, intent drift, weak structure, competing pages and changes in the offer before deciding what to update.'
    ],
    [
      'Can copylume consolidate overlapping content?',
      'Yes. When multiple pages serve the same intent, consolidation can be recommended so the site has one clearer destination instead of several competing pages.'
    ],
    [
      'Can copylume recommend pruning a page?',
      'Yes. The DECODES framework allows a prune decision when a page no longer earns its place and updating or consolidating it is not the better option.'
    ],
    [
      'How often should B2B content be updated?',
      'There is no universal schedule. Update when facts, products, pricing, search intent, regulations, examples or performance data make the existing page materially outdated.'
    ],
    [
      'Does copylume publish research to support its recommendations?',
      'Yes. copylume maintains a statistics and research library covering content writing, B2B content, SEO, blogging, content length, pricing, AI writing, AI search and writer careers.'
    ],
    [
      'Can a well-written page fail to rank?',
      'Yes. Content quality is only one part of search performance. Site authority, crawlability, competition, links, technical issues and search changes can all affect the result.'
    ],
    [
      'Can content help sales even if it does not rank first?',
      'Yes. Service pages, case studies, comparison pages, FAQs and technical content can still help buyers understand the offer, evaluate fit and move through the sales process.'
    ],
  ],

  'Contact and Getting Started Questions' => [
    [
      'How can I contact copylume?',
      'Use the website contact page or email contact@copylume.com. The current site also lists a Bangladesh contact number: +8801758454772.'
    ],
    [
      'What should I include in my first message?',
      'Include your website, what you sell, target buyers, the page or content type you need, any priority keywords or topics and the deadline if there is one.'
    ],
    [
      'Where is the USA office?',
      'The current site lists the USA office at 1965 Snyder Avenue, Charlotte, North Carolina 28202, United States.'
    ],
    [
      'Where is the Bangladesh office?',
      'The current site lists the Bangladesh office at House 16, Road 4, Pallabi, Mirpur, Section 12, Block C, Dhaka 1216, Bangladesh.'
    ],
    [
      'What is copylume\'s contact email?',
      'The current site lists contact@copylume.com as the contact email.'
    ],
    [
      'What is copylume\'s phone number?',
      'The current site lists +8801758454772 as the Bangladesh contact number.'
    ],
    [
      'Can I contact copylume from another country?',
      'Yes. copylume serves clients worldwide and can start the conversation remotely.'
    ],
    [
      'What happens during the free consultation?',
      'Use the consultation to explain the website, offer, target buyer, current content problem and priority pages. copylume can then recommend the most useful starting scope.'
    ],
    [
      'What happens after I request a quote?',
      'copylume reviews the request and can clarify page type, research depth, deliverables, timing and any special requirements before the work is accepted.'
    ],
    [
      'Can I ask for a recommendation instead of choosing a service myself?',
      'Yes. If you are unsure whether you need service pages, blogs, industry pages, a refresh or another format, share the business goal and let copylume recommend the starting point.'
    ],
    [
      'Can I send my website before booking a call?',
      'Yes. Providing the website early gives copylume context on the existing positioning, content structure and potential priority pages.'
    ],
    [
      'Can I start with one page before ordering more?',
      'Yes. A smaller initial scope can be used when you want to evaluate fit before expanding into a larger content program.'
    ],
    [
      'What if my question is not covered in this FAQ?',
      'Use the contact page or contact@copylume.com with the specific question. Project-specific legal, commercial or technical terms should always be confirmed in writing before work starts.'
    ],
  ],

];

$allFaqEntities = [];
$totalFaqs = 0;

foreach ($groups as $items) {
  foreach ($items as $qa) {
    $allFaqEntities[] = [
      '@type' => 'Question',
      'name' => $qa[0],
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => $qa[1],
      ],
    ];

    $totalFaqs++;
  }
}

$faqSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'FAQPage',
  'mainEntity' => $allFaqEntities,
];

$schema_markup = json_encode(
  [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
      [
        '@type' => 'ListItem',
        'position' => 1,
        'name' => 'Home',
        'item' => SITE_URL . '/',
      ],
      [
        '@type' => 'ListItem',
        'position' => 2,
        'name' => 'FAQ',
        'item' => SITE_URL . '/faq',
      ],
    ],
  ],
  JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);

include 'includes/header.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.copylume-faq {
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
  --cl-white: #FFFFFF;
  --cl-gray-50: #F9FAFB;
  --cl-gray-100: #F3F4F6;
  --cl-warm: #F7F6F1;
  --cl-border: #E5E7EB;
  --cl-warm-border: #D8D5CC;
  --cl-shadow-sm: 0 1px 3px rgba(10, 10, 11, 0.05);
  --cl-shadow: 0 4px 20px rgba(10, 10, 11, 0.06);
  --cl-shadow-lg: 0 12px 40px rgba(10, 10, 11, 0.10);
  --cl-shadow-green: 0 8px 24px rgba(5, 150, 105, 0.25);
  --cl-ease: cubic-bezier(0.2, 0.8, 0.2, 1);
  --cl-font: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;

  color: var(--cl-body);
  font-family: var(--cl-font);
  line-height: 1.65;
  overflow: hidden;
}

.copylume-faq *,
.copylume-faq *::before,
.copylume-faq *::after {
  box-sizing: border-box;
  font-family: var(--cl-font);
}

.copylume-faq .faq-container {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

/* HERO — same green abstract style as the homepage */
.copylume-faq .faq-hero {
  position: relative;
  isolation: isolate;
  overflow: hidden;
  padding: 6.5rem 0 7.5rem;
  background:
    radial-gradient(circle at 14% 18%, rgba(16, 185, 129, 0.28) 0%, transparent 26%),
    radial-gradient(circle at 86% 16%, rgba(5, 150, 105, 0.24) 0%, transparent 30%),
    radial-gradient(circle at 78% 78%, rgba(52, 211, 153, 0.20) 0%, transparent 28%),
    linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 35%, #F0FDF4 68%, #FFFFFF 100%);
}

.copylume-faq .faq-hero::before,
.copylume-faq .faq-hero::after {
  content: '';
  position: absolute;
  z-index: 0;
  pointer-events: none;
}

.copylume-faq .faq-hero::before {
  width: 720px;
  height: 720px;
  top: -280px;
  left: -140px;
  border-radius: 38% 62% 55% 45% / 42% 44% 56% 58%;
  background: rgba(5, 150, 105, 0.10);
  transform: rotate(-18deg);
}

.copylume-faq .faq-hero::after {
  width: 620px;
  height: 620px;
  right: -180px;
  bottom: -240px;
  border-radius: 58% 42% 47% 53% / 44% 55% 45% 56%;
  background: rgba(16, 185, 129, 0.12);
  transform: rotate(24deg);
}

.copylume-faq .faq-hero-grid {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: 1fr;
  justify-items: center;
  gap: 2.75rem;
  text-align: center;
}

.copylume-faq .faq-hero-grid > div {
  width: 100%;
  max-width: 920px;
  margin: 0 auto;
}

.copylume-faq .faq-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  margin: 0 auto 1.25rem;
  padding: 0.45rem 0.9rem;
  border: 1px solid var(--cl-green-light);
  border-radius: 100px;
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.03em;
  line-height: 1;
  text-transform: uppercase;
}

.copylume-faq .faq-eyebrow-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--cl-green);
}

.copylume-faq .faq-hero h1 {
  max-width: 15ch;
  margin: 0 auto;
  color: var(--cl-black);
  font-size: clamp(2.5rem, 5.2vw, 4rem);
  font-weight: 800;
  line-height: 1.05;
  letter-spacing: -0.045em;
}

.copylume-faq .faq-title-accent {
  position: relative;
  display: inline-block;
  color: var(--cl-green);
}

.copylume-faq .faq-title-accent::after {
  content: '';
  position: absolute;
  z-index: -1;
  left: 0;
  right: 0;
  bottom: 0.08em;
  height: 0.22em;
  border-radius: 4px;
  background: var(--cl-green-light);
}

.copylume-faq .faq-hero-copy {
  max-width: 54ch;
  margin: 1.35rem auto 0;
  color: var(--cl-body);
  font-size: 1.08rem;
  line-height: 1.7;
}

.copylume-faq .faq-primary-btn,
.copylume-faq .faq-cta-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  min-height: 54px;
  padding: 0.95rem 1.75rem;
  border: 2px solid var(--cl-green);
  border-radius: 100px;
  background: var(--cl-green);
  color: var(--cl-white) !important;
  box-shadow: var(--cl-shadow-green);
  font-size: 0.95rem;
  font-weight: 700;
  line-height: 1;
  text-decoration: none;
  transition: all 0.25s var(--cl-ease);
}

.copylume-faq .faq-primary-btn {
  margin-top: 2.25rem;
}

.copylume-faq .faq-primary-btn:hover,
.copylume-faq .faq-primary-btn:focus,
.copylume-faq .faq-cta-button:hover,
.copylume-faq .faq-cta-button:focus {
  border-color: var(--cl-green-dark);
  background: var(--cl-green-dark);
  color: var(--cl-white) !important;
  box-shadow: 0 12px 30px rgba(5, 150, 105, 0.35);
  transform: translateY(-2px);
}

.copylume-faq .faq-hero-card {
  width: 100%;
  max-width: 760px;
  padding: 1.6rem;
  border: 1px solid rgba(5, 150, 105, 0.17);
  border-radius: 22px;
  background: rgba(255, 255, 255, 0.92);
  box-shadow: 0 18px 48px rgba(10, 10, 11, 0.08);
  backdrop-filter: blur(12px);
  text-align: left;
}

.copylume-faq .faq-card-label {
  display: block;
  margin-bottom: 1rem;
  color: var(--cl-black);
  font-size: 0.9rem;
  font-weight: 800;
}

.copylume-faq .faq-stat-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0.9rem;
}

.copylume-faq .faq-stat {
  padding: 1.15rem;
  border: 1px solid var(--cl-border);
  border-radius: 14px;
  background: var(--cl-white);
}

.copylume-faq .faq-stat strong {
  display: block;
  margin-bottom: 0.3rem;
  color: var(--cl-black);
  font-size: 1.85rem;
  font-weight: 800;
  line-height: 1;
  letter-spacing: -0.03em;
}

.copylume-faq .faq-stat span {
  color: var(--cl-body);
  font-size: 0.82rem;
  line-height: 1.45;
}

.copylume-faq .faq-card-list {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0.9rem;
  margin-top: 0.9rem;
}

.copylume-faq .faq-card-list-item {
  display: flex;
  align-items: center;
  gap: 0.7rem;
  padding: 0.9rem 1rem;
  border: 1px solid var(--cl-green-light);
  border-radius: 14px;
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  font-size: 0.82rem;
  font-weight: 700;
}

.copylume-faq .faq-card-list-icon {
  display: inline-flex;
  flex: 0 0 auto;
  width: 29px;
  height: 29px;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: var(--cl-white);
  color: var(--cl-green);
  font-size: 0.85rem;
  box-shadow: var(--cl-shadow-sm);
}

/* SEARCH */
.copylume-faq .faq-search-wrap {
  position: relative;
  z-index: 6;
  margin-top: -3.25rem;
}

.copylume-faq .faq-search-panel {
  padding: 1.5rem;
  border: 1px solid var(--cl-border);
  border-radius: 20px;
  background: var(--cl-white);
  box-shadow: 0 18px 48px rgba(10, 10, 11, 0.09);
}

.copylume-faq .faq-search-label {
  display: block;
  margin-bottom: 0.7rem;
  color: var(--cl-black);
  font-size: 0.92rem;
  font-weight: 800;
}

.copylume-faq .faq-search-row {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 0.75rem;
}

.copylume-faq .faq-search-box {
  position: relative;
}

.copylume-faq .faq-search-icon {
  position: absolute;
  top: 50%;
  left: 1.1rem;
  width: 20px;
  height: 20px;
  color: var(--cl-green);
  transform: translateY(-50%);
  pointer-events: none;
}

.copylume-faq .faq-search-input {
  width: 100%;
  min-height: 58px;
  padding: 0.9rem 3.25rem;
  border: 1px solid var(--cl-border);
  border-radius: 12px;
  outline: none;
  background: var(--cl-gray-50);
  color: var(--cl-black);
  font-size: 1rem;
  transition: all 0.2s var(--cl-ease);
}

.copylume-faq .faq-search-input::placeholder {
  color: var(--cl-muted);
}

.copylume-faq .faq-search-input:focus {
  border-color: var(--cl-green);
  background: var(--cl-white);
  box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.11);
}

.copylume-faq .faq-search-clear {
  position: absolute;
  top: 50%;
  right: 0.75rem;
  display: none;
  width: 34px;
  height: 34px;
  align-items: center;
  justify-content: center;
  border: 0;
  border-radius: 50%;
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  font-size: 1.25rem;
  line-height: 1;
  cursor: pointer;
  transform: translateY(-50%);
}

.copylume-faq .faq-search-clear.is-visible {
  display: inline-flex;
}

.copylume-faq .faq-search-count {
  display: inline-flex;
  min-width: 155px;
  min-height: 58px;
  align-items: center;
  justify-content: center;
  padding: 0.75rem 1.25rem;
  border-radius: 12px;
  background: var(--cl-green-darker);
  color: var(--cl-white);
  font-size: 0.88rem;
  font-weight: 750;
  text-align: center;
}

.copylume-faq .faq-search-note {
  margin: 0.7rem 0 0;
  color: var(--cl-muted);
  font-size: 0.8rem;
  line-height: 1.5;
}

.copylume-faq .faq-category-nav {
  display: flex;
  flex-wrap: wrap;
  gap: 0.55rem;
  margin-top: 1.1rem;
  padding-top: 1rem;
  border-top: 1px dashed #D7D4CB;
}

.copylume-faq .faq-category-nav a {
  display: inline-flex;
  min-height: 40px;
  align-items: center;
  padding: 0.55rem 0.9rem;
  border: 1px solid var(--cl-border);
  border-radius: 100px;
  background: var(--cl-white);
  color: var(--cl-black);
  font-size: 0.8rem;
  font-weight: 700;
  line-height: 1.25;
  text-decoration: none;
  transition: all 0.2s var(--cl-ease);
}

.copylume-faq .faq-category-nav a:hover,
.copylume-faq .faq-category-nav a:focus {
  border-color: var(--cl-green-light);
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  transform: translateY(-1px);
}

/* FAQ CONTENT */
.copylume-faq .faq-main {
  padding: 6.25rem 0;
  background: var(--cl-warm);
}

.copylume-faq .faq-main-heading {
  max-width: 760px;
  margin: 0 auto 3.5rem;
  text-align: center;
}

.copylume-faq .faq-main-heading span {
  display: inline-flex;
  align-items: center;
  margin-bottom: 1rem;
  padding: 0.45rem 0.9rem;
  border: 1px solid var(--cl-green-light);
  border-radius: 100px;
  background: var(--cl-green-ultra);
  color: var(--cl-green-darker);
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.03em;
  text-transform: uppercase;
}

.copylume-faq .faq-main-heading h2 {
  max-width: 22ch;
  margin: 0 auto;
  color: var(--cl-black);
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
  font-weight: 700;
  line-height: 1.15;
  letter-spacing: -0.035em;
}

.copylume-faq .faq-main-heading p {
  max-width: 55ch;
  margin: 1rem auto 0;
  color: var(--cl-body);
  font-size: 1rem;
  line-height: 1.65;
}

.copylume-faq .faq-groups {
  display: grid;
  gap: 1.5rem;
}

.copylume-faq .faq-group {
  scroll-margin-top: 120px;
  display: grid;
  grid-template-columns: minmax(230px, 0.72fr) minmax(0, 1.8fr);
  gap: 2rem;
  padding: 1.65rem;
  border: 1px solid var(--cl-warm-border);
  border-radius: 16px;
  background: var(--cl-white);
  box-shadow: 0 10px 30px rgba(10, 10, 11, 0.045);
}

.copylume-faq .faq-group[hidden],
.copylume-faq .faq-item[hidden],
.copylume-faq .faq-category-nav a[hidden] {
  display: none !important;
}

.copylume-faq .faq-group-intro {
  align-self: start;
  padding: 0.4rem 0.25rem;
}

.copylume-faq .faq-group-number {
  display: inline-flex;
  width: 42px;
  height: 42px;
  align-items: center;
  justify-content: center;
  margin-bottom: 1rem;
  border-radius: 12px;
  background: var(--cl-green);
  color: var(--cl-white);
  font-size: 0.82rem;
  font-weight: 800;
  box-shadow: 0 10px 20px rgba(5, 150, 105, 0.18);
}

.copylume-faq .faq-group-intro h2 {
  margin: 0;
  color: var(--cl-black);
  font-size: 1.35rem;
  font-weight: 800;
  line-height: 1.25;
  letter-spacing: -0.025em;
}

.copylume-faq .faq-group-intro p {
  margin: 0.75rem 0 0;
  color: var(--cl-muted);
  font-size: 0.85rem;
  line-height: 1.6;
}

.copylume-faq .faq-list {
  display: grid;
  gap: 0.75rem;
}

.copylume-faq .faq-item {
  overflow: hidden;
  border: 1px solid var(--cl-border);
  border-radius: 10px;
  background: var(--cl-white);
  transition: all 0.25s var(--cl-ease);
}

.copylume-faq .faq-item:hover {
  border-color: var(--cl-green);
}

.copylume-faq .faq-item[open] {
  border-color: var(--cl-green);
  box-shadow: var(--cl-shadow);
}

.copylume-faq .faq-item summary {
  display: flex;
  min-height: 72px;
  align-items: center;
  justify-content: space-between;
  gap: 1.25rem;
  padding: 1.25rem 1.25rem 1.25rem 1.4rem;
  color: var(--cl-black);
  font-size: 1rem;
  font-weight: 700;
  line-height: 1.45;
  cursor: pointer;
  list-style: none;
  transition: color 0.2s var(--cl-ease);
}

.copylume-faq .faq-item summary::-webkit-details-marker {
  display: none;
}

.copylume-faq .faq-item summary:hover {
  color: var(--cl-green);
}

.copylume-faq .faq-plus {
  display: flex;
  flex: 0 0 auto;
  width: 32px;
  height: 32px;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: var(--cl-green-ultra);
  color: var(--cl-green);
  font-size: 1.25rem;
  font-weight: 500;
  line-height: 1;
  transition: all 0.3s var(--cl-ease);
}

.copylume-faq .faq-item[open] .faq-plus {
  background: var(--cl-green);
  color: var(--cl-white);
  transform: rotate(45deg);
}

.copylume-faq .faq-body {
  margin: 0 1.4rem;
  padding: 0 2.5rem 1.25rem 0;
  border-top: 1px solid var(--cl-border);
  color: var(--cl-body);
  font-size: 0.95rem;
  line-height: 1.7;
}

.copylume-faq .faq-body-inner {
  padding-top: 1rem;
}

.copylume-faq .faq-no-results {
  display: none;
  padding: 3.5rem 1.5rem;
  border: 1px dashed rgba(5, 150, 105, 0.42);
  border-radius: 18px;
  background: var(--cl-white);
  text-align: center;
}

.copylume-faq .faq-no-results.is-visible {
  display: block;
}

.copylume-faq .faq-no-results-icon {
  display: inline-flex;
  width: 56px;
  height: 56px;
  align-items: center;
  justify-content: center;
  margin-bottom: 1rem;
  border-radius: 50%;
  background: var(--cl-green-ultra);
  color: var(--cl-green);
  font-size: 1.45rem;
  font-weight: 800;
}

.copylume-faq .faq-no-results h3 {
  margin: 0;
  color: var(--cl-black);
  font-size: 1.4rem;
}

.copylume-faq .faq-no-results p {
  max-width: 520px;
  margin: 0.7rem auto 0;
  color: var(--cl-body);
  font-size: 0.92rem;
  line-height: 1.65;
}

.copylume-faq .faq-no-results button {
  margin-top: 1.2rem;
  padding: 0.78rem 1.2rem;
  border: 0;
  border-radius: 100px;
  background: var(--cl-green);
  color: var(--cl-white);
  font-size: 0.88rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s var(--cl-ease);
}

.copylume-faq .faq-no-results button:hover {
  background: var(--cl-green-dark);
  transform: translateY(-1px);
}

/* CTA — same full green section as homepage */
.copylume-faq .faq-cta-section {
  position: relative;
  overflow: hidden;
  padding: 5.5rem 0;
  background: var(--cl-green-darker);
  color: var(--cl-white);
}

.copylume-faq .faq-cta-section::before,
.copylume-faq .faq-cta-section::after {
  content: '';
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.06);
  pointer-events: none;
}

.copylume-faq .faq-cta-section::before {
  top: -220px;
  right: -120px;
  width: 520px;
  height: 520px;
}

.copylume-faq .faq-cta-section::after {
  bottom: -260px;
  left: -170px;
  width: 600px;
  height: 600px;
}

.copylume-faq .faq-cta {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) minmax(220px, 0.5fr);
  gap: 3rem;
  align-items: center;
}

.copylume-faq .faq-cta-label {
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

.copylume-faq .faq-cta-label::before {
  content: '';
  width: 18px;
  height: 3px;
  border-radius: 100px;
  background: #34D399;
}

.copylume-faq .faq-cta h2 {
  max-width: 22ch;
  margin: 0;
  color: var(--cl-white);
  font-size: clamp(1.85rem, 3.4vw, 2.5rem);
  font-weight: 700;
  line-height: 1.15;
  letter-spacing: -0.035em;
}

.copylume-faq .faq-cta p {
  max-width: 46ch;
  margin: 1rem 0 0;
  color: rgba(255, 255, 255, 0.86);
  font-size: 1rem;
  line-height: 1.7;
}

.copylume-faq .faq-cta-button {
  justify-self: end;
  border-color: var(--cl-white);
  background: var(--cl-white);
  color: var(--cl-green-darker) !important;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
  white-space: nowrap;
}

.copylume-faq .faq-cta-button:hover,
.copylume-faq .faq-cta-button:focus {
  border-color: var(--cl-green-tint);
  background: var(--cl-green-tint);
  color: var(--cl-green-darker) !important;
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.22);
}

@media (max-width: 990px) {
  .copylume-faq .faq-group,
  .copylume-faq .faq-cta {
    grid-template-columns: 1fr;
  }

  .copylume-faq .faq-group {
    gap: 1.4rem;
  }

  .copylume-faq .faq-cta {
    text-align: center;
  }

  .copylume-faq .faq-cta h2,
  .copylume-faq .faq-cta p {
    margin-inline: auto;
  }

  .copylume-faq .faq-cta-button {
    justify-self: center;
  }
}

@media (max-width: 680px) {
  .copylume-faq .faq-container {
    padding: 0 1.25rem;
  }

  .copylume-faq .faq-hero {
    padding: 4rem 0 6.5rem;
  }

  .copylume-faq .faq-hero::before {
    width: 420px;
    height: 420px;
    top: -140px;
    left: -120px;
  }

  .copylume-faq .faq-hero::after {
    width: 360px;
    height: 360px;
    right: -120px;
    bottom: -140px;
  }

  .copylume-faq .faq-hero h1 {
    font-size: 2.2rem;
  }

  .copylume-faq .faq-hero-copy {
    font-size: 1rem;
  }

  .copylume-faq .faq-primary-btn {
    width: 100%;
  }

  .copylume-faq .faq-hero-card {
    padding: 1.1rem;
    border-radius: 18px;
  }

  .copylume-faq .faq-card-list,
  .copylume-faq .faq-stat-grid {
    grid-template-columns: 1fr;
  }

  .copylume-faq .faq-search-wrap {
    margin-top: -2.5rem;
  }

  .copylume-faq .faq-search-panel {
    padding: 1rem;
    border-radius: 16px;
  }

  .copylume-faq .faq-search-row {
    grid-template-columns: 1fr;
  }

  .copylume-faq .faq-search-count {
    min-height: 48px;
  }

  .copylume-faq .faq-category-nav {
    flex-wrap: nowrap;
    overflow-x: auto;
    scrollbar-width: none;
  }

  .copylume-faq .faq-category-nav::-webkit-scrollbar {
    display: none;
  }

  .copylume-faq .faq-category-nav a {
    flex: 0 0 auto;
  }

  .copylume-faq .faq-main {
    padding: 4.5rem 0;
  }

  .copylume-faq .faq-main-heading {
    margin-bottom: 2.5rem;
    text-align: left;
  }

  .copylume-faq .faq-main-heading h2,
  .copylume-faq .faq-main-heading p {
    margin-inline: 0;
  }

  .copylume-faq .faq-group {
    padding: 1rem;
    border-radius: 14px;
  }

  .copylume-faq .faq-group-intro {
    padding: 0.2rem;
  }

  .copylume-faq .faq-item summary {
    min-height: 66px;
    gap: 0.8rem;
    padding: 1rem;
    font-size: 0.93rem;
  }

  .copylume-faq .faq-plus {
    width: 30px;
    height: 30px;
    font-size: 1.1rem;
  }

  .copylume-faq .faq-body {
    margin: 0 1rem;
    padding: 0 0 1rem;
    font-size: 0.88rem;
  }

  .copylume-faq .faq-cta-section {
    padding: 4rem 0;
  }

  .copylume-faq .faq-cta-button {
    width: 100%;
    white-space: normal;
    text-align: center;
  }
}

/* Final homepage-aligned visual system */
.copylume-faq .faq-hero {
  box-sizing: border-box;
  height: 960px;
  min-height: 960px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0;
  border-bottom: 1px solid var(--cl-border);
}

.copylume-faq .faq-hero .faq-container {
  width: 100%;
}

.copylume-faq .faq-hero-grid {
  width: 100%;
  transform: translateY(40px);
}

.copylume-faq .faq-eyebrow,
.copylume-faq .faq-primary-btn,
.copylume-faq .faq-hero-card,
.copylume-faq .faq-stat,
.copylume-faq .faq-card-list-item,
.copylume-faq .faq-search-panel,
.copylume-faq .faq-search-input,
.copylume-faq .faq-search-clear,
.copylume-faq .faq-search-count,
.copylume-faq .faq-category-nav a,
.copylume-faq .faq-group,
.copylume-faq .faq-group-number,
.copylume-faq .faq-item,
.copylume-faq .faq-no-results,
.copylume-faq .faq-no-results button,
.copylume-faq .faq-cta-button {
  border-radius: 0 !important;
}

.copylume-faq .faq-eyebrow {
  border-color: var(--cl-green);
  background: var(--cl-green-light);
  color: var(--cl-green-dark);
}

.copylume-faq .faq-title-accent::after {
  border-radius: 0;
}

.copylume-faq .faq-primary-btn,
.copylume-faq .faq-cta-button,
.copylume-faq .faq-no-results button {
  box-shadow: none !important;
}

.copylume-faq .faq-primary-btn:hover,
.copylume-faq .faq-primary-btn:focus,
.copylume-faq .faq-primary-btn:focus-visible {
  border-color: var(--cl-green-dark);
  background: var(--cl-green-dark);
  color: var(--cl-white) !important;
  box-shadow: none !important;
}

.copylume-faq .faq-card-list-icon {
  display: inline-flex;
  flex: 0 0 44px;
  width: 44px;
  height: 44px;
  align-items: center;
  justify-content: center;
  border: 0;
  border-radius: 0;
  background: transparent;
  color: #35B455;
  box-shadow: none;
}

.copylume-faq .faq-card-list-icon svg {
  width: 38px;
  height: 38px;
  stroke-width: 1.8;
}

.copylume-faq .faq-search-icon {
  width: 24px;
  height: 24px;
  color: #35B455;
}

.copylume-faq .faq-no-results-icon {
  width: 48px;
  height: 48px;
  border-radius: 0;
  background: transparent;
  color: #35B455;
  box-shadow: none;
}

.copylume-faq .faq-plus {
  overflow: hidden;
  background-color: var(--cl-green-ultra);
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23059669' stroke-width='2.5' stroke-linecap='round'%3E%3Cpath d='M12 5v14M5 12h14'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: center;
  color: transparent;
  font-size: 0;
}

.copylume-faq .faq-item[open] .faq-plus {
  background-color: var(--cl-green);
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='2.5' stroke-linecap='round'%3E%3Cpath d='M5 12h14'/%3E%3C/svg%3E");
  transform: rotate(180deg);
}

.copylume-faq .faq-category-nav a:hover,
.copylume-faq .faq-category-nav a:focus,
.copylume-faq .faq-category-nav a:focus-visible {
  color: var(--cl-green-darker) !important;
}

.copylume-faq .faq-search-clear:hover,
.copylume-faq .faq-search-clear:focus,
.copylume-faq .faq-search-clear:focus-visible {
  background: var(--cl-green-light);
  color: var(--cl-green-darker);
}

.copylume-faq .faq-no-results button:hover,
.copylume-faq .faq-no-results button:focus,
.copylume-faq .faq-no-results button:focus-visible {
  background: var(--cl-green-dark);
  color: var(--cl-white) !important;
}

.copylume-faq .faq-cta-button:hover,
.copylume-faq .faq-cta-button:focus,
.copylume-faq .faq-cta-button:focus-visible {
  border-color: var(--cl-green-tint);
  background: var(--cl-green-tint);
  color: var(--cl-green-darker) !important;
  box-shadow: none !important;
}

@media (max-width: 680px) {
  .copylume-faq .faq-hero {
    height: 960px;
    min-height: 960px;
    padding: 0;
  }

  .copylume-faq .faq-hero-grid {
  gap: 1.5rem;
  transform: translateY(25px);
  }

  .copylume-faq .faq-hero-card,
  .copylume-faq .faq-search-panel,
  .copylume-faq .faq-group {
    border-radius: 0 !important;
  }
}

@media (prefers-reduced-motion: reduce) {
  .copylume-faq *,
  .copylume-faq *::before,
  .copylume-faq *::after {
    scroll-behavior: auto !important;
    transition: none !important;
  }
}


/* ============================================================
   COPYLUME SHARED PAGE DESIGN — FAQ CONSISTENCY PASS
   Matches the approved About/Pricing/Contact/Statistics language.
   Content, FAQ data, search behavior and schema stay unchanged.
   ============================================================ */
.copylume-faq {
  background: #FBFCFD;
  overflow: clip;
}
.copylume-faq .faq-container {
  width: min(1180px, calc(100% - 40px));
  max-width: none;
  padding: 0;
}

/* Compact, image-free hero with the same document-top title alignment. */
.copylume-faq .faq-hero {
  position: relative;
  height: auto !important;
  min-height: 0 !important;
  display: block !important;
  padding: 0 !important;
  background: #F3F5F7 !important;
  background-color: #F3F5F7 !important;
  background-image: none !important;
  border-bottom: 1px solid #E6EAF0;
}
.copylume-faq .faq-hero::before,
.copylume-faq .faq-hero::after {
  content: none !important;
  display: none !important;
  background: none !important;
  background-image: none !important;
}
.copylume-faq .faq-hero-grid {
  display: block !important;
  width: 100%;
  max-width: none;
  gap: 0;
  padding: var(--cl-faq-document-top-gap, 5rem) 24px 34px;
  text-align: center;
  transform: none !important;
}
.copylume-faq .faq-hero-grid > div {
  width: 100%;
  max-width: 900px;
  margin: 0 auto;
}
.copylume-faq .faq-eyebrow {
  display: none !important;
}
.copylume-faq .faq-hero h1 {
  max-width: 16ch;
  margin: 0 auto 14px;
  color: #050505;
  font-size: clamp(2.3rem, 4.4vw, 3.45rem);
  font-weight: 800;
  line-height: 1.05;
  letter-spacing: -0.05em;
}
.copylume-faq .faq-title-accent {
  color: inherit;
}
.copylume-faq .faq-title-accent::after {
  content: none !important;
  display: none !important;
}
.copylume-faq .faq-hero-copy {
  max-width: 62ch;
  margin: 0 auto;
  color: #344054;
  font-size: 1rem;
  line-height: 1.68;
}
.copylume-faq .faq-primary-btn {
  min-height: 48px;
  margin-top: 24px;
  padding: 0 24px;
  border: 1px solid var(--cl-green);
  border-radius: 8px !important;
  background: var(--cl-green);
  box-shadow: none !important;
  font-size: .94rem;
}
.copylume-faq .faq-primary-btn:hover,
.copylume-faq .faq-primary-btn:focus,
.copylume-faq .faq-primary-btn:focus-visible {
  transform: none;
  box-shadow: none !important;
}

/* Hero overview becomes the same restrained white data panel used elsewhere. */
.copylume-faq .faq-hero-card {
  width: 100%;
  max-width: 980px;
  margin: 28px auto 0;
  padding: 18px 20px;
  border: 1px solid #E4E9EF;
  border-radius: 12px !important;
  background: rgba(255,255,255,.9);
  box-shadow: none !important;
  backdrop-filter: none;
  text-align: left;
}
.copylume-faq .faq-card-label {
  margin-bottom: 12px;
  color: var(--cl-black);
  font-size: .82rem;
  font-weight: 750;
}
.copylume-faq .faq-stat-grid,
.copylume-faq .faq-card-list {
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
  margin-top: 10px;
}
.copylume-faq .faq-stat-grid { margin-top: 0; }
.copylume-faq .faq-stat,
.copylume-faq .faq-card-list-item {
  min-width: 0;
  padding: 14px;
  border: 1px solid #E4E9EF;
  border-radius: 10px !important;
  background: #FFFFFF;
  box-shadow: none !important;
  overflow: hidden;
}
.copylume-faq .faq-stat strong {
  max-width: 100%;
  margin-bottom: 6px;
  font-size: 1.45rem;
  line-height: 1.05;
  overflow-wrap: anywhere;
}
.copylume-faq .faq-stat span,
.copylume-faq .faq-card-list-item {
  color: var(--cl-body);
  font-size: .8rem;
  line-height: 1.45;
}
.copylume-faq .faq-card-list-item {
  align-items: center;
  background: #F8FBFA;
  color: var(--cl-green-darker);
}
.copylume-faq .faq-card-list-icon {
  flex: 0 0 30px;
  width: 30px;
  height: 30px;
  color: var(--cl-green);
}
.copylume-faq .faq-card-list-icon svg {
  width: 24px;
  height: 24px;
}

/* Search area sits naturally below the hero instead of floating over it. */
.copylume-faq .faq-search-wrap {
  margin-top: 0;
  padding: 14px 0 18px;
  background: #F3F5F7;
}
.copylume-faq .faq-search-panel {
  padding: 18px 20px;
  border: 1px solid #E4E9EF;
  border-radius: 12px !important;
  background: rgba(255,255,255,.94);
  box-shadow: none;
}
.copylume-faq .faq-search-input {
  min-height: 52px;
  border-color: #DDE3E8;
  border-radius: 8px !important;
  background: #FFFFFF;
}
.copylume-faq .faq-search-count {
  min-height: 52px;
  border-radius: 8px !important;
  background: var(--cl-green-darker);
}
.copylume-faq .faq-search-clear {
  border-radius: 8px !important;
}
.copylume-faq .faq-category-nav {
  gap: 7px;
  margin-top: 14px;
  padding-top: 14px;
  border-top: 1px solid #E4E9EF;
}
.copylume-faq .faq-category-nav a {
  min-height: 38px;
  padding: 8px 11px;
  border-color: #E1E6EB;
  border-radius: 8px !important;
  background: #FFFFFF;
  font-size: .76rem;
}
.copylume-faq .faq-category-nav a:hover,
.copylume-faq .faq-category-nav a:focus,
.copylume-faq .faq-category-nav a:focus-visible {
  transform: none;
  border-color: #B7E4D0;
  background: #F0FDF4;
}

/* Main FAQ area: lighter, flatter surfaces like the current site pages. */
.copylume-faq .faq-main {
  padding: 64px 0;
  background: #F6F8FA;
}
.copylume-faq .faq-main-heading {
  max-width: 760px;
  margin: 0 auto 32px;
}
.copylume-faq .faq-main-heading span {
  margin-bottom: 12px;
  padding: 0;
  border: 0;
  border-radius: 0 !important;
  background: transparent;
  color: var(--cl-green-darker);
  font-size: .7rem;
  font-weight: 750;
  letter-spacing: .1em;
}
.copylume-faq .faq-main-heading h2 {
  font-size: clamp(1.9rem, 3.4vw, 2.55rem);
  letter-spacing: -.04em;
}
.copylume-faq .faq-main-heading p {
  margin-top: 12px;
  font-size: .96rem;
}
.copylume-faq .faq-groups {
  gap: 16px;
}
.copylume-faq .faq-group {
  min-width: 0;
  grid-template-columns: minmax(200px, .62fr) minmax(0, 1.8fr);
  gap: 24px;
  padding: 20px;
  border: 1px solid #E4E9EF;
  border-radius: 12px !important;
  background: #FFFFFF;
  box-shadow: none;
}
.copylume-faq .faq-group-intro {
  min-width: 0;
  padding: 2px 0;
}
.copylume-faq .faq-group-number {
  width: 36px;
  height: 36px;
  margin-bottom: 12px;
  border-radius: 8px !important;
  box-shadow: none;
}
.copylume-faq .faq-group-intro h2 {
  font-size: 1.2rem;
  letter-spacing: -.025em;
  overflow-wrap: break-word;
}
.copylume-faq .faq-group-intro p {
  margin-top: 7px;
  font-size: .8rem;
}
.copylume-faq .faq-list {
  min-width: 0;
  gap: 8px;
}
.copylume-faq .faq-item {
  min-width: 0;
  border-color: #E4E9EF;
  border-radius: 10px !important;
  box-shadow: none !important;
}
.copylume-faq .faq-item:hover,
.copylume-faq .faq-item[open] {
  border-color: #B7DCCB;
}
.copylume-faq .faq-item summary {
  min-height: 64px;
  gap: 16px;
  padding: 1rem 1.1rem;
  font-size: .95rem;
  line-height: 1.45;
}
.copylume-faq .faq-question {
  min-width: 0;
  overflow-wrap: break-word;
  word-break: normal;
}
.copylume-faq .faq-plus {
  width: 32px;
  height: 32px;
  border-radius: 999px !important;
  flex: 0 0 32px;
}
.copylume-faq .faq-body {
  margin: 0 1.1rem;
  padding: 0 2rem 1rem 0;
  font-size: .9rem;
}
.copylume-faq .faq-no-results {
  border-radius: 12px !important;
  box-shadow: none;
}
.copylume-faq .faq-no-results-icon,
.copylume-faq .faq-no-results button {
  border-radius: 8px !important;
}

/* Keep the already-approved full green CTA, including its pill button. */
.copylume-faq .faq-cta-section {
  padding: 4.5rem 0;
}
.copylume-faq .faq-cta-button {
  border-radius: 999px !important;
}

@media (max-width: 990px) {
  .copylume-faq .faq-group {
    grid-template-columns: 1fr;
    gap: 16px;
  }
}

@media (max-width: 700px) {
  .copylume-faq .faq-container {
    width: min(100% - 28px, 1180px);
  }
  .copylume-faq .faq-hero-grid {
    padding: var(--cl-faq-document-top-gap, 4.75rem) 4px 30px;
  }
  .copylume-faq .faq-hero h1 {
    max-width: 13ch;
    font-size: clamp(2.15rem, 10vw, 2.9rem);
  }
  .copylume-faq .faq-hero-copy {
    max-width: 34ch;
    font-size: .95rem;
  }
  .copylume-faq .faq-primary-btn {
    width: auto;
    min-width: 0;
  }
  .copylume-faq .faq-hero-card,
  .copylume-faq .faq-search-panel,
  .copylume-faq .faq-group {
    padding: 16px;
  }
  .copylume-faq .faq-stat-grid,
  .copylume-faq .faq-card-list {
    grid-template-columns: 1fr;
  }
  .copylume-faq .faq-search-row {
    grid-template-columns: 1fr;
  }
  .copylume-faq .faq-category-nav {
    flex-wrap: nowrap;
    overflow-x: auto;
    scrollbar-width: none;
  }
  .copylume-faq .faq-category-nav::-webkit-scrollbar { display: none; }
  .copylume-faq .faq-category-nav a { flex: 0 0 auto; }
  .copylume-faq .faq-main {
    padding: 50px 0;
  }
  .copylume-faq .faq-main-heading {
    margin-bottom: 24px;
    text-align: left;
  }
  .copylume-faq .faq-main-heading h2,
  .copylume-faq .faq-main-heading p {
    margin-inline: 0;
  }
  .copylume-faq .faq-body {
    margin: 0 1rem;
    padding-right: 0;
  }
}



/* ============================================================
   FAQ TOGGLE — GUARANTEED SINGLE PLUS / MINUS GLYPH
   Collapsed: green + on a soft circular button.
   Expanded: one white − on a solid green circular button.
   No SVG background is used, avoiding duplicate horizontal bars.
   ============================================================ */
.copylume-faq .faq-plus {
  position: relative !important;
  display: inline-flex !important;
  flex: 0 0 32px !important;
  width: 32px !important;
  height: 32px !important;
  min-width: 32px !important;
  min-height: 32px !important;
  align-items: center !important;
  justify-content: center !important;
  overflow: hidden !important;
  border: 0 !important;
  border-radius: 50% !important;
  background: var(--cl-green-ultra) !important;
  background-color: var(--cl-green-ultra) !important;
  background-image: none !important;
  color: transparent !important;
  font-size: 0 !important;
  line-height: 0 !important;
  transform: none !important;
}
.copylume-faq .faq-plus::before,
.copylume-faq .faq-plus::after {
  content: '' !important;
  position: absolute !important;
  left: 50% !important;
  top: 50% !important;
  display: block !important;
  margin: 0 !important;
  padding: 0 !important;
  border: 0 !important;
  border-radius: 999px !important;
  background: var(--cl-green) !important;
  transform: translate(-50%, -50%) !important;
  pointer-events: none !important;
}
.copylume-faq .faq-plus::before {
  width: 14px !important;
  height: 2px !important;
}
.copylume-faq .faq-plus::after {
  width: 2px !important;
  height: 14px !important;
}
.copylume-faq .faq-item[open] .faq-plus {
  background: var(--cl-green) !important;
  background-color: var(--cl-green) !important;
  background-image: none !important;
  transform: none !important;
}
.copylume-faq .faq-item[open] .faq-plus::before {
  width: 14px !important;
  height: 2px !important;
  background: #FFFFFF !important;
}
.copylume-faq .faq-item[open] .faq-plus::after {
  content: none !important;
  display: none !important;
  width: 0 !important;
  height: 0 !important;
  opacity: 0 !important;
}

</style>


<main class="copylume-faq">
  <section class="faq-hero">
    <div class="faq-container">
      <div class="faq-hero-grid">
        <div>
          <span class="faq-eyebrow">
            <span class="faq-eyebrow-dot"></span>
            FAQ
          </span>

          <h1>
            Frequently Asked Questions About
            <span class="faq-title-accent">B2B Content Writing</span>
          </h1>

          <p class="faq-hero-copy">
            Answers about our content writing services, pricing, process, SEO, AEO and GEO approach, and how we work with B2B companies. If your question isn't here, contact us directly.
          </p>

          <a class="faq-primary-btn schedule-meeting-open" href="<?= copylume_url('contact') ?>">
            Book a Free Consultation
            <span aria-hidden="true">→</span>
          </a>
        </div>

        <aside class="faq-hero-card" aria-label="FAQ overview">
          <span class="faq-card-label">What you can find here</span>

          <div class="faq-stat-grid">
            <div class="faq-stat">
              <strong><?= (int) $totalFaqs ?></strong>
              <span>Detailed questions and answers</span>
            </div>

            <div class="faq-stat">
              <strong><?= count($groups) ?></strong>
              <span>Useful FAQ categories</span>
            </div>
          </div>

          <div class="faq-card-list">
            <div class="faq-card-list-item">
              <span class="faq-card-list-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20 6 9 17l-5-5"/>
                </svg>
              </span>
              Search questions, topics and answers
            </div>

            <div class="faq-card-list-item">
              <span class="faq-card-list-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M7 17 17 7M7 7h10v10"/>
                </svg>
              </span>
              Get a recommendation for your project
            </div>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="faq-search-wrap" aria-label="Search frequently asked questions">
    <div class="faq-container">
      <div class="faq-search-panel">
        <label class="faq-search-label" for="faqSearch">Search the FAQ</label>

        <div class="faq-search-row">
          <div class="faq-search-box">
            <svg class="faq-search-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="m21 21-4.35-4.35m2.35-5.65a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>

            <input
              class="faq-search-input"
              id="faqSearch"
              type="search"
              placeholder="Search SEO, AEO, GEO, pricing, process or any question..."
              autocomplete="off"
              aria-controls="faqGroups"
            >

            <button
              class="faq-search-clear"
              id="faqSearchClear"
              type="button"
              aria-label="Clear FAQ search"
            >×</button>
          </div>

          <div class="faq-search-count" id="faqSearchCount" aria-live="polite">
            <?= (int) $totalFaqs ?> questions
          </div>
        </div>

        <p class="faq-search-note">
          Search checks category names, questions and full answer text.
        </p>

        <nav class="faq-category-nav" aria-label="FAQ categories">
          <?php $navIndex = 0; ?>
          <?php foreach ($groups as $groupName => $items): ?>
            <a
              href="#faq-group-<?= $navIndex ?>"
              data-faq-nav="faq-group-<?= $navIndex ?>"
            >
              <?= sanitize($groupName) ?>
            </a>
            <?php $navIndex++; ?>
          <?php endforeach; ?>
        </nav>
      </div>
    </div>
  </section>

  <section class="faq-main" id="faq-questions">
    <div class="faq-container">
      <div class="faq-main-heading">
        <span>Everything you need to know</span>
        <h2>Clear answers before your content project starts</h2>
        <p>
          Browse all questions or use the search box to find the most relevant answer faster.
        </p>
      </div>

      <div class="faq-groups" id="faqGroups">
        <?php $groupIndex = 0; ?>

        <?php foreach ($groups as $groupName => $items): ?>
          <?php
          $groupId = 'faq-group-' . $groupIndex;
          $groupNumber = str_pad($groupIndex + 1, 2, '0', STR_PAD_LEFT);
          ?>

          <article
            class="faq-group"
            id="<?= sanitize($groupId) ?>"
            data-faq-group
            data-group-name="<?= sanitize($groupName) ?>"
          >
            <div class="faq-group-intro">
              <span class="faq-group-number"><?= sanitize($groupNumber) ?></span>
              <h2><?= sanitize($groupName) ?></h2>
              <p><?= count($items) ?> questions in this category.</p>
            </div>

            <div class="faq-list">
              <?php foreach ($items as $qa): ?>
                <details class="faq-item" data-faq-item>
                  <summary>
                    <span class="faq-question"><?= sanitize($qa[0]) ?></span>
                    <span class="faq-plus" aria-hidden="true"></span>
                  </summary>

                  <div class="faq-body">
                    <div class="faq-body-inner faq-answer">
                      <?= sanitize($qa[1]) ?>
                    </div>
                  </div>
                </details>
              <?php endforeach; ?>
            </div>
          </article>

          <?php $groupIndex++; ?>
        <?php endforeach; ?>
      </div>

      <div class="faq-no-results" id="faqNoResults" role="status" aria-live="polite">
        <span class="faq-no-results-icon" aria-hidden="true">?</span>
        <h3>No matching FAQ found</h3>
        <p>
          Try a shorter search such as SEO, pricing, revisions, technical content or AI.
        </p>
        <button type="button" id="faqNoResultsClear">Clear Search</button>
      </div>
    </div>
  </section>

  <section class="faq-cta-section">
    <div class="faq-container">
      <div class="faq-cta">
        <div>
          <span class="faq-cta-label">Start your content project</span>
          <h2>Ready for content that ranks and gets understood by AI?</h2>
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


<script>
(function () {
  'use strict';
  var hero = document.querySelector('.copylume-faq .faq-hero');
  var grid = hero ? hero.querySelector('.faq-hero-grid') : null;
  var title = hero ? hero.querySelector('h1') : null;
  if (!hero || !grid || !title) return;

  function alignFaqTitleFromDocumentTop() {
    grid.style.setProperty('--cl-faq-document-top-gap', '0px');
    window.requestAnimationFrame(function () {
      var rootFont = parseFloat(window.getComputedStyle(document.documentElement).fontSize) || 16;
      var target = (window.innerWidth <= 700 ? 4.75 : 10.25) * rootFont;
      var heroTop = hero.getBoundingClientRect().top + window.scrollY;
      var titleNaturalTop = title.getBoundingClientRect().top + window.scrollY;
      var internalOffset = titleNaturalTop - heroTop;
      var required = target - heroTop - internalOffset;
      grid.style.setProperty('--cl-faq-document-top-gap', Math.max(0, required).toFixed(2) + 'px');
    });
  }

  alignFaqTitleFromDocumentTop();
  window.addEventListener('load', alignFaqTitleFromDocumentTop, { once: true });
  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(alignFaqTitleFromDocumentTop, 120);
  });
})();
</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('faqSearch');
    const clearButton = document.getElementById('faqSearchClear');
    const countBox = document.getElementById('faqSearchCount');
    const noResults = document.getElementById('faqNoResults');
    const noResultsClear = document.getElementById('faqNoResultsClear');
    const groups = Array.from(document.querySelectorAll('[data-faq-group]'));
    const navLinks = Array.from(document.querySelectorAll('[data-faq-nav]'));
    const allItems = Array.from(document.querySelectorAll('[data-faq-item]'));
    const totalFaqs = allItems.length;

    if (!searchInput || !clearButton || !countBox || !noResults) {
      return;
    }

    const normalizeText = function (value) {
      return value
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/\s+/g, ' ')
        .trim();
    };

    const setCountText = function (visibleCount, hasQuery) {
      if (!hasQuery) {
        countBox.textContent = totalFaqs + (totalFaqs === 1 ? ' question' : ' questions');
        return;
      }

      countBox.textContent = visibleCount + (visibleCount === 1 ? ' match' : ' matches');
    };

    const filterFaqs = function () {
      const query = normalizeText(searchInput.value);
      const hasQuery = query.length > 0;
      let visibleCount = 0;

      groups.forEach(function (group) {
        const groupName = normalizeText(group.dataset.groupName || '');
        const items = Array.from(group.querySelectorAll('[data-faq-item]'));
        let groupHasMatch = false;

        items.forEach(function (item) {
          const question = normalizeText(
            item.querySelector('.faq-question')?.textContent || ''
          );
          const answer = normalizeText(
            item.querySelector('.faq-answer')?.textContent || ''
          );

          const searchableText = groupName + ' ' + question + ' ' + answer;
          const isMatch = !hasQuery || searchableText.includes(query);

          item.hidden = !isMatch;

          if (isMatch) {
            visibleCount++;
            groupHasMatch = true;
          }

          if (hasQuery) {
            item.open = isMatch;
          } else {
            item.open = false;
          }
        });

        group.hidden = !groupHasMatch;

        const matchingNavLink = navLinks.find(function (link) {
          return link.dataset.faqNav === group.id;
        });

        if (matchingNavLink) {
          matchingNavLink.hidden = !groupHasMatch;
        }
      });

      clearButton.classList.toggle('is-visible', hasQuery);
      noResults.classList.toggle('is-visible', visibleCount === 0);
      setCountText(visibleCount, hasQuery);
    };

    const clearSearch = function () {
      searchInput.value = '';
      filterFaqs();
      searchInput.focus();
    };

    searchInput.addEventListener('input', filterFaqs);
    clearButton.addEventListener('click', clearSearch);
    noResultsClear.addEventListener('click', clearSearch);

    searchInput.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && searchInput.value) {
        clearSearch();
      }
    });

    filterFaqs();
  });
</script>

<script type="application/ld+json">
<?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>

<?php
include 'includes/footer.php';
ob_end_flush();
?>
