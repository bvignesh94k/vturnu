<?php
/**
 * Careers: the application form at /careers/<job>/ and what happens to it.
 *
 * Jobs live in includes/data/jobs.php. Every application is emailed to
 * ENQUIRY_TO (connect@vturnu.com) with the resume attached and the candidate
 * as Reply-To. Nothing is written to the leads CRM, so applicants never count
 * as sales enquiries, and the resume is not stored on this site. If the email
 * cannot be sent the candidate is told, never thanked for a lost application.
 *
 * All five fields are required. The fifth is a link that depends on the job's
 * track: LinkedIn for marketing, Behance for design, a portfolio for developers.
 */

declare(strict_types=1);

/** Vercel refuses a request body over 4.5 MB, so the file itself stops at 4 MB. */
const CAREER_RESUME_MAX = 4 * 1024 * 1024;

/**
 * The extra field per track. host: the site the link must be on ('' for any);
 * base: what a bare ID is added to, so "jane-doe" works as well as the full link.
 */
const CAREER_TRACKS = [
    'marketing'   => ['label' => 'LinkedIn ID', 'hint' => 'Your profile link or just your ID', 'ph' => 'linkedin.com/in/your-id', 'host' => 'linkedin.com', 'base' => 'https://www.linkedin.com/in/'],
    'design'      => ['label' => 'Behance link', 'hint' => 'Your profile link or just your username', 'ph' => 'behance.net/your-name', 'host' => 'behance.net', 'base' => 'https://www.behance.net/'],
    'development' => ['label' => 'Portfolio link', 'hint' => 'Your site, GitHub or live projects', 'ph' => 'github.com/your-name', 'host' => '', 'base' => ''],
    'video'       => ['label' => 'Showreel link', 'hint' => 'YouTube, Vimeo, Behance or Drive', 'ph' => 'vimeo.com/your-name', 'host' => '', 'base' => ''],
    'writing'     => ['label' => 'Writing samples link', 'hint' => 'A portfolio, blog or published piece', 'ph' => 'your-site.com/writing', 'host' => '', 'base' => ''],
    'other'       => ['label' => 'LinkedIn ID', 'hint' => 'Your profile link or just your ID', 'ph' => 'linkedin.com/in/your-id', 'host' => 'linkedin.com', 'base' => 'https://www.linkedin.com/in/'],
];

function career_track(array $job): array
{
    return CAREER_TRACKS[$job['track'] ?? 'other'] ?? CAREER_TRACKS['other'];
}

/** Open jobs only, slug => job. */
function career_jobs(): array
{
    static $jobs = null;
    return $jobs ??= array_filter(require BASE_PATH . '/includes/data/jobs.php', static fn (array $j): bool => ($j['open'] ?? true) !== false);
}

/** The facts line of a job, in the order a candidate scans them. */
function career_facts(array $job): array
{
    return array_values(array_filter(['Remote' . (!empty($job['remote_in']) ? ', ' . $job['remote_in'] : ''), $job['experience'] . ' of experience', $job['type'] ?? '']));
}

/**
 * The profile link, tidied and checked.
 *
 * @return array{0:string,1:string} [url, error]
 */
function career_profile(string $raw, array $track): array
{
    $v = trim($raw);
    $want = $track['host'] !== ''
        ? 'Please enter your ' . $track['label'] . ', for example ' . $track['ph'] . '.'
        : 'Please enter a working link, for example ' . $track['ph'] . '.';
    if ($v === '' || strlen($v) > 300 || preg_match('/\s/', $v)) {
        return ['', $want];
    }
    /* A bare ID, with or without the @. */
    if ($track['base'] !== '' && preg_match('/^@?[\p{L}\p{N}_-]{3,100}$/u', $v)) {
        return [$track['base'] . rawurlencode(ltrim($v, '@')) . '/', ''];
    }
    if (!preg_match('#^https?://#i', $v)) {
        $v = 'https://' . $v;
    }
    $parts = parse_url($v);
    $host = strtolower((string) ($parts['host'] ?? ''));
    if (!preg_match('/^([a-z0-9-]+\.)+[a-z]{2,}$/', $host) || isset($parts['user']) || preg_match('/["<>\\\\]/', $v)) {
        return ['', $want];
    }
    if ($track['host'] !== '') {
        $path = trim((string) ($parts['path'] ?? ''), '/');
        if (($host !== $track['host'] && !str_ends_with($host, '.' . $track['host'])) || $path === '' || ($track['host'] === 'linkedin.com' && !preg_match('#^(in|pub)/.+#i', $path))) {
            return ['', $want];
        }
    }
    return [$v, ''];
}

