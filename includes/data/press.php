<?php
/**
 * Press and bylines registry for /press/. One place to add coverage.
 * Fields: outlet, title, url, kind (coverage|byline|interview), note.
 * Rules: real, public, editorial pages only. No self-issued press releases,
 * no paid placements. 'checked' records the date the live page was loaded
 * logged out from this session; 'reported' marks items taken from the
 * owner's publication records where the host blocks automated checks.
 * The owner click-verifies 'reported' items; change them to 'checked' then.
 * Display order is list order within each kind.
 */

$PRESS = [
    [
        'outlet' => 'MarketScale',
        'title'  => '1 in 4 of the web\'s most linked sites name an AI crawler to block, VTurnU study finds',
        'url'    => 'https://www.marketscale.com/industries/marketing-tech/1-in-4-of-the-webs-most-linked-sites-name-an-ai-crawler-to-block-vturnu-study-finds',
        'kind'   => 'coverage',
        'note'   => 'Independent coverage of VTurnU research on AI crawler access',
        'reported' => '2026-12-17',
    ],
    [
        'outlet' => 'Selected Firms',
        'title'  => 'Interview with Vignesh, CEO of VTurnU',
        'url'    => 'https://selectedfirms.co/interview/vignesh-ceo-of-vturnu',
        'kind'   => 'interview',
        'note'   => 'On qualified leads over traffic, and how the agency works',
        'reported' => '2026-12-17',
    ],
    [
        'outlet' => 'SME Today',
        'title'  => 'Five free checks that tell a UK small business whether AI assistants can find it',
        'url'    => 'https://www.smetoday.co.uk/marketing/five-free-checks-that-tell-a-uk-small-business-whether-ai-assistants-can-find-it/',
        'kind'   => 'byline',
        'note'   => 'Practical AI findability checks for small businesses',
        'checked' => '2026-12-17',
    ],
    [
        'outlet' => 'Cybersecurity Insiders',
        'title'  => 'Subscription bombing: the sign-up form attack security teams leave to marketing',
        'url'    => 'https://www.cybersecurity-insiders.com/subscription-bombing-the-sign-up-form-attack-security-teams-leave-to-marketing/',
        'kind'   => 'byline',
        'note'   => 'Where marketing forms and security meet',
        'checked' => '2026-12-17',
    ],
    [
        'outlet' => 'nasscom Community',
        'title'  => 'AI agents read your website before your buyers do: a five-layer readiness framework',
        'url'    => 'https://community.nasscom.in/communities/digital-transformation/ai-agents-read-your-website-your-buyers-do-five-layer-readiness',
        'kind'   => 'byline',
        'note'   => 'AI agent readiness for Indian tech firms',
        'checked' => '2026-12-17',
    ],
    [
        'outlet' => 'Growth Folks',
        'title'  => 'B2B landing page testing when traffic is too low for A/B tests',
        'url'    => 'https://growthfolks.io/business/how-to-improve-b2b-landing-page-with-low-traffic/',
        'kind'   => 'byline',
        'note'   => 'Improving pages without a testing-grade sample',
        'checked' => '2026-12-17',
    ],
    [
        'outlet' => 'MSDynamicsWorld',
        'title'  => 'The first thing I look for in a Microsoft Dynamics 365 case study',
        'url'    => 'https://msdynamicsworld.com/story/first-thing-i-look-microsoft-dynamics-365-case-study',
        'kind'   => 'byline',
        'note'   => 'Reading enterprise case studies like a buyer',
        'checked' => '2026-12-17',
    ],
    [
        'outlet' => 'Compare the Cloud',
        'title'  => 'Hosting choices that quietly decide search visibility: caching, rendering and bots',
        'url'    => 'https://www.comparethecloud.net/opinions/hosting-choices-that-quietly-decide-search-visibility-caching-rendering-and-bot',
        'kind'   => 'byline',
        'note'   => 'Infrastructure decisions that shape crawling and indexing',
        'reported' => '2026-12-17',
    ],
    [
        'outlet' => 'Dynamic Business',
        'title'  => 'Our chat assistant said OK, the email never arrived',
        'url'    => 'https://dynamicbusiness.com/small-business-resources/our-chat-assistant-said-ok-the-email-never-arrived',
        'kind'   => 'byline',
        'note'   => 'Chat assistants and the promises they make for you',
        'reported' => '2026-12-17',
    ],
    [
        'outlet' => 'SIIT',
        'title'  => 'AI SEO checklist: how to get cited by ChatGPT, Copilot and Google AI Overviews',
        'url'    => 'https://siit.co/guestposts/ai-seo-checklist-how-to-get-cited-by-chatgpt-copilot-and-google-ai-overviews/',
        'kind'   => 'byline',
        'note'   => 'A working checklist for AI citations',
        'reported' => '2026-12-17',
    ],
];
