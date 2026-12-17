<?php
/**
 * VTurnU, global configuration.
 */

declare(strict_types=1);

/* Never print PHP diagnostics into the response body in production.
 *
 * This is not cosmetic. Vercel runs PHP 8.5, where curl_close() is
 * deprecated; the resulting warning was being emitted before the JSON of the
 * /enquiry endpoint, so every AJAX form submission returned a body like
 * "<br /><b>Deprecated</b>: ...{"ok":true}". That is not valid JSON, so
 * response.json() threw in the browser and the form showed its generic
 * failure message to the visitor even though the lead had been saved
 * correctly. Silent, and the worst possible failure for a lead-gen site.
 *
 * Errors still go to the log (visible in Vercel's function logs), they just
 * never reach the response. Local dev keeps them visible on screen. */
/**
 * Read an environment variable from every place a host might put it.
 *
 * getenv() alone is not reliable here. Depending on the SAPI and on PHP's
 * variables_order ini setting, platform-injected variables can land in $_ENV
 * or $_SERVER without ever reaching getenv(). That is not theoretical: with
 * getenv() alone, POSTGRES_URL read as missing on Vercel, every database call
 * threw, and because the lead path deliberately fails soft, enquiries were
 * accepted and silently dropped. It was provable from outside: the rate
 * limiter is Postgres-backed and 12 consecutive posts never tripped a limit
 * of 10 per hour.
 */
function env_var(string $key, ?string $default = null): ?string
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? null;
    }
    return ($value === null || $value === '') ? $default : (string) $value;
}

$isServerless = env_var('VERCEL') !== null || env_var('AWS_LAMBDA_FUNCTION_NAME') !== null;
ini_set('display_errors', $isServerless ? '0' : '1');
ini_set('log_errors', '1');
error_reporting(E_ALL);

date_default_timezone_set('Asia/Kolkata');

define('SITE_NAME', 'VTurnU');
define('SITE_TAGLINE', 'Together we turn heads');
define('SITE_URL', 'https://vturnu.com'); // canonical production URL
define('CONTACT_PHONE', '+91 93637 31498');
define('CONTACT_PHONE_HREF', 'tel:+919363731498');
define('CONTACT_WHATSAPP', '919363731498');
define('CONTACT_EMAIL', 'connect@vturnu.com');
// Single source of truth: everything that shows a number uses CONTACT_PHONE.
define('FORM_PHONE', CONTACT_PHONE);
// Where every form submission is delivered.
define('ENQUIRY_TO', 'connect@vturnu.com');
define('COPYRIGHT', 'Copyright © 2025 VTurnU. All rights reserved.');

define('BASE_PATH', dirname(__DIR__));

// Social profiles
define('SOCIAL_LINKS', [
    'LinkedIn'  => 'https://www.linkedin.com/company/vturnu',
    'Facebook'  => 'https://www.facebook.com/VTurnUDigital',
    'Twitter'   => 'https://x.com/VTurnU_Digital',
    'Instagram' => 'https://www.instagram.com/vturnu',
]);

/* Third-party profiles of the business. Not shown in the footer; they go into
   the Organization schema's sameAs so search and AI engines can tie every
   directory listing back to this one entity. Add a profile here as soon as a
   new listing goes live. */
define('ENTITY_PROFILES', [
    'https://www.crunchbase.com/organization/vturnu',
    'https://clutch.co/profile/vturnu-digital-solutions',
    'https://themanifest.com/company/vturnu-digital-solutions',
    'https://www.goodfirms.co/company/vturnu',
    'https://selectedfirms.co/agency/vturnu',
    'https://superbcompanies.com/organizations/vturnu/',
    'https://techreviewer.co/companies/vturnu',
    'https://www.g2.com/products/vturnu/',
    'https://www.producthunt.com/products/vturnu',
    'https://www.ambitionbox.com/overview/vturnu-overview',
    'https://www.trustpilot.com/review/vturnu.com',
    'https://medium.com/@vturnu',
    'https://www.sortlist.com/agency/vturnu',
    'https://www.brownbook.net/business/56074057/vturnu',
    /* Added 17 Dec 2026 from the approved rows of the owner's listings
       sheet. Only live, owner-confirmed profiles on credible platforms. */
    'https://www.designrush.com/agency/profile/vturnu-digital-solutions-llp',
    'https://www.behance.net/vturnudigital',
    'https://www.f6s.com/vturnu',
    'https://builtin.com/company/vturnu',
    'https://theorg.com/org/vturnu',
    'https://www.owler.com/company/vturnu',
    'https://www.agencyspotter.com/vturnu',
    'https://techbehemoths.com/company/vturnu',
    'https://www.techimply.com/profile/vturnu',
    'https://www.pickanagency.com/agencies/vturnu',
    'https://hubstafftalent.net/agencies/vturnu',
    'https://www.edvido.com/agency/vturnu',
    'https://www.webdesignawards.io/creators/vturnu',
    'https://techreviewer.co/companies/vturnu',
]);

