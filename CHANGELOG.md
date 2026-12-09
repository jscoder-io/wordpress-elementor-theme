# Changelog

All notable changes to the **Firman Dev** WordPress theme will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-09

### Added
- **Core Theme Architecture**: Modular OOP theme structure (`FirmanDev\` namespace) with PSR-4-style autoloader in `functions.php`, WPCS compliance, and full WordPress i18n readiness (`firman-dev` text domain).
- **Theme Templates & Chrome**: Sticky Dark Tech Modern header with accessible mobile menu drawer, WCAG 2.1 AA skip-to-content link, footer with quick navigation/social links, WP Customizer controls (`Firman Dev — Profile & Chrome`), and `Elementor Full Width` page template.
- **Elementor Integration**: Registered custom **`Firman Profile`** widget category and 6 custom Elementor widgets:
  - `firman_hero` — Hero Profile with status badge, CTAs, social links, and `firman.profile.ts` IDE code card.
  - `firman_about_stats` — About narrative & editable key metrics grid.
  - `firman_skills` — Grouped Tech Stack & Capabilities cards.
  - `firman_projects` — Featured Projects showcase with optional thumbnail upload and dark preview mockup fallback.
  - `firman_experience` — Career experience timeline & Core Capabilities panel.
  - `firman_contact_cta` — Collaboration CTA panel with direct email and social profile actions.
- **Design System & Deferred JS**: CSS Custom Properties (`tokens.css`), core chrome styles (`theme.css`), responsive mobile-first widget styles (`elementor-widgets.css`), inline SVG favicon fallback, and zero-jQuery Vanilla ES6+ `navigation.js` (`defer`).
- **Homepage Seeder**: Idempotent `FirmanDev\Homepage_Seeder` utility to configure Elementor Active Kit tokens, generate the Elementor-powered `Home` page, set Static Front Page, and register `Primary Navigation`.
- **Theme Screenshot**: Added official `1200×900` WordPress theme thumbnail (`screenshot.png`).
