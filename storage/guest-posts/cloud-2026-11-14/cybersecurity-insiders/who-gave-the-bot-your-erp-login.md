# Who Gave the Bot Your ERP Login? Five Access Checks for AI Automations

*By B. Vignesh, Digital Marketing Consultant at FlowEazy*

Finance and operations teams are connecting AI workflows to their ERP faster than most security teams can review them. A model reads incoming supplier emails, matches invoices to purchase orders, drafts vendor bills and updates contact records. It saves hours each week, and that is exactly why it gets approved in a hurry.

The shortcut that makes these projects go live quickly is also the one that should worry a security team: the automation is handed an existing administrator account, or the password of whoever built it, so that "everything just works." The ERP is where supplier bank details, purchase orders, invoices and payment runs live. An automation that can read an invoice with an administrator's rights can usually also change who gets paid.

## Why this is a security problem, not a workflow problem

OWASP's Top 10 for LLM applications names this risk directly. [LLM06:2025 Excessive Agency](https://genai.owasp.org/llmrisk/llm062025-excessive-agency/) describes damaging actions taken in response to unexpected, ambiguous or manipulated output from a model, and traces the root cause to three things: excessive functionality, excessive permissions and excessive autonomy.

In an ERP, the trigger does not need to be exotic. A supplier email with hidden instructions, a badly worded prompt, or a model that simply gets a match wrong can all lead the automation to act. What the automation can do at that moment depends entirely on the account it runs under. That is the part the security team controls.

Odoo, a widely used open source ERP, makes the same point in its own developer documentation. For extended automated use such as an integration with other software, [Odoo recommends dedicated bot users](https://www.odoo.com/documentation/19.0/developer/reference/external_api.html), so that the minimum required permissions can be granted to the bot, limiting the impact if its API key is compromised.

Here are five checks to run on any AI automation that touches your ERP, before it goes live and again every quarter.

## 1. One automation, one dedicated user

Every automation should run under its own user, never under a person's account and never under a shared "integration" login used by several tools.

This matters for two reasons. First, permissions can be cut to what that one automation needs. Second, the audit trail becomes honest. Odoo's documentation notes that with a dedicated bot user, the access log fields show the bot account and no person is impersonated. When something goes wrong, you can see which automation did it, rather than seeing a finance manager's name on a change they never made.

Odoo also notes that the bot's password can be left empty, which disables login and password authentication for that account. The automation then works only through its API key and cannot be used to sign in to the interface.

**Check:** list every automation connected to the ERP and the user it runs as. Any automation running under a named employee or an administrator account goes to the top of the fix list.

## 2. Give the bot the smallest set of rights that still works

OWASP's guidance is to limit the permissions an LLM extension holds on downstream systems to the minimum needed. Its example is a database identity that was meant to read data but also holds update, insert and delete permissions.

Translate that into ERP terms. An automation that reads vendor bills to match them against purchase orders needs read access to bills and purchase orders. It does not need to edit supplier bank accounts, post journal entries, create users or change access rights. An automation that drafts bills may need to create draft bills, but not to validate or pay them.

Write the permission list down per automation, in plain language, and have someone outside the project team sign it off. If nobody can explain why the bot needs a right, remove it and see what breaks.

**Check:** for each bot user, compare the rights it holds with the actions the automation actually performs. Remove anything that is not used.

## 3. Short-lived, single-purpose API keys

An API key is the bot's password. Odoo's documentation says so in as many words: a key should be stored as carefully as a password because it gives essentially the same access to the account.

Recent Odoo versions now require a duration for every new key, recommend a short duration (typically one day) for interactive use, and do not allow keys that last longer than three months. Long-running integrations therefore have to rotate keys at least every three months. The same page recommends a dedicated key per service or integration, so that each one can be audited and revoked on its own, and a rotation order that avoids outages: create the new key, deploy it, confirm every service uses it, and only then revoke the old one.

Apply the same discipline whatever ERP you run. Keys belong in a secrets manager, not in a workflow tool's plain text settings, a shared document or a chat message. Odoo points readers to [OWASP's Secrets Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html) for further guidance.

**Check:** for every key in use, record which automation owns it, where it is stored, when it expires and who rotates it.

## 4. A human approves anything that moves money or changes who gets paid

Some actions should never be fully automated, however good the model is. OWASP's mitigation for excessive autonomy is human approval for high-impact actions, enforced in the downstream system rather than left to the model to decide.

In an ERP, the high-impact list is short and well known: changes to supplier bank details, new suppliers, payment runs, credit notes above a threshold, and changes to user access. These are also the changes that payment fraud aims for. A supplier bank detail change that arrives by email, is "read" by an automation and applied without a call-back to a known contact is the classic fraud path, now with fewer people in the way.

Let the automation prepare the change and route it for approval. Let a person, using a separate channel, confirm it. Build that rule into the ERP's own workflow or access rights, so it holds even if the automation is manipulated.

**Check:** try to make the bot change a supplier's bank account in a test database. If it succeeds without a human approval step, the control is missing.

## 5. A log that someone actually reads

OWASP is candid that logging and monitoring do not prevent excessive agency, but they limit the damage by catching undesirable actions early. It also suggests rate limits, so that a misbehaving automation cannot make hundreds of changes before anyone notices.

Logging only helps if it is reviewed. Agree on a small set of events that are always reviewed: bot users touching supplier records, bot actions outside business hours, failed calls that suddenly spike, and any change in a bot user's own rights. Send those to the same place the security team already watches, not to a dashboard only the automation's builder opens.

**Check:** name the person who reviews bot activity each week, and the place they look. If you cannot name both, the log is not a control.

## Where security and finance meet

None of these five checks slows a good automation down. A dedicated user, narrow rights, expiring keys, an approval step on payments and a reviewed log are what let finance keep the time savings without handing the keys to the company's money to a system that can be talked into things.

The quickest way to start is a one-page register: every automation, the user it runs as, the rights it holds, the key it uses and its expiry date, the actions that need human approval, and who reviews its activity. Most teams find at least one surprise the first time they fill it in.

---

*B. Vignesh is a digital marketing consultant at [FlowEazy](https://floweazy.com/), an official Odoo partner working on ERP and AI automation, and the Founder & CEO of [VTurnU](https://vturnu.com/), a B2B digital marketing and web development company based in Chennai, India. His career in digital marketing began in 2017.*

===META===
Title: Who Gave the Bot Your ERP Login? Five Access Checks for AI Automations
Author: B. Vignesh, Digital Marketing Consultant at FlowEazy
Summary: AI workflows connected to an ERP often run with administrator rights. Five checks, drawn from OWASP's Excessive Agency guidance and Odoo's API key rules, keep them from changing who gets paid.
Suggested category: AI Security
Sources: OWASP LLM06:2025 Excessive Agency (genai.owasp.org); Odoo 19.0 External JSON-2 API documentation, API Keys and Access Rights (odoo.com); OWASP Secrets Management Cheat Sheet (cheatsheetseries.owasp.org)
Featured image alt text: Five access checks for AI automations connected to an ERP: dedicated user, least privilege, short-lived keys, human approval and reviewed logs
Exclusivity: Original and unpublished, offered exclusively to Cybersecurity Insiders
