# WordPress.org theme page copy

## Status

- Steps 2 to 7: done on `content/wporg-page-copy`. The final copy is in `style.css` and `readme.txt`. It adds dark mode form controls (#206) and the dark mode logo.
- Decided: add `accessibility-ready`, keep "screen readers" and finish those tests before release, and ship in the next version.
- Left: finish VoiceOver and NVDA tests, settle the version number (2.0 is already in WordPress.org SVN, the theme says 1.6.0), then steps 1, 8 and 9.

## Goal

Rewrite the copy on https://wordpress.org/themes/govpress/ so it:

- Reads at a 6th grade level (Flesch-Kincaid grade 6 or lower).
- Uses plain language and active voice.
- Ranks for "government website" on WordPress.org search and on Google.
- Sounds honest. No hype words ("powerful", "stunning", "seamless", "best-in-class"), no claims we can't back up.

## Where the copy comes from

The theme page is built from files in the theme, not typed into WordPress.org. It only changes when a new version is uploaded and approved.

- `style.css` `Description:` line: the main text on the page. Its first ~155 characters also become the Google snippet.
- `style.css` `Tags:` line: the feature filters the theme shows up under.
- `readme.txt`: WordPress.org now asks every theme for one. GovPress has none. Add one with the same description, plus the copyright and license of the fonts and icons.
- `screenshot.png`: already updated in #205. No change.

The theme name, "GovPress", stays. WordPress.org builds the page title from it ("GovPress – WordPress theme"), so the keyword has to come from the description.

## Search approach

- Put "government website" in the first sentence, and "government websites" once more lower down. No more than that. Repeating it reads as spam to people and to Google.
- Name who it is for in words people search: city, county, state, school, public agency.
- Name the things buyers in government check for: accessibility (WCAG 2.2, Section 508), mobile, no tracking by outside font services, free and open source.
- Keep links at the end, so the Google snippet is all plain sentences.

## Description

The final copy lives in `style.css` (`Description:`) and `readme.txt` (`== Description ==`). It reads at about grade 5. The draft that was here is replaced by it.

Notes on the copy:

- `style.css` takes one line of plain text, so the paragraphs join into one line there. `readme.txt` keeps the paragraph breaks.
- Section 508 uses WCAG 2.0 AA and the ADA rule for state and local governments uses WCAG 2.1 AA. WCAG 2.2 AA includes both, so "covers ... and goes a step further" is true. Never say "508 certified" or "ADA compliant": a theme can't make a whole site compliant, which is why the copy says your own pages still need care.
- "screen readers" must stay true: VoiceOver and NVDA checks are still to do from the accessibility work (#205). Finish them before release.
- Google snippet (first 155 characters): "GovPress is a free WordPress theme for government websites. It helps cities, counties, states, schools and public agencies build sites that everyone can..."

## Tags

Add only tags the theme truly supports. WordPress.org allows only tags from its fixed list. There is no "government" tag.

Keep: two-columns, custom-header, custom-menu, featured-image-header, full-width-template, translation-ready.

Add:

- one-column, left-sidebar, right-sidebar (layout setting)
- custom-colors, custom-logo, custom-background, theme-options (Customizer)
- featured-images, footer-widgets, threaded-comments, post-formats, wide-blocks, editor-style
- rtl-language-support (style-rtl.css)
- blog, news (subject tags; these are the closest fit)
- accessibility-ready: added. It brings the extra accessibility review and the "Accessibility Ready" filter, which government buyers use. A failed review only removes the tag.

Left out: block-styles (the theme adds no block styles of its own).

## Steps

1. Look at the live page and note what it shows today (description, tags, version). Confirm whether the page shows the `style.css` description or the `readme.txt` description.
2. Agree on the copy and the tag list.
3. Check the reading level of the final copy with a Flesch-Kincaid tool. Target grade 6 or lower. Fix long sentences first.
4. Update `style.css` `Description:` and `Tags:`.
5. Add `readme.txt` with header (Requires at least, Tested up to, Requires PHP, License), `== Description ==`, `== Changelog ==` and `== Copyright ==` (Underscores, Public Sans, Font Awesome).
6. Match the first paragraph of README.md and the wiki Home page to the new copy.
7. Run Theme Check on the theme. Zero required errors.
8. Bump the version, run `npm run release`, and upload to WordPress.org SVN.
9. After approval, check the live page and the Google snippet.
