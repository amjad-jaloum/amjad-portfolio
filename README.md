# Amjad's Developer Portfolio

Personal portfolio built with **Laravel**, **Blade**, **Tailwind CSS v4**, **daisyUI v5**, and **Alpine.js**, with a built-in static HTML exporter for **GitHub Pages**.

## Live Site
Visit the live portfolio: [https://amjad-jaloum.github.io/amjad-portfolio/](https://amjad-jaloum.github.io/amjad-portfolio/)

## Architecture & Sectioning

All portfolio content and section order live in [`config/portfolio.php`](config/portfolio.php):

- **Enable / disable / reorder sections** via `config/portfolio.php` (`sections`)
- **Add a new section** by creating a Blade view under `resources/views/sections/` and registering it in `config/portfolio.php`
- **Update projects, skills, resumes, social links, and themes** directly in `config/portfolio.php`

### Key Directories
- `config/portfolio.php` — Centralized portfolio data & section configuration
- `app/Http/Controllers/PortfolioController.php` — Passes enabled sections and portfolio data to the view
- `app/Console/Commands/ExportPortfolioCommand.php` — Exports static HTML & assets for GitHub Pages (`php artisan portfolio:export`)
- `resources/views/layouts/app.blade.php` — Base HTML layout
- `resources/views/components/` — Reusable UI components (`navbar`, `drawer`, `project-card`, `brand`, `icon`)
- `resources/views/sections/` — Individual page sections (`hero`, `projects`, `about`, `contact`)
- `public/Img/` & `public/MyResumes/` — Static images and downloadable PDF resumes

## Local Development

```bash
composer install
npm install
npm run dev
php artisan serve
```

Or run Laravel's combined dev script:
```bash
composer dev
```

If you use Laravel Herd, the folder is automatically served as `http://amjad-portfolio.test` (just run `npm run dev` or `npm run build`).

## Static Export & GitHub Pages Deployment

Generate a static build locally in `dist/`:
```bash
php artisan portfolio:export --build
```

The repository also includes [`.github/workflows/deploy.yml`](.github/workflows/deploy.yml), which automatically builds and deploys the exported `dist/` output to GitHub Pages whenever you push to `main` (ensure **Settings → Pages → Source** is set to **GitHub Actions**).

## Tests

```bash
php artisan test
```