/* Trust badges: the independent places a buyer can check us. THIS LIST IS THE
   ONE PLACE TO ADD, REMOVE OR REORDER A BADGE. It feeds every placement (home
   hero, footer strip, About card, Contact page) through render_trust_badges()
   in includes/trust-kit.php. To add one: an entry here plus its logo file in
   assets/img/badges/. Display order is list order.

   Every badge is drawn as the same tile, so the fields below only describe
   the platform:
   - key, name, url   a short id, the platform's name, our profile there
   - logo, logo_w/h   the logo file and its intrinsic size
   - size             the height the logo is shown at, in px, chosen so every
                      logo carries the same visual weight (a square icon needs
                      more height than a long wordmark)
   - color            the platform's brand colour, used for the hover glow
   - rating           our average rating there, copied by hand on the date in
                      'checked'. Never rounded up. Leave it out while the
                      platform has no reviews: the tile then shows the logo only.
   - follow           true only where the platform's verification needs a
                      followed link (TechBehemoths, owner, 7 Nov 2026; Pick an
                      Agency, owner, 8 Nov 2026, after its check rejected the
                      nofollow link). Every other badge link is nofollow.
   - alt, attr        the image alt and link attribute a platform's own badge
                      snippet uses, kept as given so its verification bot finds it
                      (a text-only snippet's link text becomes the alt)
   - only             the one placement a badge is limited to: hero, footer or
                      card. Leave it out and the badge shows in all of them.
   - home             false keeps the badge off the home page, footer included
                      (Pick an Agency: footer only, never on the home page,
                      owner, 8 Nov 2026). Its url keeps the ref code from the
                      platform's snippet. */
define('TRUST_BADGES', [
    ['key' => 'google', 'name' => 'Google', 'url' => 'https://g.page/r/Cae7OU9v9lRbEBM/',
     'logo' => '/assets/img/badges/google-g.svg', 'logo_w' => 48, 'logo_h' => 48, 'size' => 24,
     'color' => '#4285F4', 'rating' => '4.8', 'checked' => '2026-11-07'],
    ['key' => 'clutch', 'name' => 'Clutch', 'url' => 'https://clutch.co/profile/vturnu-digital-solutions',
     'logo' => '/assets/img/badges/clutch.svg', 'logo_w' => 406, 'logo_h' => 115, 'size' => 15,
     'color' => '#E62415', 'rating' => '4.8', 'checked' => '2026-11-07'],
    ['key' => 'goodfirms', 'name' => 'GoodFirms', 'url' => 'https://www.goodfirms.co/company/vturnu',
     'logo' => '/assets/img/badges/goodfirms.svg', 'logo_w' => 190, 'logo_h' => 37, 'size' => 17,
     'color' => '#B8913F'],
    ['key' => 'techbehemoths', 'name' => 'TechBehemoths', 'url' => 'https://techbehemoths.com/company/vturnu',
     'logo' => 'https://cdn.techbehemoths.com/public/static/validation/tb-verified-logo.svg', 'logo_w' => 123, 'logo_h' => 40, 'size' => 36,
     'color' => '#3672FF', 'follow' => true, 'alt' => 'TechBehemoths Verification', 'attr' => 'data-techbehemoths-verification'],
    ['key' => 'pickanagency', 'name' => 'Pick an Agency', 'url' => 'https://www.pickanagency.com/agencies/vturnu?ref=pa-7bae742b96f463046dc0485ce450913f',
     'logo' => '/assets/img/badges/pickanagency.svg', 'logo_w' => 701, 'logo_h' => 103, 'size' => 17,
     'color' => '#5E2EE5', 'follow' => true, 'alt' => 'Featured on Pick an Agency', 'only' => 'footer', 'home' => false],
]);

