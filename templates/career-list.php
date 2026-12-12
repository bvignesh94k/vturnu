<?php
/** Careers home at /careers/. Expects: $page. Jobs: includes/data/jobs.php. */
$jobs = career_jobs();
?>
<section class="cr-hero">
    <div class="container cr-hero-in">
        <div>
            <p class="hx-k">Careers at VTurnU</p>
            <h1><?= e($page['hero']) ?></h1>
            <p class="lede"><?= e($page['lede']) ?></p>
            <a class="hx-cta" href="#roles">See open roles <span aria-hidden="true">&darr;</span></a>
        </div>
        <?php /* The window follows the visitor's own clock (careers.js). Without the script it shows daytime. */ ?>
        <figure class="cr-desk" data-sky="day">
            <svg viewBox="0 0 420 330" role="img" aria-label="A desk by a window, with a laptop and a cup">
                <defs><clipPath id="cr-pane"><rect x="70" y="22" width="280" height="186" rx="16"/></clipPath></defs>
                <g clip-path="url(#cr-pane)">
                    <rect class="cr-sky" x="70" y="22" width="280" height="186"/>
                    <g class="cr-stars" fill="#fff"><circle cx="112" cy="56" r="2"/><circle cx="168" cy="44" r="1.5"/><circle cx="214" cy="78" r="2"/><circle cx="318" cy="112" r="1.5"/><circle cx="134" cy="104" r="1.5"/><circle cx="252" cy="48" r="1.5"/></g>
                    <circle class="cr-sun" cx="292" cy="76" r="24"/>
                    <path class="cr-hill a" d="M60 176c44-38 92-40 136-12 44-34 104-34 166 8v46H60z"/>
                    <path class="cr-hill b" d="M60 198c62-30 118-24 168-6 48-20 92-18 134-4v30H60z"/>
                </g>
                <rect x="70" y="22" width="280" height="186" rx="16" fill="none" stroke="#1D1936" stroke-width="7"/>
                <path d="M210 24v182" stroke="#1D1936" stroke-width="5"/>
                <path d="M24 290h372" stroke="#1D1936" stroke-width="9" stroke-linecap="round"/>
                <path d="M150 188h120a9 9 0 0 1 9 9v78H141v-78a9 9 0 0 1 9-9z" fill="#1D1936"/>
                <rect class="cr-screen" x="150" y="197" width="120" height="69" rx="4"/>
                <path d="M165 216h52M165 230h76M165 244h38" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".92"/>
                <path d="M122 276h176l10 10H112z" fill="#4B4668"/>
                <path d="M320 254h30v22a10 10 0 0 1-10 10h-10a10 10 0 0 1-10-10z" fill="#FF3D8A"/><path d="M350 261h6a7 7 0 0 1 0 14h-6" fill="none" stroke="#FF3D8A" stroke-width="5"/>
                <path d="M78 286v-26" stroke="#1D1936" stroke-width="4" stroke-linecap="round"/><path d="M78 264c-18-2-24-14-22-28 14 2 23 12 22 28zm0-4c0-18 9-28 24-30 1 16-8 28-24 30z" fill="#00B8D9"/>
            </svg>
            <figcaption><b data-clock>Wherever your desk is,</b> <span data-clock-note>that is the office.</span></figcaption>
        </figure>
    </div>
</section>

<section class="section cr-roles" id="roles">
    <div class="container">
        <div class="cr-roles-head">
            <h2><?= $jobs ? 'Open roles' : 'No open roles right now' ?></h2>
            <?php if ($jobs): ?><p><?= count($jobs) ?> open, all remote</p><?php endif; ?>
        </div>
        <?php if ($jobs): ?>
        <ul class="cr-list">
            <?php foreach ($jobs as $jslug => $job): ?>
            <li>
                <a class="cr-card" href="/careers/<?= e($jslug) ?>/">
                    <span aria-hidden="true"><?= career_art($job) ?></span>
                    <span class="cr-card-t">
                        <strong><?= e($job['title']) ?></strong>
                        <span><?= e($job['line']) ?></span>
                        <small><?= e(implode(' · ', career_facts($job))) ?></small>
                        <em>View and apply <span aria-hidden="true">&rarr;</span></em>
                    </span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p>New roles appear here first. Please check back.</p>
        <?php endif; ?>
    </div>
</section>
