<?php
/**
 * Explainer for the free audit tool at /free-seo-audit/. Loaded through
 * the 'rich' key. Every check named here is read directly from the tool's
 * own code (includes/audit.php) on the date in the footer below, so the
 * list matches what the tool actually does, not a marketing description
 * of it. No invented checks, no scores claimed that the tool does not
 * produce.
 */

return [

'body' => static function (): void { ?>
<p class="bx-open">Our <a href="/free-seo-audit/">free SEO audit</a> runs about twenty checks on a homepage in a few seconds, with no signup. This page lists exactly what it checks and why each one matters, grouped the same way the report groups them.</p>

<?php px_answer('what-the-free-seo-audit-checks'); ?>

<h2 id="indexability-and-speed">Group One: Indexability and Speed</h2>
<p>A page search engines cannot reach or load quickly enough gets no benefit from anything else.</p>
<ul>
<li><strong>Page loads correctly.</strong> The homepage must return HTTP 200. Any other status stops search engines indexing it.</li>
<li><strong>HTTPS.</strong> Google treats HTTPS as a ranking signal, and browsers mark plain HTTP pages as not secure.</li>
<li><strong>Indexable.</strong> Checks for a noindex meta tag, which removes a page from search entirely if present.</li>
<li><strong>Canonical tag.</strong> Flags a missing canonical, which can dilute ranking signals across duplicate URLs.</li>
<li><strong>robots.txt and XML sitemap present.</strong> Both help crawlers discover and understand the site's pages.</li>
<li><strong>Server response time and compression.</strong> Slow or uncompressed responses cost crawl budget and visitor patience alike.</li>
</ul>

<h2 id="on-page-seo">Group Two: On-Page SEO</h2>
<p>Once a page is reachable, these checks look at whether it is actually written to rank.</p>
<ul>
<li><strong>Title tag and meta description</strong>, checked for presence and a sensible length.</li>
<li><strong>Heading structure.</strong> A single clear H1 is expected; no H1 or multiple H1 tags are both flagged.</li>
<li><strong>Content depth.</strong> Flags pages too thin to rank for anything.</li>
<li><strong>Image alt text.</strong> Checks whether images carry descriptive alt text.</li>
<li><strong>Mobile viewport tag.</strong> Missing viewport settings usually mean a poor mobile experience.</li>
</ul>

<h2 id="ai-search-readiness">Group Three: AI Search Readiness</h2>
<p>This is the group most audits skip. It checks what actually controls whether ChatGPT, Perplexity and Google's AI features can read and cite the page.</p>
<ul>
<li><strong>Structured data present.</strong> The audit reads the page's JSON-LD schema directly and lists which types it finds. No schema means search and AI engines are left guessing what the page is about.</li>
<li><strong>Business entity defined.</strong> Checks for an Organization-type schema (or an accepted equivalent) that names the business as an entity, which is part of what lets AI engines recognise and cite a brand.</li>
<li><strong>AI crawlers allowed.</strong> Reads robots.txt for disallow rules against GPTBot, ClaudeBot, PerplexityBot, Google-Extended, CCBot and Anthropic's crawler. A site that blocks any of these cannot be cited by the assistant behind it while the block stands.</li>
<li><strong>llms.txt.</strong> Noted if present, but it is a proposed convention, not a standard, so it never changes the score either way.</li>
<li><strong>Social sharing tags.</strong> Counts Open Graph tags; too few and shared links on LinkedIn or WhatsApp render as bare URLs.</li>
</ul>

<h2 id="scoring">How the Score Is Built</h2>
<p>Only the pass, warn and fail checks count toward the score; informational notes like the llms.txt line do not. A pass counts in full, a warning counts at half weight, and a fail counts for nothing. The result is a percentage and a grade from "Urgent attention" to "Strong".</p>

<h2 id="limits">What It Does Not Cover</h2>
<p>The audit reads what the homepage serves right now, in seconds, with no login. It is a reliable snapshot of that one page, not a full-site crawl, and some things, like genuine content quality or backlink profile, need a person or a deeper tool to judge. If you want the whole site covered, send us the report and we will take it from there.</p>

<h2 id="faq-title">FAQs</h2>
<?php },

'closing' => static function (): void { ?>
<h2 id="final-thoughts">Twenty Checks, Not a Verdict</h2>
<p>A score is a starting point, not a verdict. Fix the fails first, since they cost the most and usually the least effort. The AI search readiness group is where most sites lose points without knowing it, because nobody told them a single disallow line in robots.txt can block every AI assistant at once.</p>

<?php px_cta_main([
    'h' => 'Run the Audit, Then Talk It Through',
    'p' => 'The report is free and instant. If anything in it needs explaining, send it to us and we will walk through what to fix first.',
    'href' => '/free-seo-audit/',
    'btn' => 'Run My Free Audit',
    'cta' => 'blog-auditexplainer-run',
    'link' => ['/ai-seo/', 'See AI SEO Services', 'blog-auditexplainer-service'],
]); ?>

<?php px_author(); ?>
<?php },

];
