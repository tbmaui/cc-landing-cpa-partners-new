# Complete Controller — CPA Partner Program Page

[View page in your browser](https://tbmaui.github.io/cc-landing-cpa-partners-new/)

Open the link above to see the styled HTML page with its bundled fonts and images. No download or HTML viewer is needed.

This is the current CPA page, built from Brittany's approved Lovable design ("Bookkeeping Built for CPAs"). **It replaces the older `cc-landing-cpa-partners` package**, which came from an earlier design and still has placeholder program terms.

To download: **Code → Download ZIP**, then use the `html/` folder.

## Choose a format

| Option | Files | Use |
|---|---|---|
| Plain HTML | `html/index.html` and `html/page-imports/` | A complete page-content document. No WordPress, PHP, React or npm needed. |
| HTML fragment | `html/content.html` and `html/page-imports/` | Place the page under the site's own header and footer; load its scoped CSS and JavaScript as described in `html/README.md`. |
| WordPress | `wordpress/` | Page-specific files plus shared snapshots for an existing cc-modern installation. Pattern slug `cc-modern/page-cpa-partners-new`. Not an installable theme on its own. |

The host page must start with `<!DOCTYPE html>`. Without it the browser falls into quirks mode and sections can stretch to the height of the window.

The HTML contains page content only; the live site supplies its header, footer and navigation. CSS is scoped to the page wrapper, and every asset filename starts with `cpa-partners-new-` so it can share `/page-imports/` with the other page packages.

## What changed from the Lovable design

- Fonts use the approved brand set (Old Standard TT and Montserrat). The Lovable draft used EB Garamond and Figtree. Colours already matched the brand palette.
- The Lovable preview header and footer are left out.
- The Lovable form saved to a Lovable database. It now submits to HubSpot like the other landing pages, through the site's standard consultation form. It keeps the design's fields: name, work email, phone, firm name, how many clients they might refer, a message and "Send me the CPA Partnership Guide". The referral count and guide request are added to the top of the HubSpot message (headed "CPA partner enquiry"), so no new HubSpot fields are needed. Phone is required, as on the other pages.
- Every "Let's Talk" style button scrolls to the form. The two "CPA Partnership Guide" buttons also tick the guide box. "Explore the CPA Partner Program" scrolls to the partnership steps.
- FAQ structured data (FAQPage) is included for search.

All page copy, testimonials and FAQ answers are unchanged from the design. The original Lovable files are preserved under `source/reference-app/`.

## Updating and checking the page

```sh
node tools/validate-blocks.js
python -m pip install -r tools/requirements-export.txt
python tools/export_html.py
python -m pip install -r tools/requirements-check.txt
python tools/check-delivery.py --repo .
```

The WordPress pattern passes block validation and PHP syntax checks, and opens with no invalid blocks in the WordPress block editor (cc-modern 1.3.18). HTML layout checks cover 390, 768, 1024, 1440 and 1920px, with no horizontal overflow, broken images or font leaks into the host page. The form was tested with the HubSpot request intercepted, so no test leads were sent.

See `html/README.md` for asset paths and embedding. Follow `WRITING-STYLE.md` for copy changes.
