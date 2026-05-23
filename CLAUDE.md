# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What This Is

SecureWP Sentinel is a WordPress plugin (GPL-2.0-or-later) that provides plugin security scanning, vulnerability monitoring, and auto-patching. It targets WordPress 5.8+ and PHP 7.4+.

## Build & Development Commands

```bash
# Install JS dependencies
npm install

# Build frontend assets (uses @wordpress/scripts)
npm run build

# Dev watch mode
npm run start

# Lint JavaScript
npm run lint:js

# PHP syntax check (no phpunit/phpcs configured yet)
php -l <file.php>
```

No test suite is configured. There is no `phpunit.xml`, no `phpcs.xml`, and no CI pipeline.

## Architecture

### Dual-Layer Design (Incomplete Migration)

The plugin bootstraps from `securewp-sentinel.php` which loads **two layers**:

1. **Legacy layer** (`includes/class-*.php`) — Four procedural-style classes loaded via `require_once`:
   - `SecureWP_Sentinel_Admin_Page` — WP admin menu, asset enqueuing, renders the tabbed admin UI
   - `SecureWP_Sentinel_Scanner` — Plugin enumeration and scan orchestration (placeholder `run_scan()`)
   - `SecureWP_Sentinel_Vulnerabilities` — Vulnerability lookup by slug+version (placeholder)
   - `SecureWP_Sentinel_Patcher` — Auto-patch application (placeholder)

2. **Modular layer** (`src/` with PSR-4 namespace `SecureWP\Sentinel\`) — Referenced in bootstrap but **the `src/` directory does not exist yet**. The bootstrap expects:
   - `src/Core/Autoloader.php`, `Plugin.php`, `Activator.php`, `Deactivator.php`
   - `src/Infrastructure/Database.php` (table creation/dropping)
   - `src/CLI/bootstrap.php` (WP-CLI commands)
   - Service modules: `src/Modules/Vulnerabilities/`, `src/Modules/Patching/`

**The plugin cannot activate until the `src/` directory is scaffolded** — line 40 of the main file requires `src/Core/Autoloader.php`.

### REST API

- Namespace: `securewp-sentinel/v1` (also referenced as `securewp/v1` in admin.js)
- Endpoints used by admin.js: `scan`, `analytics/summary`, `settings`
- Auth: WP REST nonce via `X-WP-Nonce` header

### Admin UI

- jQuery-based SPA in `admin/js/admin.js` — talks to REST API, renders plugin table and dashboard stats
- CSS in `admin/css/admin.css` — uses WP admin conventions plus custom stat/risk/status badges
- Registered on hook `toplevel_page_securewp-sentinel` only
- Localized data object: `securewpSentinel` with `rest_url` and `nonce` (note: enqueue passes `api.url` and `api.nonce` but JS reads `rest_url` and `nonce` — this mismatch means the JS API client won't initialize properly)

### Data Storage

- Options: `securewp_sentinel_settings`, `securewp_sentinel_version`
- Transients: `securewp_scan_results`, `securewp_risk_score`
- Cron event: `securewp_scheduled_scan`
- Custom DB tables managed by `Infrastructure\Database` (not yet implemented)

### Frontend Dependencies (package.json)

Uses `@wordpress/scripts` for build tooling. Runtime deps include `@wordpress/components`, `@wordpress/element`, `react`, `react-router-dom`, and `recharts` — suggesting a planned React-based admin UI alongside (or replacing) the current jQuery UI.

## Known Issues

- **REST API localization mismatch**: `wp_localize_script` passes `api.url`/`api.nonce` but `admin.js` reads `securewpSentinel.rest_url`/`securewpSentinel.nonce`
- **Missing `src/` directory**: The entire modular architecture is referenced but unbuilt — plugin will fatal on activation
- **`render_page()` references undefined class**: Uses `SecureWP_Sentinel_Core_Plugin` which doesn't exist (should be `\SecureWP\Sentinel\Core\Plugin`)

## Stitch / Design

The `.claude/settings.local.json` includes permissions for Stitch MCP tools (`list_projects`, `list_screens`, `get_screen`), indicating Stitch was used for UI design. No `.stitch/DESIGN.md` exists in this plugin yet.
