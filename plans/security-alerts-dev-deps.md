# Fix Dependabot alerts in build tools

## Goal

Close six Dependabot alerts in `package-lock.json`. All six are in build tools (Grunt and its plugins). None of this code ships in the theme. The risk is to whoever runs the build, not to sites that use GovPress.

## The alerts

| Alert | Package | Severity | Pulled in by | Installed | Fixed in |
|---|---|---|---|---|---|
| #126 | websocket-driver | critical | grunt-contrib-watch > tiny-lr > faye-websocket | 0.7.5 | 0.8.3 (covers 8 related advisories) |
| #120 | source-map-js | high | sass, postcss | 1.2.1 | 1.2.2 |
| #124 | cross-spawn | high | grunt-wp-i18n > node-wp-i18n > glob > foreground-child | 7.0.6 | 7.1.0 |
| #133 | cross-spawn | high | same as #124 | 7.0.6 | 7.1.1 |
| #119 | js-yaml | high | grunt | 3.15.1 | 3.15.2 (latest 3.x is 3.15.3) |
| #121 | brace-expansion | moderate | grunt > minimatch | 1.1.18 | 1.1.21 (latest 1.x is 1.1.22) |

## Why this is low risk

- Every fix stays on the same major version line the parent package already uses, except websocket-driver.
- websocket-driver goes from 0.7 to 0.8. Its only user, faye-websocket 0.10.0, accepts any version from 0.5.1 up. 0.8.3 still supports Node 0.10 and up.
- cross-spawn's two bugs only affect Windows.

## Limit dependencies

Fewer build packages means fewer alerts. Four dev dependencies do nothing or duplicate something else:

| Package | Why remove it | Replacement |
|---|---|---|
| grunt-contrib-watch | Broken: watches `assets/scss` and `assets/js` (no such folder) and runs `cssmin` (not installed). Also the only source of websocket-driver (#126). | `npm run watch` runs `sass --watch` from the `sass` package already installed. |
| grunt-text-replace | No `replace` task in `Gruntfile.js`. | None needed. |
| grunt-cli | `grunt` 1.6 already depends on it. `npx grunt` still works. | None needed. |
| load-grunt-tasks | Only loads plugins by name. | Five `grunt.loadNpmTasks()` lines. |

Kept: `grunt-wp-i18n` (makes the .pot file, source of cross-spawn), `grunt-contrib-uglify-es` (deprecated, but its maintained replacement pulls in more packages; revisit separately), and the rest, which the build uses.

## Steps

1. Create branch `fix/security-alerts-dev-deps` from `main`.
2. Remove the four packages above. Replace `load-grunt-tasks` with `loadNpmTasks` calls, delete the `watch` config, add a `watch` npm script, and update the README build commands.
3. In `package.json`, update `overrides`:
   - drop `websocket-driver` (gone with grunt-contrib-watch)
   - `"brace-expansion": "^1.1.22"` (was `^1.1.12`)
   - `"js-yaml": "^3.15.3"` (was `^3.14.1`)
   - add `"cross-spawn": "^7.1.1"`
   - add `"source-map-js": "^1.2.2"`
4. Run `npm install` to rewrite `package-lock.json`.
5. Check the result:
   - `npm ls websocket-driver source-map-js cross-spawn js-yaml brace-expansion --all` shows only fixed versions.
   - `npm audit` no longer lists any of the six.
6. Same lockfile: `npm audit` also flags qs, semver, nanoid and glob. Bump each with the same override approach. Dependabot can't fix glob because grunt pins `~7.1.6` and no fixed 7.x exists, so override glob to `^15.0.5`. Grunt and node-wp-i18n only call `glob.sync`, which glob 15 still has. Confirm `npx grunt release` builds the same files with glob 7 and glob 15.
7. Test the build:
   - `npx grunt` (sass + postcss). `git diff style.css style.css.map` should show no real change.
   - `npx grunt release`. `git diff` on `style-rtl.css`, the built JS and `languages/*.pot` should show no real change (the .pot date line may change; revert it).
   - `npm run watch`, edit a `.scss` file, confirm `style.css` rebuilds. Stop watch after.
8. Commit `package.json`, `package-lock.json`, `Gruntfile.js`, `README.md` and this plan. Push. Return the compare URL.
9. After merge, confirm GitHub closes alerts #119, #120, #121, #124, #126 and #133.

## Not in scope

- `govpress-svn/2.0` (the WordPress.org tag) has the same old lockfile. Tags are past releases, so leave them alone. The next release copies the fixed lockfile from this repo.

## Estimate

About 45 minutes.
