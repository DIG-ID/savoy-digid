# Changelog

All notable changes to this theme are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/).

## [1.0.3] — 2026-12-03

### Removed
- WordPress emoji detection script and styles on the front end. This removes the `wpEmojiSettingsSupports` sessionStorage entry reported by Cookiebot; emoji still render natively in all modern browsers.

## [1.0.2] — 2026-12-03

### Fixed
- reCAPTCHA v3 was not loading on the Kontakt page: the form is inserted with Savoy's WPBakery element `[nm_contact_form_7]`, which is now detected.

## [1.0.1] — 2026-12-03

### Changed
- Google reCAPTCHA v3 (Contact Form 7) now loads only on pages that contain a contact form, instead of on every page.

_This changelog starts here; earlier history is in git._