/* Countries the business targets. These drive areaServed in the structured data
   that search and AI engines read. They are deliberately not listed on any page. */
/* Last site-wide content change. Update when many pages change at once:
   the sitemap and schema report it, and search engines recrawl on it. */
define('SITE_UPDATED', '2026-11-14');

define('TARGET_MARKETS', [
    'India', 'United Arab Emirates', 'Saudi Arabia', 'Qatar', 'Singapore', 'Malaysia', 'Indonesia',
    'Australia', 'United Kingdom', 'United States', 'Canada', 'South Africa', 'Nigeria', 'Kenya',
]);

// Business facts, used by the Organization schema.
/* Shown only to visitors in India: see gst_visible() in includes/security.php.
   Deliberately absent from JSON-LD, which every country and crawler reads. */
define('GSTIN', '33ABAFV8139L2ZS');
define('LEGAL_NAME', 'VTurnU Digital Solutions LLP');
define('FOUNDING_YEAR', '2025');
define('FOUNDER_NAME', 'B. Vignesh');
define('FOUNDER_TITLE', 'Founder & CEO');
/* Who the CRM signs proposals and acknowledgements as, until the admin
   Settings page saves another name. Kept apart from the founder named above:
   the owner's choice (4 Nov 2026) is that proposals come from Kalpana V. */
define('CRM_SENDER_NAME', 'Kalpana V');
define('CRM_SENDER_TITLE', 'Founder');

/* ------------------------------------------------------------------ */
/* Security: CSRF signing key + reCAPTCHA v3 credentials              */
/* ------------------------------------------------------------------ */

// Signs the stateless CSRF token embedded in every form (no PHP session
// needed for anonymous visitors) and the admin session cookie. Generated once with random_bytes(32); changing it
// invalidates every token currently sitting in an open tab.
//
// Set SECURITY_SECRET in the Vercel dashboard. No real value belongs in this
// file: the fallback below only keeps local development running.
define('SECURITY_SECRET', env_var('SECURITY_SECRET', 'local-development-only'));

// From https://www.google.com/recaptcha/admin (reCAPTCHA v3). Until real
// keys are set, security_recaptcha_ok() passes every submission through
// rather than blocking real customers on a misconfigured site key.
define('RECAPTCHA_SITE_KEY', '6LfgqIMtAAAAAOM2_Z4QgkIqg6JPWG3sJ9QpWhhg');
define('RECAPTCHA_SECRET_KEY', env_var('RECAPTCHA_SECRET_KEY', ''));

/**
 * ISO 3166-1 alpha-2 country code -> E.164 calling code, for prefilling
 * the phone field based on the visitor's detected country. Every country and
 * territory with its own calling code (245, from libphonenumber's metadata,
 * 9 Nov 2026); countries that share a code (+1, +7, +44, +61...) are listed
 * one by one, so the visitor's own country can be preselected.
 */
