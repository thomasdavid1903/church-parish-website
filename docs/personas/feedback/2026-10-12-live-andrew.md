# Fr Deacon Andrew (council member, phone) — 2026-10-12, live Hostinger site

**Verdict:** With difficulty (fine as a preview; not ready for launch)

## Goals
| Goal | Result | Notes |
| --- | --- | --- |
| Overall impression | Yes | Dignified, consistent design, good photos, English and Russian. |
| Facts right | Yes | Full dedication and ROCOR in the title and footer; 57 Harvard Road, W4 4ED; charity no. 234203. |
| Compared with the old site | Yes | The parish history is now carried over, with a five-period timeline and photos. |
| Proposal requirements visible | Partly | Online donations are missing (council decision pending). |
| Anything embarrassing | Yes | See problems. |

## New since the last review (all confirmed live)
- History of the Parish page (English, plus a Russian summary) under Parish Life, in both menus.
- "Follow us" / «Мы в соцсетях» card on Home and Contact: Cathedral Instagram, Cathedral Telegram, Youth Group Instagram.
- Telegram → News importer installed (not connected yet).
- Pages served from the LiteSpeed cache (`X-LiteSpeed-Cache: hit`, about 0.08 s).

## Problems
1. **Major** The Donate page shows a bracketed developer note that mentions "docs/PROPOSAL.md".
2. **Major** Placeholders are visible on the Sisterhood, Sunday School (English and Russian) and Food Bank pages.
3. **Minor** The photo gallery is published and in the menu (30 photos). Fine if intended; it used to be kept as a draft until the photos were cleared for use.

## In their words
> "It looks like our Cathedral now. I wouldn't show the Donate page to the council as it stands, though."

## Suggested fixes
- Donate wording: `tools/seed.php:1406`. Placeholders: `tools/seed.php:1028-1030`, `1084-1086`, `1144`.
