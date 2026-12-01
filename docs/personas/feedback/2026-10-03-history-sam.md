# Sam — 2026-10-03 (History of the Parish page)

**Verdict:** Yes, but it's tiring to navigate.

## Goals
| Goal | Result | Notes |
| --- | --- | --- |
| Jump to a period by headings | No | Only one H2 ("Key dates…") for 37 entries. |
| Hear the timeline as a list | Partly | It is a real list, but split into 5 lists (29, 4, 1, 2 and 1 items) by the photos, so the screen reader announces "list, 29 items", then "list, 4 items" and so on. |
| Photo alt text | Yes | Descriptive ("The blue dome of the Cathedral against the sky"). |

## Problems
1. **Major** No headings inside the timeline, so the only way through is linear: 1,250 words.
2. **Minor** The list split makes the timeline sound like several separate lists.
3. **Minor** Years are in bold (`<strong>`) rather than headings or a description list, so he can't jump from year to year.

## In their words
> "Give me era headings and I can get to St John in two keystrokes instead of twenty-five."

## Suggested fixes
- Era sub-headings (H3) as in Andrew's review. They also fix the list split, because each era becomes its own short list on purpose.
- Optionally mark the years up as a description list (`<dl>`: year as `<dt>`, event as `<dd>`).