define('COUNTRY_DIAL_CODES', [
    'AF'=>'+93','AX'=>'+358','AL'=>'+355','DZ'=>'+213','AS'=>'+1','AD'=>'+376','AO'=>'+244','AI'=>'+1',
    'AG'=>'+1','AR'=>'+54','AM'=>'+374','AW'=>'+297','AC'=>'+247','AU'=>'+61','AT'=>'+43','AZ'=>'+994',
    'BS'=>'+1','BH'=>'+973','BD'=>'+880','BB'=>'+1','BY'=>'+375','BE'=>'+32','BZ'=>'+501','BJ'=>'+229',
    'BM'=>'+1','BT'=>'+975','BO'=>'+591','BA'=>'+387','BW'=>'+267','BR'=>'+55','IO'=>'+246','VG'=>'+1',
    'BN'=>'+673','BG'=>'+359','BF'=>'+226','BI'=>'+257','KH'=>'+855','CM'=>'+237','CA'=>'+1','CV'=>'+238',
    'BQ'=>'+599','KY'=>'+1','CF'=>'+236','TD'=>'+235','CL'=>'+56','CN'=>'+86','CX'=>'+61','CC'=>'+61',
    'CO'=>'+57','KM'=>'+269','CD'=>'+243','CG'=>'+242','CK'=>'+682','CR'=>'+506','CI'=>'+225','HR'=>'+385',
    'CU'=>'+53','CW'=>'+599','CY'=>'+357','CZ'=>'+420','DK'=>'+45','DJ'=>'+253','DM'=>'+1','DO'=>'+1',
    'EC'=>'+593','EG'=>'+20','SV'=>'+503','GQ'=>'+240','ER'=>'+291','EE'=>'+372','SZ'=>'+268','ET'=>'+251',
    'FK'=>'+500','FO'=>'+298','FJ'=>'+679','FI'=>'+358','FR'=>'+33','GF'=>'+594','PF'=>'+689','GA'=>'+241',
    'GM'=>'+220','GE'=>'+995','DE'=>'+49','GH'=>'+233','GI'=>'+350','GR'=>'+30','GL'=>'+299','GD'=>'+1',
    'GP'=>'+590','GU'=>'+1','GT'=>'+502','GG'=>'+44','GN'=>'+224','GW'=>'+245','GY'=>'+592','HT'=>'+509',
    'HN'=>'+504','HK'=>'+852','HU'=>'+36','IS'=>'+354','IN'=>'+91','ID'=>'+62','IR'=>'+98','IQ'=>'+964',
    'IE'=>'+353','IM'=>'+44','IL'=>'+972','IT'=>'+39','JM'=>'+1','JP'=>'+81','JE'=>'+44','JO'=>'+962',
    'KZ'=>'+7','KE'=>'+254','KI'=>'+686','XK'=>'+383','KW'=>'+965','KG'=>'+996','LA'=>'+856','LV'=>'+371',
    'LB'=>'+961','LS'=>'+266','LR'=>'+231','LY'=>'+218','LI'=>'+423','LT'=>'+370','LU'=>'+352','MO'=>'+853',
    'MG'=>'+261','MW'=>'+265','MY'=>'+60','MV'=>'+960','ML'=>'+223','MT'=>'+356','MH'=>'+692','MQ'=>'+596',
    'MR'=>'+222','MU'=>'+230','YT'=>'+262','MX'=>'+52','FM'=>'+691','MD'=>'+373','MC'=>'+377','MN'=>'+976',
    'ME'=>'+382','MS'=>'+1','MA'=>'+212','MZ'=>'+258','MM'=>'+95','NA'=>'+264','NR'=>'+674','NP'=>'+977',
    'NL'=>'+31','NC'=>'+687','NZ'=>'+64','NI'=>'+505','NE'=>'+227','NG'=>'+234','NU'=>'+683','NF'=>'+672',
    'KP'=>'+850','MK'=>'+389','MP'=>'+1','NO'=>'+47','OM'=>'+968','PK'=>'+92','PW'=>'+680','PS'=>'+970',
    'PA'=>'+507','PG'=>'+675','PY'=>'+595','PE'=>'+51','PH'=>'+63','PL'=>'+48','PT'=>'+351','PR'=>'+1',
    'QA'=>'+974','RE'=>'+262','RO'=>'+40','RU'=>'+7','RW'=>'+250','BL'=>'+590','SH'=>'+290','KN'=>'+1',
    'LC'=>'+1','MF'=>'+590','PM'=>'+508','VC'=>'+1','WS'=>'+685','SM'=>'+378','ST'=>'+239','SA'=>'+966',
    'SN'=>'+221','RS'=>'+381','SC'=>'+248','SL'=>'+232','SG'=>'+65','SX'=>'+1','SK'=>'+421','SI'=>'+386',
    'SB'=>'+677','SO'=>'+252','ZA'=>'+27','KR'=>'+82','SS'=>'+211','ES'=>'+34','LK'=>'+94','SD'=>'+249',
    'SR'=>'+597','SJ'=>'+47','SE'=>'+46','CH'=>'+41','SY'=>'+963','TW'=>'+886','TJ'=>'+992','TZ'=>'+255',
    'TH'=>'+66','TL'=>'+670','TG'=>'+228','TK'=>'+690','TO'=>'+676','TT'=>'+1','TA'=>'+290','TN'=>'+216',
    'TR'=>'+90','TM'=>'+993','TC'=>'+1','TV'=>'+688','VI'=>'+1','UG'=>'+256','UA'=>'+380','AE'=>'+971',
    'GB'=>'+44','US'=>'+1','UY'=>'+598','UZ'=>'+998','VU'=>'+678','VA'=>'+39','VE'=>'+58','VN'=>'+84',
    'WF'=>'+681','EH'=>'+212','YE'=>'+967','ZM'=>'+260','ZW'=>'+263',
]);
