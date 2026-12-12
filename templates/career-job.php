<?php
/** One job at /careers/<slug>/, with its application form. Expects: $page. */
$jslug = (string) $page['job'];
$job = career_jobs()[$jslug];
$share = abs_url('/careers/' . $jslug . '/');
$ul = static function (array $items, string $class = 'cr-ul'): void {
    echo '<ul class="' . e($class) . '">';
    foreach ($items as $i) {
        echo '<li>' . e($i) . '</li>';
    }
    echo '</ul>';
};
if (!empty($job['remote_in'])) {
    echo jsonld_script(career_jsonld($jslug, $job));
}
?>
<section class="cr-jhero cr-jhero--<?= e($job['art']) ?>">
    <div class="container cr-hero-in">
        <div>
            <p class="cr-role"><?= e($job['title']) ?></p>
            <h1><span class="sr-only"><?= e($job['title']) ?>: </span><?= e($job['hero']) ?></h1>
            <p class="lede"><?= e($job['lede']) ?></p>
            <ul class="cr-facts"><?php foreach (career_facts($job) as $f): ?><li><?= e($f) ?></li><?php endforeach; ?></ul>
            <div class="hx-actions">
                <a class="hx-cta" href="#apply">Apply now <span aria-hidden="true">&darr;</span></a>
                <button class="cr-copy" type="button" data-copy="<?= e($share) ?>" hidden>Copy job link</button>
            </div>
        </div>
        <div aria-hidden="true"><?= career_art($job) ?></div>
    </div>
</section>

<div class="container cr-body">
    <div class="cr-main">
        <section>
            <h2><?= e($job['groups_h']) ?></h2>
            <p class="cr-p"><?= e($job['groups_p']) ?></p>
            <?php if ($job['art'] === 'artboard'): ?>
            <div class="cr-formats">
                <?php foreach ($job['groups'] as [$shape, $h, $items]): ?>
                <div class="cr-format">
                    <span class="cr-shape cr-shape--<?= e($shape) ?>" aria-hidden="true"><i></i></span>
                    <div><h3><?= e($h) ?></h3><?php $ul($items); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="cr-stages">
                <?php foreach ($job['groups'] as [$tag, $h, $items]): ?>
                <div class="cr-stage"><p class="cr-tag"><?= e($tag) ?></p><div><h3><?= e($h) ?></h3><?php $ul($items); ?></div></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </section>

        <?php if (!empty($job['daily'])): ?>
        <section><h2>Day to day</h2><?php $ul($job['daily']); ?></section>
        <?php endif; ?>

        <section><h2>What you need</h2><?php $ul($job['need'], 'cr-ul cr-ul--check'); ?></section>
        <section><h2>Good to have</h2><?php $ul($job['plus'], 'cr-chips'); ?></section>
    </div>

    <aside class="cr-apply" id="apply" aria-labelledby="apply-h">
        <h2 id="apply-h">Apply for this role</h2>
        <p>Five fields and your application reaches our team directly.</p>
        <?php render_career_form($jslug, $job); ?>
    </aside>
</div>

<?php $others = array_diff_key(career_jobs(), [$jslug => 1]); if ($others): ?>
<section class="section cr-more">
    <div class="container">
        <h2>Also open</h2>
        <ul><?php foreach ($others as $os => $o): ?><li><a href="/careers/<?= e($os) ?>/"><strong><?= e($o['title']) ?></strong><span><?= e(implode(' · ', career_facts($o))) ?></span><span aria-hidden="true">&rarr;</span></a></li><?php endforeach; ?></ul>
    </div>
</section>
<?php endif; ?>
