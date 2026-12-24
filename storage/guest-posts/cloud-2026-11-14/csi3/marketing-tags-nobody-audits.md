# The Marketing Tags Nobody Audits: Five Checks for Third-Party Scripts on Your Website

*By B. Vignesh, Founder & CEO, VTurnU*

Ask a security team who can change the code on the company website, and the answer usually names developers, a deployment pipeline and a review step. Ask the marketing team the same question and you often hear a different list: the agency that set up the tag manager, a freelancer who added a chat widget, the analytics vendor, the ad platforms, and two former employees who still have publish rights.

Both answers are correct. The second one is the one that rarely gets audited.

Marketing tags are small pieces of JavaScript that load from other companies' servers every time a visitor opens a page. They run with the same power as your own code. They can read what a visitor types into a form, change what the page shows and send data anywhere. Most of them are added through a tag manager, outside the normal release process, by people whose job is campaigns, not security.

## Why this belongs on the security team's list

OWASP's [Third Party JavaScript Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Third_Party_Javascript_Management_Cheat_Sheet.html) is direct about it. It says the single greatest risk is a compromise of the third-party JavaScript server and the injection of malicious code into the original tag. It then lists three risks to weigh whenever third-party code runs on your pages: the loss of control over changes to the client application, the execution of arbitrary code on client systems, and the disclosure or leakage of sensitive information to third parties.

The first risk is the one marketing teams underestimate. As OWASP explains, there is usually no guarantee that the code hosted by the third party will stay the same as the code your team tested. The vendor can push a change at any time, and every visitor's browser will run it on the next page load.

Payment card rules now treat this as a control, not a nice-to-have. The PCI Security Standards Council published an information supplement, [Payment Page Security and Preventing E-Skimming](https://blog.pcisecuritystandards.org/new-information-supplement-payment-page-security-and-preventing-e-skimming), covering PCI DSS Requirements 6.4.3 and 11.6.1. In the council's words, these requirements focus on making sure payment page scripts are properly authorized, checked for integrity and monitored for tampering. Even if your site takes no card payments, the same three ideas make a sound baseline for any page with a form.

Here are five checks that a security team and a marketing team can run together in an afternoon.

## 1. Make a list of every script, and a reason for each

Open your most important pages (home, contact, pricing, sign-up, checkout) and list every script that loads, including those injected by the tag manager. For each one, write down who added it, which vendor runs it, what it is for, and who owns it today.

The goal is not paperwork. A script with no owner and no reason is a script nobody will notice if it changes. It is common to find tags that belong to campaigns or tools that ended long ago and are still loading on every page.

**Check:** every script on your key pages has a named owner and a current business reason. Anything without both gets removed.

## 2. Review who can publish in the tag manager

A tag manager is, in practice, a second deployment pipeline for your website. Google Tag Manager's own [user permissions guide](https://support.google.com/tagmanager/answer/6107011?hl=en) shows how fine-grained this can be: at the container level, users can be given read, edit, approve or publish rights.

Use those levels. Most people need to read or edit. Very few need to publish. Agencies and freelancers should have access only for the length of the engagement, and their rights should be removed on the day it ends.

**Check:** list everyone with publish rights in each container. Remove former staff and past agencies, and require a second person to approve changes before they go live.

## 3. Pin scripts you load directly with Subresource Integrity

Where your developers load a third-party library directly in the page code, from a content delivery network for example, they can use [Subresource Integrity](https://developer.mozilla.org/en-US/docs/Web/Security/Subresource_Integrity). MDN describes it as a feature that lets browsers verify that resources they fetch are delivered without unexpected manipulation, by checking them against a cryptographic hash you provide in the integrity attribute.

If the file changes, the hash no longer matches and the browser refuses to run it. This does not suit tags that vendors update often, which is why OWASP also covers the operational side: the marketing team, the vendor and the operations team need to agree who updates the hash when a change is expected.

**Check:** every static library loaded from a third-party server either carries an integrity hash or is self-hosted.

## 4. Use a Content Security Policy to limit where scripts can come from

A [Content Security Policy](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CSP) is a set of instructions from your website to the browser about what the page's code is allowed to do. MDN notes that its primary use is to control which resources, in particular JavaScript, a page may load.

Start with your form and checkout pages. These pages rarely need the full set of marketing tags, and a strict policy on them reduces the damage if one vendor is compromised. A report-only mode lets you see what would be blocked before you enforce anything.

**Check:** your contact, sign-up and payment pages have a Content Security Policy that names the script sources they genuinely need.

## 5. Put security terms into vendor agreements

OWASP's cheat sheet suggests that agreements and requests for proposal with tag vendors ask for evidence of secure coding and server access security, and, in particular, how the vendor monitors and controls its source code to prevent and detect malicious changes.

Marketing usually signs these contracts. A short security annex, reviewed once, protects every page the vendor's code will touch.

**Check:** contracts for any vendor whose script runs on your forms or checkout include questions about source code monitoring and incident notice.

## A shared job, not a turf war

None of this means marketing should lose its tags. Analytics, chat and advertising tools pay for themselves when they are set up well. The point is that the code on your website should have one standard, whoever added it.

A useful first step is to run the five checks on your contact page alone. It is the page where visitors type their names, emails and phone numbers, and it often carries more scripts than any other. Teams that track leads closely also find that a leaner page is a faster one, which matters for the enquiries themselves; we have written about [what speed scores miss when it comes to qualified leads](https://vturnu.com/blog/pagespeed-score-vs-qualified-leads/).

Start with the list. You cannot secure scripts you do not know are there.

---

**About the author**

B. Vignesh is the Founder & CEO of [VTurnU](https://vturnu.com/), a B2B digital marketing and web development company based in Chennai, India. He has worked in digital marketing since 2017.

===META===
Title: The Marketing Tags Nobody Audits: Five Checks for Third-Party Scripts on Your Website
Author: B. Vignesh, Founder & CEO, VTurnU
Summary: Marketing tags run with the same power as your own code but are often added outside the release process. Five checks, drawn from OWASP and PCI SSC guidance, bring them under control.
Suggested category: Application Security
Sources: OWASP Third Party JavaScript Management Cheat Sheet (cheatsheetseries.owasp.org); PCI SSC, Payment Page Security and Preventing E-Skimming (blog.pcisecuritystandards.org); Google Tag Manager user permissions (support.google.com); MDN Subresource Integrity and Content Security Policy (developer.mozilla.org)
Featured image alt text: Five checks for third-party marketing scripts: script inventory, tag manager publish rights, Subresource Integrity, Content Security Policy and vendor agreements
Exclusivity: Original and unpublished, offered exclusively to Cybersecurity Insiders
