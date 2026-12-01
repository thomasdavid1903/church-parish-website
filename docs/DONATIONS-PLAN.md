# Plan: online donations by card, Apple Pay and Google Pay, with Gift Aid

Goal: parishioners can give online, once or monthly, by card, Apple Pay or Google Pay, and UK taxpayers can add Gift Aid. **Safety and security come first**: donors' card details and the Cathedral's money must be protected even if something goes wrong with the website.

This replaces options A and B in the [proposal](PROPOSAL.md) ("Donations and Gift Aid: decision needed") with a firmer recommendation.

## The short answer

- **The industry standard is that a website never sees card numbers.**
  - Charities, shops and large organisations all hand the payment to a certified payment company, such as Stripe, PayPal or Adyen.
  - The donor types their card details on that company's secure page, never on the website.
- **We'd use Stripe's own hosted checkout page.** Donors click **Donate** on our site and land on a Stripe page in the Cathedral's name, where they pay by card, Apple Pay or Google Pay.
- **Our website holds no payment keys.** Even if WordPress were ever hacked, an attacker could not see card numbers, donor details or the Cathedral's money.
- **Gift Aid is not technically hard, but it adds admin:**
  - On the form: two extra fields and HMRC's declaration wording.
  - Behind the scenes: the treasurer adds online donors to the Gift Aid claim to HMRC. This is very similar to what's done for paper envelopes today.
  - If nobody wants that job, a charity platform can claim it for us, for a higher fee.

## What "industry standard" means in practice