/**
 * The uploaded resume, checked by its content and not only its name.
 *
 * @param array|null $file one $_FILES entry
 * @return array{ext:string,bytes:string,error:string}
 */
function career_resume(?array $file): array
{
    $fail = static fn (string $m): array => ['ext' => '', 'bytes' => '', 'error' => $m];
    $code = is_array($file) && is_int($file['error'] ?? null) ? $file['error'] : UPLOAD_ERR_NO_FILE;
    if ($code === UPLOAD_ERR_NO_FILE) {
        return $fail('Please attach your resume.');
    }
    if (in_array($code, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || (int) ($file['size'] ?? 0) > CAREER_RESUME_MAX) {
        return $fail('That file is over 4 MB. Please attach a smaller one.');
    }
    $bytes = $code === UPLOAD_ERR_OK && is_file((string) ($file['tmp_name'] ?? '')) ? (string) file_get_contents($file['tmp_name']) : '';
    if ($bytes === '') {
        return $fail('We could not read that file. Please attach it again.');
    }
    $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $real = match ($ext) {
        'pdf' => str_contains(substr($bytes, 0, 1024), '%PDF-'),
        'docx' => str_starts_with($bytes, "PK\x03\x04") && str_contains($bytes, 'word/'),
        'doc' => str_starts_with($bytes, "\xD0\xCF\x11\xE0"),
        default => false,
    };
    return $real ? ['ext' => $ext, 'bytes' => $bytes, 'error' => ''] : $fail('Please attach your resume as a PDF, DOC or DOCX file.');
}

/**
 * One application, from the raw post to the inbox.
 *
 * @return array{ok:bool,error:string,errors:array<string,string>}
 */
function career_submit(string $jobSlug, array $job, array $post, array $files): array
{
    $fail = static fn (string $m, array $errors = []): array => ['ok' => false, 'error' => $m, 'errors' => $errors];

    /* PHP empties the post when the body is over its limit. */
    if (!$post && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        return $fail('That file is too large. Please attach a resume under 4 MB.');
    }
    $post = array_map(static fn ($v): string => is_string($v) ? $v : '', $post);

    $p = lead_normalise($post);
    $errors = array_intersect_key(lead_validate($p), array_flip(['name', 'email', 'mobile']));
    if (isset($errors['email']) && !str_starts_with($errors['email'], 'Did you mean')) {
        $errors['email'] = 'Please enter a valid email address, for example you@gmail.com.';
    }
    [$profile, $err] = career_profile($post['profile'] ?? '', career_track($job));
    if ($err !== '') {
        $errors['profile'] = $err;
    }
    $resume = career_resume($files['resume'] ?? null);
    if ($resume['error'] !== '') {
        $errors['resume'] = $resume['error'];
    }
    if ($errors) {
        return $fail('Please check the highlighted fields.', $errors);
    }

    $check = security_check_submission($post);
    if (!$check['ok']) {
        return $fail($check['error']);
    }
    $token = $post['csrf_token'] ?? '';
    if (security_token_used($token)) {
        return $fail('This application was already sent. Please refresh the page if you want to send another.');
    }
    if (!security_rate_ok('apply', 5, 86400, $p['email'] . '|' . $jobSlug)) {
        return $fail('This email has been used several times for this role today. Please email your resume to ' . CONTACT_EMAIL . ' instead.');
    }

    $track = career_track($job);
    $phone = ($p['country_code'] !== '' ? $p['country_code'] : '+91') . ' ' . $p['mobile'];
    $name = preg_replace('/[\r\n]+/', ' ', $p['name']);
    $row = static fn (string $k, string $v): string => str_pad($k . ':', 18) . $v;
    $body = implode("\n", [
        'New job application from the ' . SITE_NAME . ' careers page', str_repeat('=', 48), '',
        $row('Role', $job['title']), $row('Full name', $name), $row('Phone', $phone), $row('Email', $p['email']),
        $row($track['label'], $profile), $row('Resume', 'attached (' . strtoupper($resume['ext']) . ', ' . max(1, (int) round(strlen($resume['bytes']) / 1024)) . ' KB)'), '',
        $row('Job page', abs_url('/careers/' . $jobSlug . '/')), $row('Received', date('d M Y, g:i a T')), '',
        'Reply directly to this email to write to the candidate.',
        'Open the resume only if the sender looks genuine: it comes from a public form.',
    ]);
    $safe = static fn (string $s): string => trim((string) preg_replace('/[^\p{L}\p{N}]+/u', '-', $s), '-');
    $sent = send_email(ENQUIRY_TO, 'Job application: ' . $job['title'] . ', ' . $name, $body, [
        'reply_to' => trim((string) preg_replace('/[^\p{L}\p{M}\p{N} .\'-]/u', '', $name)) . ' <' . $p['email'] . '>',
        'attachment' => ['filename' => $safe($name) . '-' . $safe($job['title']) . '.' . $resume['ext'], 'content' => $resume['bytes']],
    ]);
    if (!$sent) {
        error_log('career_submit: application not delivered for ' . $jobSlug);
        return $fail('We could not send your application just now. Please try again, or email your resume to ' . CONTACT_EMAIL . '.');
    }
    security_token_burn($token);
    return ['ok' => true, 'error' => '', 'errors' => []];
}

/**
 * POST handler for a job page. Answers the script with JSON and a plain form
 * post with a redirect; on a plain post that failed it returns, leaving
 * $form_status and friends set so the page redraws with the errors.
 */
function career_handle_post(string $jobSlug, array $job): void
{
    $r = career_submit($jobSlug, $job, $_POST, $_FILES);
    $done = '/careers/application-received/?role=' . rawurlencode($jobSlug);
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['ok' => $r['ok'], 'error' => $r['error'], 'errors' => (object) $r['errors'], 'redirect' => $r['ok'] ? $done : null]);
        exit;
    }
    if ($r['ok']) {
        header('Location: ' . $done, true, 303);
        exit;
    }
    $GLOBALS['form_status'] = 'error';
    $GLOBALS['form_error'] = $r['error'];
    $GLOBALS['form_errors'] = $r['errors'];
}

