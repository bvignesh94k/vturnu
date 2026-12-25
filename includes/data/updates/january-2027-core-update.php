<?php
/**
 * Search update: Google's January 2027 core update (pre-announced on 16
 * December 2026, not yet started when written). Loaded by
 * templates/update-post.php through the 'rich' key on its record in
 * includes/data/updates.php.
 *
 * Every date and statement comes from Google's Search Status Dashboard or
 * Google Search Central (checked 17 December 2026), linked in the sentence
 * that uses it. Anything that is our own reading rather than Google's words is
 * labelled "our reading". The HR software vendor in the example is made up and
 * labelled so. Status-dependent lines read the record: when Google starts the
 * rollout, set Status "Rolling out", the start date and days in the admin
 * panel, then rewrite the lede, meta, the "When will it start?" FAQ and the
 * closing line by hand. External links are nofollow and open in a new tab
 * (ext_link).
 */

$g = [
    'incident' => 'https://status.search.google.com/incidents/fU879N8NogSGvAqh2dqp',
    'deccore' => 'https://status.search.google.com/incidents/AXrqxXXdtSjj3672ux7X',
    'summary' => 'https://status.search.google.com/summary',
    'core' => 'https://developers.google.com/search/docs/ranking/core-updates',
    'drops' => 'https://developers.google.com/search/docs/monitor-debug/debugging-search-traffic-drops',
    'helpful' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
    'ai' => 'https://developers.google.com/search/docs/fundamentals/ai-optimization-guide',
    'stay' => 'https://developers.google.com/search/docs/ranking/stay-informed',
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
    $u = $GLOBALS['UPDATES']['january-2027-core-update'] ?? [];
    $started = !empty($u['started']);
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<?php if ($started): ?>
<p class="bx-open">Google has started rolling out the January 2027 core update it announced in advance on 16 December. If your search traffic moves up or down over the next few weeks, this is the most likely reason.</p>
<?php else: ?>
<p class="bx-open">On 16 December 2026 Google told site owners that another core update is coming, this time in January 2027. It has not started and Google has given no date. It was announced while the December core update, released on 2 December, was still rolling out. That one finished on 18 December.</p>
<?php endif; ?>
<p>Two core updates in two months make people nervous, and Google says very little about either. This page separates what Google confirmed from what is only our reading of it, shows how the January update relates to the December one, and gives you a short plan that does not involve rewriting your whole site.</p>

<div class="answer-box post-answer">
    <p class="answer-text"><?= e($u['lede'] ?? '') ?></p>
</div>

<?php ux_facts($u, [
    ['Google\'s stated focus', 'Improving how its systems evaluate content, including freshness, especially when people ask longer, more complex questions'],
    ['Pre-announced', '16 December 2026, 2:51 p.m. Pacific time (4:21 a.m. IST on 17 December)'],
    ['Official source', ext_link($g['incident'], 'Google Search Status Dashboard')],
]); ?>

<nav class="bx-toc" aria-label="In this article">
    <p class="bx-toc-h">In this article</p>
    <ol>
        <li><a href="#what-google-said">What Google has confirmed</a></li>
        <li><a href="#two-updates">Two core updates, one calendar</a></li>
        <li><a href="#our-reading">What "freshness" may mean for your pages</a></li>
        <li><a href="#prepare">What to do before it starts</a></li>
        <li><a href="#example">A worked example</a></li>
        <li><a href="#mistakes">Five mistakes to avoid</a></li>
        <li><a href="#ai-overviews">AI Overviews and AI Mode</a></li>
        <li><a href="#faq-title">FAQs</a></li>
    </ol>
</nav>

<h2 id="what-google-said">What Google Has Confirmed About the January 2027 Core Update</h2>
<p>Google posted the notice on its <?= ext_link($g['incident'], 'Search Status Dashboard') ?> on 16 December 2026 at 2:51 p.m. Pacific time. It says the update focuses on "improving how our systems evaluate content, including freshness, especially when people ask longer, more complex questions". It adds that the update applies to all locations and languages where Google Search is available, links to Google's <?= ext_link($g['core'], 'guidance about core updates') ?>, and says it is scheduled to be released in January 2027.</p>
<p>That is the whole entry. It gives no start date, no length and no list of affected site types. As of <?= $checked !== '' ? e($checked) : 'this page\'s last check' ?>, the dashboard shows the notice and nothing more.</p>
<?php $table('What is confirmed and what is not', ['Question', 'Answer today', 'Where it comes from'], [
    ['Is a January core update coming?', 'Yes, scheduled for January 2027', 'Google Search Status Dashboard'],
    ['Has it started?', $started ? 'Yes' : 'No start has been posted', 'Dashboard, checked ' . ($checked !== '' ? $checked : 'recently')],
    ['What is the focus?', 'Evaluating content, including freshness, especially for longer and more complex questions', 'Google\'s own wording on the dashboard'],
    ['Where does it apply?', 'All locations and languages where Google Search is available', 'Google Search Status Dashboard'],
    ['How long will it take?', 'Not stated', 'Google has given no length'],
    ['Which sites will gain or lose?', 'Not stated', 'Google never lists winners and losers'],
], 'ux-y-table'); ?>

<h2 id="two-updates">Two Core Updates, One Calendar</h2>
<p>The January notice appeared about six hours after Google posted that the <?= ext_link($g['deccore'], 'December 2026 core update') ?> had been released on 2 December and may take up to 3 weeks, which is about 23 December. Google marked the December rollout complete on 18 December, so the dashboard now shows this:</p>
<?php $table('Core updates around the turn of the year', ['Update', 'Dates', 'Status at last check'], [
    ['November 2026 core update', '10 November to 24 November 2026', 'Complete (13 days, 20 hours)'],
    ['December 2026 core update', 'Released 2 December 2026', 'Complete as of 18 December 2026'],
    ['January 2027 core update', 'Scheduled for January 2027', 'Announced, no start date'],
], 'ux-y-table'); ?>
<p>Google's <?= ext_link($g['core'], 'guide') ?> says to wait at least a full week after an update completes before analysing your site. The December rollout finished on 18 December, so that week runs to 25 December, which leaves only a few days before January begins. Our reading is that many sites will get little clean time between the two, so the useful habit is to log every dated change and compare by page, not by site total.</p>
<p>One more fact to plan around: Google's December release notice was posted 14 days after the release date it gives. So the January start may be visible in your data before it is posted on the dashboard. Google's page on <?= ext_link($g['stay'], 'how to stay informed about ranking changes') ?> is the place to see how it gives notice.</p>

<h2 id="our-reading">What "Freshness" May Mean for Your Pages (Our Reading)</h2>
<p>Google has not said which pages gain or lose, and it has not defined freshness in this notice. What follows is our reading, not a confirmed list. Use it to prioritise a review.</p>
<p><strong>Freshness is not "newer always wins".</strong> Some searches want recent information, such as prices, rules, software versions and events. Others want a timeless explanation, where a three-year-old page can still be the best answer. The pages most likely to be tested are the ones whose facts can go stale.</p>
<p><strong>A new date is not new content.</strong> Google's <?= ext_link($g['helpful'], 'helpful content questions') ?> ask whether you change the dates of pages to make them seem fresh when the content has not substantially changed. A page that shows a recent date but repeats old facts is the wrong response to a freshness focus.</p>
<p><strong>Longer, more complex questions again.</strong> Google repeats this phrase from the December notice. A page that works through a whole situation, with current facts, is a better match than a thin definition. Our <a href="/updates/december-core-update-2026/">December core update guide</a> covers that reading.</p>
<?php $table('Where facts go stale, and what to check', ['Page type', 'What can go stale', 'What to check'], [
    ['Pricing and plans', 'Prices, tiers, free trial terms', 'Does every number match what you charge today?'],
    ['Rules and compliance', 'Laws, deadlines, forms, rates', 'Does the page name the current rule and its date?'],
    ['Software and integrations', 'Versions, screenshots, supported tools', 'Do the steps and screens match the current product?'],
    ['Comparisons and lists', 'Features, availability, who is still in business', 'Is every item still correct and still available?'],
    ['Case studies and statistics', 'Figures, years, sources', 'Is each figure dated and its source still live?'],
    ['Evergreen how-to pages', 'Little, usually links and examples', 'Do the links work and do the examples still make sense?'],
], 'ux-y-table'); ?>

<h2 id="prepare">What to Do Before It Starts</h2>
<p>You do not need to touch every page. You need a clean record and a short list of pages that really have gone stale. Do these in order.</p>
<ol class="bx-steps">
    <li><strong>Read the December results first.</strong> That rollout finished on 18 December, and the full week Google advises ended on 25 December. Compare 19 to 25 December with 25 November to 1 December, keep your edits small, and note the date of each one.</li>
    <li><strong>Export a Search Console baseline.</strong> In Performance, choose Search results and export clicks, impressions, average position and the page list for the last full week and the last 28 days. Do it again before January starts.</li>
    <li><strong>List your top pages by value, not only traffic.</strong> Mark the pages that bring enquiries, sales or sign-ups. Against each, note the date it shows and the last time its facts really changed.</li>
    <li><strong>Mark the pages where time matters.</strong> Use the table above. Prices, rules, versions and statistics come first.</li>
    <li><strong>Fix what is truly out of date, with real changes.</strong> Update the facts, replace dead sources and say what changed. Show a "last updated" date only when something did.</li>
    <li><strong>Make the changes in small, logged batches.</strong> A change log with dates is how you tell later whether a move came from your edit or from the update.</li>
    <li><strong>Check Manual actions and Security issues.</strong> If a problem already exists, you will not blame the update for it.</li>
    <li><strong>Decide how you will read the result.</strong> Compare the first full week after the rollout with the week before it started, page by page, and with the same weeks last year. Google's <?= ext_link($g['drops'], 'traffic drop guide') ?> shows how.</li>
</ol>

<aside class="bx-cta bx-cta--audit" aria-label="Free SEO audit">
    <svg class="bx-cta-art" viewBox="0 0 120 120" width="104" height="104" aria-hidden="true" focusable="false"><circle cx="60" cy="60" r="46" fill="none" stroke="#DAD5F2" stroke-width="12"/><path d="M60 14a46 46 0 1 1-40 69" fill="none" stroke="#FF3D8A" stroke-width="12" stroke-linecap="round"/><path d="M42 61l13 13 25-29" fill="none" stroke="#1D1936" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <div class="bx-cta-copy">
        <p class="bx-cta-h">Rule Out the Simple Problems First</p>
        <p>Run the free audit on your most valuable pages. It checks titles, headings, structured data and crawl basics, so a basic fault is not mistaken for a ranking change.</p>
        <a class="bx-btn bx-btn--accent" href="/free-seo-audit/" data-cta="update-jan27-core-audit">Run My Free SEO Audit <span aria-hidden="true">&rarr;</span></a>
        <p class="bx-cta-note">The audit checks one URL at a time. It does not read your Search Console data.</p>
    </div>
</aside>

<h2 id="example">Example: Reviewing One Page for a Freshness Focus</h2>
<p>Here is the method on one page. The business and the numbers are made up to show how the steps work.</p>
<p>An HR software vendor has a page called "Payroll compliance checklist". It brings in 500 clicks a month and about 8 demo requests. The page shows a "Last updated" date from last month, but the thresholds in the checklist and two of the screenshots are from two years ago, and three of the source links no longer work.</p>
<?php $table('Two ways to handle the page (illustration with made-up numbers)', ['Approach', 'What changes', 'What to expect'], [
    ['Change the date only', 'The team edits the "Last updated" date to this week and leaves the facts alone.', 'The page looks fresh but is not. It is the practice Google\'s helpful content questions warn about, and it teaches the team nothing.'],
    ['Update the facts and say what changed', 'The team checks each threshold against the current rule, retakes the screenshots, replaces the dead sources and adds a short note saying what changed and when. It logs the edit date.', 'The page is accurate and honest. If traffic moves after the update, the log shows whether the edit came first.'],
], 'ux-y-table'); ?>
<p>The aim is not to chase the update. It is to make the page one that a reader checking it today can trust, and to keep the evidence clean enough to learn from.</p>

<h2 id="mistakes">Five Mistakes to Avoid</h2>
<ol class="bx-steps">
    <li><strong>Changing dates without changing content.</strong> It is the one shortcut Google's own questions name.</li>
    <li><strong>Refreshing every page.</strong> Review the pages where facts go stale and where the money is. Leave timeless pages alone.</li>
    <li><strong>Editing without a log.</strong> With two core updates close together, undated edits make every result unreadable.</li>
    <li><strong>Publishing more to look fresh.</strong> New thin pages do not answer complex questions. Better current answers on fewer pages do.</li>
    <li><strong>Trusting your own browser's results.</strong> Personalization means your view is not everyone's. Search Console is the record to use.</li>
</ol>

<h2 id="ai-overviews">Does the Update Affect AI Overviews and AI Mode?</h2>
<p>The dashboard notice does not mention either. Google's <?= ext_link($g['ai'], 'guide to generative AI features') ?> says these features are rooted in its core ranking systems and that SEO best practices continue to apply. A page needs to be indexed and eligible to show in Google Search with a snippet, on a site that is included in Search generative AI features in Search Console, which is the default. Our note on <a href="/updates/google-ai-search-guidance-december-2026/">Google's December AI search guidance</a> has the detail.</p>
<p>Our reading is that current, specific pages serve AI answers and ordinary results alike. That is not a Google claim. To track how often AI answers mention your brand, here is <a href="/blog/how-to-measure-ai-search-visibility/">how to measure AI search visibility</a>, and our <a href="/google-ai-overviews-seo/">AI Overviews optimization</a> service covers the rest.</p>
<?php },

