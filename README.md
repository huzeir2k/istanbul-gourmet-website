# Istanbul Gourmet Market

[![CI](https://github.com/huzeir2k/istanbul-gourmet-website/actions/workflows/ci.yml/badge.svg)](https://github.com/huzeir2k/istanbul-gourmet-website/actions/workflows/ci.yml)

The website of Istanbul Gourmet Market, a Turkish and Balkan grocery at 6640 Tecumseh Rd E in Windsor, Ontario. It shows what the store carries, tells its story, and gets people to the shop or on the phone.

<p align="center">
  <img src="docs/screenshots/home.webp" alt="Home page: a patterned bazaar arch looking out on the Bosphorus, beside the headline A little of Istanbul on Tecumseh Road" width="720">
</p>

## What it does

- **Two pages.** A home page with the store's story, featured products and directions, and a Shelves page with everything the shop carries. The old About, Contact and product pages redirect to the right place.
- **Four languages.** English, French, Turkish and Bosnian. The choice is remembered on the visitor's device, and product and department names are translated too.
- **Light and dark.** A switch in the header shows a sun by day and the crescent and star after dark. Dark mode has its own night drawings of the bazaar, the Bosphorus and the patterns, and the choice is remembered on the visitor's device.
- **Shelves by department.** Products are loaded from the site's own product list and can be filtered by department, such as bakery, drinks, sweets and pantry. Each one is drawn as an illustration in an arched niche.
- **An animated bazaar scene.** The arch on the home page is built in layers and moves with GSAP as the page scrolls. Visitors who ask their system for less motion get a still picture.
- **Ways to reach the shop.** Tap-to-call, email, and directions that open in Google Maps.
- **Search-friendly.** Each page includes the store's details as structured data for search engines.

<p align="center">
  <img src="docs/screenshots/shelves.webp" alt="Shelves page: department filters above illustrated products such as börek, baklava, Turkish coffee and Turkish tea" width="720">
</p>

## Built with

| Part | Tools |
|---|---|
| Backend | Laravel 13, PHP 8.3 |
| Frontend | Vue 3, GSAP, Tailwind CSS |
| Build | Vite 8 |
| Tests | PHPUnit |

## Run it

You need PHP 8.3, Composer, Node.js and a MySQL database.

```bash
composer install
npm install

# Create a .env file with your database settings, then:
php artisan key:generate
php artisan migrate --seed   # adds sample departments and products

npm run dev                  # in one terminal
php artisan serve            # in another, then open http://localhost:8000
```

## Test it

```bash
npm run build      # the pages load the built scripts and styles
php artisan test
```

The tests check that the public pages load, that links stay on https behind the host's proxy, that the structured data is valid, that old pages redirect, and that the product list can be searched, filtered and sorted, hides inactive products, and returns at most 100 products a page. GitHub Actions runs them on every push and pull request.

## Change the shop's details

The phone number, email, map link and opening hours are in `resources/js/config/shop.js`. Leave a value as `null` until the owner confirms it, and the page shows wording that is still true without it, such as "Call for today's hours".

All text on the site, in every language, is in `resources/js/i18n/messages.js`. The French, Turkish and Bosnian should be checked by native speakers before launch.

## License

MIT
