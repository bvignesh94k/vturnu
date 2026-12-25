<?php
/**
 * Search update: the December 2026 change log. One dated line for every
 * official change we tracked from 1 to 25 December 2026 (Google ranking
 * updates, Search Console, Google's documentation, OpenAI, Anthropic,
 * Microsoft and Perplexity), the earlier items that still need action, and
 * the dates ahead. Loaded by templates/update-post.php through the 'rich' key
 * on its record in includes/data/updates.php.
 *
 * Every row restates the company's own page (checked 25 December 2026) and
 * links to it. Nothing is taken from news coverage. "What to do" is our
 * suggestion, kept to one line. To add a month, copy this file, change the
 * rows and add a record. External links are nofollow and open in a new tab
 * (ext_link).
 */

$g = [
    'dash' => 'https://status.search.google.com/summary',
    'deccore' => 'https://status.search.google.com/incidents/AXrqxXXdtSjj3672ux7X',
    'decspam' => 'https://status.search.google.com/incidents/heo3hA3QQ3rnMjqxFW5z',
    'jancore' => 'https://status.search.google.com/incidents/fU879N8NogSGvAqh2dqp',
    'gscpost' => 'https://developers.google.com/search/blog/2026/12/search-generative-ai-insights',
    'gscapi' => 'https://developers.google.com/search/blog/2026/12/search-console-api-ai-platforms',
    'aipost' => 'https://developers.google.com/search/blog/2026/12/the-ai-search-conversation',
    'docs' => 'https://developers.google.com/search/updates',
    'guide' => 'https://developers.google.com/search/docs/fundamentals/ai-optimization-guide',
    'favorites' => 'https://developers.google.com/search/docs/appearance/favorites',
    'traffic' => 'https://developers.google.com/search/docs/monitor-debug/identify-google-search-traffic',
    'ecosystem' => 'https://developers.google.com/search/docs/appearance/ecosystem-carousel',
    'stay' => 'https://developers.google.com/search/docs/ranking/stay-informed',
    'saapi' => 'https://developers.google.com/search/blog/2026/11/search-analytics-api-update',
    'kwsearch' => 'https://blog.google/products-and-platforms/products/search/discovery-updates-insights/',
    'kwimages' => 'https://blog.google/products-and-platforms/products/search/nano-banana-3-search/',
    'kwlive' => 'https://blog.google/products-and-platforms/products/search/search-live-visual-responses-gemini-4-live/',
    'oainotes' => 'https://help.openai.com/en/articles/6825453-chatgpt-release-notes',
    'oaiastra' => 'https://openai.com/index/introducing-gpt-6-3-astra',
    'oaimkt' => 'https://openai.com/index/market-beyond-your-means',
    'oaibots' => 'https://developers.openai.com/api/docs/bots',
    'oaitrain' => 'https://openai.com/index/helping-websites-express-ai-training-preferences/',
    'antnews' => 'https://www.anthropic.com/news',
    'antbots' => 'https://support.claude.com/en/articles/8896518-does-anthropic-crawl-data-from-the-web-and-how-can-site-owners-block-the-crawler',
    'antagent' => 'https://support.claude.com/en/articles/18234133-how-do-anthropic-hosted-browsers-identify-themselves-when-they-browse-the-web-on-a-user-s-behalf',
    'bingpref' => 'https://blogs.bing.com/search/2026/10/your-content-your-choice-clearer-preferences-for-training-and-grounding/',
    'bingtopics' => 'https://blogs.bing.com/webmaster/2026/10/introducing-topics-portfolio-beta-in-ai-performance/',
    'bingoff' => 'https://blogs.bing.com/search/2026/11/your-choice-turn-ai-answers-on-or-off-in-bing/',
    'pplx' => 'https://www.perplexity.ai/hub/blog/improving-perplexity-search-api',
    'draft' => 'https://datatracker.ietf.org/doc/draft-kelley-aipref-training-preference-signal/',
    'gtrain' => 'https://developers.google.com/search/blog/2026/10/ai-training-control',
];