/** The application form. Shares the lead form's styles, phone picker and script (lead-form.js). */
function render_career_form(string $jobSlug, array $job): void
{
    $uid = 'ap';
    $track = career_track($job);
    $in = static fn (string $name, string $type, string $attrs): string
        => '<input id="ap-' . $name . '" name="' . $name . '" type="' . $type . '" value="' . e(lf_old($name)) . '" aria-describedby="ap-' . $name . '-err" required ' . $attrs . '>';
    $error = ($GLOBALS['form_status'] ?? null) === 'error' ? (string) ($GLOBALS['form_error'] ?? '') : '';
    ?>
<form class="lf cr-form" id="ap" method="post" action="/careers/<?= e($jobSlug) ?>/#apply" enctype="multipart/form-data"
      data-lf data-lf-action="/careers/<?= e($jobSlug) ?>/" data-lf-event="job_application" data-host="<?= e($track['host']) ?>" data-example="<?= e($track['ph']) ?>" data-profile="<?= e($track['label']) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="recaptcha_token" class="js-recaptcha-token">
    <input type="hidden" name="lead_source" value="careers-<?= e($jobSlug) ?>">
    <div class="lf-hp" aria-hidden="true"><label for="ap-website">Leave this empty</label><input id="ap-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>

    <?= lf_field($uid, 'name', 'Full name', $in('name', 'text', 'autocomplete="name" maxlength="80" placeholder="Your full name"')) ?>
    <?= str_replace('Phone / WhatsApp', 'Phone number', lf_phone($uid, true)) ?>
    <?= lf_field($uid, 'email', 'Email ID', $in('email', 'email', 'autocomplete="email" maxlength="120" inputmode="email" placeholder="you@gmail.com"')) ?>
    <?= lf_field($uid, 'profile', $track['label'], $in('profile', 'text', 'autocomplete="url" inputmode="url" autocapitalize="off" spellcheck="false" maxlength="300" placeholder="' . e($track['ph']) . '"'), true, $track['hint']) ?>
    <?= lf_field($uid, 'resume', 'Resume', '<span class="cr-file"><input id="ap-resume" name="resume" type="file" required accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" aria-describedby="ap-resume-err">'
        . '<span class="cr-file-ui" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22"><path d="M12 16V5m-4.5 4.5L12 5l4.5 4.5M5 15v3a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span><b data-file-name>Choose a file or drop it here</b><small data-file-note>PDF, DOC or DOCX, up to 4 MB</small></span></span></span>') ?>

    <div class="lf-alert" role="alert"<?= $error === '' ? ' hidden' : '' ?>><?= e($error) ?></div>
    <button class="lf-submit" type="submit"><span class="lf-submit-t">Send my application</span><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M5 12h13m-5-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
    <p class="lf-legal">All fields are required. We use your details only to review your application. See our <a href="/privacy-policy/">Privacy Policy</a>. Protected by reCAPTCHA: the Google <a href="https://policies.google.com/privacy" target="_blank" rel="noopener nofollow">Privacy Policy</a> and <a href="https://policies.google.com/terms" target="_blank" rel="noopener nofollow">Terms of Service</a> apply.</p>
</form>
    <?php
}

