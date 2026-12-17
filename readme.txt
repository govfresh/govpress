=== GovPress ===
Requires at least: 5.0
Tested up to: 7.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A free WordPress theme for government websites, built for accessibility, with automatic dark mode.

== Description ==

GovPress is a free WordPress theme for government websites. It helps cities, counties, states, schools and public agencies build sites that everyone can use.

GovPress meets WCAG 2.2 AA. That covers the accessibility rules in Section 508 and the ADA, and goes a step further. It also meets the stricter AAA rules that a theme can control. Text has strong contrast, and buttons are big and easy to tap. We test each release with screen readers and other tools, in light and dark mode. Your own pages still need care, and the guide shows you how.

Dark mode turns on by itself when a visitor's phone or computer is set to dark. Form fields, checkboxes and drop-down lists switch too, so nothing stays bright white. You can add a second logo just for dark mode.

You can pick your colors, logo, menus and layout. You can add a top banner, like a notice that this is an official government site. You do it all in the Customizer. You don't need to write code.

GovPress loads fast and works well on phones. It keeps its fonts on your own server, so it does not send visitor data to outside font services. It works in many languages, including ones that read right to left. It is open source. GovFresh has made it free for government websites since 2014.

* Guide: https://github.com/govfresh/govpress/wiki
* What's new: https://github.com/govfresh/govpress/releases
* Help improve it: https://github.com/govfresh/govpress

== Installation ==

1. In your admin area, go to Appearance > Themes and click Add New.
2. Search for "GovPress".
3. Click Install, then Activate.
4. Go to Appearance > Customize to set your logo, colors, menus and layout.

== Frequently Asked Questions ==

= Does GovPress make my whole site accessible? =

GovPress handles the parts a theme controls: colors, focus, layout, menus and forms. Your own pages still need care, like alt text for images and clear link text. The Accessibility page in the guide lists what is left to you: https://github.com/govfresh/govpress/wiki/Accessibility

= Can visitors turn dark mode off? =

GovPress follows each visitor's device setting. If their phone or computer is set to light, they see light mode. There is no switch to manage.

= Where do I get help? =

Read the guide at https://github.com/govfresh/govpress/wiki, or open an issue at https://github.com/govfresh/govpress/issues.

== Changelog ==

= 2.1.1 =
* Fixed: in dark mode, a quote, preformatted text or other block with its own light background color now keeps dark text, so it stays readable.

= 2.1 =
* Meets WCAG 2.2 AA, plus every WCAG 2.2 AAA rule a theme can control: 7:1 color contrast, strong focus rings, 44px targets, reduced motion and short lines of text.
* New default blue (#1a4480) and a warning in the Customizer when a color is too faint to read.
* New Accessibility section in the Customizer: Keep AAA contrast, and Show breadcrumbs.
* Form fields, checkboxes, radios, drop-down lists, date pickers and scrollbars now follow dark mode.
* Fixed: hero search label contrast, empty author link, hidden site title that took keyboard focus, and comment link underlines.
* Removed jQuery from the front end. The menu uses one small script.
* Added this readme.txt.

Older release notes: https://github.com/govfresh/govpress/releases

== Copyright ==

GovPress WordPress Theme, Copyright 2014-2026 GovFresh.
GovPress is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

GovPress bundles the following third-party resources:

Underscores, Copyright 2012-2014 Automattic, Inc.
License: GPLv2 or later
Source: https://underscores.me/

Public Sans, Copyright 2015 The Public Sans Project Authors
License: SIL Open Font License 1.1, https://openfontlicense.org/
Source: https://public-sans.digital.gov/

Font Awesome Free, Copyright Fonticons, Inc.
License: SIL OFL 1.1 (fonts), CC BY 4.0 (icons), MIT (code), https://fontawesome.com/license/free
Source: https://fontawesome.com/

Screenshot: the logo is by GovFresh, GPLv2 or later. The icons are from Font Awesome Free (CC BY 4.0).
