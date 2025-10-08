# Quick Start Guide

Get your Free QR Generator running in 5 minutes!

## 🚀 Fast Installation

### 1. Download/Clone
```bash
git clone https://github.com/yourusername/free-qr-generator.git
cd free-qr-generator
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Check Requirements
```bash
php check.php
```
Open in browser: `http://localhost/check.php`

### 4. Start Using
Open `index.php` in your browser and start generating QR codes!

## 📋 Requirements Checklist

- ✅ PHP 7.4 or higher
- ✅ Composer installed
- ✅ GD extension (for images)
- ✅ ZIP extension (for batch)
- ✅ Web server (Apache/Nginx)

## 🎯 Basic Usage

### Generate a URL QR Code
1. Select "URL" tab
2. Enter: `https://example.com`
3. Click "Generate QR Code"
4. Download in your preferred format

### Generate a WiFi QR Code
1. Select "WiFi" tab
2. Enter your network name (SSID)
3. Enter password
4. Select encryption type
5. Generate and share!

### Generate vCard (Business Card)
1. Select "vCard" tab
2. Fill in contact details
3. Generate QR code
4. Share your contact info instantly

### Batch Generation
1. Select "Batch" tab
2. Enter URLs (one per line)
3. Generate
4. Download ZIP with all QR codes

## 🎨 Customization

### Change Colors
- Click on color pickers under "Customization"
- Choose any hex color
- Foreground = QR code color
- Background = Background color

### Add Your Logo
1. Click "Choose Image"
2. Select your logo file
3. Logo will be centered automatically
4. Size is adjusted to 20% of QR code

### Adjust Size
- Size: 100px - 2000px
- Recommended: 300-500px for web
- Recommended: 1000px+ for print

### Error Correction
- **L (7%)**: Fast, but less damage resistant
- **M (15%)**: Balanced (default)
- **Q (25%)**: Good for logos
- **H (30%)**: Maximum damage resistance

## 📥 Download Formats

### PNG (Raster)
- Best for: Web, social media
- Size: Compact
- Quality: Good at intended size

### SVG (Vector)
- Best for: Scaling, editing
- Size: Small file size
- Quality: Infinite scalability

### EPS (Vector)
- Best for: Professional printing
- Size: Small
- Quality: Print-ready

### PDF (Vector)
- Best for: Sharing, printing
- Size: Medium
- Quality: Universal compatibility

## 🔧 Troubleshooting

### "Composer not found"
Install Composer: https://getcomposer.org/download/

### "Class not found"
Run: `composer install`

### "Permission denied"
```bash
chmod 755 .
chmod 644 *.php
```

### QR code not showing
1. Check PHP error log
2. Verify GD extension: `php -m | grep gd`
3. Check browser console for errors

### Batch download fails
1. Verify ZIP extension: `php -m | grep zip`
2. Check disk space
3. Reduce batch size

## 📚 File Structure

```
free-qr-generator/
├── index.php           # Main interface
├── generate.php        # QR generation API
├── download.php        # Download handler
├── batch.php          # Batch generation
├── check.php          # System checker
├── composer.json      # Dependencies
├── .htaccess         # Apache config
├── assets/
│   ├── css/
│   │   └── style.css # Styling
│   └── js/
│       ├── app.js    # Main logic
│       └── qrcode.min.js
├── vendor/           # Composer packages
└── docs/
    ├── README.md
    ├── INSTALL.md
    ├── FEATURES.md
    └── QUICKSTART.md (this file)
```

## 🌐 Production Deployment

### Enable HTTPS
```bash
sudo certbot --apache -d yourdomain.com
```

### Security Checklist
- [ ] HTTPS enabled
- [ ] `display_errors = Off`
- [ ] `log_errors = On`
- [ ] Firewall configured
- [ ] Regular updates

### Performance Tips
- Enable OPcache
- Enable Gzip compression
- Use CDN for static files (optional)
- Enable browser caching

## 💡 Pro Tips

### High-Quality Print QR Codes
1. Set size to 1000px or higher
2. Use error correction "H"
3. Download as SVG or EPS
4. Test scan before mass printing

### QR Code Best Practices
- Test on multiple devices
- Ensure good contrast
- Leave white space around code
- Don't make it too small
- Add a call-to-action nearby

### Logo Guidelines
- Use simple, high-contrast logos
- Keep logo under 20% of QR size
- Test scanability after adding logo
- Use error correction "Q" or "H" with logos

### URL Shortening
For cleaner QR codes, use URL shorteners:
- bit.ly
- tinyurl.com
- Your own domain shortener

## 📱 Mobile Testing

Test your QR codes with:
- iOS Camera app
- Android Camera app
- QR scanner apps
- Different lighting conditions
- Various distances

## 🆘 Getting Help

1. **Check Documentation**
   - README.md - Overview
   - INSTALL.md - Installation guide
   - FEATURES.md - Feature comparison

2. **Run System Check**
   ```bash
   php check.php
   ```

3. **Check Logs**
   ```bash
   tail -f /var/log/apache2/error.log
   ```

4. **GitHub Issues**
   Open an issue with:
   - PHP version
   - Error message
   - Steps to reproduce

## 🎉 You're Ready!

Your QR code generator is ready to use. Start creating professional QR codes for free!

### Next Steps
- Generate your first QR code
- Explore different content types
- Customize colors and add logos
- Try batch generation
- Share with others!

---

**Need more details?** See [README.md](README.md) for complete documentation.

**Having issues?** See [INSTALL.md](INSTALL.md) for troubleshooting.

**Want to compare?** See [FEATURES.md](FEATURES.md) for feature comparison.
