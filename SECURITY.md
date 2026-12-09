# Security Policy

## Supported Versions

| Version | Supported |
| :--- | :--- |
| `1.0.x` | Yes |

## Security Practices Built Into Firman Dev

- Direct PHP file access is blocked across all theme files via `ABSPATH` guards.
- All Customizer settings use strict WordPress sanitization callbacks (`sanitize_text_field`, `sanitize_textarea_field`, `sanitize_email`, `esc_url_raw`, and safe anchor validation).
- All template and Elementor widget outputs are escaped late with `esc_html()`, `esc_attr()`, and `esc_url()`.
- External links rendered in templates and widgets include `rel="noopener noreferrer"`.

## Reporting a Vulnerability

If you discover a security vulnerability in this theme, **please do not open a public GitHub issue**.

Instead, report it privately via email to **jscoder.io@gmail.com** with:
1. A clear description of the vulnerability and affected file(s).
2. Step-by-step reproduction instructions or a minimal proof of concept.
3. Your WordPress, PHP, and Elementor versions.

We aim to acknowledge reports within **48 hours** and provide a coordinated fix and release advisory as quickly as possible.
