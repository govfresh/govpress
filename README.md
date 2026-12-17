# GovPress

[GovPress](https://github.com/govfresh/govpress) is a free WordPress theme for government websites. It helps cities, counties, states, schools and public agencies build sites that everyone can use. It meets WCAG 2.2 AA, plus the stricter AAA rules that a theme can control. Dark mode turns on by itself when a visitor's device is set to dark, and form fields, checkboxes and drop-down lists switch too.

![GovPress screenshot](screenshot.png)

### Demo

[GovPress on WordPress.org](https://wordpress.org/themes/govpress/)

### Documentation

[GovPress Documentation](https://github.com/govfresh/govpress/wiki)

### Releases

[Release Notes](https://github.com/govfresh/govpress/releases)

### Requirements

* WordPress 5.0+
* PHP 7.4+

### Installation

* From WordPress.org — Appearance > Themes > Add New, search for "GovPress" and install.
* From GitHub — download or clone this repository into `wp-content/themes/govpress`, then activate it under Appearance > Themes.

### Features

* Meets WCAG 2.2 AA, plus every WCAG 2.2 AAA rule a theme can control (7:1 color contrast, 44px targets, strong focus rings, reduced motion, short lines of text and more). Checked with axe-core and by hand in light and dark mode, left-to-right and right-to-left. See [Accessibility](https://github.com/govfresh/govpress/wiki/Accessibility) for what is left to site owners
* Automatic light and dark mode, based on the visitor's device settings. Form controls the browser draws (checkboxes, radios, select lists, date pickers, scrollbars) switch too. Blocks given their own background color in the editor keep their light-mode text, so a white quote box never shows white text
* Configurable banner position, menu placement and colors via the Customizer
* Optional icon navigation menu for the homepage
* Self-hosted fonts (Public Sans, Font Awesome) — no external font requests
* Lightweight — no jQuery on the front end, just one small script for the menu
* Mobile-friendly and adapts to all devices (PC, laptop, tablet, smartphone)
* No vendor lock-in so you can easily move your data at any time

### Configuration

All of the following are set under Appearance > Customize.

#### Site Identity
* Upload a logo, plus an optional Dark Mode Logo shown instead when a visitor's device is set to dark mode
* Site title, tagline and site icon
* If you turn off "Display Site Title and Tagline", the title is still read by screen readers. With a logo set, keyboard focus skips the hidden title and goes to the logo, which links home

#### Colors
* Primary Color, Primary Link Color, Primary Link Hover and Header Tagline Color
* The defaults are a darker blue (`#1a4480`, hover `#162e51`) with at least 7:1 contrast
* A warning shows under a color when it is too faint to read easily (less than 7:1)
* Applied in light mode only — dark mode always uses the theme's own accessible dark palette, so a chosen color scheme never fights the built-in dark mode

#### Accessibility
* Keep AAA contrast — when on, a color you pick that is less than 7:1 is not used, and GovPress uses its own color instead. On for new sites. Sites that already had their own colors when they updated to 2.1 have it off, so their look doesn't change
* Show breadcrumbs — a trail of links like Home / About / Contact above posts, pages, archives and search results. Off by default

#### Banner & Menu Position
* Site Banner Position (top or bottom of page) and Alignment (center or left) — displays "Powered by GovPress" or the "Banner Text" widget area, for example an official government website notice
* Primary Menu Position (above or below the logo/title)

#### Layout
* Choose one column, or two columns with the sidebar on the left or right

#### Icon Menu
* Assign a menu to the "Icon Menu" location (Appearance > Menus) to display an icon navigation grid on the Home Page template. Each menu item's icon comes from its CSS classes ([Font Awesome](https://fontawesome.com) icon classes are supported)

### Templates

#### Home Page
Adds the Home Page Hero and Home Page Featured widget areas, plus the Icon Menu, above the main content.

#### Full Page
Displays a page without a sidebar.

### Widget Areas

* Sidebar
* Home Page Hero
* Home Page Featured
* Banner Text
* Footer Area One, Two, Three

### Development

No build step for everyday work. Edit `style.css` and `js/navigation.js` directly.

For a release, you need [Node.js](https://nodejs.org/) and [WP-CLI](https://wp-cli.org/):

```
npm install         # installs cssjanus, the only dev dependency
npm run rtl         # make style-rtl.css from style.css
npm run pot         # make languages/govpress.pot (uses WP-CLI)
npm run release     # both
```

The [WordPress.org page](https://wordpress.org/themes/govpress/) comes from the `Description:` and `Tags:` lines in `style.css` and from `readme.txt`. Add each release to the changelog in `readme.txt`. See [Development](https://github.com/govfresh/govpress/wiki/Development).

### Credits

* Public Sans by USWDS - https://public-sans.digital.gov. License: SIL OFL 1.1.
* Font Awesome Free by Fonticons - https://fontawesome.com. License: SIL OFL 1.1 (fonts), CC BY 4.0 (icons), MIT (code).

### License

GPLv2 or later. See [LICENSE.txt](LICENSE.txt).

### Contribute

We'd love to have as many eyes on this project as possible. If you find a bug or something that can be improved please open an issue and/or submit a pull request.
