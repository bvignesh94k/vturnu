# Owner away week: Sat 19 Dec to Fri 25 Dec 2026 (automation playbook)

Goal: strengthen vturnu.com off page with real editorial links. Only articles accepted and published by an independent editor count as live. Instant platforms (Medium, DEV, Hashnode, beehiiv) do not count and are not used. All of STANDING-RULES.md applies (free contributions, no paid placements, no link swaps, no AI-assistance wording, no em or en dashes, byline B. Vignesh, Founder & CEO, VTurnU).

## Two runs a day (India time)
1. Morning run, 10:07: reply desk and live desk.
   - Search connect@vturnu.com for replies and bounces since the last REPORT.md entry. Answer each in its own thread under STANDING-RULES.md. Accepted piece: write it to the site's guidelines the same hour (Word file with meta page, cover image, vturnu.com link, bio) and send it in the thread. Bounce: apply the bounce rule the same day.
   - Live desk: run `python3 -I _tools/livecheck_urls.py` (every LIVE row in the tracker: link present and rel), then check each accepted site's page (destinationCRM, Sales & Marketing Management, ContactPigeon, others accepted) by hand with `python3 -I _tools/pageinspect.py URL vturnu.com`. Record new live URLs.
   - Follow-ups only where followups-plan.md lists them. Nothing else is chased.
2. Afternoon run, 16:07: new outreach.
   - Vet and pitch up to 4 new B2B sites a day (hard cap 4, so mailbox reputation stays healthy). Read each site's guidelines in full first. Skip any site that charges, bans AI-assisted text, needs an attestation, runs AI detectors, labels AI pieces, or has no free route. A site already in _do-not-contact.md is never contacted.
   - Where the site accepts a finished article, send the finished article with Word file and cover image in the first email. Otherwise send one short pitch. Every pitch says we are not interested in paid guest posts or paid placements.
   - Candidate queue to read first (hosts are already on the network allow-list): ASCM, Training Journal, Milling MEA, Food Business MEA, Chromatix, iZooto, Environment + Energy Leader. Then further sites found by WebSearch whose hosts are allowed. If a host is blocked, skip that site; never ask for network changes while the owner is away.
   - Log each send in a dated pitches file, add tracker rows, add the 7-day follow-up date to followups-plan.md.
3. Each run: update tracker-rows.csv and REPORT.md (Edit tool, newest entry on top), `git add -f`, commit with the Sonnet 5.5 footer, push to claude/relaxed-ptolemy-sdsepj. Do not message the owner during the week except to flag a real problem. The 26 Dec run writes the 7-day summary.

## Hard limits during this week
- Never pay, swap links, post on LinkedIn, set passwords, enter verification codes or solve CAPTCHAs. No client links unless allowed, relevant and disclosed.
- No new network allow-list requests. No deploys, no merge into main.
- Threads started by other sessions sharing the mailbox are answered only if the owner asks.
- If anything looks wrong (spam complaint, a site objecting to outreach), stop outreach and report.
