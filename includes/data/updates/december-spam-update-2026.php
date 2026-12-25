<?php
/**
 * Search update: Google's December 2026 spam update. Loaded by
 * templates/update-post.php through the 'rich' key on its record in
 * includes/data/updates.php.
 *
 * Every date and statement comes from Google's Search Status Dashboard or
 * Google Search Central (checked 17 December 2026), linked in the sentence that
 * uses it. News coverage is named where it is the source, and a coverage
 * claim that Google did not make is labelled as the outlet's. The agency
 * example is made up and labelled so. Status-dependent lines read the record:
 * when Google marks the rollout complete, set Status "Rollout complete", the
 * finish date and Last updated in the admin panel, then rewrite the lede, meta,
 * the "When will it finish?" FAQ and the closing line by hand. External links
 * are nofollow and open in a new tab (ext_link).
 */

$g = [
    'incident' => 'https://status.search.google.com/incidents/heo3hA3QQ3rnMjqxFW5z',
    'summary' => 'https://status.search.google.com/summary',
    'history' => 'https://status.search.google.com/products/rGHU1u87FJnkP6W2GwMi/history',
    'spamupd' => 'https://developers.google.com/search/docs/appearance/spam-updates',
    'policies' => 'https://developers.google.com/search/docs/essentials/spam-policies',
    'core' => 'https://developers.google.com/search/docs/ranking/core-updates',
    'ser' => 'https://www.seroundtable.com/google-december-2026-spam-update-42709.html',
    'sej' => 'https://www.searchenginejournal.com/google-announces-december-2026-spam-update/600601/',
    'corenotice' => 'https://status.search.google.com/incidents/AXrqxXXdtSjj3672ux7X',
];

$table = static function (string $caption, array $head, array $rows, string $class = ''): void {
    ?>
<div class="bx-table-wrap">
    <table class="bx-table<?= $class !== '' ? ' ' . e($class) : '' ?>" role="table">
        <caption><?= e($caption) ?></caption>
        <thead role="rowgroup"><tr role="row"><?php foreach ($head as $th): ?><th scope="col" role="columnheader"><?= e($th) ?></th><?php endforeach; ?></tr></thead>
        <tbody role="rowgroup">
            <?php foreach ($rows as $row): ?>
            <tr role="row">
                <th scope="row" role="rowheader"><?= e($row[0]) ?></th>
                <?php foreach (array_slice($row, 1) as $i => $cell): ?><td role="cell" data-label="<?= e($head[$i + 1]) ?>"><?= e($cell) ?></td><?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
    <?php
};

