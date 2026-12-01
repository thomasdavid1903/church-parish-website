# Richard (donor, English, laptop) — 2026-10-12, live Hostinger site

**Verdict:** With difficulty

## Goals
| Goal | Result | Notes |
| --- | --- | --- |
| Donate from home in under two clicks | Yes | "Donate" in the menu and "Make a donation" in the footer. |
| Understand Gift Aid | Yes | Clear: £10 becomes £12.50, declare once, covers up to 4 years back. |
| One-off vs standing order vs card | Partly | Bank details are clear; online card payment isn't there. |
| Registered charity | Yes | Footer: "Registered Charity no. 234203". |
| Who to contact | Partly | Contact form, but no named treasurer. |

## Problems
1. **Major** The Donate page shows a developer note to the public: "[ Online donation form with Gift Aid will appear here. See docs/PROPOSAL.md, "Donations and Gift Aid". ]". It looks unfinished to a donor and mentions a file he can't see.

## In their words
> "It says I can give by card, then shows me a box in brackets about a docs file. I'll do a bank transfer, if I trust it."

## Suggested fixes
- Until the council chooses a donation provider, replace the box with a sentence such as "Online giving is coming soon; please use a bank transfer below." The box comes from `tools/seed.php:1406`; on the live site, edit the Donate page directly.
