# Istanbul Gourmet Market

[![CI](https://github.com/huzeir2k/istanbul-gourmet-website/actions/workflows/ci.yml/badge.svg)](https://github.com/huzeir2k/istanbul-gourmet-website/actions/workflows/ci.yml)

The website of Istanbul Gourmet Market, a Turkish and Balkan grocery at 6640 Tecumseh Rd E in Windsor, Ontario. It shows what is on the shelves, tells the store's story, and gets people to the shop or on the phone.

The site is not online yet. See [Before launch](#before-launch).

<p align="center">
  <img src="docs/screenshots/home.webp" alt="Home page by day: a patterned bazaar arch looking out on the Bosphorus under a red sun, beside the headline A little of Istanbul on Tecumseh Road" width="720">
</p>
<p align="center">
  <img src="docs/screenshots/home-dark.webp" alt="The same page after dark: lit lamps, a night sky, and a crescent and star rising behind the Bosphorus bridge" width="720">
</p>

## What it does

- **Two pages.** A home page with the store's story, featured products and directions, and a Shelves page with the full product list. The old About, Contact and product pages redirect to the right place.
- **Four languages.** English, French, Turkish and Bosnian. The choice is remembered on the visitor's device, and product and department names are translated too.
- **Light and dark.** A switch in the header shows a sun by day and the crescent and star after dark. Dark mode has its own night drawings: the lamps are lit, and the crescent and star rise behind the Bosphorus bridge. The choice is remembered on the visitor's device and applied before the page is drawn, so a dark page never flashes white.
- **Shelves by department.** Products are loaded from the site's own product list and can be filtered by department, such as bakery, drinks, sweets and pantry. Each one sits in an arched niche, as an illustration or a photo.
- **An animated bazaar scene.** The arch on the home page is built in layers and moves with GSAP as the page scrolls. Visitors who ask their system for less motion get a still picture.
- **Ways to reach the shop.** Tap-to-call, email, and directions that open in Google Maps.
- **Search-friendly.** Each page includes the store's details as structured data for search engines.

<p align="center">
  <img src="docs/screenshots/shelves.webp" alt="Shelves page: department filters above illustrated products such as börek, baklava, Turkish coffee and Turkish tea" width="720">
</p>
<p align="center">
  <img src="docs/screenshots/phones.webp" alt="Three phone screens: the home page in French by day, the home page in Turkish after dark, and the shelves in Bosnian after dark" width="720">
</p>

## Built with

| Part | Tools |
|---|---|
| Backend | Laravel 13, PHP 8.3 |
| Public site | Vue 3, GSAP, plain CSS |
| Account pages | Blade, Alpine.js, Tailwind CSS |
| Build | Vite 8 |
| Tests | PHPUnit |

## Run it

You need PHP 8.3 with SQLite, Composer, and Node.js 22.12 or newer.

Create a file named `.env` in the project folder:

```ini
APP_NAME="Istanbul Gourmet Market"
APP_ENV=local
APP_KEY=
DB_CONNECTION=sqlite
SESSION_DRIVER=file
```

Then:

```bash
composer install
npm install
npm run build

php -r "touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate --seed   # adds sample departments and products

php artisan serve            # open http://localhost:8000
```

While you change the code, run `npm run dev` in a second terminal to see edits straight away.

To open the site on a phone, start it with `php artisan serve --host=0.0.0.0` and visit `http://YOUR-COMPUTER-IP:8000` on the same Wi-Fi. Use the built files for this, not `npm run dev`.

## Test it

```bash
npm run build      # the pages load the built scripts and styles
php artisan test
```

The tests check that the public pages load, that a saved dark mode is applied before the page is drawn, that links stay on https behind the host's proxy, that the structured data is valid, that old pages redirect, and that the product list can be searched, filtered and sorted, hides inactive products, and returns at most 100 products a page. GitHub Actions runs them on every push and pull request.

## Where to change things

| To change | Edit |
|---|---|
| Phone, email, map link, opening hours, owner's name and photo | `resources/js/config/shop.js` |
| Any text, in any language | `resources/js/i18n/messages.js` |
| Colours, by day and after dark | `resources/css/site.css` |
| Drawings | `resources/images/site`, with the night versions in `night` |
| Sample products | `database/seeders/ProductSeeder.php` |

Leave a value in `shop.js` as `null` until the owner confirms it. The page then shows wording that is still true without it, such as "Call for today's hours".

## Before launch

- [ ] Replace the sample products with the store's real list
- [ ] Confirm opening hours, and whether to show the owner's name and photo
- [ ] Have native speakers check the French, Turkish and Bosnian
- [ ] Get the owner's approval of the night version of the logo
- [ ] Turn off public account registration
- [ ] Build the new owner login and product screens, which are designed but not in the code yet
- [ ] Choose a host and connect the domain

## License

MIT
