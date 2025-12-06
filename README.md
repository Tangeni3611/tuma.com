TUMA-INC — Project Overview

This README summarizes the project file structure and responsibilities to help you navigate and maintain the codebase.

Repository root
- about.php: Company/about page; contains moved marketing sections (benefits, featured products, testimonials).
- admin.php: Admin dashboard for site management (orders/products/users).
- api.php: Generic API router or helper for server-side endpoints.
- app.yaml: Deployment configuration for cloud runs.
- cart.php: Cart page showing current cart items and edits.
- checkout.php: Checkout page; multi-step client-side flow. Posts order JSON to a Google Apps Script endpoint (APPS_SCRIPT_URL constant).
- contact.php: Contact form page and server-side handler. Submits form data to a Google Apps Script URL and falls back to a local CSV (`data/contact_submissions.csv`).
- config.php: Site configuration and credentials (DB, constants).
- Dockerfile: Container build file for deployment.
- functions.php: Shared PHP helper functions.
- index.php: Home/landing page. Hero, partner shops, CTA, footer.
- order-confirmation.php: Confirmation page shown after an order is placed.
- orders.php: Customer/admin orders listing.
- shop.php: Product listing page.
- shop.js: Frontend script for shop interactions (filters, add to cart).
- script.js: Generic site JS (utilities).
- README-cloudshell.txt: Cloud Shell or deployment notes.

Directories
- api/
  - orders.php: Server-side order API endpoints.

- css/
  - styles.css: Global CSS file (small overrides/custom styles).

- data/
  - products.json: Product data file used for local/dev catalogs.
  - contact_submissions.csv: Local fallback storage for contact submissions.

- img/
  - products/: Product images used by the shop pages.
  - various shop and banner images.

- includes/
  - auth.php: Authentication helpers and session checks.
  - db.php: Database connection helper.
  - footer.php: Footer markup fragment.
  - helpers.php: Misc utility helpers used across templates.
  - navbar.php: Navigation/header fragment.

- js/
  - app.js: App-level JS (cart UI, utilities)

- uploads/: Uploaded assets (user/product images if used).

Notes & suggestions
- JavaScript: There are three JS files: `shop.js`, `script.js`, and `js/app.js`. Consider consolidating overlapping functionality to one or two files to reduce duplication and improve caching.
- Styles: Tailwind is used via CDN; `css/styles.css` contains project-specific overrides. Keep utilities inlined in templates only when necessary.
- Google Sheets: `contact.php` posts to a Google Apps Script Web App URL (set in the PHP file). `checkout.php` was updated to POST order JSON to an Apps Script URL (client-side); be sure to set `APPS_SCRIPT_URL` in that file when you deploy the Apps Script.
- Security: If you expose an Apps Script endpoint publicly, add a `SHARED_SECRET` token check both in the Apps Script and the caller (PHP or JS) to avoid spam.

Quick commands (Windows PowerShell)
- Start PHP built-in server (dev):
```powershell
cd c:\xampp\htdocs\TUMA-INC
php -S localhost:8000
```

- Run a basic lint (not included): install PHP linter tools or run in your IDE.

If you'd like, I can:
- Produce a full recursive tree with file sizes and last-modified timestamps.
- Scan JS files for duplicated functions (and propose consolidation edits).
- Add a `README.md` section with local dev setup and how to deploy the Apps Script (I can expand the current file).

Tell me which of those to run next (tree, duplicate-scan, expand README with deployment steps).