<?php
/**
 * QR Code Generation API Endpoint
 * Handles all QR code generation requests (Server-side, no logo)
 */

session_start();
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// CSRF Protection
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid CSRF token']);
    exit;
}

require_once 'vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelMedium;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelQuartile;

class QRGenerator {

    /**
     * Generate QR code data URI (without logo)
     */
    public static function generate($data, $options = []) {
        try {
            // Default options
            $size = isset($options['size']) ? (int)$options['size'] : 300;
            $margin = isset($options['margin']) ? (int)$options['margin'] : 10;
            $errorLevel = isset($options['errorLevel']) ? $options['errorLevel'] : 'M';
            $format = isset($options['format']) ? $options['format'] : 'png';

            // Map error correction level
            $errorCorrectionMap = [
                'L' => new ErrorCorrectionLevelLow(),
                'M' => new ErrorCorrectionLevelMedium(),
                'Q' => new ErrorCorrectionLevelQuartile(),
                'H' => new ErrorCorrectionLevelHigh(),
            ];

            $errorCorrection = $errorCorrectionMap[$errorLevel] ?? new ErrorCorrectionLevelMedium();

            // Create QR code
            $qrCode = new QrCode($data);
            $qrCode->setSize($size);
            $qrCode->setMargin($margin);
            $qrCode->setErrorCorrectionLevel($errorCorrection);

            // Select writer based on format
            if ($format === 'svg') {
                $writer = new SvgWriter();
            } else {
                $writer = new PngWriter();
            }

            // Generate QR code
            $result = $writer->write($qrCode);

            // Return data URI
            $dataUri = $result->getDataUri();

            return [
                'success' => true,
                'dataUri' => $dataUri,
                'mimeType' => $result->getMimeType()
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Generate content string based on type
     */
    public static function generateContent($type, $data) {
        switch ($type) {
            case 'url':
                return $data['url'] ?? '';

            case 'text':
                return $data['text'] ?? '';

            case 'email':
                $to = $data['to'] ?? '';
                $subject = isset($data['subject']) ? '?subject=' . urlencode($data['subject']) : '';
                $body = isset($data['body']) ? '&body=' . urlencode($data['body']) : '';
                return "mailto:{$to}{$subject}{$body}";

            case 'sms':
                $phone = $data['phone'] ?? '';
                $message = isset($data['message']) ? '?body=' . urlencode($data['message']) : '';
                return "sms:{$phone}{$message}";

            case 'phone':
                return "tel:" . ($data['phone'] ?? '');

            case 'vcard':
                $vcard = "BEGIN:VCARD\n";
                $vcard .= "VERSION:3.0\n";
                $vcard .= "N:" . ($data['lastname'] ?? '') . ";" . ($data['firstname'] ?? '') . ";;;\n";
                $vcard .= "FN:" . ($data['firstname'] ?? '') . " " . ($data['lastname'] ?? '') . "\n";

                if (!empty($data['organization'])) {
                    $vcard .= "ORG:" . $data['organization'] . "\n";
                }
                if (!empty($data['title'])) {
                    $vcard .= "TITLE:" . $data['title'] . "\n";
                }
                if (!empty($data['phone'])) {
                    $vcard .= "TEL;TYPE=WORK,VOICE:" . $data['phone'] . "\n";
                }
                if (!empty($data['email'])) {
                    $vcard .= "EMAIL;TYPE=INTERNET:" . $data['email'] . "\n";
                }
                if (!empty($data['website'])) {
                    $vcard .= "URL:" . $data['website'] . "\n";
                }
                if (!empty($data['address'])) {
                    $vcard .= "ADR;TYPE=WORK:;;" . str_replace("\n", " ", $data['address']) . "\n";
                }

                $vcard .= "END:VCARD";
                return $vcard;

            case 'wifi':
                $ssid = $data['ssid'] ?? '';
                $password = $data['password'] ?? '';
                $encryption = $data['encryption'] ?? 'WPA';
                $hidden = !empty($data['hidden']) ? 'true' : 'false';

                return "WIFI:T:{$encryption};S:{$ssid};P:{$password};H:{$hidden};;";

            case 'location':
                $lat = $data['lat'] ?? '';
                $lng = $data['lng'] ?? '';
                return "geo:{$lat},{$lng}";

            default:
                return '';
        }
    }
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? 'url';
    $contentData = json_decode($_POST['content'] ?? '{}', true);
    $options = json_decode($_POST['options'] ?? '{}', true);

    // Generate content string
    $content = QRGenerator::generateContent($type, $contentData);

    if (empty($content)) {
        http_response_code(400);
        echo json_encode(['error' => 'Content cannot be empty']);
        exit;
    }

    // Generate QR code (without logo - logo will be added client-side)
    $result = QRGenerator::generate($content, $options);

    if ($result['success']) {
        echo json_encode($result);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $result['error']]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
