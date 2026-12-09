<?php
/**
 * Search update: Google's December 2026 core update (pre-announced, not yet
 * started when written). Loaded by templates/update-post.php through the
 * 'rich' key on its record in includes/data/updates.php.
 *
 * Every date and statement comes from Google's Search Status Dashboard or
 * Google Search Central (checked 9 December 2026), linked in the sentence that
 * uses it. News coverage is named where it is the source. Anything that is our
 * own reading rather than Google's words is labelled "our reading". The
 * logistics software vendor in the example is made up and labelled so.
 * Status-dependent lines read the record: when Google starts the rollout, set
 * Status "Rolling out" and the start date in the admin panel, then rewrite the
 * lede, meta, the "When will it start?" FAQ and the closing line by hand.
 * External links are nofollow and open in a new tab (ext_link).
 */

$g = [
    'incident' => 'https://status.search.google.com/incidents/AXrqxXXdtSjj3672ux7X',
    'summary' => 'https://status.search.google.com/summary',
    'history' => 'https://status.search.google.com/products/rGHU1u87FJnkP6W2GwMi/history',
    'core' => 'https://developers.google.com/search/docs/appearance/core-updates',
    'drops' => 'https://developers.google.com/search/docs/monitor-debug/debugging-search-traffic-drops',
    'helpful' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
    'ai' => 'https://developers.google.com/search/docs/appearance/ai-features',
    'ser' => 'https://www.seroundtable.com/google-december-2026-core-update-42615.html',
    'serspam' => 'https://www.seroundtable.com/google-december-2026-spam-update-42709.html',
    'serdone' => 'https://www.seroundtable.com/google-november-2026-core-update-done-42571.html',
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
    $u = $GLOBALS['UPDATES']['december-core-update-2026'] ?? [];
    $started = !empty($u['started']);
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<?php if ($started): ?>
<p class="bx-open">Google has started rolling out the December 2026 core update it announced in advance on 24 November. If your search traffic moves up or down over the next few weeks, this is the most likely reason.</p>
<?php else: ?>
<p class="bx-open">Google told site owners on 24 November 2026 that a core update is coming in December. It has not started yet. That gives you something rare: a few quiet days to record where your site stands before anything moves.</p>
<?php endif; ?>
<p>Core updates make people nervous because Google says very little about them. This one is different in one useful way: Google gave a focus, in its own words, before launch. This page separates what Google confirmed from what is only our reading of it, shows you how to take a clean baseline now, and gives you a plan for the weeks after.</p>

<div class="answer-box post-answer">
    <p class="answer-text"><?= e($u['lede'] ?? '') ?></p>
</div>

<?php ux_facts($u, [
    ['Google\'s stated focus', 'Multiple improvements to how its systems understand and rank relevant content, including for longer and more complex questions, and better personalized results for people with personalization turned on'],
    ['Announced', '24 November 2026, 7:03 a.m. Pacific time (8:33 p.m. IST)'],
    ['Official source', ext_link($g['incident'], 'Google Search Status Dashboard')],
]); ?>

<nav class="bx-toc" aria-label="In this article">
    <p class="bx-toc-h">In this article</p>
    <ol>
        <li><a href="#what-google-said">What Google has confirmed</a></li>
        <li><a href="#what-is-new">What is different this time</a></li>
        <li><a href="#our-reading">What the focus may mean for your pages</a></li>
        <li><a href="#spam-overlap">The spam update that arrived first</a></li>
        <li><a href="#timing">When it may land</a></li>
        <li><a href="#baseline">Take your baseline now</a></li>
        <li><a href="#example">A worked example</a></li>
        <li><a href="#after">After the rollout starts</a></li>
        <li><a href="#mistakes">Five mistakes to avoid</a></li>
        <li><a href="#ai-overviews">AI Overviews and AI Mode</a></li>
        <li><a href="#faq-title">FAQs</a></li>
    </ol>
</nav>

<h2 id="what-google-said">What Google Has Confirmed About the December 2026 Core Update</h2>
<p>Google posted the notice on its <?= ext_link($g['incident'], 'Search Status Dashboard') ?> on 24 November 2026 at 7:03 a.m. Pacific time. It says the update focuses on "multiple improvements to how our systems understand and rank relevant content" and adds, in brackets, "including for longer and more complex questions". It also says the update improves personalized results for people who have personalization turned on, applies to all locations and languages where Google Search is available, and is scheduled to be released in December 2026.</p>
<p>The notice links to Google's <?= ext_link($g['core'], 'guidance about core updates') ?>. That is the whole entry. It gives no start date, no length and no list of affected site types.</p>
<p>According to <?= ext_link($g['ser'], 'Search Engine Roundtable') ?>, a Google spokesperson said there was no date yet and that Google would announce it "as usual the day it starts rolling out". The same report quotes the spokesperson saying the update was not imminent. As of <?= $checked !== '' ? e($checked) : 'this page\'s last check' ?>, the dashboard shows the 24 November notice and nothing more, and the update is listed under Information, not as a rollout with a duration.</p>
<?php $table('What is confirmed and what is not', ['Question', 'Answer today', 'Where it comes from'], [
    ['Is a December core update coming?', 'Yes, scheduled for December 2026', 'Google Search Status Dashboard'],
    ['Has it started?', 'No start has been posted', 'Dashboard, checked ' . ($checked !== '' ? $checked : 'recently')],
    ['What is the focus?', 'Understanding and ranking relevant content, longer and more complex questions, personalized results', 'Google\'s own wording on the dashboard'],
    ['Where does it apply?', 'All locations and languages where Google Search is available', 'Google Search Status Dashboard'],
    ['How long will it take?', 'Not stated', 'Google has given no length'],
    ['Which sites will gain or lose?', 'Not stated', 'Google never lists winners and losers'],
], 'ux-y-table'); ?>

<h2 id="what-is-new">What Is Different This Time</h2>
<p>Three things set this announcement apart from the November one.</p>
<ul class="post-list">
    <li><strong>It was announced before it started.</strong> Google's November update appeared on the dashboard on the day it began. This one was posted on 24 November, a few weeks ahead. Search Engine Roundtable linked it to a new Google page, <?= ext_link('https://developers.google.com/search/docs/ranking/stay-informed', 'how to stay informed about ranking changes') ?>, which says Google gives notice based on the type of change when an update may cause broad ranking shifts. The outlet also suggests that UK competition rules played a part. That is its inference, not Google's statement.</li>
    <li><strong>It names a focus.</strong> November's update was described only as "a regular update designed to better surface relevant, satisfying content". This one points to how Google understands content and handles longer, more complex questions.</li>
    <li><strong>It mentions personalization.</strong> The notice says results for people with personalization turned on are being improved. That matters for how you check your results, covered below.</li>
</ul>
<p>It also arrived about an hour after Google marked the <?= ext_link($g['serdone'], 'November 2026 core update') ?> complete, so the two are separate rollouts, and the dashboard history for 2026 now reads: March, May and November core updates, with the December one still to come.</p>

<h2 id="our-reading">What the Focus May Mean for Your Pages (Our Reading)</h2>
<p>Google has not said which pages gain or lose. What follows is our reading of the stated focus, not a confirmed list. Treat it as a way to prioritise a review, not as a promise.</p>
<p><strong>"Longer and more complex questions."</strong> People now type or speak whole situations into search, such as "how do we audit freight invoices when carriers bill by dimensional weight and we ship from two warehouses". A page that only defines "freight audit" may be a weaker match than one that works through that situation. If this is the direction, the pages most likely to be tested are those that answer short, generic queries but leave the follow-up questions unanswered.</p>
<p><strong>"Understand and rank relevant content."</strong> Relevance is about how well a page fits the whole question, not how often it repeats a phrase. Pages that hold several related answers, with clear headings a reader can jump to, give Google more to match against.</p>
<p><strong>Personalization.</strong> Two people can see different results for the same search. So a screenshot from your own browser, or one rank tracker position, is not evidence of what changed for everyone. Search Console averages across many searches, which is why it is the record that counts.</p>
<p>The practical test for each important page is the same one Google's <?= ext_link($g['helpful'], 'helpful content guidance') ?> asks: does this page give a complete, original, useful answer for the person who searched, or only a thin one?</p>

<h2 id="spam-overlap">The Spam Update That Arrived First</h2>
<p>On 8 December, Google started a separate <a href="/updates/december-spam-update-2026/">December 2026 spam update</a>. Search Engine Roundtable noted that many people had expected the core update that day and got the spam update instead (<?= ext_link($g['serspam'], 'its report') ?>). They are different things: a spam update targets sites that break Google's spam policies, while a core update re-ranks pages across the web.</p>
<p>The practical risk is overlap. The spam update may run up to a week by the dashboard's wording. If the core update starts before it ends, or soon after, a movement in your traffic could come from either. That is our inference from the dates, but it is a reason to keep a written log from today. To tell them apart, the spam update guide on this site explains which patterns point to spam and which to a core re-ranking.</p>

<h2 id="timing">When It May Land</h2>
<p>Google has not said. What the record does show is how long recent core updates took.</p>
<?php ux_duration_chart('core-update-durations', 'How long recent core updates took to roll out', 'Every core update in 2025 and 2026, from start to finish, as recorded by Google. The December 2026 update has no start date yet.', [
    ['label' => 'March 2025', 'hours' => 333, 'text' => '13 days, 21 hours'],
    ['label' => 'June 2025', 'hours' => 402, 'text' => '16 days, 18 hours'],
    ['label' => 'December 2025', 'hours' => 434, 'text' => '18 days, 2 hours', 'label_on' => true],
    ['label' => 'March 2026', 'hours' => 292, 'text' => '12 days, 4 hours'],
    ['label' => 'May 2026', 'hours' => 285, 'text' => '11 days, 21 hours', 'label_on' => true],
    ['label' => 'November 2026', 'hours' => 332, 'text' => '13 days, 20 hours', 'label_on' => true],
], 21, 'Source: ' . ext_link($g['summary'], 'Google Search Status Dashboard') . ' and its ' . ext_link($g['history'], 'ranking history') . '. Durations as Google lists them.'); ?>
<p>The last six core updates took between about 12 and 18 days. If the December update takes a similar time, a start in mid-December would run into the last days of the year, and a late start could run into January. The calendar matters: year-end shutdowns, holiday buying and a quiet B2B inbox all change traffic on their own. Google's <?= ext_link($g['core'], 'guide') ?> says to wait at least a full week after the update completes before analysing your site, so a decision on what changed may not be possible until January for many sites.</p>

<h2 id="baseline">Take Your Baseline Now</h2>
<p>You cannot compare "after" with "before" if you did not record "before". The next few days are the cheapest time to do it. Do these in order.</p>
<ol class="bx-steps">
    <li><strong>Export a Search Console baseline.</strong> In Performance, choose Search results, set the dates to the last full week, and export clicks, impressions, average position and the page list. Do the same for the last 28 days.</li>
    <li><strong>Note that the spam update started on 8 December.</strong> A week ending 7 December is the last clean "before" week for both updates.</li>
    <li><strong>List your top pages by value, not only traffic.</strong> Mark the pages that bring enquiries, sales or sign-ups. A drop on those matters more than a drop on a page that never produced a lead.</li>
    <li><strong>Record last year's same weeks.</strong> Google's <?= ext_link($g['drops'], 'traffic drop guide') ?> shows how to compare periods year over year, which separates season from ranking.</li>
    <li><strong>Check Manual actions and Security issues now.</strong> If a problem already exists, you will not blame a later update for it.</li>
    <li><strong>Start a change log.</strong> Note every page you edit, with the date. Edits made mid-rollout cloud the result.</li>
    <li><strong>Review your riskiest pages for thin answers.</strong> Pick five important pages and read each as the searcher would. Where a follow-up question is obvious and unanswered, plan to add the answer, but do it after the update settles, not during it.</li>
</ol>

<aside class="bx-cta bx-cta--audit" aria-label="Free SEO audit">
    <svg class="bx-cta-art" viewBox="0 0 120 120" width="104" height="104" aria-hidden="true" focusable="false"><circle cx="60" cy="60" r="46" fill="none" stroke="#DAD5F2" stroke-width="12"/><path d="M60 14a46 46 0 1 1-40 69" fill="none" stroke="#FF3D8A" stroke-width="12" stroke-linecap="round"/><path d="M42 61l13 13 25-29" fill="none" stroke="#1D1936" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <div class="bx-cta-copy">
        <p class="bx-cta-h">Fix the Simple Problems Before the Update Lands</p>
        <p>Run the free audit on your most valuable pages now. It checks titles, headings, structured data and crawl basics, so a basic fault is never mistaken for a ranking change later.</p>
        <a class="bx-btn bx-btn--accent" href="/free-seo-audit/" data-cta="update-dec26-core-audit">Run My Free SEO Audit <span aria-hidden="true">&rarr;</span></a>
        <p class="bx-cta-note">The audit checks one URL at a time. It does not read your Search Console data.</p>
    </div>
</aside>

<h2 id="example">Example: Preparing One Page for a Question-Led Update</h2>
<p>Here is the method on one page. The business and the numbers are made up to show how the steps work.</p>
<p>A freight software vendor has a page called "What is freight audit software?" It brings in 800 clicks a month and about 12 demo requests, at an average position of 4. Search Console shows the page's real queries are mostly short, like "freight audit software", but a growing share are long, like "how to audit freight invoices with dimensional weight charges".</p>
<p>The team records the baseline before the update and then reads the page as a searcher would. It defines the term well and then stops. It never explains what dimensional weight is, how to check a carrier's bill, or what to do when the numbers do not match.</p>
<?php $table('Two ways to handle the page (illustration with made-up numbers)', ['Approach', 'What changes', 'What to expect'], [
    ['Rewrite everything now', 'The team rewrites the page in the middle of the rollout and swaps the headline for a new keyword.', 'If traffic moves, nobody can say whether the update or the rewrite caused it. The baseline is no longer a fair comparison.'],
    ['Plan now, change after the update settles', 'The team notes the missing answers, drafts the new sections and a worked invoice example, and waits for the rollout to finish and one more week to pass.', 'Any movement can be read cleanly. If the page lost ground, the drafted sections are ready to publish. If it held, the team still has a stronger page.'],
], 'ux-y-table'); ?>
<p>Neither route is a trick. The aim is to make the page the more complete answer, while keeping the evidence clean enough to learn from.</p>

<h2 id="after">After the Rollout Starts</h2>
<p>When Google posts the start, this page will be updated. From then on, follow Google's own sequence:</p>
<ol class="bx-steps">
    <li><strong>Do not judge during the rollout.</strong> Rankings move up and down while an update is spreading, so early numbers can mislead.</li>
    <li><strong>Wait for the finish on the dashboard,</strong> then wait one more full week.</li>
    <li><strong>Compare that week with your baseline week</strong> and with the same weeks last year, page by page and by search type.</li>
    <li><strong>Read clicks and impressions together.</strong> Steady impressions with falling clicks usually point to your snippet or to a new result above you, not your ranking.</li>
    <li><strong>Size the drop.</strong> Google's guide treats a slip from position 2 to 4 as small, and a fall from position 4 to 29 as one that deserves a deeper look.</li>
    <li><strong>Improve the pages that lost ground for readers,</strong> using the missing answers you already noted. See our <a href="/blog/content-refresh-checklist/">content refresh checklist</a> to decide whether a page needs a refresh, a rewrite, a merge or nothing.</li>
</ol>
<p>If you gained, note which pages gained and what they share, then do more of that. If you run an online store or a long catalogue, start with the pages that carry revenue; our <a href="/ecommerce-seo/">ecommerce SEO</a> work is built around that order.</p>

<h2 id="mistakes">Five Mistakes to Avoid</h2>
<ol class="bx-steps">
    <li><strong>Making big changes before the rollout.</strong> It destroys your baseline.</li>
    <li><strong>Trusting your own browser's results.</strong> Personalization means your view is not everyone's view.</li>
    <li><strong>Blaming the core update for a spam update.</strong> The two overlap in time. Check the pattern before choosing a fix.</li>
    <li><strong>Guessing what the update targets.</strong> Google has named a focus, not a list of losers. Anyone claiming certainty is guessing.</li>
    <li><strong>Judging over the holidays.</strong> A quiet week at year end is not a ranking verdict. Compare with last year's same dates.</li>
</ol>

<h2 id="ai-overviews">Does the Update Affect AI Overviews and AI Mode?</h2>
<p>The dashboard notice does not mention either. Google's <?= ext_link($g['ai'], 'documentation on AI features') ?> says there are no additional requirements to appear in AI Overviews or AI Mode and no special optimizations needed. A page needs to be indexed and eligible to show in Google Search with a snippet.</p>
<p>Our reading is that a focus on longer, more complex questions sits close to how people use AI answers, and that pages built to answer a whole situation clearly may serve both. That is not a Google claim. To track how often AI answers mention your brand, here is <a href="/blog/how-to-measure-ai-search-visibility/">how to measure AI search visibility</a>, and our <a href="/google-ai-overviews-seo/">AI Overviews optimization</a> service covers the rest.</p>
<?php },

