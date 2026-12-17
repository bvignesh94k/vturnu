<?php
/**
 * Search updates shown at /updates/, newest first. The admin panel (Search
 * Updates) edits these and adds new ones; its records are stored in
 * content_overrides as type 'update' and laid over this list in pages.php.
 *
 * Fields: title + meta (search; includes/data/seo-meta.php overrides them),
 * h1, short (menu and card name), lede (the short answer), type (UPDATE_TYPES
 * in includes/update-kit.php), status (rolling, complete, announced, info),
 * started (Y-m-d), started_time, scope, rollout (Google's estimate in words),
 * days (that estimate in days, for the calendar), finished (Y-m-d, once Google
 * confirms), checked (when the status was last checked), source (Google's
 * announcement), date (published), modified, read, rich (a file in
 * includes/data/updates/), sections, takeaways, faqs, cta, draft.
 *
 * Facts rule: dates, durations and Google's statements come from Google's
 * Search Status Dashboard and Google Search Central, linked in the article.
 */

return [

'january-2027-core-update' => [
    'rich' => 'january-2027-core-update',
    'title' => 'Google January 2027 Core Update: What Is Confirmed So Far',
    'meta' => 'Google pre-announced a January 2027 core update on 16 December. What Google confirmed about freshness and complex questions, and what to do before it starts.',
    'h1' => 'Google January 2027 Core Update: What Google Has Confirmed and What to Do',
    'short' => 'January 2027 core update',
    'lede' => 'What is confirmed: on 16 December 2026 Google pre-announced a core update for January 2027. Its stated focus is improving how its systems evaluate content, including freshness, especially when people ask longer, more complex questions. It applies to all locations and languages. It has not started, and Google has given no date or length. It was announced while the December core update, released on 2 December, was still rolling out. The core message: do not rewrite everything or change dates. Record a baseline, list the pages whose facts can go stale, and make real, dated updates in small batches.',
    'type' => 'Core update',
    'status' => 'announced',
    'scope' => 'All locations and languages where Google Search is available',
    'rollout' => 'Scheduled for January 2027. Google has given no start date or length',
    'checked' => '2026-12-17',
    'source' => 'https://status.search.google.com/incidents/fU879N8NogSGvAqh2dqp',
    'date' => '2026-12-17',
    'modified' => '2026-12-17',
    'read' => '9 min',
    'faqs' => [
        ['What is the Google January 2027 core update?', 'It is a broad change to Google\'s ranking systems that Google pre-announced on 16 December 2026. Google says it focuses on improving how its systems evaluate content, including freshness, especially when people ask longer, more complex questions. It applies to all locations and languages and is scheduled for release in January 2027.'],
        ['When will the January 2027 core update start?', 'Google has not said. Its notice says only that the update is scheduled to be released in January 2027. Google posted its December release notice 14 days after the release date it gives, so a start may show in your data before the dashboard says so. The Search Status Dashboard is the place to watch.'],
        ['How is it different from the December 2026 core update?', 'They are separate rollouts. Google\'s dashboard says the December update was released on 2 December and may take up to 3 weeks. Its stated focus is understanding and ranking relevant content, longer and more complex questions, and personalized results. The January update names evaluating content and freshness.'],
        ['What does freshness mean here?', 'Google has not defined it in the notice. Our reading is that it matters most for searches where facts change, such as prices, rules, software versions and statistics, and much less for timeless explanations. Treat that as a way to prioritise a review, not a confirmed rule.'],
        ['Should I refresh all my content?', 'No. Review the pages whose facts can go stale and that bring you enquiries or sales, and update them with real changes. Google\'s helpful content questions ask whether you change page dates to seem fresh when the content has not substantially changed, so changing a date alone is the wrong move.'],
        ['Is a core update a penalty?', 'No. Google says core updates are broad changes that do not target specific sites or pages. A penalty for breaking spam policies is a manual action and appears in the Manual actions report in Search Console.'],
        ['What should I do before it starts?', 'Let the December rollout finish, export a Search Console baseline, list your top pages by value, mark those where facts can go stale, fix what is truly out of date in small dated batches, and keep a change log.'],
        ['Will the January update affect AI Overviews?', 'Google has not said. Its documentation says there are no extra requirements to appear in AI Overviews or AI Mode beyond being indexed and eligible to show in Search with a snippet, so current, accurate, reader-first pages remain the goal.'],
    ],
    'cta' => ['Want a Freshness Check on Your Key Pages?', 'Send us your site and the pages that bring you enquiries. A senior strategist replies within one working day.', 'Ask a Strategist'],
],

'december-core-update-2026' => [
    'rich' => 'december-core-update-2026',
    'title' => 'Google December 2026 Core Update: Dates, Focus, What to Do',
    'meta' => 'Google released its December 2026 core update on 2 December and posted the notice on 16 December. Dates, what Google said, how long it may last and how to measure it.',
    'h1' => 'Google December 2026 Core Update: What Is Confirmed and What to Do',
    'short' => 'December 2026 core update',
    'lede' => 'What is confirmed: Google\'s Search Status Dashboard says it released the December 2026 core update on 2 December 2026, but the entry was posted only on 16 December. It applies to all locations and languages, and Google says the rollout may take up to 3 weeks, which would end around 23 December. Google had pre-announced it on 24 November, with a focus on how its systems understand and rank relevant content, including for longer and more complex questions, plus better personalized results. The core message: it began on 2 December, so use 25 November to 1 December as your nearest "before" week, change nothing important until Google posts the finish and one more full week has passed, and remember that the 8 to 9 December spam update ran inside the same window.',
    'type' => 'Core update',
    'status' => 'rolling',
    'started' => '2026-12-02',
    'scope' => 'All locations and languages where Google Search is available',
    'rollout' => 'Google says up to 3 weeks from 2 December, so about 23 December',
    'days' => 21,
    'checked' => '2026-12-17',
    'source' => 'https://status.search.google.com/incidents/AXrqxXXdtSjj3672ux7X',
    'date' => '2026-12-09',
    'modified' => '2026-12-17',
    'read' => '11 min',
    'faqs' => [
        ['What is the Google December 2026 core update?', 'It is a broad change to Google\'s ranking systems. Google pre-announced it on 24 November 2026, and its dashboard says it was released on 2 December 2026. Google says it focuses on multiple improvements to how its systems understand and rank relevant content, including for longer and more complex questions, and on improving personalized results for people with personalization turned on.'],
        ['When did the December 2026 core update start?', 'Google\'s Search Status Dashboard says it was released on 2 December 2026. The entry saying so was posted on 16 December at 8:35 a.m. Pacific time. When we checked on 9 December the dashboard still showed only the 24 November pre-announcement, and the 16 December entry does not explain the gap.'],
        ['When will the December 2026 core update finish?', 'Google has not posted a finish. The dashboard says the rollout may take up to 3 weeks, which counted from 2 December is about 23 December. Google Search Central\'s LinkedIn post about the release says Google expects the rollout to be complete in 1 to 2 weeks from the post. We rely on the dashboard and will update this page when Google confirms the end.'],
        ['Is it related to the December 2026 spam update?', 'They are separate rollouts, but they overlapped. The core update began on 2 December. The spam update started on 8 December and Google marked it complete on 9 December, about 28 hours later, so it ran inside the core update\'s window. A traffic change in that window could come from either, so keep a dated log.'],
        ['What should I do now that it is rolling out?', 'Export Search Console data for 25 November to 1 December as your before week, mark 2 December and 8 to 9 December in a change log, check Manual actions and Security issues, and avoid big edits to important pages until Google posts the finish and one more full week has passed. Search Console keeps 16 months of data, so the before week is still there.'],
        ['Is a core update a penalty?', 'No. Google says core updates are broad changes that do not target specific sites or pages. A penalty for breaking spam policies is a manual action and appears in the Manual actions report in Search Console.'],
        ['What does "longer and more complex questions" mean for my content?', 'Google has not said which pages gain or lose. Our reading is that pages which answer a whole situation, including the obvious follow-up questions, are better matched to long queries than pages that only define a term. Treat that as a way to prioritise a review, not a confirmed rule.'],
        ['Does personalization change how I check results?', 'Yes. Two people can see different results for the same search, so your own browser or one rank tracker position is not proof of a change. Search Console averages across many searches and is the record to use.'],
        ['Is another core update coming?', 'Yes. On 16 December 2026 Google pre-announced a January 2027 core update, scheduled for release in January 2027. Google says it focuses on improving how its systems evaluate content, including freshness, especially when people ask longer, more complex questions. It gave no start date or length.'],
    ],
    'cta' => ['Want Help Reading Your Numbers Once It Ends?', 'Send us your site and the dates your traffic changed. A senior strategist replies within one working day.', 'Ask a Strategist'],
],

'december-spam-update-2026' => [
    'rich' => 'december-spam-update-2026',
    'title' => 'Google December 2026 Spam Update: What It Means, What to Do',
    'meta' => 'Google\'s December 2026 spam update ran from 8 to 9 December. What Google confirmed, what its guide says about recovery, a spam policy self-check and a plan.',
    'h1' => 'Google December 2026 Spam Update: What It Is and What to Do',
    'short' => 'December 2026 spam update',
    'lede' => 'What happened: Google began its December 2026 spam update on 8 December 2026 at 12:29 a.m. Pacific time (1:59 p.m. IST) and marked the rollout complete on 9 December at 4:43 a.m. Pacific time (6:13 p.m. IST), about 28 hours later, worldwide and in every language. Google had said it might take up to a week. It did not say which spam types the update targets. The core message: a spam update is better enforcement of rules Google already published, not a re-ranking like a core update. If your traffic fell, find the date and the pattern first, check Manual actions, then fix only real policy problems. Google says recovery can take months, and that for link spam, changes might not bring an improvement. Note also that Google\'s December core update, released on 2 December, was still rolling out, so this spam update ran inside it.',
    'type' => 'Spam update',
    'status' => 'complete',
    'started' => '2026-12-08',
    'started_time' => '12:29 a.m. Pacific time (1:59 p.m. IST)',
    'scope' => 'Globally and all languages',
    'rollout' => 'Google estimated up to a week; it took about 28 hours',
    'days' => 7,
    'finished' => '2026-12-09',
    'checked' => '2026-12-17',
    'source' => 'https://status.search.google.com/incidents/heo3hA3QQ3rnMjqxFW5z',
    'date' => '2026-12-09',
    'modified' => '2026-12-17',
    'read' => '11 min',
    'faqs' => [
        ['What is the Google December 2026 spam update?', 'It is an improvement to Google\'s automated spam-detection systems that began on 8 December 2026 and finished on 9 December 2026, and applies globally and to all languages. Google\'s guide says such improvements are called spam updates, and that sites breaking its spam policies may rank lower or not appear at all.'],
        ['When did the December 2026 spam update finish?', 'Google\'s Search Status Dashboard says the rollout was complete as of 9 December 2026, posted at 4:43 a.m. Pacific time (6:13 p.m. IST). That is about 28 hours after the 12:29 a.m. start on 8 December, against Google\'s estimate of up to a week. Search Engine Roundtable had reported that Google\'s LinkedIn post said up to two weeks.'],
        ['Which spam does the December 2026 spam update target?', 'Google has not said. It points site owners to its spam policies. Some coverage says the update does not target link spam, but that is the outlet\'s view and not a Google statement.'],
        ['Is a spam update the same as a core update?', 'No. A spam update improves detection of spam-policy violations. A core update is a broad re-ranking of how pages are compared and does not target specific sites. Google\'s dashboard says the December 2026 core update was released on 2 December and may take up to 3 weeks, so the spam update ran inside it.'],
        ['How do I know if the spam update hit my site?', 'Nothing is sent to you. Check that the drop started on or after 8 December, whether specific pages or a template fell rather than the whole site, and the Manual actions and Security issues reports in Search Console. A drop that began earlier cannot be this update, and a drop between 2 and 8 December points to the core update instead.'],
        ['Can I recover from a spam update?', 'Sometimes. Google says that making changes may help if its automated systems learn over a period of months that the site complies with its spam policies. For link spam updates, it says changes might not generate an improvement, because the ranking benefit the links gave is lost.'],
        ['Is a spam update a manual action?', 'No. A manual action is applied by a human reviewer and appears in the Manual actions report in Search Console. A spam update is automated and sends no message.'],
        ['Does the spam update affect AI Overviews?', 'Google has not said. Its documentation says there are no extra requirements to appear in AI Overviews or AI Mode beyond being indexed and eligible to show in Search with a snippet, so policy-clean, reader-first pages remain the goal.'],
    ],
    'cta' => ['Not Sure Whether the Spam Update Hit Your Site?', 'Send us your site and the dates your traffic changed. A senior strategist replies within one working day.', 'Ask a Strategist'],
],

'november-core-update-2026' => [
    'rich' => 'november-core-update-2026',
    'title' => 'Google November 2026 Core Update: Dates, Impact, Next Steps',
    'meta' => 'Google\'s November 2026 core update ran from 10 to 24 November. What it is, when to check your traffic and what to do if rankings dropped.',
    'h1' => 'Google November 2026 Core Update: What It Is and What to Do',
    'short' => 'November 2026 core update',
    'lede' => 'What happened: Google rolled out its November 2026 core update from 10 November (10:06 a.m. Pacific time) to 24 November 2026 (6:03 a.m. Pacific time), about 14 days, worldwide and in every language. The core message: this was a broad re-ranking, not a penalty, and Google gave no new guidance. If your traffic moved, do not rewrite pages in a hurry. Wait until after 1 December, compare 25 November to 1 December with 3 to 9 November in Search Console, and improve only the pages that lost ground.',
    'type' => 'Core update',
    'status' => 'complete',
    'started' => '2026-11-10',
    'started_time' => '10:06 a.m. Pacific time (11:36 p.m. IST)',
    'scope' => 'All countries and all languages',
    'rollout' => 'Google estimated up to 2 weeks; it took about 14 days',
    'days' => 14,
    'finished' => '2026-11-24',
    'checked' => '2026-11-24',
    'source' => 'https://status.search.google.com/incidents/WLxcJyC6jMWMfryxsKMc',
    'date' => '2026-11-12',
    'modified' => '2026-11-24',
    'read' => '11 min',
    'faqs' => [
        ['What is the Google November 2026 core update?', 'It is a broad change to Google\'s ranking systems that started on 10 November 2026 and applies to all countries and languages. Google described it as a regular update designed to better surface relevant, satisfying content.'],
        ['When did the November 2026 core update finish?', 'Google confirmed on its Search Status Dashboard that the rollout was complete on 24 November 2026 at 6:03 a.m. Pacific time (9:03 a.m. Eastern, 7:33 p.m. in India), after about 14 days. Google had estimated up to two weeks.'],
        ['Is a core update a penalty?', 'No. A core update changes how Google compares pages across the web and does not target specific sites. A penalty for breaking Google\'s spam policies is a manual action, and it appears in the Manual actions report in Search Console.'],
        ['How do I know if the core update affected my site?', 'The rollout is complete, so wait one more full week, which ends on 1 December. Then compare 25 November to 1 December with 3 to 9 November in Search Console, page by page, and check whether rankings, impressions or only clicks changed.'],
        ['What should I do if my traffic dropped?', 'Avoid quick fixes. Review your most affected pages against Google\'s helpful content questions, improve them for readers and give the changes time. Some improvements show within days; others take months or the next core update.'],
        ['Does the November 2026 core update affect AI Overviews?', 'Google has not said. Its documentation says there are no extra requirements to appear in AI Overviews or AI Mode beyond being indexed and eligible to show in Search with a snippet, so the same quality work applies.'],
        ['Why does the timing matter for online stores?', 'The first full week after the rollout ended includes Thanksgiving, Black Friday and Cyber Monday. Compare with the same weeks last year as well, so holiday demand is not mistaken for a ranking change.'],
        ['How many core updates has Google released in 2026?', 'Three by the end of November: the March 2026 core update (started 27 March), the May 2026 core update (21 May) and the November 2026 core update (10 November), according to Google\'s Search Status Dashboard. Google has since released a fourth, the December 2026 core update, on 2 December.'],
    ],
    'cta' => ['Not Sure What the Update Did to Your Site?', 'Send us your site and the dates your traffic changed. A senior strategist replies within one working day.', 'Ask a Strategist'],
],

];
