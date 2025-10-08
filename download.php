<?php
/**
 * QR Code Download Handler
 * Handles file downloads in various formats
 */

session_start();

// CSRF Protection
if (!isset($_GET['token']) || !isset($_SESSION['csrf_token']) ||
    $_GET['token'] !== $_SESSION['csrf_token']) {
    http_response_code(403);
    die('Invalid token');
}

require_once 'vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\Writer\EpsWriter;

if (!isset($_POST['data']) || !isset($_POST['format'])) {
    http_response_code(400);
    die('Missing required parameters');
}

$data = $_POST['data'];
$format = $_POST['format'];
$size = isset($_POST['size']) ? (int)$_POST['size'] : 300;
$margin = isset($_POST['margin']) ? (int)$_POST['margin'] : 10;
$errorLevel = $_POST['errorLevel'] ?? 'M';
$filename = isset($_POST['filename']) ? $_POST['filename'] : 'qrcode';

// Map error correction level
$errorCorrectionMap = [
    'L' => ErrorCorrectionLevel::Low,
    'M' => ErrorCorrectionLevel::Medium,
    'Q' => ErrorCorrectionLevel::Quartile,
    'H' => ErrorCorrectionLevel::High,
];

$errorCorrection = $errorCorrectionMap[$errorLevel] ?? ErrorCorrectionLevel::Medium;

// Select writer based on format
$writerMap = [
    'png' => new PngWriter(),
    'svg' => new SvgWriter(),
    'eps' => new EpsWriter(),
];

$writer = $writerMap[$format] ?? new PngWriter();

try {
    // Build QR code
    $builder = Builder::create()
        ->writer($writer)
        ->data($data)
        ->encoding(new Encoding('UTF-8'))
        ->errorCorrectionLevel($errorCorrection)
        ->size($size)
        ->margin($margin)
        ->roundBlockSizeMode(RoundBlockSizeMode::Margin);

    // Add logo if provided
    if (isset($_POST['logo']) && !empty($_POST['logo'])) {
        $logoData = $_POST['logo'];
        if (preg_match('/^data:image\/(\w+);base64,/', $logoData, $matches)) {
            $logoData = base64_decode(substr($logoData, strpos($logoData, ',') + 1));
            $tempLogo = tempnam(sys_get_temp_dir(), 'qrlogo_');
            file_put_contents($tempLogo, $logoData);
            $builder->logoPath($tempLogo);
            $builder->logoResizeToWidth((int)($size * 0.2));
        }
    }

    $result = $builder->build();

    // Set headers for download
    $mimeTypes = [
        'png' => 'image/png',
        'svg' => 'image/svg+xml',
        'eps' => 'application/postscript',
        'pdf' => 'application/pdf'
    ];

    header('Content-Type: ' . ($mimeTypes[$format] ?? 'application/octet-stream'));
    header('Content-Disposition: attachment; filename="' . $filename . '.' . $format . '"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    // For PDF, we need to convert
    if ($format === 'pdf') {
        // Generate PNG first, then convert to PDF
        $pngWriter = new PngWriter();
        $pngBuilder = Builder::create()
            ->writer($pngWriter)
            ->data($data)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel($errorCorrection)
            ->size($size)
            ->margin($margin)
            ->roundBlockSizeMode(RoundBlockSizeMode::Margin);

        if (isset($tempLogo) && file_exists($tempLogo)) {
            $pngBuilder->logoPath($tempLogo);
            $pngBuilder->logoResizeToWidth((int)($size * 0.2));
        }

        $pngResult = $pngBuilder->build();

        // Simple PDF wrapper
        $pdf = "%PDF-1.4\n";
        $pdf .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $pdf .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $pdf .= "3 0 obj\n<< /Type /Page /Parent 2 0 R /Resources 4 0 R /MediaBox [0 0 612 792] /Contents 6 0 R >>\nendobj\n";
        $pdf .= "4 0 obj\n<< /XObject << /Im1 5 0 R >> >>\nendobj\n";

        $imageData = $pngResult->getString();
        $pdf .= "5 0 obj\n<< /Type /XObject /Subtype /Image /Width {$size} /Height {$size} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /Length " . strlen($imageData) . " >>\nstream\n";
        $pdf .= $imageData;
        $pdf .= "\nendstream\nendobj\n";

        $stream = "q\n{$size} 0 0 {$size} 50 400 cm\n/Im1 Do\nQ";
        $pdf .= "6 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n{$stream}\nendstream\nendobj\n";
        $pdf .= "xref\n0 7\n0000000000 65535 f\n0000000009 00000 n\n0000000058 00000 n\n0000000115 00000 n\n0000000214 00000 n\n0000000260 00000 n\n";
        $pdf .= sprintf("%010d 00000 n\n", strlen($pdf));
        $pdf .= "trailer\n<< /Size 7 /Root 1 0 R >>\nstartxref\n" . strlen($pdf) . "\n%%EOF";

        echo $pdf;
    } else {
        echo $result->getString();
    }

    // Clean up temp logo
    if (isset($tempLogo) && file_exists($tempLogo)) {
        unlink($tempLogo);
    }

} catch (Exception $e) {
    http_response_code(500);
    die('Error generating QR code: ' . $e->getMessage());
}
