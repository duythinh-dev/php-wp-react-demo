# Freelance Projects Theme

A small WordPress theme that uses PHP for page rendering and a React 18 island for filtering the Project archive. It requires PHP 8.0+, WordPress 6.x, and Node.js 18+.

## Architecture

```
functions.php                 Theme bootstrap and PSR-4-style autoloader
inc/Setup.php                 WordPress setup, CPT, taxonomy, metadata, templates, assets
inc/Api/ProjectApi.php        Public REST controller and response transformation
inc/Repositories/             WordPress query access layer
templates/                    Server-rendered Project archive and single templates
src/                          React island source, grouped by component/hook/service/type
assets/dist/                  Generated Vite output (do not edit by hand)
```

`Setup` owns WordPress integration. `ProjectRepository` owns `WP_Query` construction, while `ProjectApi` owns request validation and the JSON contract. React components never call `fetch` directly; `project.service.ts` is the API boundary and `useProjects` owns its request lifecycle.

## Request and mounting flow

1. WordPress resolves `/projects/` to the `project` archive.
2. `Setup::select_project_template()` serves `templates/archive-project.php`.
3. PHP renders the document and the empty `<div id="project-filter">` mount point.
4. `Setup::enqueue_assets()` reads Vite's manifest and enqueues its module script and CSS. In local development, define `FREELANCE_PROJECTS_VITE_URL` (for example `http://localhost:5173`) to use the Vite server instead.
5. `src/main.tsx` finds only that mount point and calls `createRoot(...).render(<ProjectFilter />)`.

React does not take ownership of the page, header, footer, or single-project template.

## REST API flow

`GET /wp-json/theme/v1/projects`

Optional query parameters:

| Parameter | Default | Rules |
| --- | --- | --- |
| `search` | empty | Sanitized text; maximum 100 characters |
| `category` | empty | Sanitized Project Category slug |
| `page` | `1` | Positive integer |
| `per_page` | `9` | Integer from 1 to 24 |

The controller validates and sanitizes parameters, delegates the query to `ProjectRepository`, then returns a stable response:

```json
{ "data": [{ "id": 1, "title": "…", "url": "…", "image": null, "client": "…", "description": "…", "categories": [] }], "meta": { "page": 1, "perPage": 9, "total": 1, "totalPages": 1 } }
```

The endpoint exposes published public projects only. It is intentionally public and read-only, so a nonce is not needed for this GET request. The Project editor's client meta box uses a WordPress nonce and capability check.

## Build and development

Install JavaScript dependencies from the theme directory:

```bash
npm install
npm run build
```

`npm run build` runs strict TypeScript checking, produces hashed assets in `assets/dist`, and writes `.vite/manifest.json`; deploy these generated files with the theme.

For local development, run:

```bash
npm run dev
```

Then add this to local `wp-config.php`:

```php
define( 'FREELANCE_PROJECTS_VITE_URL', 'http://localhost:5173' );
```

Vite is configured with CORS and a strict port so a local WordPress origin can load its ES modules. Do not enable this constant in production.

## Deployment workflow

1. Run `npm ci` and `npm run build` in CI or locally.
2. Deploy the complete `theme/` directory, including `assets/dist/.vite/manifest.json` and its referenced hashed assets.
3. Activate the theme, then visit **Settings → Permalinks** and save once if rewrite rules were previously cached.
4. Create Project entries, set a featured image, add the Client value in **Project details**, and assign Project Categories.

Do not deploy `node_modules`. The public archive continues to render safely if a build is absent, but the React filter is unavailable until valid built assets are deployed.