'closing' => static function (): void {
    $u = $GLOBALS['UPDATES']['january-2027-core-update'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<h2 id="final-thoughts">Final Thoughts</h2>
<p>A core update is Google checking again which pages answer each search best. You cannot opt out of it, and you do not need to fear it. Use the time before it starts to find the pages whose facts have really gone stale, fix them honestly, and keep a dated record of every change.</p>
<p><?= !empty($u['started']) ? 'This page was updated when Google posted the start of the rollout.' : 'We will update this page the day Google posts the start of the rollout, and again when it finishes.' ?> New updates appear on our <a href="/updates/">search updates page</a> as soon as Google announces them.</p>

<aside class="bx-cta bx-cta--main" aria-label="Start a conversation with VTurnU">
    <p class="bx-cta-h">Want a Freshness Check on Your Key Pages?</p>
    <p>Send us your site and the pages that bring you enquiries. A senior strategist will help you find the pages that have gone stale and tell you plainly what we see.</p>
    <div class="bx-cta-acts">
        <a class="bx-btn bx-btn--light" href="/contact-us/" data-cta="update-jan27-core-contact">Ask a Strategist <span aria-hidden="true">&rarr;</span></a>
        <a class="bx-link bx-link--light" href="/seo-services/" data-cta="update-jan27-core-seo">See Our SEO Services</a>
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
