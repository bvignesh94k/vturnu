<?php
/**
 * Original research: what 98 business directories gave one B2B agency.
 * Loaded by templates/blog-post.php through the 'rich' key.
 *
 * Every figure comes from our own submission records for vturnu.com,
 * kept between 7 November and 17 December 2026: which directory, the date,
 * the outcome, and, where we loaded the live profile logged out, the link
 * attribute we saw in the HTML. Prices and entry rules for the sites we
 * ruled out were read on each site on the date named in the sentence.
 * No figure is an estimate and none comes from a third-party tool.
 * "We" is VTurnU; the subject of the test is our own company profile.
 */

$s = [
    'spam'     => 'https://developers.google.com/search/docs/essentials/spam-policies',
    'outbound' => 'https://developers.google.com/search/docs/crawling-indexing/qualify-outbound-links',
];

return [

'body' => static function () use ($s): void { ?>
<p class="bx-open">Between 7 November and 17 December 2026 we evaluated 98 business directories for one B2B company: our own. We ruled out 21 before submitting, submitted to 61, and recorded every outcome. This is what a directory listing is actually worth in 2026, measured instead of assumed.</p>
<p>Directory submissions are the first task on most visibility checklists, and the least examined. The advice is usually a list of 50 names and the word "free". Nobody says what happens after you submit: how many approve you, how many quietly want money, what kind of link you get, and whether any of it moves a ranking. So we logged all of it for our own brand and counted.</p>

<?php px_answer('business-directory-test-98-sites'); ?>

<h2 id="method">The Method, So You Can Check It</h2>
<p>One company profile, the same facts everywhere: name, address, services, founding year, team size. One operator submitting by hand. Every directory got a row in a sheet with the date, the route, the outcome and the live URL once one existed. Where a public profile went live, we loaded it logged out and read the link markup in the HTML, not in a tool. The dataset covers 98 directories: 21 ruled out before submitting, 61 submitted with a recorded outcome, and 16 still queued at the time of writing.</p>

<h2 id="results">The Headline Numbers</h2>
<?php px_table('Outcomes of 98 directory evaluations, 7 Nov to 17 Dec 2026', ['Outcome', 'Count', 'Share of the 98'], [
    ['Approved and live', '45', '46%'],
    ['Submitted, still in review', '14', '14%'],
    ['Revealed a mandatory fee only after sign-up', '2', '2%'],
    ['Ruled out before submitting (fee, restriction or poor fit)', '21', '21%'],
    ['Queued, not yet attempted', '16', '16%'],
]); ?>
<p>Two numbers stand out. First, approval is the norm, not the exception: of the 61 directories we actually submitted to, 45 had approved the profile within the window, a 74% approval rate, most within days. Moderation exists, but for a real company with consistent facts it is rarely a wall.</p>
<p>Second, "free" shrinks on contact. One in five directories that present themselves as places to get listed turned out to charge, restrict entry to certified partners, or serve one country only. Examples from our log: one charges a US$750 one-time verification fee before a profile becomes public (checked 8 November 2026), one network sells agency membership at US$580 to US$2,980 a year (checked 7 November 2026), and one analytics marketplace lists only partners on its paid plan (its help centre, checked 7 November 2026). Two more revealed the fee only after account creation.</p>

<h2 id="links">What Kind of Link You Actually Get</h2>
<p>We could verify the link markup on a sample of live profiles by loading them logged out. The pattern was consistent with what most SEOs suspect and few check: the default is a nofollow link. One marketplace adds <code>rel="nofollow"</code> to every outbound website link and also marks the whole profile page noindex, so the profile exists for the platform's own visitors but is invisible to search engines. A smaller number of directories give a followed link; in our sample these were newer, human-reviewed directories, and one of them grants the followed link only after the business verifies ownership.</p>
<p>That matches how Google asks platforms to behave. Links a platform cannot vouch for are supposed to carry <a href="<?= e($s['outbound']) ?>">a qualifying rel attribute</a>, and buying placements that pass ranking credit is <a href="<?= e($s['spam']) ?>">link spam under Google's spam policies</a>. A directory that sells followed links as a feature is advertising a policy violation, and we dropped every one that did.</p>

<h2 id="worth">So Are Listings Worth Doing At All?</h2>
<p>Yes, but not for the reason the checklists give. If the goal is Domain Rating or ranking power, 45 live listings will disappoint: most of their links pass no credit by design. The real returns are different:</p>
<ul>
<li><strong>Entity corroboration.</strong> Forty-five independent pages now agree on our name, location, services and founding year. Search engines and AI assistants cross-check exactly these facts when they decide whether a brand is real and what it does.</li>
<li><strong>Retrieval surface for AI answers.</strong> Assistants answering "agencies in Chennai" or "B2B SEO companies" pull from directory and review pages far more often than from any agency's own site. Being absent from those pages means being absent from the answer. We measured this effect for a client in <a href="/case-studies/firstchoice-used-auto-parts/">the FirstChoice case study</a>, where structured, corroborated pages earned 10.7K citations in Bing and Copilot answers in one month.</li>
<li><strong>A review home base.</strong> Two or three platforms where real clients can leave verifiable reviews matter more than forty empty profiles.</li>
</ul>

<h2 id="playbook">The Playbook We Would Give a Client</h2>
<ol>
<li>Write one canonical fact sheet first: name, address, description in three lengths, services, founding year. Inconsistent facts are worse than missing listings.</li>
<li>Check the price page and a live profile from the directory before creating an account. That one habit would have saved us 23 dead ends out of 98.</li>
<li>Expect nofollow and judge the directory on its own audience, its moderation and whether its pages rank for anything.</li>
<li>Never buy a followed link, a "verification" that is really a fee for link equity, or a review. The savings in risk outweigh the gains every time.</li>
<li>Add every live profile to the sameAs list in your Organization schema, so the corroboration is machine-readable.</li>
</ol>

<?php },

'closing' => static function (): void { ?>
<h2 id="final-thoughts">The Honest Summary</h2>
<p>A directory programme in 2026 is entity work, not link building. Run it once, run it carefully, keep the facts identical everywhere, and measure it by whether your brand starts appearing, correctly described, in the pages and answers your buyers actually read. That is what our 98 rows of data say, and every row is checkable.</p>

<?php px_cta_main([
    'h' => 'Want Your Brand Corroborated Where AI Assistants Look?',
    'p' => 'We run this exact process for clients: one fact sheet, qualified directories only, machine-readable schema, and measurement that shows what changed.',
    'btn' => 'Get an AI Visibility Audit',
    'cta' => 'blog-directories-contact',
    'link' => ['/ai-seo/', 'See AI SEO Services', 'blog-directories-service'],
]); ?>

<?php px_author(); ?>
<?php },

];