| Standard | What it is | How we meet it |
| --- | --- | --- |
| **PCI DSS** | The card industry's security rules for anyone who takes card payments. The less card data you touch, the fewer rules apply to you. | Card details go only to Stripe, which is certified to PCI DSS Level 1, the highest level. A **full redirect** to Stripe's page is the simplest, safest case under the 2025 rules: no card data or payment scripts on our pages. |
| **Strong Customer Authentication (3-D Secure)** | A UK legal requirement: the bank checks it's really the cardholder, e.g. by a code or banking-app approval. | Built into Stripe's page; it runs automatically when the bank asks for it. |
| **Tokenised wallets** | Apple Pay and Google Pay send a one-time token, never the real card number. | Switched on in Stripe. On Stripe's own page it works with no extra setup on our side. |
| **Encryption (HTTPS/TLS)** | Everything between the donor and the site is encrypted. | Already on (Hostinger SSL); Stripe's page is always HTTPS. |
| **Fraud screening** | Donation forms are a favourite target for **"card testing"**: bots try stolen cards with small gifts, and the charity gets the chargeback fees. | Stripe Radar (included in Stripe's standard pricing), a minimum gift (e.g. £2), and the treasurer watching for bursts of small or declined payments. |
| **Account security** | Whoever can log in to the payment account controls the money. | Account owned by the Cathedral, not a person; two-step login for everyone; payouts only to the Cathedral's HSBC account. |
| **Data protection (UK GDPR)** | Donor names, addresses and emails are personal data. | Held by Stripe, not on our website. Covered in the site's privacy policy. Gift Aid records kept as long as HMRC requires, then deleted. |

## Options

| Option | How it works | Security | Gift Aid | Fees (approx.) | Upkeep |
| --- | --- | --- | --- | --- | --- |
| **1. Stripe-hosted checkout** (recommended) | Donate buttons on our site link to Stripe's own payment page (Stripe "Payment Links"). | Best: nothing sensitive on our site, and no keys stored in WordPress. | Declaration collected on the Stripe page; the treasurer claims from HMRC. | Card fees only: about **1.5% + 20p** for UK cards; monthly gifts add Stripe Billing's fee of about **0.7%**. Ask Stripe for its charity rate. | Very low. Nothing to update on WordPress. |
| **2. Charity donation platform** (CAF Donate, Donorbox, Enthuse) | The platform's form, opened from our site or embedded in the page. | Very good: card data handled by the platform. Embedded forms bring a little more of our site into scope than a redirect. | Built-in declaration. CAF and Enthuse can **claim Gift Aid for us**; check Donorbox. | Higher, e.g. CAF Donate **4%** on one-off card gifts with no monthly fee; Donorbox **2.95%** plus Stripe fees; Enthuse about **£35/month + 1.9% + 30p**, plus **5%** of the Gift Aid. | Low. |
| **3. Donation plugin on WordPress** (e.g. GiveWP + Stripe) | The donation form is part of our WordPress site. | **Weakest.** A big plugin becomes part of the payment path. In August 2024 GiveWP had a flaw rated 10/10 that let attackers take over a site without logging in, with around 100,000 sites exposed (CVE-2024-5932). | Paid add-on; the treasurer claims. | Card fees, plus add-on licences. | Highest: plugin updates must be kept up promptly. |

**Recommendation: Option 1.** It's the safest, the cheapest, and the Cathedral owns its account and donor list outright.

**When to choose Option 2 instead:** if the treasurer would rather not do Gift Aid claims for online gifts. **CAF Donate** is the natural choice: it's run by the Charities Aid Foundation, a UK charity, has no monthly fee, and claims Gift Aid for us.

**Option 3 is not recommended,** given that security is the top concern.

Fees change often; the figures above are what the providers publish (October 2026) and must be confirmed before signing up.

### What a £20 gift with Gift Aid is worth to the Cathedral

| | Option 1: Stripe | CAF Donate | Donorbox (Standard) | Enthuse |
| --- | --- | --- | --- | --- |
| Fee on the gift | ≈ £0.50 | ≈ £0.80 | ≈ £1.09 | ≈ £0.68 |
| Gift Aid | + £5.00 (treasurer claims) | + £5.00 (CAF claims) | + £5.00 | + £4.75 (after 5% fee) |
| **Cathedral receives** | **≈ £24.50** | **≈ £24.20** | **≈ £23.91** | **≈ £24.07**, minus the monthly fee |

For regular parishioners, a **standing order** is still best: no fees at all. The Donate page already asks for this, and online monthly giving is for those who prefer a card.

### Is there a free option?

- **Free:** bank transfer, standing order and cash. The donor pays nothing, and the Cathedral usually pays nothing to receive the money; check the HSBC account's tariff. Cheques are free for the donor, but some banks charge for paying them in.
- **Card, Apple Pay and Google Pay always cost something.** The card networks and banks charge on every card payment; the only question is who pays.
  - **The Cathedral:** the normal case, e.g. Stripe's 1.5% + 20p, which is 35p on a £10 gift. Gift Aid on the same gift adds £2.50.
  - **The donor, optionally:** "free" platforms such as **Zeffy** charge the charity nothing. Instead they ask each donor at checkout for an optional extra contribution to the platform. That tip prompt may feel out of place on a church donation page.
  - **A middleman charity:** **PayPal Giving Fund** is reported to charge 0%. But the gift legally goes to the Fund, which claims the Gift Aid and passes the money on in batches, weeks later. We'd have less control and no direct relationship with the donor.
- **Pay by Bank** (donor approves in their banking app) isn't free either. It may be cheaper than cards, but I couldn't find Stripe's published price for it; ask Stripe.

## How Option 1 would work

1. **On our Donate page:** a **Give once** button (any amount), **Give monthly** buttons (£5, £10, £20, £50), and a **Manage my monthly gift** link. Both English and Russian.
2. **On Stripe's page,** headed with the Cathedral's name and logo:
   - The donor pays by card, Apple Pay or Google Pay.
   - They tick whether they want Gift Aid and give their home address.
   - Stripe shows Russian automatically to Russian-language browsers. The Russian buttons use Russian-labelled links.
3. **Afterwards:**
   - The donor returns to a thank-you page on our site.
   - Stripe emails a receipt showing the Cathedral's name.
   - The money is paid into the Cathedral's HSBC account every few days.
   - On bank statements the payment shows as e.g. "LONDON ORTHODOX CATH".
4. **Monthly gifts:** donors can cancel or change their card themselves through Stripe's "manage" page, without emailing anyone.
   - Stripe takes the payment automatically each month.
   - If a card expires or is declined, Stripe retries and emails the donor to update it.
   - Monthly gifts use Stripe Billing, which adds about 0.7% to the card fee: about 42p on £10 a month instead of 35p.
   - Each monthly link is a fixed amount. Stripe doesn't allow "choose your own amount" for repeat payments.

### Where the money ends up: the Cathedral's HSBC account

- **Stripe only passes the money on.** It pays every donation into the Cathedral's existing HSBC account automatically; nobody has to move money by hand.
- **Timing:**
  - The first payout takes about a week or two while Stripe checks the new account.
  - After that it pays out every few working days.
  - The schedule can be set to daily, weekly or monthly.
- **On the HSBC statement:**
  - Each payout is one line (e.g. "STRIPE"), not one line per donor.
  - Stripe's fees are already taken off.
  - The treasurer matches each payout to its donations using Stripe's payout report.
- **Only the account owners can change the bank account.** Stripe asks for two-step login and emails all the owners when it's changed.
- **Pay by Bank:** Stripe also offers "Pay by Bank" in the UK. The donor approves the payment in their own banking app, and the money comes out of their bank account instead of a card. It could be added later as an extra option; check its fees first.

What's stored where:
- **Our website:** only the links.
- **Stripe:** the donor's name, email, address and Gift Aid choice. Card numbers are kept by Stripe and never shown to anyone, the treasurer included.

## Gift Aid: how much harder is it?

| | Card / Apple Pay / Google Pay only | Adding Gift Aid |
| --- | --- | --- |
| **On the form** | Nothing: Stripe does it. | Two fields (Gift Aid yes/no, full name) and the declaration wording; the address is collected anyway. About an hour's work. |
| **Before we start** | A Stripe account. | The Cathedral must be recognised by HMRC for Gift Aid and have a Charities Online login. Almost certainly in place already for the paper envelopes; **the treasurer to confirm**. If it isn't, registering takes weeks and is the real long pole. |
| **Every month or quarter** | Nothing: the money arrives in the bank. | The treasurer exports the Gift Aid donations from Stripe and adds them to the usual HMRC claim. About 30–60 minutes per claim; claims can be batched, e.g. quarterly. |
| **Records** | Stripe keeps the payment history. | Keep declarations for 6 years after the end of the accounting period of the last gift they cover. A monthly donor's declaration is kept for as long as they keep giving. |
| **If it goes wrong** | – | Claiming without a valid declaration means HMRC can ask for the tax back. Using HMRC's model wording avoids this. |

**Verdict:**
- **Card payments:** easy. It's mostly the treasurer opening the Stripe account.
- **Gift Aid:** a little more on the form, plus a regular admin task for the treasurer of the same kind as today. Not technically difficult.
- **With CAF Donate (Option 2):** the treasurer's Gift Aid work for online gifts drops to almost nothing, at the cost of a higher fee.

**What HMRC needs in an online declaration:**
- the Cathedral's name
- the donor's full name and **home** address with postcode (not a work or "c/o" address)
- a clear "yes, add Gift Aid" choice
- the statement that the donor pays enough UK tax

Draft wording, based on HMRC's model enduring declaration (check against the current template on GOV.UK before use):

> I want to Gift Aid my donation and any donations I make in the future or have made in the past 4 years to the Russian Orthodox Church Abroad (London) (charity no. 234203). I am a UK taxpayer and understand that if I pay less Income Tax and/or Capital Gains Tax than the amount of Gift Aid claimed on all my donations in that tax year it is my responsibility to pay any difference. Please enter your **home** address.

## Step by step

### 1. Decisions (council and treasurer)
- Option 1 (Stripe) or Option 2 (CAF Donate).
- Who owns the account: the treasurer plus one other trustee. **Never one person alone.**
- Confirm the HMRC Gift Aid registration and who submits claims.
- Preset monthly amounts (suggested £5, £10, £20, £50) and the minimum gift (suggested £2).
- Whether Sunday School gifts need to go to the separate Sunday School account. One Stripe account pays into one bank account; a second needs a second account, or Sunday School gifts are tagged and transferred by the treasurer.

### 2. Stripe account (treasurer, about an hour)

**Update 12 Oct 2026:** Nikolai confirmed the parish **already uses Stripe**. So there's no new account to open and no wait for Stripe's checks; we use the existing account. The treasurer should check:
- The account is in the **Cathedral's name** (not a person's), set up as a charity / non-profit with charity no. 234203.
- **Which bank account it pays out to.** It should be the main HSBC account, not the Sunday School one.
- **What it's used for today,** e.g. a card reader at the kiosk or event tickets. Online donations get their own clearly named links, so the treasurer can tell them apart in reports and in the Gift Aid export.
- **Who can log in.** At least two owners, everyone on two-step login, and nobody who no longer helps the parish.

