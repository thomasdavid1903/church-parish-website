# Sam — 2026-10-03 (History page UI, keyboard + NVDA)

**Verdict:** Yes, but with a regression from the last version.

## Goals
| Goal | Result | Notes |
| --- | --- | --- |
| Reach and open a period by keyboard | Yes | Tab to the title, Enter opens it; gold focus ring visible. |
| Hear whether it's open | Yes | Native `<details>`/`<summary>`: NVDA announces "collapsed" / "expanded". |
| Jump by headings to a period | **No** | The period titles are `<summary>` text, not headings, so the H key skips them. In the previous version they were H3s. |

## Problems
1. **Major (regression)** Heading navigation to periods was lost when they became collapsible.
2. **Minor** The decorative + / − is CSS-generated content. Some screen readers read it out ("plus"). Harmless but noisy.
3. **Minor** Find-in-page works (Chrome opens closed sections), but Firefox before version 139 doesn't search closed sections.

## In their words
> "Accordions are fine, but put the heading back inside the button so I can still press H."

## Suggested fixes
- Put an `<h3>` inside each `<summary>` (valid HTML, and NVDA reads it as both a heading and a toggle). This needs a small render filter, since the Details block's summary is plain text.
- Hide the icon from screen readers by drawing it with a background image instead of `content: "+"`, or give it empty alt content (`content: "+" / ""`).
