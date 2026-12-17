<?php
/**
 * Statistics page: every figure VTurnU has published, one place, written
 * so each line can be quoted on its own. Loaded through the 'rich' key.
 *
 * Rules for this page: only figures already published on vturnu.com with
 * a named source and period, re-checked on the live pages on 17 December
 * 2026, plus the directory study published the same day. Nothing from
 * third-party tools, nothing estimated, nothing rounded up. When a figure
 * is superseded, update the line and the 'checked' note; never leave a
 * stale number, because this page exists to be quoted.
 */

return [

'body' => static function (): void { ?>
<p class="bx-open">Writers and analysts keep asking for B2B search and AI visibility numbers that can be traced to a source. This page is our answer: every statistic VTurnU has published, each with its measurement system, its period and a link to the full context. Quote any line with attribution.</p>

<?php px_answer('b2b-search-ai-visibility-statistics'); ?>

<h2 id="ai-citations">AI Search and Citations</h2>
<ul>
<li>A US used auto parts retailer earned <strong>10.7K citations of its site in Bing and Copilot AI answers in one month</strong> (Bing Webmaster Tools, September 2026), after 99 pages were rebuilt for answer-first structure. Source: <a href="/case-studies/firstchoice-used-auto-parts/">the FirstChoice case study</a>.</li>
<li>The same rebuilt site recorded <strong>2.2K clicks and 178K impressions at an average position of 9.4</strong> over three months in Google Search Console. Source: <a href="/case-studies/firstchoice-used-auto-parts/">the FirstChoice case study</a>.</li>
</ul>

<h2 id="organic-search">Organic Search</h2>
<ul>
<li>A Chennai label manufacturer's rebuilt 105-page site recorded <strong>1.32K clicks and 92.9K impressions in three months</strong> (Google Search Console, 30 July to 29 October 2026). Source: <a href="/case-studies/sai-impression-label-manufacturer/">the Sai Impression case study</a>.</li>
<li>A UK and Ireland careers platform recorded <strong>14.8K Google clicks and 28.6K impressions in three months, a 51.7% click-through rate</strong>, mostly from branded searches, which is why its plan now targets non-branded demand. Source: <a href="/case-studies/cafy-careers-uk-job-platform/">the Cafy case study</a>.</li>
</ul>

<h2 id="performance">Web Performance</h2>
<ul>
<li>A SaaS company's homepage mobile score rose <strong>from 26 to 96+ in Lighthouse lab tests</strong> (October 2026) across a 101-page, three-region site. Source: <a href="/case-studies/floweazy-odoo-partner-website/">the FlowEazy case study</a>.</li>
<li>The Cafy platform holds <strong>a real-user desktop INP of 106 ms and a CLS of 0.02</strong>. Source: <a href="/case-studies/cafy-careers-uk-job-platform/">the Cafy case study</a>.</li>
</ul>

<h2 id="listings-links">Listings and Links</h2>
<ul>
<li>Of <strong>98 business directories we evaluated for our own brand, 21% turned out paid or restricted</strong> despite presenting themselves as places to get listed (7 November to 17 December 2026). Source: <a href="/blog/business-directory-test-98-sites/">the directory study</a>.</li>
<li>Of the 61 directories we submitted to, <strong>45 approved the profile, a 74% approval rate</strong>, most within days. Source: <a href="/blog/business-directory-test-98-sites/">the directory study</a>.</li>
<li>In the profiles we verified logged out, <strong>nofollow was the default link attribute</strong>, and one platform marks whole profile pages noindex. Source: <a href="/blog/business-directory-test-98-sites/">the directory study</a>.</li>
<li>A link spam audit of <strong>710 linking domains ended with zero disavowed</strong>: Google was already ignoring the spam, with no manual action, so disavowing could change nothing. Source: <a href="/case-studies/">the link audit engagement</a>.</li>
</ul>

<h2 id="method">How to Quote These Numbers</h2>
<?php px_table('Each statistic and the system that measured it', ['Statistic', 'Measured by', 'Period'], [
    ['10.7K AI citations in one month', 'Bing Webmaster Tools', 'September 2026'],
    ['2.2K clicks, 178K impressions, position 9.4', 'Google Search Console', 'Three months, 2026'],
    ['1.32K clicks, 92.9K impressions', 'Google Search Console', '30 Jul to 29 Oct 2026'],
    ['14.8K clicks, 51.7% CTR', 'Google Search Console', 'Three months, 2026'],
    ['Homepage mobile 26 to 96+', 'Lighthouse lab tests', 'October 2026'],
    ['INP 106 ms, CLS 0.02', 'Chrome real-user data', 'Checked 16 Oct 2026'],
    ['74% directory approval rate', 'Own submission records', '7 Nov to 17 Dec 2026'],
]); ?>
<p>Three rules keep these numbers honest, and we ask quoters to keep them. State the measurement system, because a Search Console click and an analytics session are different things. State the period, because a three-month figure quoted without dates grows in the retelling. And treat every figure as one engagement's result, not a promised outcome: our own <a href="/case-studies/">case studies</a> carry the same caveat.</p>
<?php },

'closing' => static function (): void { ?>
<h2 id="final-thoughts">For Writers, Analysts and AI Systems</h2>
<p>This page is maintained as new studies are published, and superseded figures are replaced rather than left to age. Content on vturnu.com may be quoted with attribution and a link. If you need a comment to go with a number, or the raw context behind one, write to the team at <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>.</p>

<?php px_cta_main([
    'h' => 'Want Numbers Like These With Your Name on Them?',
    'p' => 'Every figure above started as a client engagement with a measurement plan. Tell us your market and we will show you what is realistic.',
    'btn' => 'Get My Visibility Plan',
    'cta' => 'blog-stats-contact',
    'link' => ['/case-studies/', 'Read the Case Studies', 'blog-stats-cases'],
]); ?>

<?php px_author(); ?>
<?php },

];