Then, in the existing account:
- **Two-step login** for every user, using an authenticator app or a security key. Add the second trustee, and give anyone else **view-only** access.
- Turn on email receipts, the Cathedral's logo and colours, and a clear statement name (e.g. "LONDON ORTHODOX CATH").
- Turn on Apple Pay and Google Pay.
- Email Stripe from the account owner's address to ask for its charity rate, quoting the charity number.

### 3. Payment links (treasurer and developer together, in Stripe's **test mode** first)
- **Give once:** "customer chooses the amount", with the £2 minimum.
- **Give monthly:** one link per amount. Stripe doesn't allow "choose your own amount" for monthly gifts, so other amounts are by standing order.
- **On every link:**
  - Billing address required.
  - Gift Aid yes/no field and full-name field.
  - The declaration wording above.
  - Return to our thank-you page.
- **Languages:** one set of links in English and one in Russian.
- **Monthly gifts:** turn on the "manage my gift" customer portal.
- **Fraud:** check the Radar rules, e.g. block payments that fail the card security code check.

### 4. Website (developer, about a day)
- **Settings → Parish → Donations:** fields for the links, so only administrators can change where the Donate buttons point. Page editors can't.
- Donate buttons on the Donate page, English and Russian, in place of today's placeholder box.
- Thank-you pages, English and Russian.
- A donations section in the privacy policy (go-live checklist §5).
- **Until then:** replace the placeholder box with "Online giving is coming soon. Please use a bank transfer below." Persona testing flagged the current box as looking unfinished.

