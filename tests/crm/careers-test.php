<?php
/* Careers: every field is required, the fifth follows the job's track, the
   resume is checked by its content, and the application reaches connect@ with
   the file attached. Nothing may land in the leads CRM. */
declare(strict_types=1);
ob_start();
require '/t/boot.php';
ini_set('error_log', '/tmp/careers-test-errors.log');
require_once '/site/includes/careers.php';

$n = 0; $bad = [];
$ok = static function (bool $pass, string $what) use (&$n, &$bad): void { $n++; if (!$pass) { $bad[] = $what; } };

$jobs = career_jobs();
$ok(array_keys($jobs) === ['seo-aeo-geo-specialist', 'graphic-designer'], 'two open jobs');
$seo = $jobs['seo-aeo-geo-specialist']; $des = $jobs['graphic-designer'];
$ok(career_track($seo)['label'] === 'LinkedIn ID' && career_track($des)['label'] === 'Behance link', 'extra field follows the track');
$ok(!preg_match('/[\x{2013}\x{2014}]/u', json_encode($jobs, JSON_UNESCAPED_UNICODE)), 'no em or en dash in the jobs');

/* The link field */
$li = CAREER_TRACKS['marketing']; $be = CAREER_TRACKS['design']; $dev = CAREER_TRACKS['development'];
foreach ([['asha-k', $li, 'https://www.linkedin.com/in/asha-k/'], ['@asha_k', $be, 'https://www.behance.net/asha_k/'], ['linkedin.com/in/asha', $li, 'https://linkedin.com/in/asha'],
    ['https://in.linkedin.com/in/asha?x=1', $li, 'https://in.linkedin.com/in/asha?x=1'], ['www.behance.net/asha', $be, 'https://www.behance.net/asha'], ['github.com/asha', $dev, 'https://github.com/asha']] as [$in, $t, $out]) {
    $ok(career_profile($in, $t) === [$out, ''], 'link accepted: ' . $in);
}
foreach ([['', $li], ['behance.net/asha', $li], ['linkedin.com', $li], ['linkedin.com/company/x', $li], ['https://linkedin.com.evil.com/in/x', $li], ['https://evil-behance.net/x', $be], ['javascript:alert(1)', $dev],
    ['just words here', $dev], ['https://a@b.com/x', $dev], ['asha', $dev], ["linkedin.com/in/a\nBcc:x", $li]] as [$in, $t]) {
    $ok(career_profile($in, $t)[1] !== '', 'link refused: ' . $in);
}

/* The resume */
$file = static function (string $name, string $bytes, int $error = UPLOAD_ERR_OK): array {
    $tmp = tempnam('/tmp', 'cv'); file_put_contents($tmp, $bytes);
    return ['name' => $name, 'type' => 'x', 'tmp_name' => $tmp, 'error' => $error, 'size' => strlen($bytes)];
};
$pdf = "%PDF-1.4\nresume body\n%%EOF";
$ok(career_resume($file('cv.PDF', $pdf))['ext'] === 'pdf', 'pdf accepted');
$ok(career_resume($file('cv.docx', "PK\x03\x04....word/document.xml"))['ext'] === 'docx', 'docx accepted');
$ok(career_resume($file('cv.doc', "\xD0\xCF\x11\xE0rest"))['ext'] === 'doc', 'doc accepted');
$ok(career_resume(null)['error'] !== '', 'missing file refused');
$ok(career_resume($file('cv.pdf', '<?php evil'))['error'] !== '', 'fake pdf refused');
$ok(career_resume($file('cv.docx', "PK\x03\x04 plain zip"))['error'] !== '', 'plain zip refused');
$ok(career_resume($file('cv.exe', $pdf))['error'] !== '', 'other extension refused');
$ok(str_contains(career_resume($file('cv.pdf', $pdf . str_repeat('x', CAREER_RESUME_MAX)))['error'], '4 MB'), 'over 4 MB refused');
$ok(str_contains(career_resume($file('cv.pdf', '', UPLOAD_ERR_INI_SIZE))['error'], '4 MB'), 'php size error explained');
$ok(career_resume(['name' => ['a'], 'tmp_name' => ['b'], 'error' => [0], 'size' => [1]])['error'] !== '', 'array upload refused');

/* Submission */
$ts = (string) (time() - 30);
$token = static fn (int $age): string => ($t = (string) (time() - $age)) . '.' . hash_hmac('sha256', $t, SECURITY_SECRET);
$post = ['name' => 'Asha Kumar', 'country_code' => '+91', 'country_iso' => 'IN', 'mobile' => '98765 43210', 'email' => 'asha.k@gmail.com', 'profile' => 'asha-k', 'website' => '', 'csrf_token' => $token(30)];
foreach (['name', 'mobile', 'email', 'profile'] as $k) {
    $r = career_submit('seo-aeo-geo-specialist', $seo, [$k => ''] + $post, ['resume' => $file('cv.pdf', $pdf)]);
    $ok(!$r['ok'] && array_keys($r['errors']) === [$k], 'required: ' . $k . ' ' . json_encode($r));
}
$r = career_submit('seo-aeo-geo-specialist', $seo, $post, []);
$ok(!$r['ok'] && array_keys($r['errors']) === ['resume'], 'required: resume');
$ok(empty($GLOBALS['captured_mail']), 'nothing sent while a field is missing');

$r = career_submit('seo-aeo-geo-specialist', $seo, $post, ['resume' => $file('my cv.pdf', $pdf)]);
$mail = $GLOBALS['captured_mail'] ?? []; $m = $mail ? json_encode(end($mail), JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_SLASHES) : '';
$ok($r['ok'], 'complete application accepted ' . json_encode($r));
$ok(count($mail) === 1, 'one email');
foreach (['connect@vturnu.com', 'Job application: SEO/AEO/GEO Specialist, Asha Kumar', 'Asha Kumar <asha.k@gmail.com>', '+91 9876543210', 'https://www.linkedin.com/in/asha-k/', 'Asha-Kumar-SEO-AEO-GEO-Specialist.pdf'] as $want) {
    $ok(str_contains($m, $want), 'email carries: ' . $want . ' in ' . substr($m, 0, 900));
}
$ok(str_contains($m, 'resume body') || str_contains($m, base64_encode($pdf)), 'email carries the file');
$ok(!array_filter($GLOBALS['FAKE_DB']->log, static fn (array $l): bool => (bool) preg_match('/INSERT INTO enquiries/i', $l[0])), 'no lead created');

$r = career_submit('graphic-designer', $des, ['profile' => 'linkedin.com/in/asha', 'csrf_token' => $token(31)] + $post, ['resume' => $file('cv.pdf', $pdf)]);
$ok(isset($r['errors']['profile']), 'designer must give Behance');
$ok(!career_submit('graphic-designer', $des, ['website' => 'x', 'csrf_token' => $token(32)] + $post, ['resume' => $file('cv.pdf', $pdf)])['ok'], 'honeypot refused');
$ok(!career_submit('graphic-designer', $des, ['csrf_token' => 'bad'] + $post, ['resume' => $file('cv.pdf', $pdf)])['ok'], 'bad token refused');
$_SERVER['CONTENT_LENGTH'] = '9000000';
$ok(str_contains(career_submit('graphic-designer', $des, [], [])['error'], '4 MB'), 'oversized body explained');

ob_end_clean();
foreach ($bad as $b) { echo "FAIL careers: $b\n"; }
echo 'careers: ' . ($n - count($bad)) . ' passed, ' . count($bad) . " failed\n";
