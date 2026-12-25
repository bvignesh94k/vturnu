<?php
/**
 * Search update: Google's AI search guidance of early December 2026. The
 * Search Central post "How to be heard within the AI search conversation"
 * (1 December), the removal of the "AI features and your website" page in
 * favour of the AI optimization guide (2 December), Favorites, and the
 * Search generative AI control. Loaded by templates/update-post.php through
 * the 'rich' key on its record in includes/data/updates.php.
 *
 * Every statement comes from the Google Search Central blog, Google's Search
 * documentation or Search Console Help (checked 25 December 2026), linked in
 * the sentence that uses it. Anything that is our own reading is labelled
 * "our reading". The adhesives maker in the example is made up and labelled
 * so. External links are nofollow and open in a new tab (ext_link).
 */

$g = [
    'post' => 'https://developers.google.com/search/blog/2026/12/the-ai-search-conversation',
    'guide' => 'https://developers.google.com/search/docs/fundamentals/ai-optimization-guide',
    'updates' => 'https://developers.google.com/search/updates',
    'control' => 'https://support.google.com/webmasters/answer/16908024',
    'controls' => 'https://developers.google.com/search/docs/fundamentals/gen-ai-controls',
    'favorites' => 'https://developers.google.com/search/docs/appearance/favorites',
    'traffic' => 'https://developers.google.com/search/docs/monitor-debug/identify-google-search-traffic',
    'scaled' => 'https://developers.google.com/search/docs/essentials/spam-policies#scaled-content',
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
    $u = $GLOBALS['UPDATES']['google-ai-search-guidance-december-2026'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<p class="bx-open">In the first days of December 2026 Google rewrote its public advice on AI search. It published a long post on being heard in AI answers, removed its old "AI features and your website" page, and made one guide the home for everything.</p>
<p>Most of the advice is familiar. Three things are new in substance: the eligibility wording, a list of things Google says you can ignore, and a feature called Favorites. This page sets out each one with Google's sources, and says what we changed on our own pages as a result.</p>

<div class="answer-box post-answer">
    <p class="answer-text"><?= e($u['lede'] ?? '') ?></p>
</div>

<?php ux_facts($u, [
    ['Published', '1 December 2026 (blog post) and 2 December 2026 (documentation)'],
    ['Main message', 'Google\'s generative AI features are built on its core ranking systems, so its SEO guidance remains valid'],
    ['New to check', 'The Search generative AI control in Search Console must leave your site included, which is the default'],
    ['Official source', ext_link($g['post'], 'Google Search Central blog')],
]); ?>

<nav class="bx-toc" aria-label="In this article">
    <p class="bx-toc-h">In this article</p>
    <ol>
        <li><a href="#published">What Google published</a></li>
        <li><a href="#eligibility">Eligibility: what the guide says now</a></li>
        <li><a href="#ignore">What Google says you can ignore</a></li>
        <li><a href="#five-tips">Google's five tips</a></li>
        <li><a href="#favorites">Favorites</a></li>
        <li><a href="#our-reading">What it means for a B2B site</a></li>
        <li><a href="#check">What to check this week</a></li>
        <li><a href="#example">A worked example</a></li>
        <li><a href="#mistakes">Five mistakes to avoid</a></li>
        <li><a href="#other-engines">ChatGPT, Copilot and other engines</a></li>
        <li><a href="#faq-title">FAQs</a></li>
    </ol>
</nav>

<h2 id="published">What Google Published</h2>
<p>The changes arrived over four days. Google's <?= ext_link($g['updates'], 'documentation updates page') ?> lists each one with its date.</p>
<?php $table('Google\'s AI search guidance, 1 to 4 December 2026', ['Date', 'What Google published', 'Where'], [
    ['1 December', 'A post on how to be heard within the AI search conversation, with five tips', 'Search Central blog'],
    ['1 December', 'Favorites replaces preferred sources across the documentation', 'Documentation updates'],
    ['1 December', 'A URL parameter, googsrc=ai-uk, that marks clicks from AI features by users in the United Kingdom', 'Documentation updates'],
    ['2 December', 'The "AI features and your website" page is removed and redirects to the AI optimization guide', 'Documentation updates'],
    ['3 and 4 December', 'The ecosystem carousel, aggregator feature and supplier feature are documented as able to appear in AI Mode', 'Documentation updates'],
], 'ux-y-table'); ?>
<p>Google gave a plain reason for removing the old page: it was mostly outdated and repeated the guide. The <?= ext_link($g['guide'], 'guide to optimizing for generative AI features') ?> now carries a section on controls, links to Google's pages on attribution, and a section on measuring with Search Console.</p>
<p>The <?= ext_link($g['post'], 'blog post') ?> opens with the point Google has made all year. Its AI features are built on its core Search ranking and quality systems, so the SEO guidance it has given over the years remains valid. It also notes that nobody agrees on a name for this work, listing AEO, GEO, SEO and AI SEO.</p>

<h2 id="eligibility">Eligibility: What the Guide Says Now</h2>
<p>This is the change that made several of our own sentences out of date. Our pages quoted Google's AI features page as saying there were no additional requirements to appear in AI Overviews or AI Mode. That page is gone, and the guide words it differently.</p>
<?php $table('Appearing in AI Overviews and AI Mode: what we wrote before and what the guide says now', ['Point', 'What our pages said until now', 'What Google\'s guide says now'], [
    ['Page requirement', 'Indexed and eligible to be shown in Google Search with a snippet', 'The same: indexed and eligible to be shown in Google Search with a snippet'],
    ['Site requirement', 'Not mentioned', 'The site must be included in Search generative AI features in Search Console'],
    ['Special optimization', 'No additional requirements or special optimizations, citing the page Google has now removed', 'SEO best practices continue to be relevant, with a list of things you do not need to do'],
    ['Where it is written', 'The "AI features and your website" page', 'The guide to optimizing for generative AI features. The old address redirects to it'],
], 'ux-y-table'); ?>
<p>The site requirement refers to the <?= ext_link($g['control'], 'Search generative AI control') ?> in Search Console settings. Its help page says inclusion is the default for all properties, and that the control reached all websites worldwide by 31 August 2026. So nothing is needed unless someone has changed the setting.</p>
<p>If a site is excluded, Google says its links and content will not appear in Search generative AI features and it will receive no traffic or impressions from them. A change generally takes a few days to apply. Google adds that the control does not affect AI training and is not a ranking or inclusion signal for other parts of Search. Its page on <?= ext_link($g['controls'], 'generative AI controls') ?> compares every control side by side.</p>
<p>The guide also repeats a caution that applies to all of Search: meeting every requirement does not guarantee that Google will crawl, index or show a page.</p>

<h2 id="ignore">What Google Says You Can Ignore</h2>
<p>The guide has a section on what you do not need to do for Google Search. As of <?= $checked !== '' ? e($checked) : 'this page\'s last check' ?> it lists five things.</p>
<ul class="post-list">
    <li><strong>LLMS.txt files and other special markup.</strong> Google says you do not need new machine-readable files, AI text files, markup or Markdown to appear in Google Search, and that Google Search ignores them. Keeping one for other systems neither harms nor helps.</li>
    <li><strong>Chunking content.</strong> There is no requirement to break pages into small pieces. Google says there is no ideal page length.</li>
    <li><strong>Rewriting content for AI systems.</strong> Google says its systems understand synonyms and general meaning, so you do not need every variation of a phrase.</li>
    <li><strong>Seeking inauthentic mentions.</strong> Google says this is not as helpful as it might seem, because its ranking systems favour quality and other systems block spam.</li>
    <li><strong>Overfocusing on structured data.</strong> It is not required for generative AI search and there is no special schema.org markup to add. Google still recommends it for rich results.</li>
</ul>
<p>One more warning sits earlier in the guide. Creating separate pages for every variation of a search, mainly to influence rankings or AI responses, breaks Google's <?= ext_link($g['scaled'], 'scaled content abuse policy') ?>.</p>

<h2 id="five-tips">Google's Five Tips for the AI Search Conversation</h2>
<p>The 1 December post gives five tips. The first two columns below summarise Google. The third column is our reading of how a B2B company can act on each.</p>
<?php $table('Google\'s five tips, and a B2B way to act on each', ['Tip', 'What Google suggests', 'A B2B way to act (our reading)'], [
    ['Show unique expertise or experience', 'Create non-commodity content, and use the new query groups in Search Console to find gaps', 'Publish what only you know: test results, real costs, lead times and failure cases'],
    ['Use multimodal searches', 'Add high-quality images and video beside the text', 'Photograph real products, parts and screens, and caption them plainly'],
    ['Participate on platforms', 'Share first-hand on social and video platforms, and add them to Search Console as platform properties', 'If you publish on YouTube, verify the channel so its AI data sits beside your website\'s'],
    ['Take part in conversations', 'Join discussions about your field in an appropriate and authentic way', 'Answer questions under your own name. Never pay for praise that is not disclosed'],
    ['Build connections', 'Offer a Favorites button, claim a Search profile and look at Connected Apps', 'Add the button only if readers return to you often. Claim the profile either way'],
], 'ux-y-table'); ?>
<p>Google supports the tips with its own figures. It says the average AI Mode search is three times the length of a traditional query, and that one in five AI Mode searches worldwide use voice, images or documents. Both figures are Google's, linked from its post.</p>

<h2 id="favorites">Favorites: The One New Feature</h2>
<p>Google has merged preferred sources in Search and follows in Discover into one feature called <?= ext_link($g['favorites'], 'Favorites') ?>. When a user adds a site to their favorites, Google says its content is more likely to appear in Top Stories, and more likely to appear as a supporting link in AI Mode and AI Overviews, marked with a "Favorite" badge, for that user.</p>
<ul class="post-list">
    <li><strong>Who is eligible.</strong> Only domain-level and subdomain-level sites. A subdirectory such as a /blog/ folder is not.</li>
    <li><strong>The button.</strong> On 4 December Google added label options and a new button attribute. Buttons built with the older preferred source attribute keep working with no code change.</li>
    <li><strong>The same control applies.</strong> To show as a favorite inside AI features, the site must be included in Search generative AI features.</li>
</ul>
<p>Google says "more likely" and gives no figure for the effect. It applies to people who chose your site, so it rewards an audience you already have.</p>

<h2 id="our-reading">What It Means for a B2B Site (Our Reading)</h2>
<p>Everything in this section is our reading, not a Google statement.</p>
<p><strong>The work changes little. The wording you can quote changes a lot.</strong> If someone tells you Google's AI answers need a special file, special markup or pages rewritten in chunks, Google's own guide now says otherwise in plain terms.</p>
<p><strong>The inclusion control is a real requirement with a safe default.</strong> Check it once and note the date. It matters most in companies where several people have Search Console access.</p>
<p><strong>LLMS.txt is a choice, not a ranking factor.</strong> We keep an llms.txt file on this site for other systems, and our free audit lists it as a note without a score. Google's statement that it neither harms nor helps in Google Search matches that.</p>
<p><strong>"Non-commodity" is the useful test.</strong> Before you publish, ask whether any competitor could have written the same page from public knowledge. If so, add what only you have.</p>

<h2 id="check">What to Check This Week</h2>
<ol class="bx-steps">
    <li><strong>Open the Search generative AI control.</strong> In Search Console settings, confirm your site is included. If the property inherits from a parent, check the parent too.</li>
    <li><strong>Look for snippet limits set by accident.</strong> Google says <code>nosnippet</code> and <code>max-snippet</code> can stop content being used as a direct input for AI Overviews and AI Mode. Search your templates for them.</li>
    <li><strong>Replace links to the old AI features page.</strong> It redirects, but reports and internal documents should point to the guide.</li>
    <li><strong>Stop work that exists only for Google's AI.</strong> Special files, chunk rewrites and pages for every phrasing. Keep structured data for rich results.</li>
    <li><strong>Pick one important page and make it non-commodity.</strong> Add first-hand data, a photo of the real thing or a worked cost.</li>
    <li><strong>Decide on Favorites.</strong> Add the button if you publish often and readers come back. Skip it if your site is mostly service pages.</li>
    <li><strong>Start counting AI clicks.</strong> Search Console now reports them. Our note on <a href="/updates/search-console-ai-clicks-ctr/">clicks and CTR in the AI report</a> explains how.</li>
    <li><strong>Keep the UK parameter.</strong> Google's <?= ext_link($g['traffic'], 'traffic guide') ?> says <code>googsrc=ai-uk</code> is added to links that UK users click in AI features. Make sure redirects do not strip it.</li>
</ol>

<aside class="bx-cta bx-cta--audit" aria-label="Free SEO audit">
    <svg class="bx-cta-art" viewBox="0 0 120 120" width="104" height="104" aria-hidden="true" focusable="false"><circle cx="60" cy="60" r="46" fill="none" stroke="#DAD5F2" stroke-width="12"/><path d="M60 14a46 46 0 1 1-40 69" fill="none" stroke="#FF3D8A" stroke-width="12" stroke-linecap="round"/><path d="M42 61l13 13 25-29" fill="none" stroke="#1D1936" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <div class="bx-cta-copy">
        <p class="bx-cta-h">Check the Basics Google Still Asks For</p>
        <p>Google's guide says the technical basics of SEO are how its AI systems reach your pages. Run the free audit on a key page to check indexing signals, titles, headings and structured data.</p>
        <a class="bx-btn bx-btn--accent" href="/free-seo-audit/" data-cta="update-ai-guidance-audit">Run My Free SEO Audit <span aria-hidden="true">&rarr;</span></a>
        <p class="bx-cta-note">The audit checks one URL at a time. It does not read your Search Console settings.</p>
    </div>
</aside>

<h2 id="example">Example: Turning a Commodity Page Into a Non-Commodity One</h2>
<p>Here is the idea on one page. The business and the details are made up to show how it works.</p>
<p>An industrial adhesives maker has a page titled "What is epoxy adhesive?". It defines the term, lists general uses and ends with a contact form. Any supplier could have written it.</p>
<?php $table('Two versions of the same topic (made-up illustration)', ['Version', 'What is on the page', 'Why it differs'], [
    ['Commodity', 'A definition, a list of general uses and a paragraph on benefits, all available on many other sites', 'It restates common knowledge. Nothing on it could only have come from this company'],
    ['Non-commodity', 'The company\'s own shear test of six epoxies on oily steel at 5 degrees Celsius, with photos of the failed joints, the method and what it recommends for cold workshops', 'It reports first-hand testing with evidence. A buyer with that exact problem learns something new'],
], 'ux-y-table'); ?>
<p>The second page costs more to make. That is the point of Google's distinction: content anyone could produce is the kind it calls commodity.</p>

<h2 id="mistakes">Five Mistakes to Avoid</h2>
<ol class="bx-steps">
    <li><strong>Paying for "AI hacks".</strong> Google's guide lists the common ones as things to ignore for Google Search.</li>
    <li><strong>Publishing a page for every phrasing of a question.</strong> Google names this as scaled content abuse when it is done to influence rankings or AI responses.</li>
    <li><strong>Removing structured data.</strong> Not required for AI features is not the same as useless. It still supports rich results.</li>
    <li><strong>Excluding the site from AI features without measuring first.</strong> Read the clicks and impressions you would give up before you change the control.</li>
    <li><strong>Buying undisclosed mentions.</strong> Google's post calls that inauthentic, and says its spam systems apply to AI features too.</li>
</ol>

<h2 id="other-engines">Does This Apply to ChatGPT, Copilot and Other Engines?</h2>
<p>No. Google's guide covers Google Search only, and it says so when it tells you what to ignore "for Google Search". Other engines use their own crawlers and publish their own rules.</p>
<p>To see which AI crawlers can reach your pages, use our free <a href="/ai-crawler-checker/">AI crawler checker</a> and read the <a href="/blog/ai-crawler-access-problems/">six access checks</a>. For the new shared control over AI training, see <a href="/updates/ai-training-signal-robots-txt/">the AI training signal for robots.txt</a>. Our <a href="/google-ai-overviews-seo/">AI Overviews optimization</a> service covers the Google side.</p>
<?php },

'closing' => static function (): void {
    $u = $GLOBALS['UPDATES']['google-ai-search-guidance-december-2026'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<h2 id="final-thoughts">Final Thoughts</h2>
<p>Google's December guidance removes more work than it adds. One setting to confirm, one feature to consider, and a clear list of things that do not matter for Google Search. What is left is the difficult part that was always there: saying something on your pages that only your company can say, and keeping it accurate.</p>
<p>We corrected our own articles on 25 December 2026 where they quoted the removed page. Every dated change is in our <a href="/updates/search-ai-change-log-december-2026/">December 2026 change log</a>, and new items appear on the <a href="/updates/">search updates page</a>.</p>

<aside class="bx-cta bx-cta--main" aria-label="Start a conversation with VTurnU">
    <p class="bx-cta-h">Want a Plain Review of Your AI Search Setup?</p>
    <p>Send us your site. A senior strategist will check the control, your key pages and what Search Console now shows, and tell you plainly what we see.</p>
    <div class="bx-cta-acts">
        <a class="bx-btn bx-btn--light" href="/contact-us/" data-cta="update-ai-guidance-contact">Ask a Strategist <span aria-hidden="true">&rarr;</span></a>
        <a class="bx-link bx-link--light" href="/google-ai-overviews-seo/" data-cta="update-ai-guidance-aio">See AI Overviews Optimization</a>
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