return [

'body' => static function () use ($g, $table): void {
    $u = $GLOBALS['UPDATES']['december-spam-update-2026'] ?? [];
    $done = ($u['status'] ?? '') === 'complete' && !empty($u['finished']);
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<?php if ($done): ?>
<p class="bx-open">Google started its December 2026 spam update on 8 December and marked it complete on <?= e(update_day($u['finished'], 'j F')) ?>. If your search traffic fell or rose in that window, this may be a reason, and what you do next depends on why. Google's December core update was rolling out at the same time, so the dates matter.</p>
<?php else: ?>
<p class="bx-open">On 8 December 2026, Google started rolling out a spam update, the fifth of the year. If your search traffic moved this week, check this before you change anything.</p>
<?php endif; ?>
<p>A spam update is not a core update, and the difference decides what you should do. Google's guidance on recovery is also more specific than most coverage suggests, and one part of it is hard to hear: for link spam, fixing things may not bring rankings back. This page explains what Google has confirmed, separates it from what outlets have added, and gives you a calm way to find out whether your site is affected.</p>

<div class="answer-box post-answer">
    <p class="answer-text"><?= e($u['lede'] ?? '') ?></p>
</div>

<?php ux_facts($u, [
    ['What Google said it targets', 'Not stated. Google points site owners to its spam policies'],
    ['Pre-announced', 'No. It appeared on the dashboard the day it began'],
    ['Official source', ext_link($g['incident'], 'Google Search Status Dashboard')],
]); ?>

<nav class="bx-toc" aria-label="In this article">
    <p class="bx-toc-h">In this article</p>
    <ol>
        <li><a href="#what-is-a-spam-update">What a spam update is</a></li>
        <li><a href="#what-google-said">What Google has confirmed</a></li>
        <li><a href="#how-long-it-took">How long it took</a></li>
        <li><a href="#spam-vs-core">Spam update, core update, manual action</a></li>
        <li><a href="#updates-in-2026">Spam updates in 2026</a></li>
        <li><a href="#recovery">What Google says about recovery</a></li>
        <li><a href="#policy-check">A policy-by-policy self-check</a></li>
        <li><a href="#example">A worked example</a></li>
        <li><a href="#plan">A 30-day plan</a></li>
        <li><a href="#mistakes">Five mistakes to avoid</a></li>
        <li><a href="#ai-overviews">AI Overviews and AI Mode</a></li>
        <li><a href="#faq-title">FAQs</a></li>
    </ol>
</nav>

<h2 id="what-is-a-spam-update">What Is a Google Spam Update?</h2>
<p>Google's <?= ext_link($g['spamupd'], 'guide to spam updates') ?> explains that Google's automated spam-detection systems run all the time, and that it sometimes makes notable improvements to how they work. When it does, it calls that a spam update. Google describes SpamBrain as its AI-based spam-prevention system.</p>
<p>Think of airport security. The scanners run every day, but now and then the airport installs better ones. Passengers who were always carrying something prohibited may now be stopped, even though the rules did not change. A spam update works like that: the rules are Google's published <?= ext_link($g['policies'], 'spam policies') ?>, and the update improves how well they are enforced.</p>
<p>Per the guide, sites that violate the policies may rank lower in results or not appear in results at all. Most sites that follow the policies will see no change from a spam update, and an ordinary traffic wobble this week is not proof you were caught.</p>

<h2 id="what-google-said">What Google Has Confirmed About the December 2026 Spam Update</h2>
<p>Google posted the entry on its <?= ext_link($g['incident'], 'Search Status Dashboard') ?>. It says that at 12:29 a.m. Pacific time on 8 December 2026 (1:59 p.m. IST) Google released the December 2026 spam update, which applies globally and to all languages, and that the rollout may take up to a week to complete. The entry links to the spam updates guide. A second line, added at 4:43 a.m. Pacific time on 9 December (6:13 p.m. IST), says the rollout was complete as of 9 December 2026. Nothing else is said.</p>
<p>Google did not name the spam types involved, did not say whether the update touches AI Overviews or AI Mode, and, according to <?= ext_link($g['ser'], 'Search Engine Roundtable') ?>, did not announce it in advance. That same report notes that the spam guidance page itself did not change, apart from a feedback link added around 1 December.</p>
<p>That is the whole announcement. If an article tells you exactly which spam this update targets, that is a guess, not a confirmed fact. For example, Search Engine Roundtable's own view is that this update does not target link spam. Google has not said so, so treat it as an opinion.</p>
<?php $table('What is confirmed and what is not', ['Question', 'Answer today', 'Where it comes from'], [
    ['When did it start?', '8 December 2026, 12:29 a.m. Pacific time', 'Google Search Status Dashboard'],
    ['Where does it apply?', 'Globally and to all languages', 'Google Search Status Dashboard'],
    ['How long did Google say it may take?', 'Up to a week', 'Google Search Status Dashboard'],
    ['How long did it take?', $done ? 'About 28 hours (1 day, 4 hours)' : 'Not finished at last check', 'Google Search Status Dashboard'],
    ['Which spam types does it target?', 'Not stated', 'Google gave no list'],
    ['Is it a link spam update?', 'Not stated', 'Google did not call it one'],
    ['Has it finished?', $done ? 'Yes, on ' . update_day($u['finished'], 'j F Y') : 'No finish posted at last check' . ($checked !== '' ? ' (' . $checked . ')' : ''), 'Google Search Status Dashboard'],
], 'ux-y-table'); ?>

<h2 id="how-long-it-took">How Long It Took: Up to a Week, Up to Two Weeks, or 28 Hours</h2>
<p>The dashboard said "up to a week". Search Engine Roundtable reported that Google's LinkedIn post for the update said "up to two weeks" and called the difference a mismatch. Search Engine Journal reported the one-week dashboard wording (<?= ext_link($g['sej'], 'its coverage') ?>).</p>
<p>The question settled itself. Google's dashboard marked the rollout complete on 9 December at 4:43 a.m. Pacific time, about 28 hours after it began, and lists the duration as 1 day, 4 hours. That is well inside both estimates. The dashboard is Google's own status record, so it is the one to rely on.</p>
<p>One caution. "Rollout complete" means Google finished releasing the change. It does not mean every effect has settled, and Google's guide describes recovery as something that can take months. Judge your own pages by comparing full weeks in Search Console, not by the day the rollout ended.</p>

<h2 id="spam-vs-core">Spam Update, Core Update and Manual Action: Which Is Which?</h2>
<p>Three different things can lower a site's visibility, and they have different fixes. Mixing them up is the most common mistake.</p>
<?php $table('Three ways your visibility can change', ['Compare', 'Spam update', 'Core update', 'Manual action'], [
    ['What it is', 'Better automated detection of spam-policy violations', 'A broad re-ranking of how pages are compared', 'A human reviewer at Google acts on your site'],
    ['What it targets', 'Sites breaking the spam policies', 'No specific sites or pages, per Google', 'A specific site that broke a policy'],
    ['How you find out', 'You see a change after the date. Nothing is sent to you', 'You see a change after the date. Nothing is sent to you', 'A message in Search Console, under Manual actions'],
    ['What to do', 'Review your site against the spam policies and fix what breaks them', 'Improve pages for readers and wait', 'Fix the issue and submit a reconsideration request'],
], 'ux-y-table'); ?>
<p>The December 2026 core update was pre-announced on 24 November. On 16 December Google's <?= ext_link($g['corenotice'], 'dashboard entry') ?> said it was released on 2 December, and Google marked it complete on 18 December (see our <a href="/updates/december-core-update-2026/">core update guide</a>). So the spam update ran inside the core update's rollout window. A traffic change between 2 December and the core update's finish could come from either, and a written log of dates is your best tool for telling them apart.</p>

<h2 id="updates-in-2026">Spam Updates in 2026</h2>
<p>This is the fifth spam update of 2026, after March, June, August and September, according to Google's <?= ext_link($g['summary'], 'Search Status Dashboard') ?> list. They were not alike: March took 19 hours and September took almost two weeks.</p>
<?php ux_duration_chart('spam-update-durations', 'How long 2026 spam updates took to roll out', 'Every spam update on the dashboard this year, from start to finish, as Google lists them.', [
    ['label' => 'March 2026', 'hours' => 20, 'text' => '19 hours, 30 minutes'],
    ['label' => 'June 2026', 'hours' => 49, 'text' => '2 days, 1 hour'],
    ['label' => 'August 2026', 'hours' => 64, 'text' => '2 days, 16 hours'],
    ['label' => 'September 2026', 'hours' => 328, 'text' => '13 days, 16 hours', 'label_on' => true],
    $done
        ? ['label' => 'December 2026', 'hours' => 28, 'text' => '1 day, 4 hours', 'label_on' => true]
        : ['label' => 'December 2026', 'hours' => 168, 'text' => 'Up to 7 days (estimate)', 'estimate' => true, 'label_on' => true],
], 14, 'Source: ' . ext_link($g['summary'], 'Google Search Status Dashboard') . ' and its ' . ext_link($g['history'], 'ranking history') . '. Durations as Google lists them.'); ?>
<p>The lesson from the chart: "up to a week" is a ceiling, not a forecast. December's update finished in about a day, and September's took almost two weeks.</p>

<h2 id="recovery">What Google Says About Recovery</h2>
<p>This is the part that matters most, and it is more precise than the headlines. Google's <?= ext_link($g['spamupd'], 'guide') ?> says three things.</p>
<ul class="post-list">
    <li><strong>Review your site against the policies.</strong> Sites that see a change after a spam update should review Google's spam policies.</li>
    <li><strong>Recovery can take months.</strong> Making changes may help a site improve "if our automated systems learn over a period of months that the site complies with our spam policies". Do not expect a fix to show in days.</li>
    <li><strong>Link spam is different.</strong> For a link spam update, Google says that making changes might not generate an improvement, because any ranking benefit the spammy links once produced is lost and cannot be regained.</li>
</ul>
<p>Search Engine Journal summarises this as two kinds of consequence: losses tied to policy violations that can improve once fixed, and a loss from link spam that does not come back. The summary is the outlet's wording, but it matches what the guide says. The practical reading: if a drop came from content or behaviour you can fix, there is a path back, though slow. If it came from links you bought or built to manipulate rankings, the lost benefit is gone, and the work is to stop relying on those links and earn real ones.</p>

<h2 id="policy-check">A Policy-by-Policy Self-Check</h2>
<p>Google's <?= ext_link($g['policies'], 'spam policies page') ?> names the practices below. Before you assume the update hit you, and before you assume it did not, run a quick honest check of each. The right column is our checklist for a normal business site, not a statement about what this update targets.</p>
<?php $table('Google\'s named spam policies and what to check on your own site', ['Policy', 'Plain meaning', 'What to check'], [
    ['Cloaking', 'Showing search engines different content from visitors', 'Compare a page as Google sees it (URL Inspection) with what a visitor sees.'],
    ['Doorway abuse', 'Many near-identical pages made to funnel to one place', 'List any city or keyword pages that differ only by a swapped name.'],
    ['Expired domain abuse', 'Buying an old domain to ride its reputation with low-value content', 'Check any domain you bought or acquired and what it now hosts.'],
    ['Hacked content', 'Content placed on your site without your permission', 'Search your site for pills, casino or loan pages; check the Security issues report.'],
    ['Hidden text and link abuse', 'Text or links placed so only search engines see them', 'Look for tiny, off-screen or same-colour text and links.'],
    ['Keyword stuffing', 'Repeating terms in ways that read unnaturally', 'Read your top pages aloud. Does any sentence sound written for a robot?'],
    ['Link spam', 'Links made mainly to manipulate rankings', 'Review paid, swapped or mass-built links, and links you add to others.'],
    ['Machine-generated traffic', 'Automated queries sent to Google', 'Check that no tool you use is scraping results at volume.'],
    ['Malicious practices', 'Software or behaviour that harms visitors', 'Check the Security issues report and your plugins and scripts.'],
    ['Misleading functionality', 'Tools or pages that promise one thing and do another', 'Read each calculator or download page. Does it deliver what the title says?'],
    ['Scaled content abuse', 'Producing many pages mainly to manipulate rankings, however they are made', 'Ask of each batch of pages: who is this for, and what does it add?'],
    ['Scraping', 'Copying others\' content with little or nothing added', 'Check for pages that mostly repeat other sites.'],
    ['Site reputation policy', 'Hosting third-party content mainly to borrow your site\'s ranking', 'Review any partner, coupon or sponsored sections on your domain.'],
    ['Sneaky redirects', 'Sending visitors somewhere other than they expected', 'Test your pages from search on a phone and on a desktop.'],
    ['Thin affiliation', 'Affiliate pages that add nothing beyond the merchant\'s own content', 'Compare each affiliate page with the product page it points to.'],
    ['User-generated spam', 'Spam posted by visitors in comments, profiles or forums', 'Clear spam from comments and member profiles, and moderate new ones.'],
], 'ux-y-table'); ?>
<p>Google's policy page also lists other practices that can lead to demotion or removal, such as legal removals and scam and fraud. If you publish AI-assisted pages, the test is the same as for any page: does it help the reader? Here is <a href="/blog/does-google-penalise-ai-content/">what Google's rules on AI content actually say</a>.</p>

<h2 id="example">Example: Sorting Out a Drop That Could Be Spam or Not</h2>
<p>Here is the method on one site. The business and the numbers are made up to show how the steps work.</p>
<p>A small B2B marketing agency sees organic clicks down 40 percent on 10 December, the day after the update finished. The owner suspects a penalty. Before changing anything, the team looks at the pattern.</p>
<?php $table('Two possible findings for the same drop (illustration with made-up numbers)', ['Finding', 'What the data shows', 'What to do'], [
    ['A pattern that points to the update', 'Only 60 city pages dropped, all built from one template with the city name swapped. The 40 guides and case studies held steady. Manual actions is empty.', 'Treat the city pages as a doorway or scaled content risk. Merge them into a few pages with real local detail, or add facts only the agency has. Expect months, not days.'],
    ['A pattern that does not point to it', 'Every page fell by about the same amount from 1 December, a week before the update. A tracking change broke the consent banner that day.', 'The cause is measurement or a technical fault, not the update. Fix the banner, recheck the numbers and leave the content alone.'],
], 'ux-y-table'); ?>
<p>The lesson is the order of work: date first, pattern second, cause third, fix last. A drop that began before 8 December cannot be this update, and because the core update rolled out from 2 to 18 December, a drop in that window has to be checked against both. A drop that hits one batch of pages tells you far more than a site-wide total.</p>

<aside class="bx-cta bx-cta--audit" aria-label="Free SEO audit">
    <svg class="bx-cta-art" viewBox="0 0 120 120" width="104" height="104" aria-hidden="true" focusable="false"><circle cx="60" cy="60" r="46" fill="none" stroke="#DAD5F2" stroke-width="12"/><path d="M60 14a46 46 0 1 1-40 69" fill="none" stroke="#FF3D8A" stroke-width="12" stroke-linecap="round"/><path d="M42 61l13 13 25-29" fill="none" stroke="#1D1936" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <div class="bx-cta-copy">
        <p class="bx-cta-h">Rule Out the Simple Problems First</p>
        <p>A traffic drop is not always an update. Run the free audit on the pages that lost traffic to check titles, headings, structured data and crawl basics.</p>
        <a class="bx-btn bx-btn--accent" href="/free-seo-audit/" data-cta="update-dec26-spam-audit">Run My Free SEO Audit <span aria-hidden="true">&rarr;</span></a>
        <p class="bx-cta-note">The audit checks one URL at a time. It does not read your Search Console data or your links.</p>
    </div>
</aside>

<h2 id="plan">A 30-Day Plan</h2>
<ol class="bx-steps">
    <li><strong>Days 1 to 3: record, do not edit.</strong> Export Search Console data for the weeks before and after 8 December. Note the date each page's traffic changed.</li>
    <li><strong>Know the dates.</strong> The spam update is complete: the <?= ext_link($g['incident'], 'dashboard entry') ?> has the completion line from 9 December. The core update is not complete, so keep both on your calendar.</li>
    <li><strong>Check the basics.</strong> Open Manual actions and Security issues in Search Console. A message there is a different problem with a different fix.</li>
    <li><strong>Find the pattern.</strong> Which pages, which template, which section fell? Compare them with the policy table above.</li>
    <li><strong>Fix real violations first.</strong> Remove hacked content, spam comments and hidden text. Merge or improve doorway and thin pages. Stop buying or swapping links.</li>
    <li><strong>Improve, do not just prune.</strong> Add first-hand detail, facts and examples to pages worth keeping. Our <a href="/blog/content-refresh-checklist/">content refresh checklist</a> helps you choose between refresh, rewrite, merge or removal.</li>
    <li><strong>Keep a change log and give it months.</strong> Google says its systems learn over a period of months. Check progress monthly, not daily.</li>
    <li><strong>Allow for the core update.</strong> It ran from 2 to 18 December, so its effects overlap with the spam update's. Wait one full week after its finish, to 25 December, before you decide what moved your traffic, and use your log to separate the two.</li>
</ol>
<p>If your pages were built at scale, our <a href="/seo-content-writing/">SEO content writing</a> work focuses on pages that earn their place, and a full <a href="/seo-services/">SEO program</a> covers the technical and link side, with real links only.</p>

<h2 id="mistakes">Five Mistakes to Avoid After a Spam Update</h2>
<ol class="bx-steps">
    <li><strong>Deleting pages in bulk.</strong> Remove what breaks a policy. Improve or merge the rest.</li>
    <li><strong>Disavowing links in a panic.</strong> A disavow file is a specialist tool. Understand where your links came from before you use one.</li>
    <li><strong>Reading a rank tracker's volatility score as your result.</strong> It shows that search results are moving, not whether your pages moved.</li>
    <li><strong>Assuming you were penalised.</strong> A manual action appears in Search Console. A spam update sends no message.</li>
    <li><strong>Expecting a quick return.</strong> Google speaks of months. Judge progress on that scale.</li>
</ol>

<h2 id="ai-overviews">Does the Update Affect AI Overviews and AI Mode?</h2>
<p>Google has not said. Its <?= ext_link('https://developers.google.com/search/docs/fundamentals/ai-optimization-guide', 'guide to generative AI features') ?> says a page must be indexed and eligible to show in Google Search with a snippet, on a site that is included in Search generative AI features in Search Console, which is the default. It also says Google's spam systems apply to these features. Our reading is that a page demoted by a spam update is a weaker candidate for AI answers too, so the same policy-clean, reader-first work applies. To track mentions of your brand in AI answers, here is <a href="/blog/how-to-measure-ai-search-visibility/">how to measure AI search visibility</a>, and our <a href="/google-ai-overviews-seo/">AI Overviews optimization</a> service covers the rest.</p>
<?php },

'closing' => static function (): void {
    $u = $GLOBALS['UPDATES']['december-spam-update-2026'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<h2 id="final-thoughts">Final Thoughts</h2>
<p>A spam update is Google getting better at enforcing rules it already published. If you follow them, you have little to fear. If a drop does appear, find the date and the pattern before you touch a page, fix what truly breaks a policy, and give the changes time.</p>
<p><?= ($u['status'] ?? '') === 'complete' ? 'This page was updated when Google confirmed the rollout was complete.' : 'We will update this page when Google confirms the rollout is complete.' ?> New updates appear on our <a href="/updates/">search updates page</a> as soon as Google announces them.</p>

<aside class="bx-cta bx-cta--main" aria-label="Start a conversation with VTurnU">
    <p class="bx-cta-h">Not Sure Whether the Spam Update Hit Your Site?</p>
    <p>Send us your site and the dates your traffic changed. A senior strategist will look at your numbers with you and tell you plainly what we see.</p>
    <div class="bx-cta-acts">
        <a class="bx-btn bx-btn--light" href="/contact-us/" data-cta="update-dec26-spam-contact">Ask a Strategist <span aria-hidden="true">&rarr;</span></a>
        <a class="bx-link bx-link--light" href="/seo-services/" data-cta="update-dec26-spam-seo">See Our SEO Services</a>
    </div>
    <ul class="bx-cta-trust">
        <li>A senior strategist replies within one working day</li>
        <li>Projects start from <?= e(min_budget()) ?></li>
        <li>Your details stay private</li>
    </ul>
</aside>

<aside class="bx-author" aria-label="About the author">
    <p class="bx-author-h">Written by the VTurnU strategy team</p>
    <p>VTurnU is a B2B digital marketing and branding agency based in Chennai, working across SEO, AI search, paid media, content and websites for clients worldwide.<?= $checked !== '' ? ' Sources for this update were checked on ' . e($checked) . '.' : '' ?> Read more <a href="/about-us/">about the team</a>, <a href="/how-we-work/">how we work</a> and <a href="/ai-policy/">how we use AI</a>.</p>
</aside>
<?php },

];
