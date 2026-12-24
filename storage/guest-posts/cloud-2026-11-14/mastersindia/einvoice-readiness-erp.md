# E-Invoicing and E-Way Bill Readiness: A Master Data Checklist for Indian Manufacturers

*By B. Vignesh, Digital Marketing Consultant, FlowEazy*

When a manufacturer's e-invoices fail, the cause is rarely the GST portal. It is almost always the data inside the company's own ERP: a customer with an outdated GSTIN, an item without the right HSN code, a unit of measure the portal does not recognise, or a stock transfer that nobody treated as a supply.

E-invoicing is now part of daily operations for a large share of Indian businesses. Under CBIC [Notification No. 10/2023-Central Tax](https://gstcouncil.gov.in/node/4365), taxpayers whose aggregate turnover exceeded ₹5 crore in any financial year from 2017-18 onwards have had to issue e-invoices for B2B supplies since 1 August 2023. Aggregate turnover is counted across all GSTINs registered under the same PAN, so a company with several state registrations should check the combined figure, not each one separately.

Here is a practical checklist for getting the master data right, so invoices go through the first time.

## 1. Clean the customer master

Every B2B customer needs a valid GSTIN, the legal name exactly as registered, the correct state and a valid PIN code. Small differences cause rejections or, worse, invoices that go through with details the buyer cannot match when claiming input tax credit.

**Check:** run a list of all active B2B customers and verify each GSTIN against the GST portal. Mark cancelled or suspended registrations and stop billing them as B2B until the position is clear. Record separate shipping addresses for customers who take delivery at a different location from the billing address.

## 2. Fix HSN codes and units of measure in the item master

E-invoices carry the HSN code for each line and a unit of measure that maps to the government's list of Unique Quantity Codes (UQC). In many ERPs, items were created years ago by different people, with free-text units such as "pcs", "nos", "box" and "set" used interchangeably.

**Check:** export the item master. Confirm each item has the correct HSN code at the level of detail your turnover requires, and map every internal unit to a UQC. Items that are sold in boxes but stocked in pieces need a clear conversion, so the invoice quantity and the stock movement agree.

## 3. Set up document series correctly

GST rules require invoice numbers to be consecutive and unique within a financial year, and limited to sixteen characters. Problems appear when branches, plants or sales channels create their own series, or when a new financial year starts without resetting the series properly.

**Check:** list every invoice, credit note and debit note series in the ERP, who uses it and how it is numbered. Make sure each GSTIN has its own series and that none can produce duplicate numbers.

## 4. Treat stock transfers between GSTINs as supplies

Moving goods from a plant in one state to a depot in another, under a different GSTIN, is a taxable supply between distinct persons under GST. Many companies still record these as simple internal transfers, so no tax invoice or e-invoice is created.

**Check:** identify every inter-GSTIN transfer route. Configure the ERP so these movements generate a tax invoice (and an e-invoice where applicable) and the matching e-way bill, priced on a consistent and documented basis.

## 5. Plan for credit notes, debit notes and the reporting window

Credit and debit notes issued to registered buyers go through the Invoice Registration Portal as well. Under a GSTN advisory ([summarised here by Taxmann](https://www.taxmann.com/post/blog/time-limit-of-30-days-for-reporting-e-invoice-on-irp-portal-for-taxpayers-with-aato-of-10-crores-and-above-gstn-update/)), taxpayers with an annual aggregate turnover of ₹10 crore and above must report invoices and notes to the IRP within 30 days of the document date; later uploads are rejected.

**Check:** make sure returns, rate differences and price corrections are raised as credit or debit notes promptly, and that nothing sits in draft at month end. Set up a simple weekly report of documents not yet registered on the IRP.

## 6. Know how cancellations and amendments work

An e-invoice can be cancelled on the IRP only within a short window after generation, and it cannot be edited once registered. After that, the correction has to be made through a credit or debit note and amendments in the return.

**Check:** agree an internal rule for who can cancel an invoice, within what time, and how sales teams request corrections. Train billing staff on it before go-live, not after the first mistake.

## 7. Link e-way bills to the same data

For goods movements above the prescribed value, an e-way bill is needed, and its details should agree with the invoice: GSTINs, addresses, HSN codes, values and transporter details. When the e-invoice and e-way bill are generated from the same ERP data, the risk of mismatches at checkpoints falls sharply.

**Check:** confirm the ERP stores transporter IDs, vehicle numbers and distances, and that dispatch staff know which fields they are responsible for.

## 8. Test with real documents before going live

Most e-invoicing solutions offer a sandbox or test environment. Use it with your actual messy cases, not only a clean sample: a customer with two GSTINs, an export invoice, a branch transfer, a credit note against an old invoice, a multi-unit item.

**Check:** keep a log of every test case, the error returned and the fix. This log becomes the training material for your billing team.

## The work is in the data

E-invoicing integration is often treated as an IT project: connect the ERP to the IRP and switch it on. In practice, the integration is the easy part. The real work is cleaning the customer and item masters, agreeing document series and making stock transfers visible. Manufacturers who do that groundwork first find that compliance runs quietly in the background, and their sales and finance teams stop chasing rejected invoices.

---

**About the author**

B. Vignesh is a Digital Marketing Consultant at FlowEazy (https://floweazy.com/), an official Odoo partner in Bangalore working on ERP and business automation, and the Founder & CEO of VTurnU, a digital marketing company. He has worked in digital marketing since 2017.

===META===
Title: E-Invoicing and E-Way Bill Readiness: A Master Data Checklist for Indian Manufacturers
Writer: B. Vignesh, Digital Marketing Consultant, FlowEazy
Professional summary: Digital Marketing Consultant at FlowEazy, an official Odoo partner in Bangalore, and Founder & CEO of VTurnU; in digital marketing since 2017.
Length: about 950 words
Backlink: one only, https://floweazy.com/ in the author bio (no-follow is fine)
Sources: CBIC Notification No. 10/2023-Central Tax (gstcouncil.gov.in); GSTN advisory on the 30-day IRP reporting limit (summarised by Taxmann)
Image: original 1200 x 630 graphic attached
