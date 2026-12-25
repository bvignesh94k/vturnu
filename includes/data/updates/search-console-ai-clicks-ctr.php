<?php
/**
 * Search update: Search Console's generative AI reporting changes of
 * 1 December 2026 (clicks and CTR, AI query groups and impression share,
 * platform properties, property groups) and the API release of 9 December
 * 2026. Loaded by templates/update-post.php through the 'rich' key on its
 * record in includes/data/updates.php.
 *
 * Every statement comes from the Google Search Central blog, Google's Search
 * documentation, Search Console Help or Analytics Help (checked 25 December
 * 2026), linked in the sentence that uses it. Anything that is our own reading
 * is labelled "our reading". The freight forwarder in the example is made up
 * and labelled so. External links are nofollow and open in a new tab
 * (ext_link).
 */

$g = [
    'post' => 'https://developers.google.com/search/blog/2026/12/search-generative-ai-insights',
    'api' => 'https://developers.google.com/search/blog/2026/12/search-console-api-ai-platforms',
    'june' => 'https://developers.google.com/search/blog/2026/06/gen-ai-performance-reports',
    'help' => 'https://support.google.com/webmasters/answer/16984139',
    'insights' => 'https://support.google.com/webmasters/answer/16308503',
    'groups' => 'https://support.google.com/webmasters/answer/18965102',
    'platform' => 'https://support.google.com/webmasters/answer/17148418',
    'control' => 'https://support.google.com/webmasters/answer/16908024',
    'guide' => 'https://developers.google.com/search/docs/fundamentals/ai-optimization-guide',
    'traffic' => 'https://developers.google.com/search/docs/monitor-debug/identify-google-search-traffic',
    'ga4' => 'https://support.google.com/analytics/answer/9756891',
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
    $u = $GLOBALS['UPDATES']['search-console-ai-clicks-ctr'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<p class="bx-open">On 1 December 2026 Google changed what Search Console tells you about AI Overviews and AI Mode. The generative AI performance report used to show impressions only. It now shows clicks and average click-through rate (CTR) as well.</p>
<p>Three more additions came with it, and on 9 December the same data reached the Search Console API. This page lists what Google confirmed, what it left out and what a B2B team should check this week. Older pages on this site that said the report had no clicks were corrected on 25 December 2026.</p>

<div class="answer-box post-answer">
    <p class="answer-text"><?= e($u['lede'] ?? '') ?></p>
</div>

<?php ux_facts($u, [
    ['Announced', '1 December 2026 (Search Console) and 9 December 2026 (API)'],
    ['What it adds', 'Clicks and average CTR in the generative AI performance reports, AI query groups with impression share, reporting for platform properties, and property groups'],
    ['Still not included', 'Individual queries and average position'],
    ['Official source', ext_link($g['post'], 'Google Search Central blog')],
]); ?>

<nav class="bx-toc" aria-label="In this article">
    <p class="bx-toc-h">In this article</p>
    <ol>
        <li><a href="#what-changed">What Google changed on 1 December</a></li>
        <li><a href="#api">The API release of 9 December</a></li>
        <li><a href="#confirmed">What is confirmed and what is not</a></li>
        <li><a href="#counted">How the numbers are counted</a></li>
        <li><a href="#our-reading">How to read the new numbers</a></li>
        <li><a href="#check">What to check this week</a></li>
        <li><a href="#example">A worked example</a></li>
        <li><a href="#mistakes">Five mistakes to avoid</a></li>
        <li><a href="#analytics">What about Google Analytics?</a></li>
        <li><a href="#faq-title">FAQs</a></li>
    </ol>
</nav>

<h2 id="what-changed">What Google Changed on 1 December 2026</h2>
<p>Google's <?= ext_link($g['post'], 'Search Central post of 1 December') ?> lists four Search Console updates. The report itself is not new: Google <?= ext_link($g['june'], 'announced the generative AI performance reports') ?> in June 2026, and its help page says they reached all properties worldwide by 31 August 2026. What is new is what the reports contain.</p>
<?php $table('The four Search Console changes of 1 December 2026', ['Change', 'What it gives you', 'Availability, in Google\'s words'], [
    ['Clicks and CTR in the generative AI performance reports', 'Total clicks, total impressions and average CTR for links to your site in AI Overviews and AI Mode, with a separate report for Discover', 'Added on 1 December to both reports'],
    ['AI query groups and impression share', 'A Generative AI features card in the Insights report. It groups similar searches into top, trending up and trending down, with impressions and an impression share range for each group', 'Rolling out gradually, to a global subset of properties first'],
    ['Generative AI reporting for platform properties', 'The same reports for your verified YouTube, Instagram, TikTok and X properties', 'From 1 December for verified platform properties'],
    ['Property groups', 'One overview of clicks and impressions across your website and your platform properties, with a section for generative AI features', 'Created automatically, rolling out gradually to an initial subset of users'],
], 'ux-y-table'); ?>
<p><strong>Impression share</strong> is the new term to learn. Google defines it as the percentage of generative AI responses for a query group that included at least one link to your property. It is shown as one of five ranges, from 0 to 20 percent up to 80 to 100 percent, and only for query groups with more than 100 impressions.</p>
<p><strong>Why groups and not queries?</strong> Google says AI searches are longer, more conversational and often one of a kind, so it cannot show individual queries within its privacy standards. Grouping similar searches is its answer. The <?= ext_link($g['insights'], 'Insights report help page') ?> describes the card.</p>
<p><strong>Property groups</strong> are built by Search Console itself. Google's <?= ext_link($g['groups'], 'help page') ?> says a group appears at the top of the property selector when an account has at least two related verified properties, including at least one <?= ext_link($g['platform'], 'platform property') ?>. In this first release the groups are created automatically.</p>

<h2 id="api">The API Release of 9 December 2026</h2>
<p>Eight days later Google <?= ext_link($g['api'], 'brought the same data to the Search Console API') ?>. The Search Analytics API has a new optional <code>scope</code> parameter. Set to <code>generativeAi</code>, it returns clicks, impressions and CTR from generative AI features for the Web text-based, Web multimodal and Discover search types.</p>
<p>Three details matter for reporting. Google says historical data goes back to 18 May 2026. Existing integrations keep working without changes. And, as in Search Console itself, average position and query-level breakdowns are not included. Platform properties can now be queried through the API too, and Google says they will be included in the bulk data export to BigQuery.</p>

<h2 id="confirmed">What Is Confirmed and What Is Not</h2>
<?php $table('Search Console and AI features: confirmed and not confirmed', ['Question', 'Answer today', 'Where it comes from'], [
    ['Does the AI report show clicks?', 'Yes, with average CTR, since 1 December 2026', 'Search Central blog, 1 December'],
    ['Does it show the queries?', 'No. Query groups appear in the Insights report, for a subset of properties first', 'Search Central blog, 1 December'],
    ['Does it show average position?', 'No', 'Search Central blog, 9 December'],
    ['Does it separate AI Overviews from AI Mode?', 'Not stated. The report\'s dimensions are pages, countries, dates and devices', 'Search Console Help'],
    ['Does it cover the Gemini app?', 'No. Google says non-Search products are not included', 'Search Console Help'],
    ['How far back does the data go?', 'The API returns data from 18 May 2026', 'Search Central blog, 9 December'],
    ['Are AI clicks extra to my Web clicks?', 'No. The report includes data from the Web search type of the Performance report', 'Search Console Help'],
], 'ux-y-table'); ?>
<p>The last row is the one that changes monthly reports. As of <?= $checked !== '' ? e($checked) : 'this page\'s last check' ?>, Google's <?= ext_link($g['help'], 'help page for the report') ?> says it includes data from the Web search type in the Performance report. So the AI report is a closer look at part of your search traffic, not a new source to add on top.</p>

<h2 id="counted">How the Numbers Are Counted</h2>
<p>The <?= ext_link($g['help'], 'help page') ?> gives the definitions. An impression is counted each time links to your site are shown to a user in a generative AI feature on Google Search. A click is counted when a user clicks through to your site from one. CTR is clicks divided by impressions.</p>
<ul class="post-list">
    <li><strong>The chart counts by property.</strong> If two links from the same site appear in one AI result, the chart counts a single impression. The table counts by page when you group by page, so the two totals can differ.</li>
    <li><strong>Dates are in Pacific Time.</strong> The newest data is preliminary and can change for a few hours.</li>
    <li><strong>Labs experiments are left out.</strong> Google says the report does not include experiments in Search Labs.</li>
    <li><strong>No report at all?</strong> Google says that usually means the property has not had enough impressions in AI features, or the site has been excluded with the <?= ext_link($g['control'], 'Search generative AI control') ?>.</li>
</ul>

<h2 id="our-reading">How to Read the New Numbers (Our Reading)</h2>
<p>Everything in this section is our reading, not a Google statement. Use it to decide what to look at first.</p>
<p><strong>The report has moved from visibility to traffic.</strong> Until December we told readers this report could not show clicks, and that Google's AI clicks were hidden inside the Web total. That is no longer true, and it removes a common excuse for not reporting AI search at all.</p>
<p><strong>A low CTR is not a fault by itself.</strong> A page can be shown as a supporting link many times because it backs up a fact, while the reader gets what they need from the answer. Compare each page with its own history and with your other pages. Do not compare it with the CTR of an ordinary result.</p>
<p><strong>Impression share is a direction, not a rank.</strong> It is a range, for a group of queries that Google built. Use it to spot topics where you are rarely linked, then go and read those answers yourself.</p>
<p><strong>There is no benchmark.</strong> Google has published no figure for a good AI CTR, and we give none. A number from one site says little about another.</p>

<h2 id="check">What to Check This Week</h2>
<ol class="bx-steps">
    <li><strong>Open the generative AI performance report.</strong> In Search Console, turn on Total clicks and Average CTR above the chart.</li>
    <li><strong>Export a baseline.</strong> Save the pages table for the last 28 days and for the longest range the report offers. Google says API data goes back to 18 May 2026.</li>
    <li><strong>Read CTR page by page.</strong> List the pages that are shown often and clicked rarely, and the pages with a high CTR. Google's <?= ext_link($g['guide'], 'guide to generative AI features') ?> suggests studying the high ones for lessons you can reuse.</li>
    <li><strong>Look for the new Insights card.</strong> If the Generative AI features card is missing, your property is not in the first group. Check again in January.</li>
    <li><strong>Confirm your site is still included.</strong> In Settings, the Search generative AI control should show the default. Google says an excluded site gets no impressions or traffic from these features.</li>
    <li><strong>Change your monthly report.</strong> Show AI clicks and impressions as a breakdown of Web search, never as a total added on top.</li>
    <li><strong>Update your API pulls.</strong> If you report through the API or a dashboard tool, add the <code>scope</code> parameter, or ask your tool's maker when it will.</li>
    <li><strong>Keep the UK parameter.</strong> Google now adds <code>googsrc=ai-uk</code> to links that UK users click in its AI features. Check that your redirects and analytics do not strip it.</li>
</ol>

<aside class="bx-cta bx-cta--audit" aria-label="Free SEO audit">
    <svg class="bx-cta-art" viewBox="0 0 120 120" width="104" height="104" aria-hidden="true" focusable="false"><circle cx="60" cy="60" r="46" fill="none" stroke="#DAD5F2" stroke-width="12"/><path d="M60 14a46 46 0 1 1-40 69" fill="none" stroke="#FF3D8A" stroke-width="12" stroke-linecap="round"/><path d="M42 61l13 13 25-29" fill="none" stroke="#1D1936" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <div class="bx-cta-copy">
        <p class="bx-cta-h">Check the Page Behind a Weak Number</p>
        <p>Run the free audit on a page that is shown often and clicked rarely. It checks titles, headings, structured data and crawl basics, so a simple fault is not mistaken for an AI search problem.</p>
        <a class="bx-btn bx-btn--accent" href="/free-seo-audit/" data-cta="update-gsc-ai-audit">Run My Free SEO Audit <span aria-hidden="true">&rarr;</span></a>
        <p class="bx-cta-note">The audit checks one URL at a time. It does not read your Search Console data.</p>
    </div>
</aside>

<h2 id="example">Example: Reading Four Pages in the New Report</h2>
<p>Here is the method on one site. The business and every number are made up to show how the steps work.</p>
<p>A freight forwarder exports the pages table from the generative AI performance report for 28 days. Four pages stand out.</p>
<?php $table('Four pages in the AI report (illustration with made-up numbers)', ['Page', 'AI impressions', 'AI clicks', 'CTR', 'What the team does'], [
    ['Incoterms explained', '18,000', '90', '0.5%', 'Leaves the content alone. It is shown often to support definitions. The team adds one clear link to the quote page.'],
    ['Air freight vs sea freight cost calculator', '2,400', '168', '7.0%', 'Asks why. The page offers something an answer cannot, so the team plans a second tool.'],
    ['Customs clearance checklist for first-time importers', '6,000', '60', '1.0%', 'Checks every step is current and adds the two follow-up questions buyers ask on calls.'],
    ['Request a quote', '40', '6', '15.0%', 'Nothing. Forty impressions are too few to judge.'],
], 'ux-y-table'); ?>
<p>The team does not add these 324 clicks to its Web total, because they are already in it. In the monthly report they appear as one line under search: clicks that came through Google's AI features.</p>

<h2 id="mistakes">Five Mistakes to Avoid</h2>
<ol class="bx-steps">
    <li><strong>Adding AI clicks to Web clicks.</strong> They are the same clicks. Adding them counts each one twice.</li>
    <li><strong>Judging AI CTR against ordinary results.</strong> The two are shown in different ways and for different reasons.</li>
    <li><strong>Reading impression share as market share.</strong> It describes how often you were linked for a group of searches, not who buys.</li>
    <li><strong>Waiting for query data.</strong> Google has said why it does not show individual queries. Plan around groups.</li>
    <li><strong>Calling this figure "AI traffic".</strong> It covers Google Search only. It leaves out the Gemini app, ChatGPT, Copilot and every other assistant.</li>
</ol>

<h2 id="analytics">What About Google Analytics?</h2>
<p>Google Analytics has an AI Assistant channel, but its <?= ext_link($g['ga4'], 'channel definitions') ?> say it excludes Google's AI Overviews and AI Mode. Those visits arrive with a Google referrer, so analytics tools usually count them as organic search. So Search Console is the place to count clicks from Google's own AI features, and Analytics is the place to count visits from assistants such as ChatGPT.</p>
<p>There is one exception, for one country. Google's guide to <?= ext_link($g['traffic'], 'identifying Google Search traffic') ?> says that when users in the United Kingdom click a link in a Search generative AI feature, Google adds <code>googsrc=ai-uk</code> to the URL. Google says this is only part of your AI traffic, and that analytics figures will not match Search Console one to one.</p>
<p>For the full method, read <a href="/blog/how-to-measure-ai-search-visibility/">how to measure AI search visibility</a> and what each number proves in <a href="/blog/ai-citations-vs-website-traffic/">AI citations vs website traffic</a>. For Google's wider advice from the same week, see our note on <a href="/updates/google-ai-search-guidance-december-2026/">Google's December AI search guidance</a>.</p>
<?php },

'closing' => static function (): void {
    $u = $GLOBALS['UPDATES']['search-console-ai-clicks-ctr'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<h2 id="final-thoughts">Final Thoughts</h2>
<p>Until December, the honest answer to "how many visits do Google's AI answers send us?" was that Search Console did not say. Since 1 December 2026 it does, for clicks and CTR, though still not for queries or position. Use the number for what it is: a part of your search traffic that you can now see by page.</p>
<p>We will update this page when the Insights card and property groups reach all properties, or when Google adds queries or position. Every dated change is in our <a href="/updates/search-ai-change-log-december-2026/">December 2026 change log</a>, and new items appear on the <a href="/updates/">search updates page</a>.</p>

<aside class="bx-cta bx-cta--main" aria-label="Start a conversation with VTurnU">
    <p class="bx-cta-h">Want Your AI Search Numbers Read Properly?</p>
    <p>Send us your site and what your reports show today. A senior strategist will tell you plainly what the new Search Console data says about your pages.</p>
    <div class="bx-cta-acts">
        <a class="bx-btn bx-btn--light" href="/contact-us/" data-cta="update-gsc-ai-contact">Ask a Strategist <span aria-hidden="true">&rarr;</span></a>
        <a class="bx-link bx-link--light" href="/google-ai-overviews-seo/" data-cta="update-gsc-ai-aio">See AI Overviews Optimization</a>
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