### 5. Testing (go-live checklist §3)
- **In test mode, using Stripe's test cards:**
  - a successful gift
  - a card that needs 3-D Secure
  - a declined card
  - a monthly gift that is then cancelled through "manage my gift"
- **On real phones:** Apple Pay on an iPhone and Google Pay on an Android phone.
- **In Russian:** the whole flow end to end.
- **Gift Aid:** the export contains everything HMRC's claim spreadsheet needs (title, first name, last name, house number, postcode, date, amount).
- **Live:** one real £2 gift, refunded, and check it arrives in HSBC.

### 6. Running it
- **Treasurer:**
  - claims Gift Aid monthly or quarterly
  - deletes downloaded export files once a claim is accepted (copies stay in Stripe and HMRC)
  - checks Stripe for unusual activity
- **Everyone with Stripe access:** keeps two-step login on. Remove access promptly when someone steps down.
- **If the Donate links ever look wrong:** first check where they point under Settings → Parish.
- **In the editing guide:** a short "Claiming Gift Aid on online donations" section.

## Things to decide

1. Option 1 (Stripe, lowest fees, treasurer claims) or Option 2 (CAF Donate, higher fee, Gift Aid claimed for us)?
2. Is the Cathedral already registered for Gift Aid with HMRC, and who submits claims? (The registered name, per the Charity Commission register, is **Russian Orthodox Church Abroad (London)**, the same as the bank account name. That's the name used in the declaration.)
3. Who are the two account owners?
4. Monthly amounts, minimum gift, and whether to offer the Sunday School as a separate choice.
5. Should donors be offered the option to cover the fees? Stripe links can't do this neatly; CAF and Donorbox can.
