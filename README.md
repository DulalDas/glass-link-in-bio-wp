# Glass Link in Bio

A frosted-glass **link-in-bio page** that lives on your own WordPress site. No SaaS, no tracking, no external requests.

Created by [Dulal Das](https://www.facebook.com/share/1CJkZsQtna/).

## Screenshots
![bio front light](docs/bio_front_light.png)

![bio front dark](docs/bio_front_dark.png)

![bio admin](docs/bio_admin.png)

## Features
- Standalone, fast page at `/bio/your-name/` (or use `[glass_bio id="123"]` inside any page).
- Avatar, name, bio, social icons (15 built-in inline SVG icons).
- **Per link:** on/off switch, optional start and end date, visibility (everyone, logged-in only, logged-out only), icon, drag-to-reorder.
- **QR code** and copy-link buttons (QR is generated in the browser, nothing leaves the page).
- 5 colour themes with animated glass backdrop, light/dark follows the visitor, with a toggle button.
- Link URLs are limited to http, https, mailto, tel and sanitized on save.
- Multiple bio pages supported.

## Install
Upload the zip in Plugins > Add New. Then Bio Pages > Add New. Requires WordPress 6.0+, PHP 7.4+. If the page 404s, visit Settings > Permalinks once and save.

## Privacy
No analytics, no cookies, no remote fonts or scripts.

## Licenses
- Plugin: GPL-2.0-or-later
- Bundled [qrcode-generator](https://github.com/kazuhikoarase/qrcode-generator) 2.0.4 by Kazuhiko Arase: MIT (`assets/vendor/qrcode-generator-LICENSE.txt`)
- Icons are original simple glyphs drawn for this plugin.
