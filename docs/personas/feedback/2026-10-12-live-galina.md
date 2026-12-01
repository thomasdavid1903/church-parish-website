# Galina (elderly parishioner, Russian, phone) — 2026-10-12, live Hostinger site

**Verdict:** Yes

## Goals
| Goal | Result | Notes |
| --- | --- | --- |
| Liturgy this Sunday / Saturday Vigil | Yes | Russian home, first card on screen: «Всенощное бдение, суббота 17:00», «Поздняя литургия, воскресенье 10:00». |
| Service on the next feast | Yes | Google Calendar embed «Расписание богослужений» on the home page. |
| Phone number for a panikhida | Yes | «Таинства» page and the main contacts card on the home page. |
| Latest news | Yes | Latest news on the home page. |

## What worked
- The Russian switch is in the red top bar and keeps her on Russian pages; no sideways scrolling at 375 px.
- The new «Мы в соцсетях» card shows the Cathedral Telegram in Russian («Telegram собора»), which she already uses.
- The new «История прихода» page is in the Russian menu.

## Problems
1. **Minor** The Russian History page has only the short «Коротко» summary, then sends her to the English page for the full history and timeline. Expected (there is no Russian text yet), but she can't read it.
2. **Minor** Photos further down the home page load only as she scrolls, so for a moment the «Собор» section is a blank space.

## In their words
> «Всё видно сразу: всенощная в пять, литургия в десять. А история — только по-английски?»

## Suggested fixes
- Add `tools/history-ru.txt`; the seed picks it up automatically (`tools/seed.php:410`).
