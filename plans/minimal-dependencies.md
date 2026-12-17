# Use as few dependencies as possible

## Goal

Cut the build down to zero npm packages, or one at most, and stop loading jQuery on the front end. Fewer packages means fewer security alerts, faster setup, and less to maintain.

## Where things are now

- 9 dev dependencies in `package.json`, which install 188 packages and need 10 `overrides` to stay clear of security alerts.
- The front end loads jQuery (about 30 KB) only for a menu toggle and focus styles.
- Grunt runs six tasks: sass, postcss (autoprefixer), concat, uglify, makepot and cssjanus.

## What each piece actually does

| Piece | What it does today | Still needed? |
|---|---|---|
| Sass | 6 variables, 3 `@import`s and one `&` nesting rule. `@import` is deprecated and prints warnings. | No. Native CSS custom properties and nesting cover all of it. |
| Autoprefixer | Adds old `-webkit-box`, `-ms-flex` and `-webkit-box-shadow` prefixes (58 lines) for browsers no one supports. | No. |
| concat + uglify | Joins three JS files into `combined-min.js`. | No. See below. |
| `jquery.fitvids.js` | Bundled, but nothing ever calls `fitVids()`. Dead code. | No. |
| `skip-link-focus-fix.js` | Fix for old WebKit and IE skip links. Browsers handle this now. | No. |
| `navigation.js` | Menu toggle and focus class, written with jQuery. | Yes, rewritten in plain JS (about 30 lines). |
| makepot (`grunt-wp-i18n`) | Makes `languages/govpress.pot`. Source of the cross-spawn and glob alerts. | Yes, but WP-CLI's `wp i18n make-pot` does it. WP-CLI is already installed and is the WordPress standard. |
| cssjanus (`grunt-cssjanus`) | Makes `style-rtl.css`. | Yes. The plain `cssjanus` package has no dependencies of its own. |
| Font Awesome | Vendored files, loaded only for the Icon Menu. Users put its class names in their menus. | Yes. Removing it would break existing sites. Out of scope. |
| `customizer.js` | Uses jQuery inside the Customizer preview, where WordPress already loads it. | Leave as is. |

## End state

- `package.json` has one dev dependency, `cssjanus` (0 sub-packages), or none if RTL moves to CSS logical properties (see Open question).
- No Grunt, no `Gruntfile.js`, no `overrides`, no `scss/` folder.
- `style.css` is the source file, edited directly.
- `js/navigation.js` is plain JS, enqueued with no jQuery dependency.
- npm scripts:
  - `npm run rtl` → `cssjanus < style.css > style-rtl.css`
  - `npm run pot` → `wp i18n make-pot . languages/govpress.pot`
  - `npm run release` → both

## Steps

1. Branch `chore/minimal-dependencies` from `main`.
2. CSS:
   1. Build `style.css` once with the current Sass, without autoprefixer.
   2. Replace the 6 Sass variables with their values or existing custom properties (`--color-*` tokens already exist).
   3. Remove the stale vendor prefixes. Keep only ones modern browsers still need (check `-webkit-text-size-adjust` and `appearance`).
   4. Delete `scss/` and `style.css.map`.
3. JS:
   1. Rewrite `js/navigation.js` in plain JS. Keep the same behavior: hide the toggle when the menu is empty, toggle `toggled-on` and `aria-expanded`, add `focus` to parents on focus (use `focusin`/`focusout` so the class also clears).
   2. Delete `jquery.fitvids.js`, `skip-link-focus-fix.js` and `combined-min.js`.
   3. In `functions.php`, enqueue `js/navigation.js` with no `jquery` dependency, loaded with `defer` (WordPress 6.3+ `strategy`, falls back to footer on older versions).
4. Build:
   1. Delete `Gruntfile.js`, the Grunt packages and `overrides` from `package.json`. Add `cssjanus` and the three scripts.
   2. Run `npm install` to rewrite `package-lock.json`. Confirm `npm ls --all` lists only cssjanus.
   3. Update the README Development section and the wiki `Development.md` page.
5. Check:
   - `npm audit` shows 0 issues.
   - `npm run release` makes `style-rtl.css` and `languages/govpress.pot`. Diff against the old output: only prefix removals and the .pot date line should change.
   - Compare pages in the demo site before and after (home page, post, page, search, 404, Icon Menu) in Chrome, Firefox and Safari, light and dark, LTR and RTL.
   - Mobile menu toggle works by mouse, touch and keyboard. `aria-expanded` updates. Focus styles still show in submenus.
   - axe-core (wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa) on every page above, light and dark: 0 violations.
   - Keyboard, 24px targets, contrast, reflow at 320px and 200% zoom, text spacing, high contrast mode.
   - Theme Check plugin: no new warnings.
6. Bump the version (1.5.17) in `style.css` and `package.json`. Note in the release notes that the theme no longer loads jQuery on the front end.
7. Commit, push, return the compare URL.

## Risk

- Child themes or plugins that relied on the theme loading jQuery. Low: WordPress plugins that need jQuery enqueue it themselves. Call it out in release notes.
- Native CSS nesting needs browsers from 2023 on. Only one rule uses it, so flatten it instead and avoid the issue.

## Open question

- RTL: keep `cssjanus` (1 package, no sub-packages), or switch the CSS to logical properties (`margin-inline-start` and so on) so `style-rtl.css` is no longer needed and the build has zero packages. Logical properties touch many rules and need careful RTL testing. Recommendation: keep `cssjanus` now; logical properties can come later.

## Not in scope

- Font Awesome (users depend on its classes).
- `govpress-svn` tags.

## Estimate

About 2 to 3 hours, most of it visual and accessibility testing.
