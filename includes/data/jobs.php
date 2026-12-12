<?php
/**
 * Open roles shown at /careers/, in this order. THIS LIST IS THE ONE PLACE TO
 * ADD, EDIT OR CLOSE A JOB: the careers page, the job page at /careers/<slug>/,
 * its application form, the JobPosting markup, the sitemap and llms.txt all
 * read it. To close a role, delete its entry or set 'open' => false (the page
 * then answers 404 and leaves the sitemap).
 *
 * Fields: title, track (picks the one extra link the form asks for, see
 * CAREER_TRACKS in includes/careers.php: marketing = LinkedIn, design = Behance,
 * development = portfolio, video = showreel, writing = samples, other = LinkedIn),
 * experience, months (minimum experience in months, for the markup), posted (Y-m-d), line (card text), lede,
 * hero (headline), groups (responsibilities: [tag, heading, bullets]), groups_h,
 * groups_p, need, plus, art (hero drawing), meta and seo title in seo-meta.php.
 * Optional, shown only once they are known: type (Full-time, Part-time, Contract
 * or Internship), closes (Y-m-d), and remote_in (the country applicants must live
 * in). Google for Jobs needs remote_in on a remote job, so the JobPosting markup
 * is printed only when it is set.
 */

return [

'seo-aeo-geo-specialist' => [
    'title' => 'SEO/AEO/GEO Specialist',
    'track' => 'marketing',
    'experience' => '1 to 2 years',
    'months' => 12,
    'remote_in' => 'India',
    'posted' => '2026-12-12',
    'art' => 'search',
    'line' => 'Help brands get found on Google, picked as the answer, and named by ChatGPT, Gemini and Perplexity.',
    'hero' => 'Get brands found, quoted and cited',
    'lede' => 'Search now has three finish lines: the ranking, the answer box and the AI reply. You will work on all three, with a senior strategist setting the plan and reviewing your work.',
    'groups_h' => 'One search, three jobs',
    'groups_p' => 'These are junior-level responsibilities. You own the tasks, and a senior strategist owns the strategy.',
    'groups' => [
        ['SEO', 'Get the page found', [
            'Research keywords for the pages you are given and match each one to what the searcher wants',
            'Write page titles, meta descriptions, headings and image alt text',
            'Add internal links between related pages',
            'Run routine checks for broken links, redirects, indexing and page speed, then report what you find',
        ]],
        ['AEO', 'Get the answer picked', [
            'Turn real customer questions into short, direct answers and FAQs',
            'Add structured data to pages and test it before it goes live',
            'Track a set list of questions in featured snippets and AI Overviews',
        ]],
        ['GEO', 'Get the brand cited', [
            'Run a fixed set of prompts in ChatGPT, Gemini and Perplexity, and record which brands are named and which sources are cited',
            'Keep company facts the same across the website, profiles and listings',
            'List the third-party pages AI tools cite, so the team knows where to earn a mention',
        ]],
        ['Every week', 'Keep the record straight', [
            'Update the client report from Google Search Console and Google Analytics',
            'Log every change you make with its date, so results can be traced to a cause',
            'Brief writers and developers on the fixes a page needs',
        ]],
    ],
    'need' => [
        '1 to 2 years of hands-on SEO work, at an agency, in-house or on your own sites',
        'Working knowledge of Google Search Console and Google Analytics 4',
        'Practice with at least one SEO tool, such as Ahrefs, Semrush or Screaming Frog',
        'Enough HTML to read a page\'s source and spot a missing tag',
        'Clear written English',
        'Real curiosity about how AI tools choose what to cite',
    ],
    'plus' => ['WordPress or Shopify', 'Looker Studio dashboards', 'JSON-LD written by hand', 'A site or blog you have grown yourself'],
],

'graphic-designer' => [
    'title' => 'Graphic Designer',
    'track' => 'design',
    'experience' => '1 to 2 years',
    'months' => 12,
    'remote_in' => 'India',
    'posted' => '2026-12-12',
    'art' => 'artboard',
    'line' => 'Design custom presentations, videos, social media posters, brochures and flyers from a blank artboard.',
    'hero' => 'Start from a blank artboard',
    'lede' => 'Every piece is custom: presentations, videos, social posts, brochures and flyers. You bring the idea and the craft, and the team brings the brief and honest feedback.',
    'groups_h' => 'Five formats, one eye',
    'groups_p' => 'What you will design, each shown in its usual shape.',
    'groups' => [
        ['deck', 'Presentations', [
            'Professional PPTs for sales, pitches and company profiles',
            'Editable slide masters, charts and icons the client can reuse',
        ]],
        ['video', 'Video designs', [
            'Short promos and reels with motion graphics, text and captions',
            'Versions cut for vertical, square and widescreen',
        ]],
        ['social', 'Social media posters', [
            'Posters, carousels and campaign sets for LinkedIn, Instagram and Facebook',
            'One idea resized cleanly for every platform',
        ]],
        ['brochure', 'Brochures', [
            'Multi-page and folded layouts for products and services',
            'Print-ready files with correct bleed, margins and CMYK colour',
        ]],
        ['flyer', 'Flyers', [
            'Single-page designs with one clear message and one clear action',
            'Print and digital versions from the same artwork',
        ]],
    ],
    'daily' => [
        'Turn a rough brief into an original layout, not a filled-in template',
        'Follow each client\'s brand guidelines for logo, colour and type',
        'Take feedback well and turn changes around on time',
        'Keep source files named, layered and easy for a teammate to open',
    ],
    'need' => [
        '1 to 2 years of design work, at an agency, in-house or freelance',
        'Confident in Adobe Photoshop and Illustrator',
        'Able to edit video in Premiere Pro, After Effects or a similar tool',
        'Able to build polished decks in PowerPoint or Google Slides',
        'A good eye for type, spacing and hierarchy',
        'A Behance profile showing your own work',
    ],
    'plus' => ['Figma', 'InDesign', 'Illustration or 3D', 'Designing with AI image tools, and knowing when not to'],
],

];
