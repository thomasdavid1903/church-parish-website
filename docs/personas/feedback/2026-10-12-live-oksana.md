# Oksana (parent, Russian and English, phone) — 2026-10-12, live Hostinger site

**Verdict:** With difficulty

## Goals
| Goal | Result | Notes |
| --- | --- | --- |
| Sunday School: ages, time, sign-up | Partly | The page exists, but says "Details to be added by the Sunday School" and "Head teacher: name to be added" (RU: «Директор: имя будет добавлено»). |
| Arrange a baptism | Yes | Sacraments page: contact Archpriest Vitaly Serapinas, with his phone number. |
| Youth group | Yes | Youth Group page; the Youth Group Instagram is now in the "Follow us" card. |
| Switch language on the same page | Yes | On History, «Русский» goes to `/ru/prihodskaya-zhizn/istoriya-prihoda/` and English comes back to `/parish-life/history/`. |

## Problems
1. **Major** The Sunday School page still has placeholders on the live site, in English and Russian. A parent can't sign up from it.
2. **Minor** The Russian History page is a summary with a link to the English one, so the two versions aren't equivalent.

## In their words
> "Name to be added… so who do I actually ask about my children?"

## Suggested fixes
- Group leaders fill in their pages (go-live checklist §5). The placeholders come from `tools/seed.php:1084-1086`.
