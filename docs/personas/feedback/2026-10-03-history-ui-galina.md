# Galina — 2026-10-03 (History page UI)

**Verdict:** With difficulty. She doesn't realise the titles open.

## What she saw (phone, 375px)
- The page is now about 3.5 screens long instead of 12. Much less frightening.
- "At a glance" box: clear, large text, easy to read.
- The five period titles are big (20px) and well spaced: 70–92px tall, easy to tap.

## Problems
1. **Major** The only sign that a title opens is a small round **+** at the far right, drawn with a very pale border (#e2d8c8 on cream). She reads the titles as plain headings, scrolls past them and thinks the page ends with two links.
2. **Major** On the Russian page there are no sections at all yet, only the summary and a link to English (pending the Russian text).
3. **Minor** The section titles wrap so the dates break across lines ("1725–" / "1917").

## In their words
> «Заголовки есть, а где же сама история? А, нужно нажимать… я бы не догадалась.»

## Suggested fixes
- A short hint above the list: "Tap a period to read more" / «Нажмите на период, чтобы прочитать».
- Make the + bolder: burgundy border or filled circle.
- Keep the dates together (`white-space: nowrap` on the year range).
