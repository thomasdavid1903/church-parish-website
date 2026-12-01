# Marina (news volunteer, laptop) — 2026-10-12, live Hostinger site

**Verdict:** Not tested

## Goals
| Goal | Result | Notes |
| --- | --- | --- |
| All posting goals | Not tested | The live site has no Editor account, only three administrators. The setup loader skips the demo `newseditor` user on live sites. |

## What was checked instead
- **Settings → Parish → Telegram → News** is on the live site: bot token, channel, the "Forwarded posts" switch, the status line ("Not connected: no bot token saved") and the "Try a post" box. Once a bot is connected, news can arrive from Telegram without Marina using wp-admin at all.
- The cross tile for news without a photo is in the live stylesheet, but all 12 seeded news posts have photos, so it can't be seen yet.

## Suggested fixes
- Create a real Editor account for the news editor (go-live checklist §7), then rerun this persona.
- Connect the test bot and post a text-only message, to see the cross tile and the "Originally posted on Telegram" link live.
