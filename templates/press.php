<?php
/** In the press: coverage, interviews and bylined articles elsewhere.
 *  Expects: $page, $slug. Data: includes/data/press.php ($PRESS).
 *  Every link opens the publication itself; nothing here is self-hosted
 *  spin. Items are added only after the live page was loaded logged out. */
require BASE_PATH . '/includes/data/press.php';

$groups = [
    'coverage'  => ['Coverage and research pickups', 'Reporting and analysis that cites VTurnU or its research.'],
    'interview' => ['Interviews', 'Longer conversations with the team.'],
    'byline'    => ['Bylined articles elsewhere', 'Articles the team wrote for other publications. The thinking is the same one clients get.'],
];

echo jsonld_script([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => $page['h1'],
    'numberOfItems' => count($PRESS),
    'itemListElement' => array_map(static fn($p, $i) => [
        '@type' => 'ListItem', 'position' => $i + 1, 'url' => $p['url'], 'name' => $p['title'],
    ], $PRESS, array_keys($PRESS)),
]);
?>
<?php render_hero([
    'k' => 'Independent pages, not our own', 'h1' => $page['h1'], 'lede' => $page['lede'],
    'tone' => 'stone', 'layout' => 'tight',
    'visual' => hero_visual(['doc', 'VTurnU in the press', ['Coverage', 'Interviews', 'Bylines'], 'Updated as coverage lands']),
]); ?>

<?php foreach ($groups as $kind => [$heading, $sub]): $items = array_values(array_filter($PRESS, fn($p) => $p['kind'] === $kind)); if (!$items) continue; ?>
<section class="section">
    <div class="container">
        <h2><?= e($heading) ?></h2>
        <p class="section-lede"><?= e($sub) ?></p>
        <div class="card-grid cols-3">
            <?php foreach ($items as $p): ?>
            <a class="card post-card" href="<?= e($p['url']) ?>" target="_blank" rel="noopener" data-reveal="card">
                <span class="card-tag"><?= e($p['outlet']) ?></span>
                <h3 class="card-h"><?= e($p['title']) ?></h3>
                <p><?= e($p['note']) ?></p>
                <span class="post-card-foot"><span><?= e(parse_url($p['url'], PHP_URL_HOST)) ?></span><em aria-hidden="true">Read →</em></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endforeach; ?>

<section class="section">
    <div class="container narrow">
        <h2>For journalists and editors</h2>
        <p>VTurnU publishes original research with open methodology, most recently <a href="/blog/business-directory-test-98-sites/">a 98-directory study on what business listings actually give a brand</a>. The team can comment on B2B search, AI search visibility (AEO and GEO), and website lead generation, with data to back every claim. Boilerplate: VTurnU is a B2B digital marketing and web development agency headquartered in Chennai, India, founded in 2025, working with clients worldwide. Write to <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>; a senior strategist replies within one working day. Logos and facts: <a href="/about-us/">about us</a>.</p>
    </div>
</section>
