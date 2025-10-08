# Free Professional QR Code Generator

A powerful, professional-grade QR code generator that's completely free, requires no registration, and democratizes QR technology for everyone.

## 🚀 Features

### Content Types
- **URL** - Website links with custom protocols
- **Plain Text** - Any text content
- **Email** - Pre-filled email with subject and body
- **SMS** - Pre-filled text messages
- **Phone** - Direct call links
- **vCard** - Complete digital business cards
- **WiFi** - Network credentials (SSID, password, encryption)
- **Location** - Geographic coordinates (latitude/longitude)
- **Batch Generation** - Generate up to 100 QR codes at once

### Customization Options
- **Size**: 100px - 2000px
- **Margin**: Adjustable quiet zone
- **Colors**: Custom foreground and background colors
- **Logo**: Add your logo/image to the center
- **Error Correction**: L (7%), M (15%), Q (25%), H (30%)
- **Formats**: PNG, SVG, EPS, PDF

### Key Benefits
✅ **100% Free** - No hidden costs, no premium tiers
✅ **No Registration** - Use immediately without signing up
✅ **No Limits** - Generate unlimited QR codes
✅ **Privacy First** - All generation happens server-side, no tracking
✅ **Professional Quality** - High-resolution output for print and digital
✅ **Open Source** - Transparent, auditable code
✅ **Forever Free** - Committed to democratizing QR technology

## 📋 Requirements

- PHP 7.4 or higher
- Composer
- Apache/Nginx web server
- GD or Imagick extension for image processing

## 🔧 Installation

1. **Clone or download this repository**
```bash
git clone https://github.com/yourusername/free-qr-generator.git
cd free-qr-generator
```

2. **Install dependencies via Composer**
```bash
composer install
```

3. **Configure your web server**

**Apache**: The `.htaccess` file is already configured.

**Nginx**: Add this to your server block:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    fastcgi_index index.php;
    include fastcgi_params;
}
```

4. **Set proper permissions**
```bash
chmod 755 .
chmod 644 *.php
chmod 755 assets
```

5. **Access your installation**
Navigate to `http://yourdomain.com` in your browser.

## 🎨 Usage

### Single QR Code
1. Select the content type (URL, Text, Email, etc.)
2. Fill in the required information
3. Customize appearance (optional)
4. Click "Generate QR Code"
5. Download in your preferred format

### Batch Generation
1. Click the "Batch" tab
2. Enter one URL per line (up to 100)
3. Set common options (size, error correction)
4. Click "Generate QR Code"
5. Download the ZIP file containing all QR codes

### Adding a Logo
1. Click "Choose Image" in the customization section
2. Select an image file (PNG, JPG, etc.)
3. The logo will be automatically centered and sized
4. Generate your QR code

## 🔒 Security Features

- **CSRF Protection** - All forms protected against cross-site request forgery
- **Input Validation** - Server-side validation of all inputs
- **Secure Headers** - X-Frame-Options, CSP, XSS Protection
- **No Data Storage** - QR codes generated on-demand, no database
- **Temporary Files** - Automatically cleaned up after generation
- **Session Security** - HTTPOnly and Secure cookie flags

## 🏗️ Architecture

```
/
├── index.php          # Main interface
├── generate.php       # Single QR code generation API
├── download.php       # Download handler
├── batch.php          # Batch generation handler
├── composer.json      # PHP dependencies
├── .htaccess         # Apache configuration
├── assets/
│   ├── css/
│   │   └── style.css # Professional styling
│   └── js/
│       ├── app.js    # Application logic
│       └── qrcode.min.js
└── lib/              # Custom PHP classes (optional)
```

## 📚 Technical Details

### Backend
- **PHP 7.4+** - Modern, secure PHP
- **Endroid QR Code** - Professional QR code library
- **Session-based CSRF** - Protection without database

### Frontend
- **Vanilla JavaScript** - No framework dependencies
- **Modern CSS** - CSS Grid, Flexbox, Custom Properties
- **Responsive Design** - Mobile-first approach
- **Progressive Enhancement** - Works without JS for basic features

### QR Code Library
Uses [Endroid QR Code](https://github.com/endroid/qr-code), a professional PHP library with:
- High-quality output
- Multiple format support
- Logo embedding
- Customizable error correction
- SVG and vector support

## 🌍 Browser Support

- Chrome/Edge (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (latest 2 versions)
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🤝 Contributing

Contributions are welcome! This project aims to democratize QR technology.

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

MIT License - Free for personal and commercial use.

## 🙏 Credits

- **Endroid QR Code** - QR code generation library
- **Inter Font** - Google Fonts
- **Inspiration** - QRCode Monkey, QR Tiger, Beaconstac

## ⚠️ Disclaimer

This tool is provided as-is. While we strive for accuracy, we cannot guarantee QR code functionality in all scenarios. Always test your QR codes before printing or distribution.

## 📧 Support

For issues, feature requests, or questions:
- Open an issue on GitHub
- Check existing documentation
- Review the code (it's open source!)

## 🎯 Mission

**Democratizing QR Technology**

We believe QR codes should be accessible to everyone, not locked behind paywalls or registration walls. This project provides professional-grade QR generation completely free, forever.

---

Made with ❤️ for the open web
