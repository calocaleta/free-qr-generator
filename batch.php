<?php
/**
 * Batch QR Code Generation
 * Generates multiple QR codes and returns them as a ZIP file
 */

session_start();

// CSRF Protection
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    http_response_code(403);
    die('Invalid token');
}

require_once 'vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

if (!isset($_POST['urls']) || empty($_POST['urls'])) {
    http_response_code(400);
    die('No URLs provided');
}

$urls = json_decode($_POST['urls'], true);
$size = isset($_POST['size']) ? (int)$_POST['size'] : 300;
$margin = isset($_POST['margin']) ? (int)$_POST['margin'] : 10;
$errorLevel = $_POST['errorLevel'] ?? 'M';

if (!is_array($urls) || count($urls) === 0) {
    http_response_code(400);
    die('Invalid URLs');
}

// Limit batch size
if (count($urls) > 100) {
    http_response_code(400);
    die('Maximum 100 QR codes per batch');
}

// Map error correction level
$errorCorrectionMap = [
    'L' => ErrorCorrectionLevel::Low,
    'M' => ErrorCorrectionLevel::Medium,
    'Q' => ErrorCorrectionLevel::Quartile,
    'H' => ErrorCorrectionLevel::High,
];

$errorCorrection = $errorCorrectionMap[$errorLevel] ?? ErrorCorrectionLevel::Medium;

// Create temporary directory for QR codes
$tempDir = sys_get_temp_dir() . '/qr_batch_' . uniqid();
mkdir($tempDir, 0700);

try {
    $writer = new PngWriter();

    // Generate QR codes
    foreach ($urls as $index => $url) {
        $url = trim($url);
        if (empty($url)) continue;

        $builder = Builder::create()
            ->writer($writer)
            ->data($url)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel($errorCorrection)
            ->size($size)
            ->margin($margin)
            ->roundBlockSizeMode(RoundBlockSizeMode::Margin);

        $result = $builder->build();

        // Save to temp file
        $filename = sprintf('qrcode_%03d.png', $index + 1);
        $result->saveToFile($tempDir . '/' . $filename);
    }

    // Create ZIP file
    $zipFile = sys_get_temp_dir() . '/qrcodes_' . uniqid() . '.zip';
    $zip = new ZipArchive();

    if ($zip->open($zipFile, ZipArchive::CREATE) !== true) {
        throw new Exception('Could not create ZIP file');
    }

    // Add files to ZIP
    $files = glob($tempDir . '/*.png');
    foreach ($files as $file) {
        $zip->addFile($file, basename($file));
    }

    $zip->close();

    // Send ZIP file
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="qrcodes_batch.zip"');
    header('Content-Length: ' . filesize($zipFile));
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    readfile($zipFile);

    // Clean up
    unlink($zipFile);
    array_map('unlink', $files);
    rmdir($tempDir);

} catch (Exception $e) {
    // Clean up on error
    if (isset($tempDir) && is_dir($tempDir)) {
        array_map('unlink', glob($tempDir . '/*'));
        rmdir($tempDir);
    }
    if (isset($zipFile) && file_exists($zipFile)) {
        unlink($zipFile);
    }

    http_response_code(500);
    die('Error generating QR codes: ' . $e->getMessage());
}