'closing' => static function (): void {
    $u = $GLOBALS['UPDATES']['december-core-update-2026'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<h2 id="final-thoughts">Final Thoughts</h2>
<p>A core update is Google checking again which pages answer each search best. You cannot opt out of it, and you do not need to fear it. Use the days before it starts to record where you stand, note the questions your best pages leave unanswered, and keep your hands off them until the data is clean.</p>
<p><?= !empty($u['started']) ? 'This page was updated when Google posted the start of the rollout.' : 'We will update this page the day Google posts the start of the rollout, and again when it finishes.' ?> New updates appear on our <a href="/updates/">search updates page</a> as soon as Google announces them.</p>

<aside class="bx-cta bx-cta--main" aria-label="Start a conversation with VTurnU">
    <p class="bx-cta-h">Want a Baseline and a Plan Before It Starts?</p>
    <p>Send us your site and the pages that bring you enquiries. A senior strategist will help you record a clean baseline and tell you plainly what we see.</p>
    <div class="bx-cta-acts">
        <a class="bx-btn bx-btn--light" href="/contact-us/" data-cta="update-dec26-core-contact">Ask a Strategist <span aria-hidden="true">&rarr;</span></a>
        <a class="bx-link bx-link--light" href="/seo-services/" data-cta="update-dec26-core-seo">See Our SEO Services</a>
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
