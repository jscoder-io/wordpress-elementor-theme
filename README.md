# Firman Dev — WordPress Portfolio Theme for Elementor

![Firman Dev WordPress Theme Preview](./screenshot.png)

[![WordPress](https://img.shields.io/badge/WordPress-6.4%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Elementor](https://img.shields.io/badge/Elementor-4.x%20Free-92003B?logo=elementor&logoColor=white)](https://elementor.com/)
[![License: GPL v2 or later](https://img.shields.io/badge/License-GPL%20v2%2B-10B981.svg)](./LICENSE)

**Firman Dev** is a lightweight, **Dark Tech Modern** WordPress theme engineered specifically for **Elementor (Free)** to showcase a Web Developer's personal brand, engineering capabilities, featured projects, career timeline, and collaboration call-to-action.

Designed with clean modular OOP PHP (`FirmanDev\` namespace), strict WordPress security practices, WCAG 2.1 AA accessibility, zero jQuery frontend dependencies, and **6 custom Elementor widgets** so every Homepage section stays 100% visually editable inside Elementor.

---

## Highlights

- **Dark Tech Modern Aesthetic** — Obsidian/slate canvas (`#080C14`), subtle glass borders, Cyan (`#22D3EE`) & Emerald (`#10B981`) accents, paired with `Plus Jakarta Sans` and `JetBrains Mono`.
- **Elementor Free Native Workflow** — Ships with theme-managed Sticky Header, Mobile Drawer, and Footer (no Elementor Pro required), plus a full-width Elementor page template (`Elementor Full Width`).
- **6 Custom Elementor Widgets** — Dedicated **`Firman Profile`** widget category with Elementor Repeater controls for effortless content editing.
- **One-Command Homepage Seeder** — Idempotent `FirmanDev\Homepage_Seeder` aligns Elementor Global Kit colors/typography, creates the Elementor-powered `Home` page, sets it as the Static Front Page, and creates the `Primary Navigation` anchor menu.
- **Zero-jQuery Frontend JS** — Lightweight Vanilla ES6+ `navigation.js` loaded with `defer` for accessible mobile drawer control (`Esc`, outside-click, `aria-expanded`) and active anchor highlighting via `IntersectionObserver`.
- **Accessibility & Performance First** — Skip-to-content link, semantic landmarks (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`), `:focus-visible` rings, `prefers-reduced-motion` support, WCAG AA text contrast, and 0 horizontal overflow down to `375px` viewports.

---

## Included Elementor Widgets (`Firman Profile`)

| Widget Slug | Title in Elementor | Purpose |
| :--- | :--- | :--- |
| `firman_hero` | **Firman — Hero Profile** | Availability badge, display headline, primary/secondary CTAs, social links, and `firman.profile.ts` IDE code card. |
| `firman_about_stats` | **Firman — About & Metrics** | Engineering bio narrative paired with an editable 2×2 key metrics grid. |
| `firman_skills` | **Firman — Tech Stack & Skills** | Grouped capabilities grid (Frontend, WordPress & Backend, Performance & DevOps) with tech stack badges. |
| `firman_projects` | **Firman — Featured Projects** | Project cards with optional uploaded thumbnails or dark stylized code preview fallbacks, stack tags, and Demo/Source links. |
| `firman_experience` | **Firman — Experience & Services** | Career experience timeline paired with a numbered Core Capabilities panel. |
| `firman_contact_cta` | **Firman — Contact CTA** | Collaboration call-to-action panel with direct `mailto:` CTA, LinkedIn/GitHub buttons, and timezone availability note. |

---

## Requirements

- **WordPress:** `6.4` or higher (tested up to `7.1`)
- **PHP:** `8.2` or higher (tested on PHP `8.4`)
- **Plugin:** [Elementor](https://wordpress.org/plugins/elementor/) `3.20+` / `4.x` (Free — Flexbox Container enabled)

---

## Installation

### Option 1: Install via WordPress Admin (ZIP)
1. Download `firman-dev-v1.0.0.zip` from [the release link](https://github.com/jscoder-io/wordpress-elementor-theme/releases/tag/v1.0.0).
2. In WP Admin, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload `firman-dev-v1.0.0.zip`, click **Install Now**, then **Activate**.
4. Ensure the **Elementor** plugin is installed and activated.

### Option 2: Install via Git (Local / DDEV / Staging)
```bash
cd wp-content/themes
git clone https://github.com/jscoder-io/wordpress-elementor-theme.git firman-dev
```
Then activate the theme:
```bash
wp theme activate firman-dev
```

---

## Quick Start: Seed the Elementor Homepage

After activating the theme and Elementor, run the built-in idempotent seeder via WP-CLI (or `ddev wp`):

```bash
wp eval '\FirmanDev\Homepage_Seeder::run( true );'
wp rewrite flush --hard
```

This will automatically:
1. Configure Elementor's Active Kit Global Colors & Typography to match the Dark Tech Modern palette.
2. Create (or update) a published **`Home`** page built with Elementor Flexbox Containers and all 6 **`Firman Profile`** widgets.
3. Set `Home` as WordPress's **Static Front Page** (`Settings → Reading`).
4. Create and assign the **`Primary Navigation`** menu (`About`, `Skills`, `Projects`, `Experience`, `Contact`).

### Editing Content
- **Homepage Sections:** Open **WP Admin → Pages → Home → Edit with Elementor**, click any section, and update text, repeater items, or project images directly in the Elementor panel.
- **Header CTA & Footer Socials:** Open **WP Admin → Appearance → Customize → Firman Dev — Profile & Chrome**.

---

## Directory Structure

```text
firman-dev/
├── assets/
│   ├── css/
│   │   ├── tokens.css             # CSS custom properties (colors, fluid type, spacing)
│   │   ├── theme.css              # Header, mobile drawer, footer, a11y & base templates
│   │   └── elementor-widgets.css  # Responsive mobile-first styles for all 6 widgets
│   └── js/
│       └── navigation.js          # Deferred Vanilla ES6+ mobile menu & scroll spy
├── inc/
│   ├── class-theme.php            # Core orchestrator & Elementor detection helper
│   ├── class-setup.php            # Theme supports, nav menus & body classes
│   ├── class-assets.php           # Conditional asset registration, fonts & SVG favicon
│   ├── class-customizer.php       # Sanitized WP Customizer controls
│   ├── class-homepage-seeder.php  # Idempotent Elementor Kit, Home page & menu seeder
│   └── elementor/
│       ├── class-integration.php  # Custom Elementor category & widget registration
│       └── widgets/               # 6 modular Elementor Widget_Base classes
├── page-templates/
│   └── template-elementor-fullwidth.php
├── scripts/
│   ├── build-zip.sh               # Release ZIP packager (Linux/macOS)
│   └── build-zip.ps1              # Release ZIP packager (Windows PowerShell)
├── 404.php
├── footer.php
├── front-page.php
├── functions.php                  # Constants, PSR-4-style autoloader & bootstrap
├── header.php
├── index.php
├── page.php
├── screenshot.png                 # 1200x900 WordPress theme thumbnail
├── single.php
└── style.css                      # Theme metadata header
```

---

## Development & Verification

Check PHP syntax across all theme files:

```bash
find . -name "*.php" -print0 | xargs -0 -n1 php -l
```

### Building a Release ZIP

Package a clean, installable WordPress theme archive into `dist/firman-dev-v<VERSION>.zip` (automatically excluding `.git*`, `.github`, `scripts/`, `dist/`, and dev files). If no version is passed, the scripts automatically read `Version` from `style.css`.

**Linux / macOS (Bash):**

```bash
./scripts/build-zip.sh
# Or specify a custom release version:
./scripts/build-zip.sh 1.1.0
```

**Windows (PowerShell):**

```powershell
.\scripts\build-zip.ps1
# Or specify a custom release version:
.\scripts\build-zip.ps1 -Version 1.1.0
```

Please see [CONTRIBUTING.md](./CONTRIBUTING.md) for coding standards (WPCS), escaping/sanitization requirements, and pull request guidelines.

---

## Security

All theme inputs and Customizer controls are strictly sanitized, and all frontend/widget outputs are escaped late using WordPress core escaping APIs (`esc_html()`, `esc_attr()`, `esc_url()`). To report a vulnerability, please review [SECURITY.md](./SECURITY.md).

---

## Changelog

See [CHANGELOG.md](./CHANGELOG.md) for release history.

## License

This theme is licensed under the **GNU General Public License v2.0 or later** — see [LICENSE](./LICENSE) for details.
