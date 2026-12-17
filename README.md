# GovPress

[GovPress](https://github.com/govfresh/govpress) is a free WordPress theme for government and public-sector websites, designed around WCAG accessibility guidelines with automatic light and dark mode that follows each visitor's device settings — no toggle required.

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

* Designed around WCAG accessibility guidelines, and checked against WCAG 2.2 AA with axe-core in light and dark mode, left-to-right and right-to-left
* Automatic light and dark mode, based on the visitor's device settings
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
* Applied in light mode only — dark mode always uses the theme's own accessible dark palette, so a chosen color scheme never fights the built-in dark mode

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

### Credits

* Public Sans by USWDS - https://public-sans.digital.gov. License: SIL OFL 1.1.
* Font Awesome Free by Fonticons - https://fontawesome.com. License: SIL OFL 1.1 (fonts), CC BY 4.0 (icons), MIT (code).

### License

GPLv2 or later. See [LICENSE.txt](LICENSE.txt).

### Contribute

We'd love to have as many eyes on this project as possible. If you find a bug or something that can be improved please open an issue and/or submit a pull request.
