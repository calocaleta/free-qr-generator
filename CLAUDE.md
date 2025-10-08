# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

A professional-grade, free QR code generator built with PHP and vanilla JavaScript. The project's mission is democratizing QR technology by providing unlimited, registration-free QR code generation with professional features typically found in paid services.

**Tech Stack**: PHP 7.4+, Endroid QR Code library, vanilla JavaScript (ES6+), modern CSS

## Common Commands

### Installation & Setup
```bash
# Install PHP dependencies
composer install

# Verify system requirements
php check.php
```

### Development
There is no build process. The application runs directly on a PHP web server (Apache/Nginx). Changes to PHP, CSS, or JavaScript files are immediately reflected.

## Architecture

### File Structure & Responsibilities

**Core PHP Files** (all in root):
- `index.php` - Main UI with tabbed interface for 8 content types (URL, Text, Email, SMS, Phone, vCard, WiFi, Location)
- `generate.php` - Server-side QR generation API endpoint. Uses QRGenerator class to create QR codes without logos
- `download.php` - Handles file downloads with proper MIME types and security headers
- `batch.php` - Batch generation endpoint (up to 100 QR codes). Creates ZIP file with multiple QR codes
- `check.php` - System requirements checker (PHP version, extensions, permissions)
- `config.example.php` - Configuration template (currently unused, reserved for future features)

**Frontend Assets**:
- `assets/css/style.css` - All styling (~800 lines). Uses CSS Grid, Flexbox, custom properties
- `assets/js/app.js` - All client-side logic (~500 lines). Handles form switching, validation, AJAX requests, logo processing
- `assets/js/qrcode.min.js` - Third-party QR library for client-side preview

**Dependencies**:
- `vendor/` - Composer packages (Endroid QR Code library)
- `composer.json` - Dependency definition

### Key Architectural Patterns

**Session-Based Security**:
- CSRF tokens stored in PHP sessions (`$_SESSION['csrf_token']`)
- All POST endpoints validate CSRF tokens before processing
- Security headers set in [index.php:8-10](index.php#L8-L10)

**QR Generation Flow**:
1. User fills form in [index.php](index.php) (one of 8 content types)
2. JavaScript ([app.js](assets/js/app.js)) collects form data and validates
3. AJAX POST to [generate.php](generate.php) with CSRF token
4. `QRGenerator` class (in [generate.php:29-183](generate.php#L29-L183)) creates QR code using Endroid library
5. Returns data URI to client for preview
6. User can download via [download.php](download.php) in multiple formats (PNG, SVG, EPS, PDF)

**Batch Processing**:
- [batch.php](batch.php) accepts array of URLs (max 100)
- Generates QR codes server-side
- Creates temporary ZIP file
- Streams ZIP to client
- Cleans up temporary files

**Content Type Handlers**:
The `QRGenerator::generateContent()` method in [generate.php:88-173](generate.php#L88-L173) formats data based on content type:
- Email: `mailto:` protocol with subject/body params
- SMS: `sms:` or `smsto:` protocol
- Phone: `tel:` protocol
- vCard: Multi-line VCARD 3.0 format
- WiFi: `WIFI:` special format with SSID, password, encryption
- Location: `geo:` protocol with lat/long

### Dependencies & Libraries

**Backend (PHP)**:
- `endroid/qr-code` v4.x - Professional QR code generation library
  - Supports multiple writers (PNG, SVG, EPS)
  - Error correction levels (L, M, Q, H)
  - Customizable size, margin, colors
- `ext-gd` - Image processing (required for PNG output)
- `ext-zip` - ZIP file creation (for batch generation)

**Frontend**:
No framework dependencies. Pure vanilla JavaScript with ES6+ features (arrow functions, template literals, async/await).

## Important Implementation Details

### Security Measures
- All user inputs are validated and sanitized server-side
- CSRF protection on all POST endpoints (check token before processing)
- File upload validation in [download.php](download.php)
- No database = no SQL injection risk
- Temporary files cleaned up after generation
- Security headers: X-Frame-Options, X-Content-Type-Options, X-XSS-Protection

### Content Generation Patterns

When adding new content types, follow this pattern:

1. Add tab button in [index.php](index.php) (around line 59-110)
2. Create form section in [index.php](index.php) (around line 200-500)
3. Add case in `QRGenerator::generateContent()` in [generate.php](generate.php)
4. Add JavaScript validation in [app.js](assets/js/app.js)

### Logo Handling
Logo processing happens CLIENT-SIDE in JavaScript:
- User uploads image via file input
- JavaScript reads file using FileReader API
- Canvas API composites logo onto QR code
- Result sent to [download.php](download.php) as data URL

Server-side generation in [generate.php](generate.php) does NOT handle logos (by design for performance).

### Error Correction Levels
Mapped in both [generate.php:43-48](generate.php#L43-L48) and [batch.php:46-51](batch.php#L46-L51):
- L = 7% damage resistance (fastest)
- M = 15% (default)
- Q = 25% (recommended with logos)
- H = 30% (maximum resistance)

### Output Formats
- **PNG**: Raster format via PngWriter (GD extension required)
- **SVG**: Vector format via SvgWriter (scalable, small file size)
- **EPS**: Vector format for professional printing
- **PDF**: Created from other formats in [download.php](download.php)

## Testing & Verification

Run system check to verify all requirements:
```bash
php check.php
```

Or access via browser: `http://localhost/check.php`

This validates:
- PHP version >= 7.4
- Required extensions (gd, zip, mbstring)
- Composer dependencies installed
- File permissions

## Known Constraints

- **No dynamic QR codes**: All QR codes are static (content embedded in QR code itself)
- **No analytics/tracking**: Privacy-first design means no usage statistics
- **Batch limit**: Maximum 100 QR codes per batch request (configurable in [batch.php:40](batch.php#L40))
- **Logo size**: Client-side processing limits logo files to ~5MB (browser memory constraints)
- **No database**: All generation is stateless and on-demand

## Documentation Files

- [README.md](README.md) - Overview, features, installation
- [INSTALL.md](INSTALL.md) - Detailed installation steps, server config, troubleshooting
- [QUICKSTART.md](QUICKSTART.md) - 5-minute setup guide
- [FEATURES.md](FEATURES.md) - Feature comparison with paid services
- [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md) - Complete project statistics and details
