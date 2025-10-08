/**
 * Free Professional QR Code Generator
 * Client-side JavaScript - Colors and Logo applied on client-side
 */

(function() {
    'use strict';

    let currentType = 'url';
    let currentQRData = null;
    const csrfToken = document.getElementById('csrf-token').value;

    document.addEventListener('DOMContentLoaded', function() {
        initializeTabs();
        initializeColorPickers();
        initializeLogoUpload();
        initializeGenerateButton();
        initializeDownloadButton();
        initializeShowOptionsButton();
        initializeEnterKeyListener();
    });

    function initializeTabs() {
        const tabButtons = document.querySelectorAll('.tab-btn');
        const formPanels = document.querySelectorAll('.form-panel');

        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const type = this.getAttribute('data-type');
                tabButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                formPanels.forEach(panel => panel.classList.remove('active'));
                const activePanel = document.getElementById(`form-${type}`);
                if (activePanel) activePanel.classList.add('active');
                currentType = type;
            });
        });
    }

    function initializeColorPickers() {
        const fgColorPicker = document.getElementById('qr-fg-color');
        const fgColorText = document.getElementById('qr-fg-color-text');
        const bgColorPicker = document.getElementById('qr-bg-color');
        const bgColorText = document.getElementById('qr-bg-color-text');

        fgColorPicker.addEventListener('input', () => fgColorText.value = fgColorPicker.value.toUpperCase());
        fgColorText.addEventListener('input', () => {
            if (/^#[0-9A-F]{6}$/i.test(fgColorText.value)) fgColorPicker.value = fgColorText.value;
        });
        bgColorPicker.addEventListener('input', () => bgColorText.value = bgColorPicker.value.toUpperCase());
        bgColorText.addEventListener('input', () => {
            if (/^#[0-9A-F]{6}$/i.test(bgColorText.value)) bgColorPicker.value = bgColorText.value;
        });
    }

    function initializeLogoUpload() {
        const logoInput = document.getElementById('qr-logo');
        const logoFilename = document.getElementById('logo-filename');
        logoInput.addEventListener('change', () => {
            logoFilename.textContent = (logoInput.files && logoInput.files[0]) ? logoInput.files[0].name : 'No file chosen';
        });
    }

    function initializeShowOptionsButton() {
        const showOptionsBtn = document.getElementById('show-options-btn');
        const customizationSection = document.getElementById('customization-section');
        const tabsSection = document.getElementById('tabs-section');
        let isVisible = false;

        showOptionsBtn.addEventListener('click', () => {
            isVisible = !isVisible;
            if (isVisible) {
                customizationSection.style.display = 'block';
                tabsSection.style.display = 'flex';
                showOptionsBtn.innerHTML = `
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transform: rotate(180deg);">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                    Hide options
                `;
            } else {
                customizationSection.style.display = 'none';
                tabsSection.style.display = 'none';
                showOptionsBtn.innerHTML = `
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                    Show more options
                `;
            }
        });
    }

    function initializeGenerateButton() {
        document.getElementById('generate-btn').addEventListener('click', async () => {
            if (currentType === 'batch') await generateBatch();
            else await generateSingle();
        });
    }

    async function generateSingle() {
        const generateBtn = document.getElementById('generate-btn');
        const previewContainer = document.getElementById('preview-container');
        const previewActions = document.getElementById('preview-actions');

        try {
            const contentData = getContentData(currentType);
            if (!contentData) {
                showError('Please fill in all required fields');
                return;
            }

            generateBtn.disabled = true;
            generateBtn.innerHTML = '<span class="spinner"></span> Generating...';
            previewContainer.innerHTML = '<div class="spinner" style="width: 60px; height: 60px; border-width: 6px;"></div>';

            const options = {
                size: parseInt(document.getElementById('qr-size').value),
                margin: parseInt(document.getElementById('qr-margin').value),
                errorLevel: document.getElementById('qr-error-level').value,
                format: 'png'
            };

            const formData = new FormData();
            formData.append('csrf_token', csrfToken);
            formData.append('type', currentType);
            formData.append('content', JSON.stringify(contentData));
            formData.append('options', JSON.stringify(options));

            const response = await fetch('generate.php', { method: 'POST', body: formData });

            if (!response.ok) {
                throw new Error(`Server error: ${response.status} ${response.statusText}`);
            }

            const responseText = await response.text();
            let result;

            try {
                result = JSON.parse(responseText);
            } catch (e) {
                console.error('Invalid JSON response:', responseText);
                throw new Error('Server returned invalid response. Please check server configuration.');
            }

            if (result.success) {
                const fgColor = document.getElementById('qr-fg-color').value;
                const bgColor = document.getElementById('qr-bg-color').value;
                const logoFile = document.getElementById('qr-logo').files[0];

                const customizedQR = await customizeQR(result.dataUri, {
                    fgColor, bgColor, logoFile, size: options.size
                });

                currentQRData = { dataUri: customizedQR, content: getQRContent(currentType, contentData), options };
                previewContainer.innerHTML = `<img id="qr-preview" src="${customizedQR}" alt="QR Code">`;
                previewActions.style.display = 'flex';
            } else {
                throw new Error(result.error || 'Failed to generate QR code');
            }
        } catch (error) {
            showError(error.message);
            previewContainer.innerHTML = '<div class="preview-placeholder"><p>Error generating QR code</p></div>';
        } finally {
            generateBtn.disabled = false;
            generateBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg> Generate QR Code';
        }
    }

    async function customizeQR(qrDataUri, options) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';

            img.onload = async function() {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = options.size;
                canvas.height = options.size;

                ctx.fillStyle = options.bgColor;
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                const tempCanvas = document.createElement('canvas');
                const tempCtx = tempCanvas.getContext('2d');
                tempCanvas.width = img.width;
                tempCanvas.height = img.height;
                tempCtx.drawImage(img, 0, 0);

                const imageData = tempCtx.getImageData(0, 0, tempCanvas.width, tempCanvas.height);
                const data = imageData.data;
                const fgRGB = hexToRgb(options.fgColor);
                const bgRGB = hexToRgb(options.bgColor);

                for (let i = 0; i < data.length; i += 4) {
                    if (data[i] < 128) {
                        data[i] = fgRGB.r; data[i + 1] = fgRGB.g; data[i + 2] = fgRGB.b;
                    } else {
                        data[i] = bgRGB.r; data[i + 1] = bgRGB.g; data[i + 2] = bgRGB.b;
                    }
                }

                tempCtx.putImageData(imageData, 0, 0);
                ctx.drawImage(tempCanvas, 0, 0, canvas.width, canvas.height);

                if (options.logoFile) {
                    try {
                        const logoDataUri = await fileToBase64(options.logoFile);
                        const logoImg = new Image();
                        logoImg.onload = () => {
                            const logoSize = Math.floor(canvas.width * 0.2);
                            const logoX = (canvas.width - logoSize) / 2;
                            const logoY = (canvas.height - logoSize) / 2;
                            ctx.fillStyle = '#FFFFFF';
                            ctx.fillRect(logoX - 5, logoY - 5, logoSize + 10, logoSize + 10);
                            ctx.drawImage(logoImg, logoX, logoY, logoSize, logoSize);
                            resolve(canvas.toDataURL('image/png'));
                        };
                        logoImg.onerror = () => resolve(canvas.toDataURL('image/png'));
                        logoImg.src = logoDataUri;
                    } catch (e) {
                        resolve(canvas.toDataURL('image/png'));
                    }
                } else {
                    resolve(canvas.toDataURL('image/png'));
                }
            };

            img.onerror = () => reject(new Error('Failed to load QR code image'));
            img.src = qrDataUri;
        });
    }

    function hexToRgb(hex) {
        const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
        return result ? { r: parseInt(result[1], 16), g: parseInt(result[2], 16), b: parseInt(result[3], 16) } : { r: 0, g: 0, b: 0 };
    }

    async function generateBatch() {
        const generateBtn = document.getElementById('generate-btn');
        const batchInput = document.getElementById('batch-input').value.trim();

        if (!batchInput) { showError('Please enter URLs'); return; }

        const urls = batchInput.split('\n').map(u => u.trim()).filter(u => u);
        if (urls.length === 0) { showError('No valid URLs'); return; }
        if (urls.length > 100) { showError('Max 100 URLs'); return; }

        try {
            generateBtn.disabled = true;
            generateBtn.innerHTML = '<span class="spinner"></span> Generating Batch...';

            const formData = new FormData();
            formData.append('csrf_token', csrfToken);
            formData.append('urls', JSON.stringify(urls));
            formData.append('size', document.getElementById('qr-size').value);
            formData.append('margin', document.getElementById('qr-margin').value);
            formData.append('errorLevel', document.getElementById('qr-error-level').value);

            const response = await fetch('batch.php', { method: 'POST', body: formData });

            if (response.ok) {
                const blob = await response.blob();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'qrcodes_batch.zip';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
                showSuccess(`Generated ${urls.length} QR codes!`);
            } else {
                throw new Error('Batch generation failed');
            }
        } catch (error) {
            showError(error.message);
        } finally {
            generateBtn.disabled = false;
            generateBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg> Generate QR Code';
        }
    }

    function initializeDownloadButton() {
        document.getElementById('download-btn').addEventListener('click', () => {
            if (!currentQRData) return;
            const a = document.createElement('a');
            a.href = currentQRData.dataUri;
            a.download = 'qrcode.png';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        });
    }

    function getContentData(type) {
        const get = id => document.getElementById(id).value.trim();
        switch (type) {
            case 'url': return get('url-input') ? { url: get('url-input') } : null;
            case 'text': return get('text-input') ? { text: get('text-input') } : null;
            case 'email':
                const to = get('email-to');
                return to ? { to, subject: get('email-subject'), body: get('email-body') } : null;
            case 'sms':
                const phone = get('sms-phone');
                return phone ? { phone, message: get('sms-message') } : null;
            case 'phone': return get('phone-number') ? { phone: get('phone-number') } : null;
            case 'vcard':
                const fn = get('vcard-firstname'), ln = get('vcard-lastname');
                return (fn || ln) ? {
                    firstname: fn, lastname: ln,
                    organization: get('vcard-organization'), title: get('vcard-title'),
                    phone: get('vcard-phone'), email: get('vcard-email'),
                    website: get('vcard-website'), address: get('vcard-address')
                } : null;
            case 'wifi':
                const ssid = get('wifi-ssid');
                return ssid ? {
                    ssid, password: get('wifi-password'),
                    encryption: get('wifi-encryption'),
                    hidden: document.getElementById('wifi-hidden').checked
                } : null;
            case 'location':
                const lat = get('location-lat'), lng = get('location-lng');
                return (lat && lng) ? { lat, lng } : null;
            default: return null;
        }
    }

    function getQRContent(type, data) {
        switch (type) {
            case 'url': return data.url;
            case 'text': return data.text;
            case 'email': return `mailto:${data.to}${data.subject ? '?subject=' + encodeURIComponent(data.subject) : ''}${data.body ? '&body=' + encodeURIComponent(data.body) : ''}`;
            case 'sms': return `sms:${data.phone}${data.message ? '?body=' + encodeURIComponent(data.message) : ''}`;
            case 'phone': return `tel:${data.phone}`;
            case 'wifi': return `WIFI:T:${data.encryption};S:${data.ssid};P:${data.password};H:${data.hidden ? 'true' : 'false'};;`;
            case 'location': return `geo:${data.lat},${data.lng}`;
            default: return '';
        }
    }

    function fileToBase64(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = () => resolve(reader.result);
            reader.onerror = reject;
            reader.readAsDataURL(file);
        });
    }

    function initializeEnterKeyListener() {
        // Listen for Enter key on all input fields and textareas
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                const target = e.target;
                // Only trigger if the target is an input or textarea (but not batch textarea)
                if ((target.tagName === 'INPUT' || (target.tagName === 'TEXTAREA' && target.id !== 'batch-input'))
                    && !target.classList.contains('color-text')) {
                    e.preventDefault();
                    document.getElementById('generate-btn').click();
                }
            }
        });
    }

    function showError(msg) { alert('Error: ' + msg); }
    function showSuccess(msg) { alert('Success: ' + msg); }

})();
