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


## UPDATE 19 Dec 2026 (owner instructions, supersede the outreach limits above)
Network access is now unrestricted, so any publisher's pages can be read. The 4-a-day cap and the fixed candidate queue no longer apply.

### Volume and timing (India time)
- 10:07 morning run: reply desk and live desk, as above.
- 12:07 outreach run A: 8 new pitches.
- 16:07 outreach run B: 7 new pitches.
- Target: at least 15 new, well-vetted pitches a day across the six websites. Quality first: every site is read in full (guidelines, recent posts, contact route) before sending, and a site that does not meet the bar is not padded in to hit the number. Report the real count.

### Six websites and how to split the 15
1. vturnu.com (own): about 7 a day. Byline: B. Vignesh, Founder & CEO, VTurnU.
2. Client sites, about 8 a day rotated (2 each, about 1 to 2 per client per run):
   - saiimpression.com: byline B. Vignesh, Digital Marketing Consultant at Sai Impression
   - firstchoiceautopart.com: byline B. Vignesh, Digital Marketing Consultant at Firstchoice Used Auto Parts
   - floweazy.com: byline B. Vignesh, Digital Marketing Consultant at FlowEazy
   - groviya.com: byline B. Vignesh, Digital Marketing Consultant at Groviya
   - pemotech.in: byline B. Vignesh, Digital Marketing Consultant at Pemotech Solution
   Before the first pitch for a client, read that client's own website and use only facts printed there (services, location, audience). Never invent results, clients, numbers or quotes. Pick sites in that client's niche (printing and branding, used auto parts, ERP and AI automation, IT consulting, Pemotech's field as its website states).
   Before pitching a site for a client, search the Sent folder for that site's domain; another session also pitches for Groviya and FlowEazy, and a site already contacted by anyone is skipped.

### Links in every article
- Every article, own or client, carries at least one link to vturnu.com (in the author bio at minimum: "B. Vignesh is a digital marketing consultant at <Client> and the Founder & CEO of VTurnU" with vturnu.com linked). The client link goes in the bio or body where the site's link rules allow. Never exceed a site's link limit; if it allows only one link, the bio link is vturnu.com for own articles and the client link for client articles, with VTurnU still named.
- The author's tie to VTurnU and to the client is always stated, never hidden.

### Sites that do not accept AI-written or AI-assisted content
Do not submit to them and do not tell an editor that a piece was written without AI help. Instead, log the site, its rule and a suggested topic in `owner-to-write.md` so the owner can write that piece personally on return. If an editor replies that they do not accept AI content, reply politely without any claim about how the piece was written, thank them, say the author will come back if he can write one personally, and log it in `owner-to-write.md`.

### Expectations
Most editors take one to four weeks and many are away over Christmas, so 10 live articles in this week cannot be promised. Push every accepted piece the same hour so any approval becomes live as fast as the editor allows.

### Owner approval (19 Dec 2026)
The owner confirmed: client pieces may be pitched under the byline "B. Vignesh, Digital Marketing Consultant at <client>" for all five clients (Sai Impression, Firstchoice Used Auto Parts, FlowEazy, Groviya, Pemotech Solution).

### Owner is fully unavailable 19 to 25 Dec (nothing may wait on the owner)
- Sites that ban AI-written or AI-assisted content are skipped silently and replaced by another eligible site in the same run, so the daily count of 15 is not reduced. owner-to-write.md is only a log; nothing in it blocks the week's work.
- Every article is written and sent here, start to finish. Never send the owner a draft to approve or edit during the week.

### Priority order for each outreach run (fastest route to live first)
1. Repeat contributions to editors who already published us, each with a new, unique topic: Cybersecurity Insiders (Grazielle Sadia invited more articles on 16 Dec; another session already offered her a FlowEazy topic, so offer a different topic for vturnu.com and do not duplicate the FlowEazy offer), SME Today, GrowthFolks, MSDynamicsWorld (client topics for FlowEazy or Groviya only if the Sent folder shows no recent pitch there). One repeat pitch per site this week.
2. Sites whose guidelines state a review time of 14 days or less, or that publish contributor articles weekly.
3. Other well-vetted B2B sites in the niche.
In every case the finished article, Word file and cover image go in the first email wherever the site accepts a finished piece.

### When an editor objects to AI (owner instruction, 19 Dec 2026)
If an editor replies that they will not accept AI-written content, answer once, politely and honestly, in that thread. Say, in natural words and in the author's voice:
- AI tools are part of how almost all work in tech and marketing is done today, and the author uses them openly.
- The piece was drafted and edited with AI assistance, but the subject, the angle, the practical steps and the judgement come from the author's own work in digital marketing since 2017. Every fact is checked and every source is linked.
- He is happy to revise it in any way they ask, add more first-hand detail, or adapt it to their house style.
- Ask whether they would consider it on those terms. Never claim it was written without AI.
If the editor says no again, or does not reply, thank them and close the site. One reply only, no pressure.

Guidelines that ban only "AI-generated" or "unedited AI" content: pitch, and say plainly in the first email that the piece was drafted with AI assistance and then shaped and checked by the author. Guidelines that ban any AI assistance outright, or require a signed statement that no AI was used: skip and replace with another site (an honest pitch there would only be declined, and a false one is never sent).

## Link-building run, 14:07 India time daily (owner approved activities 1 to 5 on 19 Dec 2026)
About 10 personal emails a day on top of the 15 guest pitches. Every email is individually written, names the specific page, never offers payment or a link swap, and is sent once with at most one follow-up after 7 days. Log every send in `linkbuilding-log.md` (date, activity, site, contact, page, our target URL, status) and add the follow-up date to followups-plan.md.

1. Unlinked mentions (2 to 3 a day). Search the web for pages naming VTurnU, B. Vignesh, Sai Impression, Firstchoice Used Auto Parts, FlowEazy, Groviya or Pemotech without a link to that site. Ask the page owner, politely, to link the name to the right site. Skip the site's own pages, social profiles and pages we created.
2. Broken links (2 to 3 a day). Find resource or guide pages in each site's field with a dead outbound link (confirm the 404 or dead domain with curl). Tell the page owner which link is broken and, where one of our six sites has a genuinely matching page, suggest it as a replacement. Never suggest a page that does not match.
3. Resource lists (2 a day). Pitch our strongest existing pages to curated lists of guides or tools that accept suggestions: for vturnu.com the lead-gen website blueprint (vturnu.com/ebooks/lead-gen-website-blueprint/), the junk-leads guide (vturnu.com/blog/how-to-stop-junk-leads-on-your-website/), the AI crawler checker (vturnu.com/ai-crawler-checker/) and the AI visibility guides; for clients, their own best pages as found on their websites.
4. AI crawler study (2 a day). Pitch the finding published in VTurnU's MarketScale press release ("1 in 4 of the web's most linked sites name an AI crawler to block") to journalists, newsletter writers and bloggers who covered AI crawlers or robots.txt recently. Use only facts stated in that published release and on vturnu.com; never invent numbers. Link vturnu.com/ai-crawler-checker/ or the study page if one exists.
5. Podcasts (1 to 2 a day). Pitch B. Vignesh as a guest on B2B marketing, SEO and AI search podcasts that take guest applications, for recordings in January 2027 or later. Topics from his digital marketing work only. Never accept a date; say he will confirm a slot on his return after 26 Dec. Paid guest spots are declined with the standard line.

Weekly check (in the 26 Dec summary): Ahrefs free DR for all six sites against dr-baseline.md, every live link still present and its rel, and counts of each activity.

## Listicle outreach and link-insertion requests (owner request, 19 Dec 2026; part of the 14:07 run, about 5 more emails a day)
Websites: vturnu.com, saiimpression.com, firstchoiceautopart.com, floweazy.com, groviya.com (not pemotech.in, which is new). Equal priority: rotate in that order, and keep the count per website in linkbuilding-log.md level; no website may get more than one email more than another over the week.
6. Listicle inclusion (about 3 a day). Find existing, well-ranked listicles in each website's field (for example agencies in Chennai or India, printing and branding firms, used auto parts suppliers, Odoo partners, ServiceNow or IT consulting firms) that the publisher keeps up to date. Ask to be considered, with a short factual blurb built only from that website's own pages. If the publisher asks for payment, reply with the standard "not interested in buying links or paid placements" line.
7. Link-insertion requests (about 2 a day). Find a highly relevant existing article where one of our five pages genuinely fills a gap, and suggest that page as a further reading link, explaining what it adds. Match page to page by topic; any of the five websites may be suggested if it is the best match.
Nothing is offered in return: no reciprocal link, no three-way exchange, no payment. If a site asks for a link back, say we do not exchange links and thank them.

## ABC link exchanges (owner decision, 19 Dec 2026; replaces "Nothing is offered in return" above for activities 6 and 7 only)
The owner has decided to run three-way (ABC) exchanges, knowing Google's spam policy treats link exchanges made to influence rankings as link spam. Rules that keep the footprint small and every promise keepable:
- Never same-site reciprocal. If a partner links to one of our sites, the return link comes from a different one of our sites (vturnu.com, saiimpression.com, firstchoiceautopart.com, floweazy.com, groviya.com). pemotech.in is never used, on either side.
- Relevance on both sides: our link goes only on a partner page that is truly about the topic, and the return link only from our page on the same topic. No link pages, footers, sidebars or "partners" pages.
- Volume cap: at most 3 exchange offers a day and at most 2 agreed exchanges per website over the week (10 in total), spread equally across the five websites.
- Return links (owner update, 19 Dec 2026): the owner will edit our blogs himself, so every offer says the return link goes live within 3 days of the partner sending their request. Terms stated in every offer: (a) the partner sends their URL and anchor text; (b) we make one minimal one-line change only, adding their link to one existing sentence (a few words may be adjusted in that one line); we do not add new paragraphs or sentences, and we do not rewrite or edit any other part of the article; (c) no links are placed in the first 3 paragraphs of any article; (d) the partner may place their link after ours is live. Never claim a return link is already live.
- Each agreed deal is urgent: the run that records it must also alert the owner at the end of its message (and with PushNotification if that tool is available), giving our site, the exact article URL, the exact existing sentence (from paragraph 4 or later) where the link goes, the anchor text, the partner URL, and the deadline (agreement date plus 3 days). Before proposing the sentence, open our article and confirm it is paragraph 4 or later.
- Every agreed deal goes into `return-links-to-place.md` (date, partner site and contact, page and anchor they give us, our site, our page, the exact sentence in paragraph 4 or later, the anchor and partner URL we give them, deadline = agreement date plus 3 days).
- Never offer an exchange to a publication we pitch for guest posts or that forbids exchanges in its guidelines. No money in either direction.