/** The drawing for a role: a search page for the search job, an artboard for the design job. */
function career_art(array $job): string
{
    $fact = 'Remote · ' . $job['experience'];
    if (($job['art'] ?? '') === 'artboard') {
        return '<div class="cr-art cr-art--board"><div class="cr-board"><i class="cr-h h1"></i><i class="cr-h h2"></i><i class="cr-h h3"></i><i class="cr-h h4"></i>'
            . '<span class="cr-board-blob b1"></span><span class="cr-board-blob b2"></span><span class="cr-board-blob b3"></span>'
            . '<b>' . e($job['title']) . '</b><small>' . e($fact) . '</small></div><span class="cr-cursor"><svg viewBox="0 0 24 24" width="22" height="22"><path d="m4 3 7 17 2.4-7L20 10.5z" fill="#1D1936" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/></svg><em>You</em></span></div>';
    }
    return '<div class="cr-art cr-art--search"><div class="cr-q"><svg viewBox="0 0 24 24" width="18" height="18"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg><span>remote seo job for 1 to 2 years</span><i></i></div>'
        . '<div class="cr-r"><small>vturnu.com › careers</small><b>' . e($job['title']) . '</b><span>' . e($fact) . '</span></div>'
        . '<div class="cr-r is-dim"><i></i><i></i></div></div>';
}

/** JobPosting markup, built only from what the page itself shows. */
function career_jsonld(string $jobSlug, array $job): array
{
    $li = static fn (array $items): string => '<ul>' . implode('', array_map(static fn (string $i): string => '<li>' . e($i) . '</li>', $items)) . '</ul>';
    $html = '<p>' . e($job['lede']) . '</p>';
    foreach ($job['groups'] as [, $h, $items]) {
        $html .= '<h3>' . e($h) . '</h3>' . $li($items);
    }
    if (!empty($job['daily'])) {
        $html .= '<h3>Day to day</h3>' . $li($job['daily']);
    }
    $html .= '<h3>What you need</h3>' . $li($job['need']) . '<h3>Good to have</h3>' . $li($job['plus']);
    $node = [
        '@context' => 'https://schema.org', '@type' => 'JobPosting',
        'title' => $job['title'],
        'description' => $html,
        'identifier' => ['@type' => 'PropertyValue', 'name' => SITE_NAME, 'value' => $jobSlug],
        'datePosted' => $job['posted'],
        'hiringOrganization' => ['@type' => 'Organization', '@id' => SITE_URL . '/#organization', 'name' => SITE_NAME, 'sameAs' => SITE_URL . '/', 'logo' => abs_url('/assets/img/vturnu-icon-512.png')],
        'jobLocationType' => 'TELECOMMUTE',
        'applicantLocationRequirements' => ['@type' => 'Country', 'name' => $job['remote_in']],
        'experienceRequirements' => ['@type' => 'OccupationalExperienceRequirements', 'monthsOfExperience' => $job['months']],
        'directApply' => true,
        'url' => abs_url('/careers/' . $jobSlug . '/'),
    ];
    $types = ['Full-time' => 'FULL_TIME', 'Part-time' => 'PART_TIME', 'Contract' => 'CONTRACTOR', 'Internship' => 'INTERN'];
    if (isset($types[$job['type'] ?? ''])) {
        $node['employmentType'] = $types[$job['type']];
    }
    if (!empty($job['closes'])) {
        $node['validThrough'] = $job['closes'] . 'T23:59:59+05:30';
    }
    return $node;
}