/* A dated log: [date, what changed, what to do, source label, source URL]. */
$log = static function (string $caption, array $rows): void {
    ?>
<div class="bx-table-wrap">
    <table class="bx-table ux-y-table" role="table">
        <caption><?= e($caption) ?></caption>
        <thead role="rowgroup"><tr role="row"><th scope="col" role="columnheader">Date</th><th scope="col" role="columnheader">What changed</th><th scope="col" role="columnheader">What to do</th><th scope="col" role="columnheader">Source</th></tr></thead>
        <tbody role="rowgroup">
            <?php foreach ($rows as [$date, $what, $todo, $label, $url]): ?>
            <tr role="row">
                <th scope="row" role="rowheader"><?= e($date) ?></th>
                <td role="cell" data-label="What changed"><?= e($what) ?></td>
                <td role="cell" data-label="What to do"><?= e($todo) ?></td>
                <td role="cell" data-label="Source"><?= ext_link($url, $label) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
    <?php
};

$table = static function (string $caption, array $head, array $rows): void {
    ?>
<div class="bx-table-wrap">
    <table class="bx-table ux-y-table" role="table">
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

'body' => static function () use ($g, $log, $table): void {
    $u = $GLOBALS['UPDATES']['search-ai-change-log-december-2026'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<p class="bx-open">December 2026 was a busy month for anyone who depends on search. Google finished one core update and announced the next, Search Console began counting clicks from AI answers, and four AI companies' plans for a shared training control moved closer to their start dates.</p>
<p>This page is the log: one dated line for each official change, what it means in a sentence, and a link to the company's own page. The longer explanations are in separate notes, linked under each table.</p>

<div class="answer-box post-answer">
    <p class="answer-text"><?= e($u['lede'] ?? '') ?></p>
</div>

<?php ux_facts($u, [
    ['Period covered', '1 to 25 December 2026, plus earlier items that still need action'],
    ['Sources', 'Each company\'s own announcement, documentation or status page. No news coverage'],
    ['Longer notes', 'Search Console AI clicks, Google\'s AI search guidance and the AI training signal'],
    ['Official source', ext_link($g['docs'], 'Google Search documentation updates')],
]); ?>

<nav class="bx-toc" aria-label="In this article">
    <p class="bx-toc-h">In this article</p>
    <ol>
        <li><a href="#ranking">Google ranking updates</a></li>
        <li><a href="#search-console">Search Console</a></li>
        <li><a href="#google-docs">Google guidance and documentation</a></li>
        <li><a href="#ai-platforms">AI platforms</a></li>
        <li><a href="#earlier">Earlier changes that still matter</a></li>
        <li><a href="#ahead">Dates ahead</a></li>
        <li><a href="#this-site">What we changed on this site</a></li>
        <li><a href="#method">How we keep this log</a></li>
        <li><a href="#faq-title">FAQs</a></li>
    </ol>
</nav>

<h2 id="ranking">Google Ranking Updates</h2>
<p>Dates and times come from Google's <?= ext_link($g['dash'], 'Search Status Dashboard') ?>. As of <?= $checked !== '' ? e($checked) : 'this page\'s last check' ?> the January 2027 core update has not started.</p>
<?php $log('Google ranking updates in December 2026', [
    ['2 December', 'December 2026 core update released. Google posted the release notice on 16 December', 'Use 25 November to 1 December as your "before" week', 'Dashboard entry', $g['deccore']],
    ['8 to 9 December', 'December 2026 spam update started and finished, in about 28 hours', 'A drop that began on 8 or 9 December may be this update, not the core update', 'Dashboard entry', $g['decspam']],
    ['16 December', 'January 2027 core update pre-announced, with a focus on evaluating content, including freshness', 'Record a baseline and fix pages whose facts have gone stale', 'Dashboard entry', $g['jancore']],
    ['18 December', 'December 2026 core update complete', 'Compare 19 to 25 December with 25 November to 1 December', 'Dashboard entry', $g['deccore']],
]); ?>
<p>Our guides: the <a href="/updates/december-core-update-2026/">December 2026 core update</a>, the <a href="/updates/december-spam-update-2026/">December 2026 spam update</a> and the <a href="/updates/january-2027-core-update/">January 2027 core update</a>.</p>

<h2 id="search-console">Search Console</h2>
<?php $log('Search Console changes in December 2026', [
    ['1 December', 'Clicks and average CTR added to the generative AI performance reports. Also announced: AI query groups with impression share, reporting for platform properties, and property groups', 'Report AI clicks as a part of Web clicks, never on top of them', 'Search Central blog', $g['gscpost']],
    ['9 December', 'Generative AI data and platform properties added to the Search Console API, with data from 18 May 2026', 'Add the scope parameter to your API pulls or ask your tool\'s maker', 'Search Central blog', $g['gscapi']],
]); ?>
<p>Our guide: <a href="/updates/search-console-ai-clicks-ctr/">Search Console now shows clicks and CTR from Google's AI features</a>.</p>

<h2 id="google-docs">Google Guidance and Documentation</h2>
<p>Google lists every documentation change on one <?= ext_link($g['docs'], 'updates page') ?>. These are the December entries, in date order.</p>
<?php $log('Google guidance and documentation changes in December 2026', [
    ['1 December', 'A Search Central post on how to be heard within the AI search conversation, with five tips', 'Read the tips against your own content plan', 'Search Central blog', $g['aipost']],
    ['1 December', 'Favorites replaces preferred sources across the documentation', 'Nothing. Older preferred source buttons keep working', 'Favorites documentation', $g['favorites']],
    ['1 December', 'A URL parameter, googsrc=ai-uk, documented for clicks from AI features by UK users', 'Check that redirects and analytics keep the parameter', 'Traffic guide', $g['traffic']],
    ['2 December', 'The "AI features and your website" page removed. It redirects to the AI optimization guide', 'Update links and any text that quoted the old page', 'AI optimization guide', $g['guide']],
    ['2 December', 'Aggregator and supplier units documented as available to users in South Africa', 'For travel businesses that serve South Africa', 'Documentation updates', $g['docs']],
    ['3 December', 'The ecosystem carousel can also appear in AI Mode, for users in the European Economic Area', 'For weather, sports, finance and translation sites in that region', 'Ecosystem carousel', $g['ecosystem']],
    ['4 December', 'Favorites button gains label options and a new attribute', 'Optional, for sites that use the button', 'Favorites documentation', $g['favorites']],
    ['4 December', 'Aggregator and supplier features can also appear in AI Mode and AI Overviews', 'For travel, comparison and directory sites in the regions those features cover', 'Documentation updates', $g['docs']],
    ['7 December', 'Older guidance moved into the documentation, including the time zone format for sitemap lastmod values and a warning about curly quotes in hand-made sitemaps', 'Check that your sitemap dates use the W3C Datetime format', 'Documentation updates', $g['docs']],
    ['9 December', 'Guidance on letting Googlebot fetch video files updated for sites with explicit content', 'Only for sites that host explicit video', 'Documentation updates', $g['docs']],
    ['11 December', 'UGC Fresh Data Program eligibility clarified for forum and Q&A platforms', 'Only for forum and Q&A platforms', 'Documentation updates', $g['docs']],
]); ?>
<p>Our guide: <a href="/updates/google-ai-search-guidance-december-2026/">Google's December 2026 AI search guidance</a>.</p>

<h2 id="ai-platforms">AI Platforms</h2>
<p>These rows cover product releases and crawler pages from Google's consumer products, OpenAI, Anthropic, Microsoft and Perplexity. Most need no action from a site owner. They are here so you know what your buyers are using.</p>
<?php $log('AI platform changes in December 2026', [
    ['1 December', 'Google: a summary of its new Search tools for creators, brands and publishers', 'Read it beside the Search Central posts of the same day', 'Google blog', $g['kwsearch']],
    ['1 December', 'OpenAI: ChatGPT can find movies and showtimes, rolling out gradually in the United States, with ticket links to the provider', 'No action', 'ChatGPT release notes', $g['oainotes']],
    ['8 December', 'Google: image creation and editing in Search with its Nano Banana 3 model', 'No action', 'Google blog', $g['kwimages']],
    ['10 December', 'Google: Search Live adds visual responses to voice conversations', 'No action', 'Google blog', $g['kwlive']],
    ['11 December', 'OpenAI: GPT-6.3 Astra introduced and added to ChatGPT', 'No action', 'OpenAI', $g['oaiastra']],
    ['15 December', 'Microsoft: temporary grounding preferences opened in Bing Webmaster Tools, for sites that used NoArchive or NoCache on that date', 'If that is your site, act before 1 March 2027', 'Bing blog', $g['bingpref']],
    ['18 December', 'OpenAI: ChatGPT for Marketing, a plugin that connects ChatGPT to marketing tools', 'Optional. Review what a plugin can read before you connect it', 'OpenAI', $g['oaimkt']],
    ['21 December', 'Anthropic: Claude Opus 5.6 and Claude Sonnet 5.6 introduced', 'No action', 'Anthropic newsroom', $g['antnews']],
    ['21 December', 'Perplexity: a post on improvements to its Search API, a product for developers', 'No action', 'Perplexity blog', $g['pplx']],
    ['Checked 25 December', 'OpenAI\'s crawler page lists OAI-SearchBot, OAI-AdsBot, GPTBot and ChatGPT-User', 'Keep OAI-SearchBot allowed if you want to appear in ChatGPT search', 'OpenAI crawler page', $g['oaibots']],
    ['Checked 25 December', 'Anthropic\'s crawler page, dated 4 November 2026, lists ClaudeBot, Claude-User and Claude-SearchBot', 'Keep Claude-SearchBot and Claude-User allowed if you want to be found through Claude', 'Anthropic help page', $g['antbots']],
]); ?>
<p>Microsoft's Bing Webmaster blog published no new post in December. Its newest entry is the Topics Portfolio post of 13 October, listed below.</p>

<h2 id="earlier">Earlier Changes That Still Matter</h2>
<p>We started covering AI platform changes this month. These items from October and November are older, but each still calls for a check.</p>
<?php $log('Changes from October and November 2026 that still need a check', [
    ['13 October', 'Microsoft: Topics Portfolio (beta) in the AI Performance report of Bing Webmaster Tools. It groups grounding queries into topics and lists queries where other sites are cited and yours is not', 'Open AI Performance and look for the Topics tab. Smaller sites may not see it', 'Bing Webmaster blog', $g['bingtopics']],
    ['30 October', 'Google, OpenAI, Microsoft and Anthropic back a shared robots.txt signal for AI training preferences', 'Decide on purpose. Most B2B sites need to do nothing', 'IETF draft', $g['draft']],
    ['4 November', 'Anthropic: browsers it hosts for agent tasks identify themselves with a Claude-Agent token', 'If you filter bots, match that token and verify the published IP list', 'Anthropic help page', $g['antagent']],
    ['11 November', 'Microsoft: Bing users can turn AI answers off with a browser extension in preview, or by adding -ai to a search', 'No action. Some Bing users will see results without AI answers', 'Bing blog', $g['bingoff']],
    ['12 November', 'Google: a new page on identifying Google Search traffic in analytics and server logs', 'Check that channel rules in your analytics do not reclassify Google visits', 'Traffic guide', $g['traffic']],
    ['16 November', 'Google: the Search Analytics API gains branded query data, web multimodal data and multi-country and multi-device filters', 'Use them in dashboards that split branded from non-branded search', 'Search Central blog', $g['saapi']],
    ['24 November', 'Google: a ranking section in its documentation, including a page on how it gives notice of ranking updates', 'Read the page before the January core update', 'Stay informed page', $g['stay']],
]); ?>
<p>Our guide to the 30 October item: <a href="/updates/ai-training-signal-robots-txt/">one robots.txt signal for AI training</a>.</p>

<h2 id="ahead">Dates Ahead</h2>
<?php $table('Confirmed dates in early 2027', ['Date', 'What is due', 'Who said so'], [
    ['January 2027', 'The January 2027 core update, scheduled for release. No day has been given', 'Google Search Status Dashboard'],
    ['Early 2027', 'Google intends to support the shared AI training signal', 'Google documentation'],
    ['1 February 2027', 'Microsoft starts honoring its new AI Training and AI Grounding preferences as it crawls', 'Microsoft Bing blog'],
    ['1 March 2027', 'After this date Microsoft no longer reads NoArchive and NoCache as training or grounding preferences', 'Microsoft Bing blog'],
    ['30 September 2027', 'Microsoft\'s temporary grounding preferences expire', 'Microsoft Bing blog'],
]); ?>
<p>OpenAI has said it aims to apply the shared training signal <?= ext_link($g['oaitrain'], 'in the coming months') ?>, without a date. Google's own statement is in its <?= ext_link($g['gtrain'], 'post of 30 October') ?>.</p>

<h2 id="this-site">What We Changed on This Site</h2>
<p>A log should include our own corrections. On 25 December 2026 we made these changes to vturnu.com.</p>
<ul class="post-list">
    <li><strong>Search Console and AI clicks.</strong> Our guides, e-books and FAQs said the generative AI performance report showed impressions only. They now say it shows clicks and average CTR as well, since 1 December 2026.</li>
    <li><strong>Eligibility for AI Overviews and AI Mode.</strong> Pages that quoted Google's removed AI features page now give the wording of Google's current guide, and link to it.</li>
    <li><strong>Core and spam update guides.</strong> The November, December and January guides were rechecked against the dashboard, and their notes on AI Overviews were brought into line.</li>
    <li><strong>Four new notes.</strong> This log, and the three longer notes linked above.</li>
</ul>

<h2 id="method">How We Keep This Log</h2>
<ol class="bx-steps">
    <li><strong>Official pages only.</strong> A row needs the company's own announcement, documentation or status page. If only a news site reports something, it does not go in.</li>
    <li><strong>One line, then a link.</strong> We restate the change in plain words and send you to the source for the detail.</li>
    <li><strong>"No action" is an answer.</strong> Many releases change nothing for a site owner. We say so, so that you can stop reading.</li>
    <li><strong>Our view is labelled.</strong> The "What to do" column is our suggestion. Everything else is the company's statement.</li>
</ol>
<?php },

'closing' => static function (): void {
    $u = $GLOBALS['UPDATES']['search-ai-change-log-december-2026'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<h2 id="final-thoughts">Final Thoughts</h2>
<p>Most of December's changes ask little of a B2B site. Confirm one setting in Search Console, reread one report now that it counts clicks, and put 1 February and 1 March 2027 in the calendar if you have ever used NoArchive or NoCache. The larger event is still ahead: Google's January 2027 core update, with its stated focus on freshness.</p>
<p>We will add any further December changes to this page. New items also appear on the <a href="/updates/">search updates page</a> as soon as a company announces them.</p>

<aside class="bx-cta bx-cta--main" aria-label="Start a conversation with VTurnU">
    <p class="bx-cta-h">Want to Know Which of These Changes Touch Your Site?</p>
    <p>Send us your site. A senior strategist will tell you plainly which of the month's changes matter for you and which you can ignore.</p>
    <div class="bx-cta-acts">
        <a class="bx-btn bx-btn--light" href="/contact-us/" data-cta="update-log-dec26-contact">Ask a Strategist <span aria-hidden="true">&rarr;</span></a>
        <a class="bx-link bx-link--light" href="/free-seo-audit/" data-cta="update-log-dec26-audit">Run a Free SEO Audit</a>
    </div>
    <ul class="bx-cta-trust">
        <li>A senior strategist replies within one working day</li>
        <li>Projects start from <?= e(min_budget()) ?></li>
        <li>Your details stay private</li>
    </ul>
</aside>

<aside class="bx-author" aria-label="About the author">
    <p class="bx-author-h">Written by the VTurnU strategy team</p>
    <p>VTurnU is a B2B digital marketing and branding agency based in Chennai, working across SEO, AI search, paid media, content and websites for clients worldwide.<?= $checked !== '' ? ' Sources for this log were checked on ' . e($checked) . '.' : '' ?> Read more <a href="/about-us/">about the team</a>, <a href="/how-we-work/">how we work</a> and <a href="/ai-policy/">how we use AI</a>.</p>
</aside>
<?php },

];
