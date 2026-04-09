# Figma to CodeIgniter Conversion

## Project Overview

This repository contains a Figma-to-CodeIgniter 4 implementation focused on pixel fidelity, responsive behavior, and QA-friendly maintainability. The landing page is rendered through CodeIgniter with JSON-backed content to simulate dynamic data.

## Tech Stack

- PHP (CodeIgniter 4)
- HTML5
- CSS3 (Bootstrap 5 + custom CSS)
- JSON (content source)

## Implementation Highlights

- Pixel-accurate Figma translation
- Responsive layout across desktop, tablet, and mobile breakpoints
- Semantic markup for maintainability and accessibility
- Core Web Vitals-oriented frontend decisions (stable layout and lightweight asset strategy)
- JSON-driven content rendering via the controller/view layer

## Relevant Project Paths

- `app/Config/Routes.php` - root route (`/`) mapped to `Home::index`
- `app/Controllers/Home.php` - reads `data/content.json` and passes data to the view
- `app/Views/home.php` - primary page template
- `public/assets/css/style.css` - custom styling
- `public/assets/images/` - image and SVG assets
- `data/content.json` - editable page/content data
- `QA_CHECKLIST.md` - QA validation checklist for this project

## Local Setup

### Prerequisites

- PHP 8.1+ (CLI available in `PATH`)
- Composer 2+

### 1. Clone and install dependencies

```bash
git clone <your-repository-url>
cd ironpdf-test
composer install
```

### 2. Configure environment

Create a local environment file from the template:

```bash
copy env .env
```

Update the following values in `.env`:

- `CI_ENVIRONMENT = development`
- `app.baseURL`:
  - Built-in server: `app.baseURL = 'http://localhost:8080/'`
  - Apache/XAMPP/MAMP example: `app.baseURL = 'http://localhost/ironpdf-test/public/'`

### 3. Run the application

Option A: CodeIgniter built-in server (recommended for quick local verification)

```bash
php spark serve
```

Option B: Apache stack (XAMPP/MAMP)

- Place the project in your web root (for example, `htdocs`)
- Start Apache (and MySQL if your local setup expects it)
- Ensure the document root resolves to `public/`

### 4. Validate startup

- Built-in server URL: `http://localhost:8080/`
- Apache example URL: `http://localhost/ironpdf-test/public/`

Recommended smoke checks:

```bash
php spark routes
php vendor/bin/phpunit
```

## QA Notes

- Content can be updated in `data/content.json` without editing template structure.
- Use `QA_CHECKLIST.md` as the release-readiness source of truth for UI, responsiveness, and regression checks.
