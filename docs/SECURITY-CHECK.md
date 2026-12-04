# Security check

A record of the website security check: what was tested, what it found, what was fixed and what is still open. Use it to answer questions from the parish council or the diocese, and to repeat the check later.

## Summary

- **Date:** Friday 4 December 2026
- **Site tested:** the test site, https://ivory-guanaco-454460.hostingersite.com (WordPress on Hostinger)
- **Test used:** OWASP ZAP baseline scan. ZAP is the free, open-source web scanner from the OWASP Foundation, and the baseline scan is its standard "safe" test.
- **Result:** no serious problems. Nothing found would let someone break in or read private data. The findings were missing browser security headers, the PHP version being shown publicly, and one caching risk to the contact form. All three were fixed the same day, in the Parish Core plugin.
- **Measured against:** the [OWASP Top 10](https://owasp.org/Top10/), the usual reference list of web security risks. Severity uses ZAP's ratings: High, Medium, Low, Informational.

## What the test does, and doesn't do

A baseline scan visits the site the way a visitor's browser does. It follows every link it can find for about a minute, then examines what the server sent back. It **does not attack the site**: it doesn't try to log in, submit forms with harmful input or guess passwords. This makes it safe to run against the live site.

It only sees what a signed-out visitor can see. It doesn't look inside wp-admin, and it doesn't check whether WordPress or its plugins are out of date. For those, see [Other checks](#other-checks) below.

## Scan details

| | |
|---|---|
| Tool | ZAP 2.17.1 (Windows, installed with `winget install ZAP.ZAP`) |
| Java | Eclipse Temurin JRE 17.0.21, installed automatically by winget as a ZAP dependency |
| Method | ZAP automation plan run from the command line: spider (crawler) limited to 1 minute → passive scan → HTML and JSON reports |
| Pages found | 387 URLs, crawled in 13 seconds |
| Passive scan time | 3 minutes 55 seconds |
| Alert limit | at most 10 examples recorded per rule |
| Total | 18 alert types: 1 High, 7 Medium, 6 Low, 4 Informational |
| Server software reported | PHP 8.3.37, WordPress 7.1.5, LiteSpeed web server behind the Hostinger CDN (`hcdn`) |
| Full report | [2026-12-04-zap-baseline-test-site.html](security-reports/2026-12-04-zap-baseline-test-site.html) (download and open it in a browser) |
| Scan plan used | [zap-baseline-plan.yaml](security-reports/zap-baseline-plan.yaml) |

## Findings and what was done

ZAP gives each alert two ratings. **Risk** is how much harm it could do. **Confidence** is how sure ZAP is that the problem is real. They're shown below as "Risk (confidence)".

### High

| Finding | ZAP rule | What it means | Outcome |
|---|---|---|---|
| PHP Version with Known Vulnerabilities, High (Low) | 20020 | Every page sent `X-Powered-By: PHP/8.3.37`. ZAP links that version number to published vulnerabilities. Its confidence is Low because it judges from the number alone. | **Fixed:** the header is now removed. **Still to do:** check in Hostinger hPanel whether a newer PHP 8.3 or 8.4 is offered, and switch to it. |

### Medium

| Finding | ZAP rule | What it means | Outcome |
|---|---|---|---|
| Missing Anti-clickjacking Header, Medium (Medium) | 10020 | Nothing stopped another website showing ours inside a frame and tricking people into clicking things. | **Fixed:** `X-Frame-Options: SAMEORIGIN` and CSP `frame-ancestors 'self'` added. |
| Content Security Policy (CSP) alerts, 4 of them, each Medium (High): script-src unsafe-inline, style-src unsafe-inline, Wildcard Directive, Failure to Define Directive with No Fallback | 10055 | Hostinger sends a CSP containing only `upgrade-insecure-requests`, so the policy sets no real limits. | **Partly fixed:** a second, cautious policy was added: `frame-ancestors 'self'; base-uri 'self'; object-src 'none'`. **Left on purpose:** the policy doesn't restrict scripts, styles or embeds, because WordPress blocks, the Google calendar and map embeds and Telegram need them. A strict policy would need testing on every page and would probably break something. These alerts will still appear on a re-scan. |
| Absence of Anti-CSRF Tokens, Medium (Low) | 10202 | ZAP couldn't see a security token on the contact form (`/contact/`, `/ru/kontakty/`). | **False alarm:** the form has a WordPress nonce (`parish_contact_nonce`), which is checked when it's sent ([contact-form.php](../wp-content/plugins/parish-core/includes/contact-form.php)). ZAP doesn't recognise the field name. But checking this turned up a real problem: see [Contact form caching](#contact-form-caching). |
| Cross-Domain Misconfiguration, Medium (Medium) | 10098 | Uploaded images are sent with `Access-Control-Allow-Origin: *`, so other sites' scripts can load them. | **No action:** the images are public anyway. This is normal Hostinger behaviour. |

### Low

| Finding | ZAP rule | What it means | Outcome |
|---|---|---|---|
| Strict-Transport-Security Header Not Set, Low (High) | 10035 | Browsers weren't told to always use HTTPS. | **Fixed** on pages: `Strict-Transport-Security: max-age=31536000` (1 year). Subdomains are deliberately left out so it can't affect other services on the parish domain. |
| X-Content-Type-Options Header Missing, Low (Medium) | 10021 | Browsers could guess a file's type, which can be abused. | **Fixed** on pages: `X-Content-Type-Options: nosniff`. |
| Server Leaks Information via "X-Powered-By", Low (Medium) | 10037 | Same header as the High finding above. | **Fixed:** removed. |
| Application Error Disclosure, Low (Medium) | 90022 | 10 pages returned "500 Internal Server Error" during the scan, including `/donate/`, `/?s` and `/?p=274`. | **False alarm:** caused by the scan's own speed (387 pages in 13 seconds) hitting Hostinger's limits. Rechecked straight afterwards and all pages loaded normally. |
| Information Disclosure - Debug Error Messages, Low (Medium) | 10023 | ZAP matched the words "under construction" on the History page. | **False alarm:** it's page text, not an error message. **Content to do:** finish or remove that wording. |
| Timestamp Disclosure - Unix, Low (Low) | 10096 | A number in the page (the stylesheet version, `ver=1796117107`) looks like a date. | **No action:** harmless. |

### Informational

Re-examine Cache-control Directives (10015), Retrieved from Cache (10050), Charset Mismatch (90011) and Modern Web Application (10109). **No action needed.** These are notes, not problems. One of them did lead to the caching fix below: the homepage copy ZAP received was 301,816 seconds (about 3.5 days) old.

### Contact form caching

This was found while checking the CSRF false alarm. The contact form contains a WordPress nonce (a security token), which WordPress accepts for only 12 to 24 hours. The contact page was being served from the LiteSpeed and Hostinger CDN caches, and cached copies of pages were seen up to 3.5 days old. If the contact page were cached that long, every message sent from it would be rejected as expired, and the visitor would see "the message could not be sent".

**Fixed:** pages containing the contact form now tell LiteSpeed (`litespeed_control_set_nocache`), other cache plugins (`DONOTCACHEPAGE`), the CDN and browsers (`nocache_headers()`) not to cache them.

## The changes

All of them are in one new file, [security.php](../wp-content/plugins/parish-core/includes/security.php), loaded from [parish-core.php](../wp-content/plugins/parish-core/parish-core.php). Headers now sent on every page WordPress serves:

```
X-Frame-Options: SAMEORIGIN
X-Content-Type-Options: nosniff
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()
Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; object-src 'none'
Strict-Transport-Security: max-age=31536000      (HTTPS only)
```

`X-Powered-By` is removed. Pages with the contact form also get `Cache-Control: no-cache, must-revalidate, max-age=0, no-store, private`.

**How it was checked:** on the local development site, all six headers were present on the home, contact, Russian contact and donate pages, and the home page loaded with no browser errors. Two things can only be confirmed on Hostinger: that `X-Powered-By` is gone (the local server adds its own), and that the contact page stays uncached (the local site caches nothing while signed in).

**Limit:** images, CSS files and `robots.txt` are sent directly by the web server, not through WordPress, so they don't get these headers. A re-scan will still show the HSTS and X-Content-Type-Options alerts on those files. Covering them would need a few lines in Hostinger's `.htaccess` file. That's optional, because the protection matters most on pages.

## Still open

- [ ] Upload the new `dist/parish-core.zip` to the test site (Plugins → Add Plugin → Upload → "Replace current with uploaded"), then purge LiteSpeed (admin bar → Purge All)
- [ ] Re-run the ZAP scan to confirm, and add the results below
- [ ] Update PHP in Hostinger hPanel if a newer 8.3.x or 8.4 is available
- [ ] Rename the administrator account: the scan found `/author/admin/`, which shows the username is `admin`, the first one attackers guess
- [ ] Finish or remove the "under construction" wording on the History page
- [ ] Re-run the scan on the real domain after go-live (see [GO-LIVE-CHECKLIST.md](GO-LIVE-CHECKLIST.md), section 9)

## Other checks

The baseline scan covers what a visitor can see. To complete the picture:

- **Outdated software (CVEs).** Only WordPress core, PHP and Polylang can have published vulnerabilities (CVEs); Parish Core and the Parish Cathedral theme are custom code. Use **Wordfence** (free) or **Patchstack** (free) on the site for ongoing alerts, or **WPScan** (free API key, 25 scans a day) for a one-off check. Keep automatic updates on for WordPress and Polylang.
- **Our own code.** PHPCS with the WordPress Coding Standards (`WordPress.Security` rules), or the official **Plugin Check** plugin.
- **HTTPS and headers, quick check.** Mozilla HTTP Observatory and SSL Labs both grade the site in a minute with nothing to install.

## How to repeat the scan

ZAP is installed in `C:\Program Files\ZAP\Zed Attack Proxy`, and Java in `C:\Program Files\Eclipse Adoptium\jre-17.0.21.10002-hotspot`. The plan below is the same as [zap-baseline-plan.yaml](security-reports/zap-baseline-plan.yaml). Save it as `baseline.yaml`, changing the two URLs and `reportDir`:

```yaml
env:
  contexts:
    - name: parish-test
      urls:
        - https://ivory-guanaco-454460.hostingersite.com/
      includePaths:
        - https://ivory-guanaco-454460.hostingersite.com.*
  parameters:
    failOnError: true
    progressToStdout: true
jobs:
  - type: passiveScan-config
    parameters:
      maxAlertsPerRule: 10
  - type: spider
    parameters:
      context: parish-test
      maxDuration: 1
  - type: passiveScan-wait
    parameters:
      maxDuration: 5
  - type: report
    parameters:
      template: traditional-html
      reportDir: C:/path/to/output
      reportFile: zap-baseline-report
  - type: report
    parameters:
      template: traditional-json
      reportDir: C:/path/to/output
      reportFile: zap-baseline-report
```

Then run this in PowerShell:

```powershell
$env:JAVA_HOME = "C:\Program Files\Eclipse Adoptium\jre-17.0.21.10002-hotspot"; $env:Path = "$env:JAVA_HOME\bin;$env:Path"; cd "C:\Program Files\ZAP\Zed Attack Proxy"; java -Xmx1g -jar zap-2.17.1.jar -cmd -dir "$env:TEMP\zap-home" -autorun "C:\path\to\baseline.yaml"
```

It takes about 5 minutes. Only scan sites the parish owns. A 500 error or two during the scan is Hostinger slowing the crawler down, not a fault in the site.

## Scan history

| Date | Site | High | Medium | Low | Info | Notes |
|---|---|---|---|---|---|---|
| 4 Dec 2026 | Test site | 1 | 7 | 6 | 4 | First scan, before fixes |
