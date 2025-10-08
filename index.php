<?php
/**
 * Free Professional QR Code Generator
 * No registration required - Democratizing QR technology
 */

session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Free professional QR code generator with advanced customization, multiple formats, and batch generation. No registration required.">
    <title>Free QR Code Generator | Professional & Unlimited</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="48" height="48" rx="10" fill="url(#qr-gradient)"/>
                    <rect x="10" y="10" width="8" height="8" rx="1.5" fill="white" opacity="0.95"/>
                    <rect x="30" y="10" width="8" height="8" rx="1.5" fill="white" opacity="0.95"/>
                    <rect x="10" y="30" width="8" height="8" rx="1.5" fill="white" opacity="0.95"/>
                    <rect x="22" y="22" width="4" height="4" rx="0.75" fill="white" opacity="0.9"/>
                    <rect x="30" y="30" width="8" height="8" rx="1.5" fill="white" opacity="0.95"/>
                    <rect x="22" y="10" width="4" height="4" rx="0.75" fill="white" opacity="0.85"/>
                    <rect x="10" y="22" width="4" height="4" rx="0.75" fill="white" opacity="0.85"/>
                    <rect x="34" y="22" width="4" height="4" rx="0.75" fill="white" opacity="0.85"/>
                    <rect x="22" y="34" width="4" height="4" rx="0.75" fill="white" opacity="0.85"/>
                    <defs>
                        <linearGradient id="qr-gradient" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#0284c7"/>
                            <stop offset="50%" stop-color="#2563eb"/>
                            <stop offset="100%" stop-color="#7c3aed"/>
                        </linearGradient>
                    </defs>
                </svg>
                <h1>Free QR Generator</h1>
            </div>
            <p class="tagline">Professional QR codes. No registration. Unlimited use. Forever free.</p>
        </header>

        <main class="main-content">
            <div class="generator-section">
                <div class="tabs" id="tabs-section" style="display: none;">
                    <button class="tab-btn active" data-type="url">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                        URL
                    </button>
                    <button class="tab-btn" data-type="text">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 7h16M4 12h16M4 17h10"/>
                        </svg>
                        Text
                    </button>
                    <button class="tab-btn" data-type="email">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        Email
                    </button>
                    <button class="tab-btn" data-type="sms">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                        SMS
                    </button>
                    <button class="tab-btn" data-type="phone">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        Phone
                    </button>
                    <button class="tab-btn" data-type="vcard">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        vCard
                    </button>
                    <button class="tab-btn" data-type="wifi">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12.55a11 11 0 0 1 14.08 0"/>
                            <path d="M1.42 9a16 16 0 0 1 21.16 0"/>
                            <path d="M8.53 16.11a6 6 0 0 1 6.95 0"/>
                            <line x1="12" y1="20" x2="12.01" y2="20"/>
                        </svg>
                        WiFi
                    </button>
                    <button class="tab-btn" data-type="location">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        Location
                    </button>
                    <button class="tab-btn" data-type="batch">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                            <polyline points="13 2 13 9 20 9"/>
                        </svg>
                        Batch
                    </button>
                </div>

                <div class="content-forms">
                    <!-- URL Form -->
                    <div class="form-panel active" id="form-url">
                        <div class="form-group">
                            <label for="url-input">Website URL</label>
                            <input type="url" id="url-input" placeholder="https://example.com" class="input-field" autofocus>
                        </div>
                    </div>

                    <!-- Text Form -->
                    <div class="form-panel" id="form-text">
                        <div class="form-group">
                            <label for="text-input">Text Content</label>
                            <textarea id="text-input" placeholder="Enter any text..." class="textarea-field" rows="4"></textarea>
                        </div>
                    </div>

                    <!-- Email Form -->
                    <div class="form-panel" id="form-email">
                        <div class="form-group">
                            <label for="email-to">Recipient Email</label>
                            <input type="email" id="email-to" placeholder="recipient@example.com" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="email-subject">Subject (Optional)</label>
                            <input type="text" id="email-subject" placeholder="Email subject" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="email-body">Message (Optional)</label>
                            <textarea id="email-body" placeholder="Email message" class="textarea-field" rows="3"></textarea>
                        </div>
                    </div>

                    <!-- SMS Form -->
                    <div class="form-panel" id="form-sms">
                        <div class="form-group">
                            <label for="sms-phone">Phone Number</label>
                            <input type="tel" id="sms-phone" placeholder="+1234567890" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="sms-message">Message (Optional)</label>
                            <textarea id="sms-message" placeholder="SMS message" class="textarea-field" rows="3"></textarea>
                        </div>
                    </div>

                    <!-- Phone Form -->
                    <div class="form-panel" id="form-phone">
                        <div class="form-group">
                            <label for="phone-number">Phone Number</label>
                            <input type="tel" id="phone-number" placeholder="+1234567890" class="input-field">
                        </div>
                    </div>

                    <!-- vCard Form -->
                    <div class="form-panel" id="form-vcard">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="vcard-firstname">First Name</label>
                                <input type="text" id="vcard-firstname" placeholder="John" class="input-field">
                            </div>
                            <div class="form-group">
                                <label for="vcard-lastname">Last Name</label>
                                <input type="text" id="vcard-lastname" placeholder="Doe" class="input-field">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="vcard-organization">Organization (Optional)</label>
                            <input type="text" id="vcard-organization" placeholder="Company Name" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="vcard-title">Job Title (Optional)</label>
                            <input type="text" id="vcard-title" placeholder="Position" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="vcard-phone">Phone (Optional)</label>
                            <input type="tel" id="vcard-phone" placeholder="+1234567890" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="vcard-email">Email (Optional)</label>
                            <input type="email" id="vcard-email" placeholder="john@example.com" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="vcard-website">Website (Optional)</label>
                            <input type="url" id="vcard-website" placeholder="https://example.com" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="vcard-address">Address (Optional)</label>
                            <textarea id="vcard-address" placeholder="Street, City, State, ZIP, Country" class="textarea-field" rows="2"></textarea>
                        </div>
                    </div>

                    <!-- WiFi Form -->
                    <div class="form-panel" id="form-wifi">
                        <div class="form-group">
                            <label for="wifi-ssid">Network Name (SSID)</label>
                            <input type="text" id="wifi-ssid" placeholder="MyWiFi" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="wifi-password">Password</label>
                            <input type="text" id="wifi-password" placeholder="password123" class="input-field">
                        </div>
                        <div class="form-group">
                            <label for="wifi-encryption">Encryption Type</label>
                            <select id="wifi-encryption" class="select-field">
                                <option value="WPA">WPA/WPA2</option>
                                <option value="WEP">WEP</option>
                                <option value="nopass">None (Open)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="wifi-hidden">
                                Hidden Network
                            </label>
                        </div>
                    </div>

                    <!-- Location Form -->
                    <div class="form-panel" id="form-location">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="location-lat">Latitude</label>
                                <input type="text" id="location-lat" placeholder="40.7128" class="input-field">
                            </div>
                            <div class="form-group">
                                <label for="location-lng">Longitude</label>
                                <input type="text" id="location-lng" placeholder="-74.0060" class="input-field">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="location-query">Or Search Address</label>
                            <input type="text" id="location-query" placeholder="e.g., New York, NY" class="input-field">
                        </div>
                    </div>

                    <!-- Batch Form -->
                    <div class="form-panel" id="form-batch">
                        <div class="form-group">
                            <label for="batch-input">Bulk URLs (one per line)</label>
                            <textarea id="batch-input" placeholder="https://example1.com&#10;https://example2.com&#10;https://example3.com" class="textarea-field" rows="8"></textarea>
                            <small class="form-hint">Enter one URL per line. All QR codes will be generated and downloaded as a ZIP file.</small>
                        </div>
                    </div>
                </div>

                <!-- Customization Section -->
                <div class="customization-section" id="customization-section" style="display: none;">
                    <h3 class="section-title">Customization</h3>
                    <div class="customization-grid">
                        <div class="custom-group">
                            <label for="qr-size">Size (px)</label>
                            <input type="number" id="qr-size" value="300" min="100" max="2000" class="input-field">
                        </div>
                        <div class="custom-group">
                            <label for="qr-margin">Margin</label>
                            <input type="number" id="qr-margin" value="10" min="0" max="50" class="input-field">
                        </div>
                        <div class="custom-group">
                            <label for="qr-fg-color">Foreground Color</label>
                            <div class="color-picker">
                                <input type="color" id="qr-fg-color" value="#000000">
                                <input type="text" id="qr-fg-color-text" value="#000000" class="color-text">
                            </div>
                        </div>
                        <div class="custom-group">
                            <label for="qr-bg-color">Background Color</label>
                            <div class="color-picker">
                                <input type="color" id="qr-bg-color" value="#FFFFFF">
                                <input type="text" id="qr-bg-color-text" value="#FFFFFF" class="color-text">
                            </div>
                        </div>
                        <div class="custom-group">
                            <label for="qr-error-level">Error Correction</label>
                            <select id="qr-error-level" class="select-field">
                                <option value="L">Low (7%)</option>
                                <option value="M" selected>Medium (15%)</option>
                                <option value="Q">Quartile (25%)</option>
                                <option value="H">High (30%)</option>
                            </select>
                        </div>
                        <div class="custom-group">
                            <label for="qr-format">Download Format</label>
                            <select id="qr-format" class="select-field">
                                <option value="png">PNG</option>
                                <option value="svg">SVG</option>
                                <option value="pdf">PDF</option>
                                <option value="eps">EPS</option>
                            </select>
                        </div>
                    </div>
                    <div class="logo-upload-section">
                        <label for="qr-logo">Add Logo (Optional)</label>
                        <div class="file-upload">
                            <input type="file" id="qr-logo" accept="image/*">
                            <button type="button" class="btn-upload" onclick="document.getElementById('qr-logo').click()">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                Choose Image
                            </button>
                            <span class="file-name" id="logo-filename">No file chosen</span>
                        </div>
                    </div>
                </div>

                <button class="btn-generate" id="generate-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                    </svg>
                    Generate QR Code
                </button>

                <!-- Show More Options Button -->
                <button type="button" class="btn-show-options" id="show-options-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                    Show more options
                </button>
            </div>

            <div class="preview-section">
                <div class="preview-header">
                    <h3>Preview</h3>
                    <div class="preview-actions" id="preview-actions" style="display: none;">
                        <button class="btn-action" id="download-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            Download
                        </button>
                    </div>
                </div>
                <div class="preview-container" id="preview-container">
                    <div class="preview-placeholder">
                        <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="10" y="10" width="30" height="30" fill="#E5E7EB"/>
                            <rect x="80" y="10" width="30" height="30" fill="#E5E7EB"/>
                            <rect x="10" y="80" width="30" height="30" fill="#E5E7EB"/>
                            <rect x="50" y="50" width="20" height="20" fill="#E5E7EB"/>
                            <rect x="80" y="80" width="30" height="30" fill="#E5E7EB"/>
                        </svg>
                        <p>Your QR code will appear here</p>
                    </div>
                </div>
            </div>
        </main>

        <footer class="footer">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>About</h4>
                    <p>Free professional QR code generator with advanced features. No registration, no limits, no tracking.</p>
                </div>
                <div class="footer-section">
                    <h4>Features</h4>
                    <ul>
                        <li>✓ Unlimited QR codes</li>
                        <li>✓ Multiple content types</li>
                        <li>✓ High-resolution downloads</li>
                        <li>✓ Custom colors & logos</li>
                        <li>✓ Batch generation</li>
                        <li>✓ Forever free</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Privacy</h4>
                    <p>All QR codes are generated client-side. We don't store or track your data.</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Free QR Generator. Democratizing QR technology.</p>
            </div>
        </footer>
    </div>

    <input type="hidden" id="csrf-token" value="<?php echo $_SESSION['csrf_token']; ?>">
    <script src="assets/js/qrcode.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
