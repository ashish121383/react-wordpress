# My React Theme (WordPress + React + Vite)

Production-ready hybrid WordPress theme where:

- WordPress remains the CMS and admin source of truth.
- React handles the frontend rendering and route-level UX.
- Vite builds optimized assets consumed by the theme.

## Features Included

- Dynamic header and footer fed from WordPress data
- OTT-style homepage sections (featured, trending, latest, popular, etc.)
- Reusable show cards and grid
- Infinite scroll and search
- Single show page with hero, gallery, trailer, related shows
- Custom post types and taxonomies
- ACF local field groups (when ACF is installed)
- Secure/sanitized REST responses
- SEO meta tags + Open Graph + Twitter + schema baseline
- Code splitting via `React.lazy` + `Suspense`
- SCSS architecture (mobile first, responsive)

## Folder Structure

```text
my-react-theme/
├── style.css
├── functions.php
├── index.php
├── header.php
├── footer.php
├── front-page.php
├── page.php
├── single.php
├── archive.php
├── inc/
│   ├── setup.php
│   ├── helpers.php
│   ├── cpt.php
│   ├── taxonomies.php
│   ├── rest.php
│   └── acf-fields.php
├── src/
│   ├── components/
│   ├── Pages/
│   ├── Hooks/
│   ├── Services/
│   ├── Utils/
│   ├── Assets/
│   └── SCSS/
├── public/
├── dist/
├── package.json
└── vite.config.js
```

## Requirements

- WordPress latest (6.5+ recommended)
- PHP 8.0+
- Node.js 20+
- npm 10+
- (Optional) Advanced Custom Fields Pro or free ACF

## Installation

1. Copy `my-react-theme` into `wp-content/themes/`.
2. Activate **My React Theme** in WordPress admin.
3. Install frontend dependencies:

   ```bash
   cd wp-content/themes/my-react-theme
   npm install
   ```

4. Build production assets:

   ```bash
   npm run build
   ```

5. In WordPress admin:
   - Set a **Front Page**.
   - Assign menus to `Primary`, `Footer`, and `Social`.
   - Upload site logo in Customizer.
   - Create/assign footer widgets.
   - Add content under CPTs: Shows, Movies, Series, etc.

## Development

```bash
npm run dev
```

Use Vite dev mode for rapid UI work. For WordPress runtime, build assets with `npm run build`.

## Deployment

1. Run `npm ci && npm run build`.
2. Deploy the full theme folder including `/dist`.
3. Purge page cache/CDN.
4. Re-save permalinks once after deployment.

## REST Endpoints

Namespace: `my-react-theme/v1`

- `GET /menu/{location}`
- `GET /footer`
- `GET /hero`
- `GET /shows?page=1&per_page=12&search=&orderby=date&order=DESC&type=show`
- `GET /shows/{id}`
- `GET /shows/{id}/related`

## Sample Data

Import sample data from:

`sample-data/sample-shows.json`

using WP-CLI or a custom import script.

## Notes on Performance & SEO

- Lazy images and route-based code splitting are enabled.
- Vite outputs hashed, minified assets.
- Manual chunk splitting for vendors is configured.
- Baseline schema/OG/Twitter meta is included in React SEO component.
- WordPress can provide sitemap/robots depending on core and plugins.
