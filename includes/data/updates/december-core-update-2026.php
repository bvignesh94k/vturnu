<?php
/**
 * Search update: Google's December 2026 core update (pre-announced 24
 * November, released 2 December, posted on the dashboard 16 December). Loaded by templates/update-post.php through the
 * 'rich' key on its record in includes/data/updates.php.
 *
 * Every date and statement comes from Google's Search Status Dashboard or
 * Google Search Central (checked 18 December 2026), linked in the sentence that
 * uses it. News coverage is named where it is the source. Anything that is our
 * own reading rather than Google's words is labelled "our reading". The
 * logistics software vendor in the example is made up and labelled so.
 * Status-dependent lines read the record: when Google marks the rollout
 * complete, set Status "Rollout complete", the finish date and Last updated in
 * the admin panel, then rewrite the lede, meta, the "When will it finish?" FAQ,
 * the December bar in the duration chart and the closing line by hand.
 * External links are nofollow and open in a new tab (ext_link).
 */

$g = [
    'incident' => 'https://status.search.google.com/incidents/AXrqxXXdtSjj3672ux7X',
    'summary' => 'https://status.search.google.com/summary',
    'history' => 'https://status.search.google.com/products/rGHU1u87FJnkP6W2GwMi/history',
    'core' => 'https://developers.google.com/search/docs/ranking/core-updates',
    'drops' => 'https://developers.google.com/search/docs/monitor-debug/debugging-search-traffic-drops',
    'helpful' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
    'ai' => 'https://developers.google.com/search/docs/fundamentals/ai-optimization-guide',
    'ser' => 'https://www.seroundtable.com/google-december-2026-core-update-42615.html',
    'serspam' => 'https://www.seroundtable.com/google-december-2026-spam-update-42709.html',
    'serdone' => 'https://www.seroundtable.com/google-november-2026-core-update-done-42571.html',
    'jan' => 'https://status.search.google.com/incidents/fU879N8NogSGvAqh2dqp',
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
    $done = ($u['status'] ?? '') === 'complete' && !empty($u['finished']);
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<?php if ($done): ?>
<p class="bx-open">Google has finished rolling out the December 2026 core update it announced in advance on 24 November. If your search traffic moved over the past few weeks, this is a likely reason.</p>
<?php else: ?>
<p class="bx-open">Google has confirmed that the December 2026 core update it announced in advance on 24 November began rolling out on 2 December, and it is still going. If your search traffic has moved since then, this is a likely reason, and a spam update that ran on 8 and 9 December makes the dates matter.</p>
<?php endif; ?>
<p>Core updates make people nervous because Google says very little about them. This one is different in one useful way: Google gave a focus, in its own words, before launch. This page separates what Google confirmed from what is only our reading of it, shows you how to measure fairly now that the rollout has finished, and gives you a plan for the weeks after.</p>

<div class="answer-box post-answer">
    <p class="answer-text"><?= e($u['lede'] ?? '') ?></p>
</div>

<?php ux_facts($u, [
    ['Google\'s stated focus', 'Multiple improvements to how its systems understand and rank relevant content, including for longer and more complex questions, and better personalized results for people with personalization turned on'],
    ['Pre-announced', '24 November 2026, 7:03 a.m. Pacific time (8:33 p.m. IST)'],
    ['Release notice posted', '16 December 2026, 8:35 a.m. Pacific time (10:05 p.m. IST), saying it was released on 2 December'],
    ['Completion posted', '18 December 2026, 2:09 a.m. Pacific time (3:39 p.m. IST)'],
    ['Official source', ext_link($g['incident'], 'Google Search Status Dashboard')],
]); ?>

<nav class="bx-toc" aria-label="In this article">
    <p class="bx-toc-h">In this article</p>
    <ol>
        <li><a href="#what-google-said">What Google has confirmed</a></li>
        <li><a href="#what-is-new">What is different this time</a></li>
        <li><a href="#our-reading">What the focus may mean for your pages</a></li>
        <li><a href="#spam-overlap">The spam update that ran inside it</a></li>
        <li><a href="#timing">How long it took</a></li>
        <li><a href="#measure">Measure it fairly now it has finished</a></li>
        <li><a href="#example">A worked example</a></li>
        <li><a href="#after">What to do after the finish</a></li>
        <li><a href="#mistakes">Five mistakes to avoid</a></li>
        <li><a href="#january">Another core update is already scheduled</a></li>
        <li><a href="#ai-overviews">AI Overviews and AI Mode</a></li>
        <li><a href="#faq-title">FAQs</a></li>
    </ol>
</nav>

<h2 id="what-google-said">What Google Has Confirmed About the December 2026 Core Update</h2>
<p>Google has posted three entries on its <?= ext_link($g['incident'], 'Search Status Dashboard') ?>. The first, on 24 November 2026 at 7:03 a.m. Pacific time, pre-announced the update. It says the update focuses on "multiple improvements to how our systems understand and rank relevant content" and adds, in brackets, "including for longer and more complex questions". It also says the update improves personalized results for people who have personalization turned on, applies to all locations and languages where Google Search is available, and is scheduled to be released in December 2026.</p>
<p>The second, on 16 December at 8:35 a.m. Pacific time, says Google released the update on 2 December 2026 and that the rollout may take up to 3 weeks to complete. Both entries link to Google's <?= ext_link($g['core'], 'guidance about core updates') ?>. Neither gives a list of affected site types, and the 16 December entry does not say why it was posted two weeks after the release date.</p>
<p>According to <?= ext_link($g['ser'], 'Search Engine Roundtable') ?>, a Google spokesperson said on 24 November that there was no date yet and that Google would announce it "as usual the day it starts rolling out". The same report quotes the spokesperson saying the update was not imminent. The dashboard now gives 2 December as the release date, eight days after that notice. When we checked on 9 December, it still showed only the 24 November entry. A third entry, on 18 December at 2:09 a.m. Pacific time, says the rollout was complete as of that day.</p>
<?php $table('What is confirmed and what is not', ['Question', 'Answer today', 'Where it comes from'], [
    ['Was there a December core update?', 'Yes, released on 2 December 2026', 'Google Search Status Dashboard'],
    ['Has it finished?', $done ? 'Yes, on ' . update_day($u['finished'], 'j F Y') : 'No finish posted at last check' . ($checked !== '' ? ' (' . $checked . ')' : ''), 'Google Search Status Dashboard'],
    ['What is the focus?', 'Understanding and ranking relevant content, longer and more complex questions, personalized results', 'Google\'s own wording on the dashboard'],
    ['Where does it apply?', 'All locations and languages where Google Search is available', 'Google Search Status Dashboard'],
    ['How long did it take?', 'About 16 days from 2 December. The dashboard lists 23 days, 19 hours, counted from 24 November', 'Google Search Status Dashboard; the 16 days is our count'],
    ['Why was the release posted on 16 December?', 'Not stated', 'The dashboard entry gives no reason'],
    ['Which sites will gain or lose?', 'Not stated', 'Google never lists winners and losers'],
], 'ux-y-table'); ?>

<h2 id="what-is-new">What Is Different This Time</h2>
<p>Four things set this update apart from the November one.</p>
<ul class="post-list">
    <li><strong>It was announced before it started.</strong> Google's November update appeared on the dashboard on the day it began. This one was posted on 24 November, a week and a day ahead of its release. Search Engine Roundtable linked it to a new Google page, <?= ext_link('https://developers.google.com/search/docs/ranking/stay-informed', 'how to stay informed about ranking changes') ?>, which says Google gives notice based on the type of change when an update may cause broad ranking shifts. The outlet also suggests that UK competition rules played a part. That is its inference, not Google's statement.</li>
    <li><strong>The release notice came two weeks late.</strong> The dashboard dates the release 2 December, but the entry saying so was posted on 16 December. Until then the dashboard showed only the pre-announcement, so it gave no sign that the rollout had begun.</li>
    <li><strong>It names a focus.</strong> November's update was described only as "a regular update designed to better surface relevant, satisfying content". This one points to how Google understands content and handles longer, more complex questions.</li>
    <li><strong>It mentions personalization.</strong> The notice says results for people with personalization turned on are being improved. That matters for how you check your results, covered below.</li>
</ul>
<p>The pre-announcement also arrived about an hour after Google marked the <?= ext_link($g['serdone'], 'November 2026 core update') ?> complete, so the two are separate rollouts. The dashboard's 2026 history now lists the March, May, November and December core updates, and a January 2027 one has been pre-announced.</p>

<h2 id="our-reading">What the Focus May Mean for Your Pages (Our Reading)</h2>
<p>Google has not said which pages gain or lose. What follows is our reading of the stated focus, not a confirmed list. Treat it as a way to prioritise a review, not as a promise.</p>
<p><strong>"Longer and more complex questions."</strong> People now type or speak whole situations into search, such as "how do we audit freight invoices when carriers bill by dimensional weight and we ship from two warehouses". A page that only defines "freight audit" may be a weaker match than one that works through that situation. If this is the direction, the pages most likely to be tested are those that answer short, generic queries but leave the follow-up questions unanswered.</p>
<p><strong>"Understand and rank relevant content."</strong> Relevance is about how well a page fits the whole question, not how often it repeats a phrase. Pages that hold several related answers, with clear headings a reader can jump to, give Google more to match against.</p>
<p><strong>Personalization.</strong> Two people can see different results for the same search. So a screenshot from your own browser, or one rank tracker position, is not evidence of what changed for everyone. Search Console averages across many searches, which is why it is the record that counts.</p>
<p>The practical test for each important page is the same one Google's <?= ext_link($g['helpful'], 'helpful content guidance') ?> asks: does this page give a complete, original, useful answer for the person who searched, or only a thin one?</p>

<h2 id="spam-overlap">The Spam Update That Ran Inside It</h2>
<p>On 8 December, Google started a separate <a href="/updates/december-spam-update-2026/">December 2026 spam update</a> and marked it complete on 9 December, about 28 hours later. At the time, Search Engine Roundtable noted that many people had expected the core update that day and got the spam update instead (<?= ext_link($g['serspam'], 'its report') ?>). Google's dashboard now says the core update had already been released six days earlier.</p>
<p>They are different things: a spam update targets sites that break Google's spam policies, while a core update re-ranks pages across the web. The practical problem is the overlap. The spam update ran inside the core update's rollout window, which began on 2 December, so a traffic change in that window could come from either, or from both. That is our inference from the dates, and it is a reason to read your numbers by date and by page, not only by site total. The spam update guide on this site explains which patterns point to spam and which to a core re-ranking.</p>

<h2 id="timing">How Long It Took</h2>
<p>Google's dashboard says the rollout was complete as of 18 December 2026. It had estimated up to 3 weeks. Counted from the 2 December release date, the rollout took about 16 days. The dashboard's <?= ext_link($g['summary'], 'history table') ?> lists 23 days, 19 hours, which counts from the 24 November pre-announcement, so use 2 to 18 December when you read your own data. Here is how that compares with recent core updates.</p>
<?php ux_duration_chart('core-update-durations', 'How long recent core updates took to roll out', 'Every core update in 2025 and 2026, from start to finish. The December 2026 bar is our count from Google\'s 2 December release date.', [
    ['label' => 'March 2025', 'hours' => 333, 'text' => '13 days, 21 hours'],
    ['label' => 'June 2025', 'hours' => 402, 'text' => '16 days, 18 hours'],
    ['label' => 'December 2025', 'hours' => 434, 'text' => '18 days, 2 hours', 'label_on' => true],
    ['label' => 'March 2026', 'hours' => 292, 'text' => '12 days, 4 hours'],
    ['label' => 'May 2026', 'hours' => 285, 'text' => '11 days, 21 hours', 'label_on' => true],
    ['label' => 'November 2026', 'hours' => 332, 'text' => '13 days, 20 hours'],
    ['label' => 'December 2026', 'hours' => 384, 'text' => 'About 16 days', 'label_on' => true],
], 24, 'Source: ' . ext_link($g['summary'], 'Google Search Status Dashboard') . ' and its ' . ext_link($g['history'], 'ranking history') . '. Durations as Google lists them, except December 2026: Google lists 23 days, 19 hours from its 24 November notice, and the bar counts from the 2 December release.'); ?>
<p>The last six core updates before this one took between about 12 and 18 days, so about 16 days sits inside that range. The calendar matters too: year-end shutdowns, holiday buying and a quiet B2B inbox all change traffic on their own. Google's <?= ext_link($g['core'], 'guide') ?> says to wait at least a full week after the update completes before analysing your site. That week is 19 to 25 December. It includes Christmas, so check the same dates last year, and look again in early January if your market shuts down for the holidays.</p>

<h2 id="measure">Measure It Fairly Now It Has Finished</h2>
<p>There was no quiet window to record a baseline, because the rollout began two weeks before Google said so. You can still build a fair comparison, because Search Console keeps 16 months of data. Do these in order.</p>
<ol class="bx-steps">
    <li><strong>Pick your "before" week: 25 November to 1 December.</strong> It is the full week after Google marked the November core update complete on 24 November, and the last full week before 2 December. It includes Thanksgiving, Black Friday and Cyber Monday, so compare it with the same dates last year as well.</li>
    <li><strong>Export it from Search Console.</strong> In Performance, choose Search results, set those dates, and export clicks, impressions, average position and the page list. Export the last 28 days too.</li>
    <li><strong>Mark the dates that could move your numbers.</strong> 2 December (core update released), 8 and 9 December (spam update), 16 December (Google posts the release notice) and 18 December (core update complete).</li>
    <li><strong>List your top pages by value, not only traffic.</strong> Mark the pages that bring enquiries, sales or sign-ups. A drop on those matters more than a drop on a page that never produced a lead.</li>
    <li><strong>Record last year's same weeks.</strong> Google's <?= ext_link($g['drops'], 'traffic drop guide') ?> shows how to compare periods year over year, which separates season from ranking.</li>
    <li><strong>Check Manual actions and Security issues now.</strong> If a problem already exists, you will not blame the update for it.</li>
    <li><strong>Start a change log.</strong> Note every page you edit, with the date. Undated edits cloud the result.</li>
    <li><strong>Review your riskiest pages for thin answers.</strong> Pick five important pages and read each as the searcher would. Where a follow-up question is obvious and unanswered, plan to add the answer, but do it after you have read the comparison.</li>
</ol>

<?php ux_window('measure-window', $u, [
    ['2026-11-27', 'Black Friday'],
    ['2026-12-08', 'Spam update starts'],
    ['2026-12-09', 'Spam update complete'],
    ['2026-12-16', 'Google posts the release notice'],
    ['2026-12-18', 'Core update complete'],
    ['2026-12-25', 'Christmas Day'],
], 'Dates from Google\'s Search Status Dashboard and its core update advice: wait at least a full week after the rollout completes, then compare that week with a week before it started.'); ?>

<aside class="bx-cta bx-cta--audit" aria-label="Free SEO audit">
    <svg class="bx-cta-art" viewBox="0 0 120 120" width="104" height="104" aria-hidden="true" focusable="false"><circle cx="60" cy="60" r="46" fill="none" stroke="#DAD5F2" stroke-width="12"/><path d="M60 14a46 46 0 1 1-40 69" fill="none" stroke="#FF3D8A" stroke-width="12" stroke-linecap="round"/><path d="M42 61l13 13 25-29" fill="none" stroke="#1D1936" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <div class="bx-cta-copy">
        <p class="bx-cta-h">Rule Out the Simple Problems First</p>
        <p>Run the free audit on your most valuable pages now. It checks titles, headings, structured data and crawl basics, so a basic fault is not mistaken for a ranking change.</p>
        <a class="bx-btn bx-btn--accent" href="/free-seo-audit/" data-cta="update-dec26-core-audit">Run My Free SEO Audit <span aria-hidden="true">&rarr;</span></a>
        <p class="bx-cta-note">The audit checks one URL at a time. It does not read your Search Console data.</p>
    </div>
</aside>

<h2 id="example">Example: Preparing One Page for a Question-Led Update</h2>
<p>Here is the method on one page. The business and the numbers are made up to show how the steps work.</p>
<p>A freight software vendor has a page called "What is freight audit software?" It brings in 800 clicks a month and about 12 demo requests, at an average position of 4. Search Console shows the page's real queries are mostly short, like "freight audit software", but a growing share are long, like "how to audit freight invoices with dimensional weight charges".</p>
<p>The team exports the 25 November to 1 December week as its baseline and then reads the page as a searcher would. It defines the term well and then stops. It never explains what dimensional weight is, how to check a carrier's bill, or what to do when the numbers do not match.</p>
<?php $table('Two ways to handle the page (illustration with made-up numbers)', ['Approach', 'What changes', 'What to expect'], [
    ['Rewrite everything now', 'The team rewrites the page before the week after the finish is over and swaps the headline for a new keyword.', 'If traffic moves, nobody can say whether the update or the rewrite caused it. The baseline is no longer a fair comparison.'],
    ['Plan now, change after the update settles', 'The team notes the missing answers, drafts the new sections and a worked invoice example, and waits until one full week has passed since the finish.', 'Any movement can be read cleanly. If the page lost ground, the drafted sections are ready to publish. If it held, the team still has a stronger page.'],
], 'ux-y-table'); ?>
<p>Neither route is a trick. The aim is to make the page the more complete answer, while keeping the evidence clean enough to learn from.</p>

<h2 id="after">What to Do After the Finish</h2>
<p>Google posted the finish on 18 December. From here, follow this order:</p>
<ol class="bx-steps">
    <li><strong>Do not judge from rollout days.</strong> Rankings move up and down while an update is spreading, so numbers from 2 to 18 December can mislead.</li>
    <li><strong>Wait one full week after the finish,</strong> which means 19 to 25 December.</li>
    <li><strong>Compare that week with your baseline week</strong> and with the same weeks last year, page by page and by search type.</li>
    <li><strong>Read clicks and impressions together.</strong> Steady impressions with falling clicks usually point to your snippet or to a new result above you, not your ranking.</li>
    <li><strong>Size the drop.</strong> Google's guide treats a slip from position 2 to 4 as small, and a fall from position 4 to 29 as one that deserves a deeper look.</li>
    <li><strong>Improve the pages that lost ground for readers,</strong> using the missing answers you already noted. See our <a href="/blog/content-refresh-checklist/">content refresh checklist</a> to decide whether a page needs a refresh, a rewrite, a merge or nothing.</li>
</ol>
<p>If you gained, note which pages gained and what they share, then do more of that. If you run an online store or a long catalogue, start with the pages that carry revenue; our <a href="/ecommerce-seo/">ecommerce SEO</a> work is built around that order.</p>

<h2 id="mistakes">Five Mistakes to Avoid</h2>
<ol class="bx-steps">
    <li><strong>Making big changes before the week after the finish is over.</strong> It clouds the comparison.</li>
    <li><strong>Trusting your own browser's results.</strong> Personalization means your view is not everyone's view.</li>
    <li><strong>Blaming one update for both.</strong> The core update and the spam update overlapped on 8 and 9 December. Check dates and patterns before choosing a fix.</li>
    <li><strong>Guessing what the update targets.</strong> Google has named a focus, not a list of losers. Anyone claiming certainty is guessing.</li>
    <li><strong>Judging over the holidays.</strong> A quiet week at year end is not a ranking verdict. Compare with last year's same dates.</li>
</ol>

<h2 id="january">Another Core Update Is Already Scheduled</h2>
<p>On 16 December 2026, about six hours after the release notice for this update, Google pre-announced a <a href="/updates/january-2027-core-update/">January 2027 core update</a> on the same dashboard (<?= ext_link($g['jan'], 'Google\'s notice') ?>). Google says it focuses on improving how its systems evaluate content, including freshness, especially when people ask longer, more complex questions. It applies to all locations and languages and is scheduled to be released in January 2027. Google gave no start date and no length.</p>
<p>Our reading is that this leaves a short gap. The December rollout finished on 18 December, so the full week Google advises runs to 25 December. That leaves only a short stretch before the January update could begin. A page change made in that gap will be hard to credit to either update, so keep your edits small and dated, and keep the change log going. We cover each confirmed update on our <a href="/updates/">search updates page</a>.</p>

<h2 id="ai-overviews">Does the Update Affect AI Overviews and AI Mode?</h2>
<p>The dashboard notice does not mention either. Google's <?= ext_link($g['ai'], 'guide to generative AI features') ?> says these features are rooted in its core ranking systems and that SEO best practices continue to apply. A page needs to be indexed and eligible to show in Google Search with a snippet, on a site that is included in Search generative AI features in Search Console, which is the default. Our note on <a href="/updates/google-ai-search-guidance-december-2026/">Google's December AI search guidance</a> has the detail.</p>
<p>Our reading is that a focus on longer, more complex questions sits close to how people use AI answers, and that pages built to answer a whole situation clearly may serve both. That is not a Google claim. To track how often AI answers mention your brand, here is <a href="/blog/how-to-measure-ai-search-visibility/">how to measure AI search visibility</a>, and our <a href="/google-ai-overviews-seo/">AI Overviews optimization</a> service covers the rest.</p>
<?php },

'closing' => static function (): void {
    $u = $GLOBALS['UPDATES']['december-core-update-2026'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<h2 id="final-thoughts">Final Thoughts</h2>
<p>A core update is Google checking again which pages answer each search best. You cannot opt out of it, and you do not need to fear it. Record where you stood before 2 December, let the week of 19 to 25 December pass, and then change only what the comparison and your readers show needs changing.</p>
<p><?= ($u['status'] ?? '') === 'complete' ? 'This page was updated when Google confirmed the rollout was complete.' : 'We will update this page when Google posts that the rollout is complete.' ?> New updates appear on our <a href="/updates/">search updates page</a> as soon as Google announces them.</p>

<aside class="bx-cta bx-cta--main" aria-label="Start a conversation with VTurnU">
    <p class="bx-cta-h">Want Help Reading Your Numbers Now It Has Ended?</p>
    <p>Send us your site and the dates your traffic changed. A senior strategist will help you read the numbers and tell you plainly what we see.</p>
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
