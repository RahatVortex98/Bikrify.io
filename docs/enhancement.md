# Website enhancement notes

## Decisions

- Same stack (Laravel 12, Blade, Tailwind 4). No new packages. The unused `axios` import was removed from the bundle.
- Accent orange `#f97316` is decorative only; buttons use `#c2410c` so white text passes WCAG AA.
- Animations are CSS plus one `IntersectionObserver`. All are disabled under `prefers-reduced-motion`. Page transitions use CSS view transitions where the browser supports them.
- `<x-accordion>` is built on native `<details>`, so answers stay in the HTML. `:single="false"` allows several open items.
- Metadata lives in `resources/views/partials/seo.blade.php` with defaults in `config/seo.php`. Pages override `title`, `desc`, `canonical`, `robots`, `ogType`, `ogImage`.
- `robots.txt` is now a route (the static file was deleted) so non-production sites block crawlers.
- `/case-studies` and `/status` are `noindex`; blog search and tag pages too.
- Blog bodies are in `database/seeders/blog/`. `BlogSeeder` publishes new posts and never overwrites existing ones. Drafts already in a database stay drafts.
- Blog cover art is SVG. Social previews use `og-image.jpg`, because social networks do not render SVG.

## Public routes

| Route | Title | Target keyword | Index | Status |
| --- | --- | --- | --- | --- |
| / | Bikrify: Order Management & ERP Software, Bangladesh | e-commerce software company Bangladesh | yes | updated |
| /services/order-management-system-for-facebook-sellers | Order Management System for Facebook Sellers \| Bikrify | order management system for Facebook sellers | yes | updated |
| /services/pos-software-bangladesh | POS Software Bangladesh \| Bikrify | POS software Bangladesh | yes | updated |
| /services/custom-erp-software-bangladesh | Custom ERP Software Bangladesh \| Bikrify | custom ERP software Bangladesh | yes | updated |
| /about | About Bikrify \| Business Software Built in Dhaka | about Bikrify | yes | new |
| /faq | FAQ: Pricing, Payments and Support \| Bikrify | Bikrify pricing and payments | yes | new |
| /contact | Contact Bikrify \| Request a Free Software Demo | contact Bikrify, software demo | yes | new |
| /blog | Bikrify Blog \| Practical Business Software Guides | business software guides | yes | updated |
| /blog/category/{slug} (4) | {Category} Guides \| Bikrify Blog | category topic | yes | new |
| /blog/tag/{slug} | {Tag} Articles \| Bikrify Blog | none | no | new |
| /blog/stop-fake-orders-f-commerce-bangladesh | article title | fake orders F-commerce Bangladesh | yes | seeded |
| /blog/cash-on-delivery-order-confirmation | article title | COD order confirmation | yes | seeded |
| /blog/steadfast-vs-pathao-courier-for-your-shop | article title | Steadfast vs Pathao | yes | seeded |
| /blog/inventory-records-for-small-shops | article title | inventory management for small shops | yes | seeded |
| /blog/order-management-system-for-facebook-sellers | article title | order management software checklist | yes | seeded |
| /blog/excel-vs-order-management-software | article title | Excel vs order management software | yes | seeded |
| /blog/what-is-erp-simple-guide-bangladesh | article title | what is ERP | yes | seeded |
| /security | Security Center \| Bikrify | Bikrify security | yes | restyled |
| /policies | Rules & Policies \| Bikrify | Bikrify terms | yes | restyled |
| /case-studies | Case Studies \| Bikrify | none | no | restyled |
| /status | System Status \| Bikrify | none | no | restyled |

## Deploy

1. Set in the production `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://bikrify.xyz` (one `APP_URL` line only). **Without `APP_ENV=production` the whole site is `noindex`.**
2. Optionally set `BIKRIFY_EMAIL`, `GOOGLE_SITE_VERIFICATION`, `BING_SITE_VERIFICATION`, and `GTM_ID` or `GA4_ID`.
3. Back up the database, then run:

```sh
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan db:seed --class=BlogSeeder --force
php artisan optimize
```

4. Check the web server sends `/robots.txt` to Laravel (no nginx `location = /robots.txt` that expects a file). Make sure `public/hot` is not on the server.
5. In Google Search Console and Bing Webmaster Tools, verify the domain and submit `/sitemap.xml`. In GA4 or Tag Manager, confirm one page view per visit. If analytics is enabled, decide whether you need a consent notice and a privacy policy page.

## Open items

- The live domain is `bikrify.xyz` (`Bikrify.io` is the repository name).
- Review the seven articles and the FAQ wording before launch. Several articles are under 800 words.
- Lighthouse and a formal WCAG audit have not been run. No structured-data validator has been run; tests only check that the JSON parses.
- `/security` says "regular backups" are recommended, and `/policies` covers data handling. A dedicated privacy policy needs wording from the business.
- Fonts still load from Google Fonts.
