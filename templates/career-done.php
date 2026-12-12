<?php
/** Shown after an application is sent. Separate from /thank-you/, so applicants never count as sales leads. */
$job = career_jobs()[(string) (is_string($_GET['role'] ?? null) ? $_GET['role'] : '')] ?? null;
?>
<section class="cr-hero cr-done">
    <div class="container">
        <svg viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><circle cx="32" cy="32" r="32" fill="#1D1936"/><path d="m19 33 9 9 18-19" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <h1><?= e($page['h1']) ?></h1>
        <p class="lede"><?= $job ? 'Your application for ' . e($job['title']) . ' is with our team.' : 'Your application is with our team.' ?> If your experience fits, we will contact you by phone or email.</p>
        <p>Need to correct something? Write to <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>.</p>
        <a class="hx-cta" href="/careers/">Back to careers</a>
    </div>
</section>
