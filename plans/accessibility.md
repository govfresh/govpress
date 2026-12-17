# Accessibility: fix AA, then get as close to WCAG 2.2 AAA as a theme can

## Status

- Part 1: done, merged in #204.
- Part 2: built on `feat/a11y-aaa` (version 1.6.0). Both open questions were decided yes: the default blue is now `#1a4480`, and breadcrumbs are built in, off by default.
- Left to do by hand: VoiceOver (Safari), NVDA (Firefox), Firefox in general, and macOS Increase Contrast.

## Goal

1. Fix the three WCAG 2.2 AA failures found on 2026-12-16 (part 1). These ship first.
2. Then meet every WCAG 2.2 AAA success criterion that a theme controls (part 2), in light and dark, LTR and RTL.

Full AAA for a whole site is not possible from a theme alone. W3C says so too: some AAA criteria are about the content people write (reading level, sign language, audio description). The theme can make those easier, and the docs will tell site owners what is left to them.

## Part 1: AA fixes (from the minimal-dependencies checks, 2026-12-16)

Every issue below also happens on main, so it is old, not caused by #202.
Scope: axe-core tags wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa, plus a keyboard check, on the demo site (http://localhost:8890) in light and dark, LTR and RTL, 1280px and 375px.

1. color-contrast (1.4.3), light mode only, home page
   - The hero search label "How can we help you?" is white text on `.section-wrap`, a 30% white layer (`rgba(255,255,255,.3)`) over the `#005ea2` hero (`#hero-widgets`).
   - The result is 3.54:1 on `#4d8ebe`. It needs 4.5:1.
   - Any text placed in a hero widget will likely fail the same way.
   - Fix: drop the white layer behind text, or make it a dark layer. White on `#005ea2` alone is 6.72:1. Part 2 raises this to 7:1.
2. link-name (2.4.4 / 4.1.2), every single post page
   - The byline outputs `<a class="url fn n" href=".../author/"></a>` with no text when the post has no author (`post_author` 0). Comes from `inc/template-tags.php`.
   - Fix: skip the "by" author part when there is no author name.
3. Hidden focusable site title (2.4.7 / 2.4.11), every page
   - When a logo is set and "Display Site Title and Tagline" is off (`header_textcolor` = blank), the `.site-title` link sits behind the nav bar but still gets keyboard focus. The focus lands on something you can't see.
   - Logic is in `inc/custom-header.php` (around line 45).
   - Fix: use `.screen-reader-text` (visually hidden, shown on focus), or take it out of the tab order. The logo link already goes home, so taking it out of the tab order is simpler.

4. link-in-text-block (1.4.1), posts with comments (found while fixing the above)
   - Links inside comment text had no underline, only color (2.5:1 against the text around them). Post text was already underlined.
   - Fix: underline links in `.comment-content` and `.entry-summary` too.

Passed (keep it that way): 24px targets, reflow at 320px and 200% zoom, text spacing, forced colors, menu toggle by mouse, touch and keyboard, submenu focus, no JS errors.

Part 1 is done when axe shows 0 violations on every page and state above, the keyboard check passes, and the README and wiki Accessibility page describe the fixes.

## Part 2: AAA

### Where things are now

Contrast ratios measured from the `--color-*` tokens in `style.css`. AAA needs 7:1 for normal text and 4.5:1 for large text (24px, or 18.66px bold).

| Pair | Ratio | AAA 7:1? |
|---|---|---|
| Text `#1c1d1f` on page `#f8f8f8` | 15.88 | Yes |
| Muted text `#666` on page `#f8f8f8` | 5.41 | No |
| Link `#005ea2` on page `#f8f8f8` | 6.33 | No |
| Link `#005ea2` on white | 6.72 | No |
| White on primary `#005ea2` (header, hero, buttons) | 6.72 | No |
| Link hover `#1a4480` on white | 9.62 | Yes |
| Dark: text `#f0f0f1` on `#1b1b1b` | 15.12 | Yes |
| Dark: muted `#a9aeb1` on surface `#2d2e30` | 6.07 | No |
| Dark: link `#4da3ff` on surface `#2d2e30` | 5.18 | No |
| Dark: link `#4da3ff` on page `#1b1b1b` | 6.56 | No |
| Dark: link hover `#8ec1ff` on surface | 7.26 | Yes |

Other gaps found in the code:

- Focus on links is a 3px outline in the link color, so on the primary blue header it has low contrast against the background. Plain `a:focus` still has an old `outline: thin dotted` rule.
- "Continue reading →" links (`content.php`) all have the same text, so they don't say where they go out of context.
- Link color changes on hover with a 0.2s transition. No `prefers-reduced-motion` rule anywhere. The mobile menu fades in over 0.3s.
- Many targets are 24px but not 44px (menu links, footer links, tag and category links, pagination).
- No breadcrumbs, and the current menu item may not look different from the others.
- Dark mode: the hero search box edge is faint against the hero card (1.4.11 non-text contrast, 3:1). axe doesn't test this. Give inputs a visible border in dark mode.
- Customizer colors (Primary Color, Primary Link Color, Link Hover, Tagline Color) can be set to anything in light mode, with no contrast check.

### What each AAA criterion means for GovPress

| Criterion | Theme can meet it? | Work |
|---|---|---|
| 1.2.6 to 1.2.9 Sign language, extended audio description, media alternative, live audio | No, content | Document in the wiki. |
| 1.3.6 Identify Purpose | Yes | Check every region uses a landmark (`header`, `nav` with a unique `aria-label`, `main`, `aside`, `footer`). Label each nav (Primary, Icon Menu, Footer). Add `autocomplete` to comment form fields (core already does most). |
| 1.4.6 Contrast (Enhanced) 7:1 | Yes | New token values (see Steps). Also check placeholder text, borders that carry meaning, and widget text. |
| 1.4.7 Low or No Background Audio | No, content | Document. |
| 1.4.8 Visual Presentation | Yes | Line length 80 characters or less (`max-width: 70ch` or so on entry content), no justified text, line height at least 1.5 (body is 1.5, check entry content is too), paragraph spacing at least 1.5 times line height, 200% text resize with no sideways scroll. Colors the user picks: dark mode, forced colors and browser settings already cover this. |
| 1.4.9 Images of Text (No Exception) | Yes, except the logo | Logos are allowed. Check the theme uses no text images elsewhere (screenshot, icons are fine). |
| 2.1.3 Keyboard (No Exception) | Yes | Already close. Recheck every control, including the Icon Menu and search. |
| 2.2.3 to 2.2.6 No Timing, Interruptions, Re-authenticating, Timeouts | Yes, nothing to do | The theme has no timers or auto-updates. Note it in the wiki. |
| 2.3.2 Three Flashes | Yes | Nothing flashes. Keep it that way. |
| 2.3.3 Animation from Interactions | Yes | Wrap every `transition` and `animation` in `@media (prefers-reduced-motion: no-preference)`, or turn them off under `reduce`. |
| 2.4.8 Location | Yes | Style the current menu item (`.current-menu-item`, `aria-current="page"`) so it looks different, not by color alone. Add optional breadcrumbs on pages and posts, with a Customizer switch. |
| 2.4.9 Link Purpose (Link Only) | Mostly | Make "Continue reading" say "Continue reading *Post title*" (title in `.screen-reader-text` is fine, but a visible title is better). Check "Reply", "Edit", "Older posts" and "Newer posts" links. Content links are the site owner's job: document it. |
| 2.4.10 Section Headings | Partly | Theme already uses headings for widgets and sections. Content is the site owner's job. |
| 2.4.12 Focus Not Obscured (Enhanced) | Yes | No sticky header today. Add `scroll-padding-top` if a sticky part is ever added. Check the mobile menu and the bottom site banner never cover focus. |
| 2.4.13 Focus Appearance | Yes | One focus style for every focusable thing: a 3px solid outline with 2px offset, plus a second ring (white and dark, `box-shadow`) so it has 3:1 contrast on light, dark and primary-blue backgrounds. Remove the `thin dotted` rule. Never remove outline on `:hover` or `:active` for focused items. |
| 2.5.5 Target Size (Enhanced) 44px | Mostly | Make menu links, footer links, tag and category links, pagination, the menu toggle, search button and comment buttons at least 44 by 44px. Links inside sentences are exempt. |
| 2.5.6 Concurrent Input Mechanisms | Yes | Nothing blocks touch, mouse or keyboard. Keep it that way. |
| 3.1.3 Unusual Words, 3.1.4 Abbreviations, 3.1.5 Reading Level, 3.1.6 Pronunciation | Theme strings only | Rewrite the theme's own strings (404, no results, comments) in plain language, about 8th-grade level. Content is the site owner's job: document it, and point to plain language guides. |
| 3.2.5 Change on Request | Yes | No links open new windows. Nothing changes on focus or on input. Check the Icon Menu and widgets. |
| 3.3.5 Help | Yes | Add short help text to the search form and the comment form (what happens when you submit, that email is not shown). |
| 3.3.6 Error Prevention (All) | Partly | Comments go through WordPress core. The theme can add clear required-field labels and help text. Document what core controls. |
| 3.3.9 Accessible Authentication (Enhanced) | No, core | Login is WordPress core, not the theme. Document it. |

### Steps

1. Ship part 1 first, on its own branch (`fix/a11y-aa`), so the AA fixes aren't held up.
2. Branch `feat/a11y-aaa` from `main` after part 1 merges.
3. Colors (1.4.6):
   1. Pick new light tokens that pass 7:1 on both `#fff` and `#f8f8f8`. Starting points that pass: muted `#4a4a4a` (8.34:1 on page), link `#1a4480` (9.06:1 on page, already the hover color).
   2. Pick a new link hover that still differs from the link by more than color (keep underline on hover, or thicker underline).
   3. Primary background: darken from `#005ea2` to a blue that gives white text 7:1 or more (for example `#1a4480`, 9.62:1). This also fixes the hero and buttons.
   4. Pick new dark tokens that pass 7:1 on both `#1b1b1b` and surface `#2d2e30`. Starting points: link `#8ec1ff` (7.26:1 on surface), muted `#c6cace` (8.25:1 on surface). Pick a lighter hover.
   5. Check every pair in a table (text, muted, link, hover, visited, buttons, borders, placeholders, code blocks, tables, captions, widget text) and add it to the wiki.
4. Customizer colors:
   1. Add a contrast check to the Customizer color controls: show a warning under the control when a color is below 7:1 against the background it sits on.
   2. Add a theme setting "Keep AAA contrast" (on by default for new installs, off for existing sites so they don't change on update). When on, colors below 7:1 fall back to the theme default.
   3. Release notes must say existing sites keep their colors unless they turn this on.
5. Focus (2.4.13, 2.4.12): one shared focus rule using `:focus-visible`, with an outline and a contrasting second ring. Test on page, surface, primary blue, hero and footer, light and dark.
6. Motion (2.3.3): wrap all `transition` and `animation` rules in `prefers-reduced-motion: no-preference`.
7. Reading (1.4.8): cap entry content width at about 70ch, check line height 1.5 and paragraph spacing, check no `text-align: justify`.
8. Targets (2.5.5): raise non-inline targets to 44px. Check the header and menus still fit at 320px.
9. Location (2.4.8): style the current menu item with more than color (underline or a border). Add optional breadcrumbs with `nav aria-label="Breadcrumb"` and `aria-current="page"`, off by default.
10. Links (2.4.9): "Continue reading *Post title*" and clear post navigation link text. Update `languages/govpress.pot`.
11. Help and words (3.3.5, 3.1.5): help text on search and comment forms, theme strings in plain language. Update the .pot file.
12. Landmarks (1.3.6): label every `nav`, check one `main`, one banner, one contentinfo.
13. RTL: rebuild `style-rtl.css`, check focus rings, breadcrumbs and targets in RTL.
14. Docs:
    1. README: change "Designed around WCAG accessibility guidelines" to say what it meets (WCAG 2.2 AA, plus every AAA criterion a theme controls).
    2. Wiki Accessibility page: add a "WCAG 2.2 AAA" section with the table above (met, partly, content), the color pair table, and a "What site owners need to do" list (alt text, captions, sign language, plain language, link text, headings, abbreviations).
    3. Wiki Customizer and Light and Dark Mode pages: the new contrast check and setting.
15. Bump the version, commit, push, return the compare URL.

### Check

- axe-core with tags wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa and `wcag2aaa`: 0 violations on home, post, page, search, search with no results, 404, archive, Icon Menu, comments open, in light and dark, LTR and RTL, 1280px and 375px.
- axe only checks a few AAA rules (enhanced contrast, link purpose), so also check by hand:
  - Every color pair at 7:1 (a script over the token table, plus spot checks with a contrast tool).
  - Focus ring visible and 3:1 on every background, never covered.
  - Every non-inline target 44 by 44px or more (measure with a script in the browser).
  - Reduced motion on: nothing animates.
  - Line length, line height, paragraph spacing; 200% text and 400% zoom with no sideways scroll.
  - Keyboard only, every page, no trap, logical order.
  - Forced colors (Windows high contrast) and macOS Increase Contrast.
  - VoiceOver (Safari) and NVDA (Firefox): landmarks, link text out of context, breadcrumbs, current page, form help.
- Theme Check plugin: no new warnings.

### Risk

- Darker blue changes the look of every GovPress site. Mitigation: existing Customizer colors stay as set; only the defaults change. Call it out in release notes with before and after screenshots.
- 44px targets make menus and footers taller. Check the header at 320px and with long menus.
- Breadcrumbs and the AAA contrast setting add Customizer options to maintain. Keep both off by default for existing sites.

### Open questions

- Change the default primary blue to meet 7:1 (`#1a4480` or close), or keep `#005ea2` and only meet AAA when the setting is on? Recommendation: change the default. It is the biggest AAA gain, and existing sites with their own color keep it.
- Breadcrumbs in the theme, or leave them to plugins (Yoast, Breadcrumb NavXT)? Recommendation: a simple built-in version, off by default, since the current-menu-item style already covers 2.4.8 for most pages.

### Not in scope

- Content criteria (sign language, audio description, reading level of posts, abbreviations in posts). Documented for site owners instead.
- WordPress core screens (login, admin, comment moderation).
- Font Awesome icons in the Icon Menu, apart from making sure each has a text label.

## Estimate

Part 1: about 2 hours, most of it testing.
Part 2: about 2 to 3 days, most of it color choices, visual checks and screen reader testing.
