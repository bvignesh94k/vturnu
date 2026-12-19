# Clean Stock Before You Switch: A 90-Day Inventory Accuracy Plan for an ERP Go-Live

*By B. Vignesh, Digital Marketing Consultant at FlowEazy*

Most ERP projects plan carefully for data migration: customers, suppliers, item masters, open orders. Inventory balances usually get less attention, because the plan is simply to "take a stock count before cutover." Then the count happens over a weekend, the numbers disagree with the old system, and the new ERP starts life with balances nobody fully trusts.

That first month matters. Planners who see wrong stock in a new system stop believing its replenishment suggestions and go back to spreadsheets. Warehouse teams start keeping private buffers. The value of the new system is lost before it has been given a fair chance.

A better approach is to treat inventory accuracy as a 90-day workstream that runs alongside the ERP project and finishes before go-live. Here is a practical plan that works whatever ERP you are moving to.

## Days 1 to 15: Decide what "accurate" means and measure it

Start by agreeing on a definition. A common one is a count tolerance per item: an item record is accurate if the system quantity and the physical count match within an agreed percentage or unit difference. High-value items may have zero tolerance; low-cost consumables may allow a small variance.

Then take a baseline. Pick a random sample of locations across the warehouse, count them blind (without showing counters the expected quantity), and record how many fall inside tolerance. The result is your starting accuracy figure. It is often lower than people expect, and that is useful, because it gives the project a measurable target instead of a hopeful assumption.

Record the reasons for every miss. You will usually find a handful of repeat causes, such as unrecorded scrap, receipts booked to the wrong location, unit-of-measure confusion (boxes against pieces), or stock moved without a transaction.

## Days 16 to 45: Fix the causes, not just the numbers

Correcting a count without fixing the cause only moves the error to next month. Use the miss reasons from the baseline to choose three or four process fixes and give each one an owner.

Typical fixes include:

- **One unit of measure per item, used everywhere.** If purchasing buys in cartons and the warehouse issues in pieces, make the conversion explicit in the item master and train both teams on it.
- **Clear location labels.** Every bin and rack position should have a readable, unique label that matches the location code in the system.
- **A rule for quarantine and damaged stock.** Stock that cannot be used should sit in a separate, labelled location and a separate system location, not mixed in with good stock.
- **No movement without a transaction.** If people regularly borrow stock "for a minute," agree a quick way to record it.

These fixes also become part of the training for the new ERP, so the effort is not wasted when the system changes.

## Days 46 to 80: Cycle count by value and movement

Rather than one big count at the end, start cycle counting now. Classify items by annual consumption value and movement, often called an ABC classification. A small share of items usually accounts for most of the value, and those deserve the most frequent counts.

A simple schedule might count the highest-value items every two weeks, the middle group monthly and the rest once in the period. Count in the old system, investigate every variance outside tolerance and correct it with a reason code. Each week, report the accuracy rate for the sample counted, alongside the main reasons for variance.

By the end of this phase you should see accuracy trending upward and the list of reasons getting shorter. If one reason keeps returning, go back to the previous phase and fix it properly.

## Days 81 to 90: Freeze, count and load with confidence

Agree a short stock freeze window around cutover with operations, purchasing and sales. During the freeze, keep receipts and shipments to an agreed minimum, and record any that cannot wait on paper so they can be entered in the new system straight after go-live.

Run the cutover count by location, using the same blind count method and the same tolerance rules. Because the warehouse has been cycle counted for weeks, this count should confirm what you already know rather than surprise you.

Before loading, reconcile the final count to the old system by value and by item group, and have finance sign off the closing inventory value. Then load the balances into the new ERP and do a spot check of a random sample of locations on the first day.

## After go-live: Keep the habit

The best outcome of this plan is not one clean number on cutover day. It is a warehouse team that already knows how to cycle count, investigate variances and record movements properly. Build the cycle count schedule into the new ERP from day one and keep reporting accuracy each week.

When planners can trust what the system says is on the shelf, they use its suggestions. That trust is what turns an ERP from a new screen into a better way of running the supply chain.

## A short checklist

- Agree an accuracy definition and tolerance by item group.
- Take a blind baseline count and record every reason for variance.
- Fix the top three or four causes, each with an owner.
- Cycle count by value and movement for at least five weeks.
- Freeze, count blind, reconcile by value, and get finance sign-off before loading.
- Keep cycle counting after go-live and report accuracy weekly.

---

*B. Vignesh is a digital marketing consultant at [FlowEazy](https://floweazy.com/), an official Odoo partner working on ERP and AI automation, and the Founder & CEO of [VTurnU](https://vturnu.com/), a B2B digital marketing and web development company based in Chennai, India. Contact: connect@vturnu.com*

===META===
Title: Clean Stock Before You Switch: A 90-Day Inventory Accuracy Plan for an ERP Go-Live
Author: B. Vignesh, Digital Marketing Consultant at FlowEazy
Contact email: connect@vturnu.com
Summary: A practical 90-day plan to raise inventory record accuracy before an ERP cutover: define accuracy, fix the causes of variance, cycle count by value, and freeze, count and reconcile before loading balances.
Exclusivity: Original and unpublished, offered exclusively to ASCM
