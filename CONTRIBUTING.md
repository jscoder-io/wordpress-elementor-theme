# Contributing to Firman Dev

Thank you for your interest in contributing to the **Firman Dev** WordPress theme. Please follow these guidelines to keep the codebase clean, secure, and maintainable.

## Coding Standards

- **PHP (WordPress Coding Standards / WPCS)**:
  - Prefix every PHP file with `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
  - Follow the modular OOP architecture under `inc/` using the `FirmanDev\` namespace.
  - Use PHP 8.2+ type hints (parameters & return types) and concise PHPDoc blocks.
  - Indent PHP, CSS, and JS files with tabs (see `.editorconfig`).
- **JavaScript & CSS**:
  - Use modern Vanilla ES6+ without introducing jQuery dependencies.
  - Reference CSS design tokens from `assets/css/tokens.css` rather than hardcoding colors or spacing.
  - Maintain mobile-first layouts with zero horizontal overflow at `375px` viewport width.
- **Internationalization (i18n)**:
  - Wrap all user-facing strings with WordPress translation functions using text domain `firman-dev`.

## Security Checklist (Mandatory)

- Sanitize all incoming input (`sanitize_text_field()`, `sanitize_email()`, `esc_url_raw()`, etc.).
- Escape all output late (`esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`).
- Use nonce verification (`wp_verify_nonce()`) and capability checks (`current_user_can()`) for any form, AJAX, or admin action.
- Never concatenate variables directly into SQL queries; use WordPress Core APIs or `$wpdb->prepare()`.

## Accessibility Checklist (WCAG 2.1 AA)

- Preserve semantic HTML landmarks (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`) and heading hierarchy (`<h1>` once per page).
- Keep keyboard focus styles (`:focus-visible`) clearly visible.
- Ensure text contrast meets >= `4.5:1` and respect `prefers-reduced-motion`.

## Pull Request Workflow

1. Fork the repository and create a descriptive feature or fix branch (`feat/...`, `fix/...`, `docs/...`).
2. Run PHP syntax checks before committing:
   ```bash
   find . -name "*.php" -print0 | xargs -0 -n1 php -l
   ```
3. Verify your changes in both Desktop (`1280px+`) and Mobile (`375px`) viewports with zero console errors and zero `404` assets.
4. Open a Pull Request using the repository PR template and describe what changed and how it was tested.
