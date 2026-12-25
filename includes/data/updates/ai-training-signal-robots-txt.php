<?php
/**
 * Search update: the shared AI training preference signal for robots.txt
 * (the policy token __usage_ai-training), announced on 30 October 2026 by
 * Google, OpenAI, Microsoft and Anthropic, and Microsoft's move away from
 * NoArchive and NoCache. Loaded by templates/update-post.php through the
 * 'rich' key on its record in includes/data/updates.php.
 *
 * Every statement comes from the IETF Internet-Draft or from each company's
 * own page (checked 25 December 2026), linked in the sentence that uses it.
 * Vendor text is summarised, not copied. Anything that is our own reading is
 * labelled "our reading". The software company in the example is made up and
 * labelled so. External links are nofollow and open in a new tab (ext_link).
 */

$g = [
    'draft' => 'https://datatracker.ietf.org/doc/draft-kelley-aipref-training-preference-signal/',
    'google' => 'https://developers.google.com/search/blog/2026/10/ai-training-control',
    'gcontrols' => 'https://developers.google.com/search/docs/fundamentals/gen-ai-controls',
    'control' => 'https://support.google.com/webmasters/answer/16908024',
    'openai' => 'https://openai.com/index/helping-websites-express-ai-training-preferences/',
    'openaibots' => 'https://developers.openai.com/api/docs/bots',
    'bing' => 'https://blogs.bing.com/search/2026/10/your-content-your-choice-clearer-preferences-for-training-and-grounding/',
    'bingfaq' => 'https://www.bing.com/webmasters/help/new-ai-pref-2t1cc16d',
    'anthropic' => 'https://support.claude.com/en/articles/8896518-does-anthropic-crawl-data-from-the-web-and-how-can-site-owners-block-the-crawler',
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

/* A code sample in the site's code block style (no copy button, so no script is needed). */
$code = static function (string $label, string $text): void {
    ?>
<div class="lx-code">
    <div class="lx-code-bar"><span><?= e($label) ?></span></div>
    <pre tabindex="0"><code><?= e(trim($text, "\n")) ?></code></pre>
</div>
    <?php
};

return [

'body' => static function () use ($g, $table, $code): void {
    $u = $GLOBALS['UPDATES']['ai-training-signal-robots-txt'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<p class="bx-open">Until now, a site that did not want its pages used to train AI models had to name each company's crawler in robots.txt, one by one. On 30 October 2026 four AI companies, Google, OpenAI, Microsoft and Anthropic, said they would honor a single shared line instead.</p>
<p>The details differ by company, and one of them, Microsoft, attached a deadline that matters to some sites. This page sets out what the signal is, what each company has said in its own words, and what a B2B team should decide.</p>

<div class="answer-box post-answer">
    <p class="answer-text"><?= e($u['lede'] ?? '') ?></p>
</div>

<?php ux_facts($u, [
    ['Announced', '30 October 2026, by Google, OpenAI, Microsoft and Anthropic'],
    ['The signal', 'A robots.txt group for the policy token __usage_ai-training'],
    ['Timing', 'Anthropic from 30 October 2026, Microsoft from 1 February 2027, Google in early 2027, OpenAI in the coming months'],
    ['Date to note', '1 March 2027, for sites that use NoArchive or NoCache with Bing'],
    ['Official source', ext_link($g['draft'], 'IETF Internet-Draft')],
]); ?>

<nav class="bx-toc" aria-label="In this article">
    <p class="bx-toc-h">In this article</p>
    <ol>
        <li><a href="#what-it-is">What the signal is</a></li>
        <li><a href="#who-said-what">What each company has said</a></li>
        <li><a href="#does-not">What it does and does not do</a></li>
        <li><a href="#microsoft">Microsoft's deadline of 1 March 2027</a></li>
        <li><a href="#google">Google: training and grounding</a></li>
        <li><a href="#our-reading">What a B2B team should decide</a></li>
        <li><a href="#check">What to check this week</a></li>
        <li><a href="#example">A worked example</a></li>
        <li><a href="#mistakes">Five mistakes to avoid</a></li>
        <li><a href="#ai-overviews">AI Overviews and AI Mode</a></li>
        <li><a href="#faq-title">FAQs</a></li>
    </ol>
</nav>

<h2 id="what-it-is">What the Signal Is</h2>
<p>The signal is described in an <?= ext_link($g['draft'], 'IETF Internet-Draft') ?> dated 30 October 2026. Its listed author works at Anthropic, and it builds on the work of the IETF's AI Preferences working group. It adds no new robots.txt syntax. A site writes an ordinary group, but the User-Agent line names a purpose, not a crawler.</p>
<?php $code('robots.txt', "User-Agent: __usage_ai-training\nDisallow: /\nAllow: /press-kit/"); ?>
<p>In the draft's own example, shown above, the site states a preference against AI training for every path except /press-kit/, where it states a preference in favour. The draft defines AI training as using content to modify the learned parameters of a generative AI model.</p>
<p>Two rules in the draft prevent accidents. A wildcard group (<code>User-agent: *</code>) must not be read as matching the token. And if a file has no group for the token, no preference has been expressed either way.</p>
<p>The draft is a working document, not a standard. It carries an expiry date of 3 May 2027, and the companies say they will keep refining it through the IETF.</p>

<h2 id="who-said-what">What Each Company Has Said</h2>
<p>All four statements are dated 30 October 2026 or refer to that date. They do not say the same thing, so read the row for the company you care about.</p>
<?php $table('The shared AI training signal: four companies, in their own terms', ['Company', 'What it said', 'When'], [
    ['Google', 'It plans to support the signal. A training opt-out through it will be read as if the site had disallowed Google-Extended, unless the file names Google-Extended itself', 'Early 2027, according to its documentation'],
    ['OpenAI', 'It will honor the signal. Its existing crawler controls stay and continue to be respected', 'In the coming months, with another update promised'],
    ['Microsoft', 'It adopts the shared training preference, adds page-level training and grounding preferences, and retires NoArchive and NoCache for these uses', 'Honored from 1 February 2027, with a deadline of 1 March 2027'],
    ['Anthropic', 'It has begun recognizing the signal. A robots.txt rule that names ClaudeBot takes priority over it', 'From 30 October 2026, rolling out across its services over time'],
], 'ux-y-table'); ?>
<p>The sources are <?= ext_link($g['google'], 'Google\'s Search Central post') ?>, <?= ext_link($g['openai'], 'OpenAI\'s announcement') ?>, <?= ext_link($g['bing'], 'Microsoft\'s Bing blog post') ?> and <?= ext_link($g['anthropic'], 'Anthropic\'s crawler help page') ?>. These are the four statements we could confirm on the companies' own pages as of <?= $checked !== '' ? e($checked) : 'this page\'s last check' ?>.</p>

<h2 id="does-not">What It Does and What It Does Not Do</h2>
<?php $table('The shared training signal: confirmed and not confirmed', ['Question', 'Answer today', 'Where it comes from'], [
    ['Is it a standard?', 'No. It is an Internet-Draft, a working document with an expiry date of 3 May 2027', 'IETF draft'],
    ['Does it block crawling?', 'No. The draft says the token is not a directive for crawling behaviour', 'IETF draft'],
    ['Does a wildcard group cover it?', 'No. Wildcard groups must not be read as matching the token', 'IETF draft'],
    ['What if my file has no such group?', 'Then no preference has been expressed', 'IETF draft'],
    ['Does it remove me from AI answers?', 'Not by itself. It concerns training. Google and Microsoft treat grounding as a separate choice', 'Google documentation, Microsoft post'],
    ['Does it change search rankings?', 'Google says Google-Extended is not a ranking signal. Microsoft says its preferences do not change eligibility for Bing search results', 'Google documentation, Microsoft post'],
    ['Do existing rules still work?', 'Mostly. Google, OpenAI and Anthropic say their existing crawler rules continue to apply. Microsoft is retiring NoArchive and NoCache for these uses', 'The four statements'],
], 'ux-y-table'); ?>

<h2 id="microsoft">Microsoft's Deadline of 1 March 2027</h2>
<p>Microsoft's post goes further than the other three. It adds a second preference, AI Grounding, which covers using a page to inform an AI-generated answer. Training can be set in robots.txt or on a single page. Grounding can only be set on a page, through a Bingbot meta tag or an HTTP header. Its <?= ext_link($g['bingfaq'], 'Bing Webmaster Tools FAQ') ?> has the detail.</p>
<?php $code('Page-level preferences for Bing', "<meta name=\"Bingbot\" content=\"ai-training:disallow\">\n<meta name=\"Bingbot\" content=\"ai-grounding:disallow\">\n<meta name=\"Bingbot\" content=\"ai-grounding:disallowextended\">"); ?>
<p>The three lines above are separate options, not a set to copy. The last one, DisallowExtended, limits grounding to Microsoft's own products and excludes the grounding services it provides to third parties. Microsoft warns that choosing Disallow or DisallowExtended for grounding will reduce a site's visibility in AI-generated experiences.</p>
<p>The dates matter only if your site uses NoArchive or NoCache today, the controls Microsoft introduced in 2023. Microsoft says those tags will stop being read as a training or grounding preference.</p>
<?php $table('Microsoft\'s transition dates', ['Date', 'What happens'], [
    ['15 December 2026', 'Temporary grounding preferences opened in Bing Webmaster Tools, only for sites that used NoArchive or NoCache on that date'],
    ['1 February 2027', 'Microsoft starts honoring the new AI Training and AI Grounding preferences as it crawls'],
    ['1 March 2027', 'The deadline. After it, NoArchive and NoCache are no longer read as a preference for training or grounding'],
    ['30 September 2027', 'Temporary grounding preferences expire, unless a recrawl has replaced them earlier'],
], 'ux-y-table'); ?>
<p>If you have never used those tags, Microsoft says no transition action is needed. Both new preferences default to Allow when nothing is published.</p>

<h2 id="google">Google: Training and Grounding Are Linked</h2>
<p>Google has offered Google-Extended since 2023. Its <?= ext_link($g['gcontrols'], 'page on generative AI controls') ?> says that token limits how content is used to train and to ground certain Google generative AI products, such as the Gemini app. It also says Google-Extended is not a ranking signal and does not affect a site's inclusion in Search.</p>
<p>Google's post says a training opt-out through the shared signal will be treated like a Google-Extended disallow when the file does not name Google-Extended. It adds that sites which specifically allow Google-Extended are eligible to appear in responses, and receive clicks, through grounding in the Gemini app.</p>
<p>Our reading: for Google, a general "no training" line may also end grounding in the Gemini app, unless the file names Google-Extended and allows it. Google has not published its final implementation, so treat this as a point to check when it does.</p>

<h2 id="our-reading">What a B2B Team Should Decide (Our Reading)</h2>
<p>Everything in this section is our reading, not a statement from any of the four companies.</p>
<p><strong>Most B2B companies want to be found and cited.</strong> For them the right action is to do nothing new, and to check that nothing is blocked by accident. An AI assistant that cannot read your pages cannot recommend you.</p>
<p><strong>Training, grounding and search are three choices.</strong> Training shapes future models. Grounding lets an assistant read your page to answer a question today and link to you. Search crawlers decide whether you appear in results. Saying no to the first does not have to mean saying no to the others.</p>
<p><strong>If you do want to opt out of training, wait for each company's notes.</strong> Today only Anthropic says it has begun recognizing the signal. Keep your existing per-crawler rules until the others confirm.</p>
<p><strong>Specific rules win.</strong> Anthropic says a ClaudeBot rule takes priority, and Google says a file that names Google-Extended is read on that basis. So a shared line does not have to erase a careful choice you made for one company.</p>

<h2 id="check">What to Check This Week</h2>
<ol class="bx-steps">
    <li><strong>Read your robots.txt.</strong> List every AI crawler token in it. Our free <a href="/ai-crawler-checker/">AI crawler checker</a> shows which crawlers your file allows.</li>
    <li><strong>Search for NoArchive and NoCache.</strong> Look in page templates and HTTP headers. If you find either, decide before 1 March 2027 and follow Microsoft's steps.</li>
    <li><strong>Write down your goal for each use.</strong> Training, grounding in AI answers and ordinary search. One line each.</li>
    <li><strong>Do not add the shared token just because it exists.</strong> No group means no preference, which is the default every company describes.</li>
    <li><strong>Keep search crawlers allowed.</strong> OAI-SearchBot, Claude-SearchBot, Bingbot and Googlebot decide whether you can be found. <?= ext_link($g['openaibots'], 'OpenAI\'s crawler page') ?> says a site opted out of OAI-SearchBot will not be shown in ChatGPT search answers.</li>
    <li><strong>Check the page, not only the file.</strong> A firewall or CDN can block a crawler that robots.txt allows. Our guide to <a href="/blog/ai-crawler-access-problems/">AI crawler access problems</a> lists six checks.</li>
    <li><strong>Put two dates in the calendar.</strong> 1 February and 1 March 2027. Reread each company's page then.</li>
</ol>

<aside class="bx-cta bx-cta--audit" aria-label="AI crawler checker">
    <svg class="bx-cta-art" viewBox="0 0 120 120" width="104" height="104" aria-hidden="true" focusable="false"><circle cx="60" cy="60" r="46" fill="none" stroke="#DAD5F2" stroke-width="12"/><path d="M60 14a46 46 0 1 1-40 69" fill="none" stroke="#FF3D8A" stroke-width="12" stroke-linecap="round"/><path d="M42 61l13 13 25-29" fill="none" stroke="#1D1936" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <div class="bx-cta-copy">
        <p class="bx-cta-h">See Which AI Crawlers Your robots.txt Allows</p>
        <p>The checker reads your robots.txt against the AI crawlers it lists, and shows how much of the page they can read without JavaScript. It is free and needs no sign-up.</p>
        <a class="bx-btn bx-btn--accent" href="/ai-crawler-checker/" data-cta="update-ai-training-checker">Check My Page <span aria-hidden="true">&rarr;</span></a>
        <p class="bx-cta-note">The checker does not read the shared training token yet.</p>
    </div>
</aside>

<h2 id="example">Example: One Group in Place of Three</h2>
<p>Here is how the signal could simplify a file. The company is made up, and this is not advice to opt out.</p>
<p>A B2B software company decided in 2024 that its documentation should not be used to train models, but that it wants to appear in AI answers. Its robots.txt names three training controls one by one.</p>
<?php $code('robots.txt today (made-up example)', "User-agent: GPTBot\nDisallow: /\n\nUser-agent: ClaudeBot\nDisallow: /\n\nUser-agent: Google-Extended\nDisallow: /"); ?>
<p>Once each company confirms support, the same intent can be stated in one group, with an exception for the press pages it is happy to share.</p>
<?php $code('robots.txt once support is confirmed (made-up example)', "User-agent: __usage_ai-training\nDisallow: /\nAllow: /press/"); ?>
<p>The company keeps the old groups until then, because OpenAI, Anthropic and Google each say their existing controls continue to apply. It also leaves OAI-SearchBot, Claude-SearchBot, Bingbot and Googlebot allowed, since those decide whether it can be found.</p>

<h2 id="mistakes">Five Mistakes to Avoid</h2>
<ol class="bx-steps">
    <li><strong>Expecting it to block crawlers.</strong> The token states a preference about use. It does not stop a request.</li>
    <li><strong>Assuming a wildcard rule covers it.</strong> A rule for all user agents is not a training preference under the draft.</li>
    <li><strong>Opting out of training and expecting to leave AI answers.</strong> Grounding and search are separate choices.</li>
    <li><strong>Blocking grounding without counting the cost.</strong> Microsoft says it reduces visibility in AI-generated experiences.</li>
    <li><strong>Missing 1 March 2027.</strong> If you rely on NoArchive or NoCache with Bing, they stop counting for these uses after that date.</li>
</ol>

<h2 id="ai-overviews">Does This Affect AI Overviews and AI Mode?</h2>
<p>Not directly. Whether a site can appear in Google's AI Overviews and AI Mode is set by the <?= ext_link($g['control'], 'Search generative AI control') ?> in Search Console, which Google says does not affect AI training. Training is handled by Google-Extended, and from early 2027 by the shared signal as well.</p>
<p>Our note on <a href="/updates/google-ai-search-guidance-december-2026/">Google's December AI search guidance</a> covers that control, and our <a href="/google-ai-overviews-seo/">AI Overviews optimization</a> service covers the rest.</p>
<?php },

'closing' => static function (): void {
    $u = $GLOBALS['UPDATES']['ai-training-signal-robots-txt'] ?? [];
    $checked = update_day((string) ($u['checked'] ?? ''), 'j F Y');
    ?>
<h2 id="final-thoughts">Final Thoughts</h2>
<p>One shared line in robots.txt is simpler than a rule for every crawler, and four companies backed it on the same day. It is still a draft, the companies start on different dates, and it answers only one question: may this content be used for training. Decide that question on purpose, and keep it apart from the question of being found.</p>
<p>We will update this page when Google and OpenAI publish how they apply the signal, and again after Microsoft's dates pass. Every dated change is in our <a href="/updates/search-ai-change-log-december-2026/">December 2026 change log</a>, and new items appear on the <a href="/updates/">search updates page</a>.</p>

<aside class="bx-cta bx-cta--main" aria-label="Start a conversation with VTurnU">
    <p class="bx-cta-h">Not Sure What Your robots.txt Says to AI?</p>
    <p>Send us your site. A senior strategist will read your file and your page headers and tell you plainly which AI uses you allow today.</p>
    <div class="bx-cta-acts">
        <a class="bx-btn bx-btn--light" href="/contact-us/" data-cta="update-ai-training-contact">Ask a Strategist <span aria-hidden="true">&rarr;</span></a>
        <a class="bx-link bx-link--light" href="/ai-crawler-checker/" data-cta="update-ai-training-checker-2">Run the AI Crawler Checker</a>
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
