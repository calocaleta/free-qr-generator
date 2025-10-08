<?php
/**
 * System Requirements Checker
 * Run this file to verify your server meets all requirements
 */

header('Content-Type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Requirements Check</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-top: 0;
        }
        .check {
            display: flex;
            align-items: center;
            padding: 12px;
            margin: 8px 0;
            border-radius: 6px;
            background: #f9f9f9;
        }
        .check.success {
            background: #d4edda;
            color: #155724;
        }
        .check.error {
            background: #f8d7da;
            color: #721c24;
        }
        .check.warning {
            background: #fff3cd;
            color: #856404;
        }
        .icon {
            font-size: 24px;
            margin-right: 12px;
            font-weight: bold;
        }
        .summary {
            margin-top: 30px;
            padding: 20px;
            border-radius: 6px;
            font-weight: bold;
        }
        .summary.success {
            background: #d4edda;
            color: #155724;
        }
        .summary.error {
            background: #f8d7da;
            color: #721c24;
        }
        code {
            background: #f5f5f5;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .info {
            margin-top: 20px;
            padding: 15px;
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 System Requirements Check</h1>
        <p>Checking if your server meets all requirements for the Free QR Generator...</p>

        <?php
        $checks = [];
        $errors = 0;
        $warnings = 0;

        // PHP Version
        $phpVersion = PHP_VERSION;
        $phpOk = version_compare($phpVersion, '7.4.0', '>=');
        $checks[] = [
            'status' => $phpOk ? 'success' : 'error',
            'message' => "PHP Version: $phpVersion " . ($phpOk ? '(OK)' : '(Requires 7.4+)')
        ];
        if (!$phpOk) $errors++;

        // Composer autoload
        $composerOk = file_exists(__DIR__ . '/vendor/autoload.php');
        $checks[] = [
            'status' => $composerOk ? 'success' : 'error',
            'message' => 'Composer Dependencies: ' . ($composerOk ? 'Installed' : 'Missing - Run "composer install"')
        ];
        if (!$composerOk) $errors++;

        // GD Extension
        $gdOk = extension_loaded('gd');
        $checks[] = [
            'status' => $gdOk ? 'success' : 'error',
            'message' => 'GD Extension: ' . ($gdOk ? 'Loaded' : 'Not loaded - Required for image processing')
        ];
        if (!$gdOk) $errors++;

        // ZIP Extension
        $zipOk = extension_loaded('zip');
        $checks[] = [
            'status' => $zipOk ? 'success' : 'warning',
            'message' => 'ZIP Extension: ' . ($zipOk ? 'Loaded' : 'Not loaded - Required for batch generation')
        ];
        if (!$zipOk) $warnings++;

        // mbstring Extension
        $mbstringOk = extension_loaded('mbstring');
        $checks[] = [
            'status' => $mbstringOk ? 'success' : 'warning',
            'message' => 'mbstring Extension: ' . ($mbstringOk ? 'Loaded' : 'Not loaded - Recommended for UTF-8 support')
        ];
        if (!$mbstringOk) $warnings++;

        // Session support
        $sessionOk = function_exists('session_start');
        $checks[] = [
            'status' => $sessionOk ? 'success' : 'error',
            'message' => 'Session Support: ' . ($sessionOk ? 'Available' : 'Not available')
        ];
        if (!$sessionOk) $errors++;

        // Write permissions for temp directory
        $tempDir = sys_get_temp_dir();
        $tempWritable = is_writable($tempDir);
        $checks[] = [
            'status' => $tempWritable ? 'success' : 'error',
            'message' => "Temp Directory Writable: " . ($tempWritable ? "Yes ($tempDir)" : "No ($tempDir)")
        ];
        if (!$tempWritable) $errors++;

        // Memory limit
        $memoryLimit = ini_get('memory_limit');
        $memoryBytes = return_bytes($memoryLimit);
        $memoryOk = $memoryBytes >= 64 * 1024 * 1024; // 64MB minimum
        $checks[] = [
            'status' => $memoryOk ? 'success' : 'warning',
            'message' => "Memory Limit: $memoryLimit " . ($memoryOk ? '(OK)' : '(Recommended: 128M+)')
        ];
        if (!$memoryOk) $warnings++;

        // Max execution time
        $maxExecTime = ini_get('max_execution_time');
        $execOk = $maxExecTime == 0 || $maxExecTime >= 30;
        $checks[] = [
            'status' => $execOk ? 'success' : 'warning',
            'message' => "Max Execution Time: {$maxExecTime}s " . ($execOk ? '(OK)' : '(Recommended: 60s+)')
        ];
        if (!$execOk) $warnings++;

        // Upload size
        $uploadMax = ini_get('upload_max_filesize');
        $checks[] = [
            'status' => 'success',
            'message' => "Upload Max Filesize: $uploadMax"
        ];

        // Post max size
        $postMax = ini_get('post_max_size');
        $checks[] = [
            'status' => 'success',
            'message' => "Post Max Size: $postMax"
        ];

        // Display checks
        foreach ($checks as $check) {
            echo "<div class='check {$check['status']}'>";
            echo "<span class='icon'>";
            echo $check['status'] === 'success' ? '✅' : ($check['status'] === 'error' ? '❌' : '⚠️');
            echo "</span>";
            echo "<span>{$check['message']}</span>";
            echo "</div>";
        }

        // Summary
        echo "<div class='summary " . ($errors > 0 ? 'error' : 'success') . "'>";
        if ($errors > 0) {
            echo "❌ System check failed with $errors error(s) and $warnings warning(s).<br>";
            echo "Please fix the errors above before running the application.";
        } else if ($warnings > 0) {
            echo "⚠️ System check passed with $warnings warning(s).<br>";
            echo "The application will work, but some features may be limited.";
        } else {
            echo "✅ All checks passed! Your system is ready to run the Free QR Generator.";
        }
        echo "</div>";

        // Additional info
        if ($errors > 0 || $warnings > 0) {
            echo "<div class='info'>";
            echo "<strong>📚 Need Help?</strong><br>";
            echo "See <code>INSTALL.md</code> for detailed installation instructions.<br>";
            if (!$composerOk) {
                echo "<br>To install Composer dependencies, run:<br>";
                echo "<code>composer install</code>";
            }
            echo "</div>";
        }

        function return_bytes($val) {
            $val = trim($val);
            $last = strtolower($val[strlen($val)-1]);
            $val = (int)$val;
            switch($last) {
                case 'g':
                    $val *= 1024;
                case 'm':
                    $val *= 1024;
                case 'k':
                    $val *= 1024;
            }
            return $val;
        }
        ?>

        <div class="info" style="margin-top: 30px;">
            <strong>📋 System Information</strong><br>
            <strong>PHP Version:</strong> <?php echo PHP_VERSION; ?><br>
            <strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?><br>
            <strong>Operating System:</strong> <?php echo PHP_OS; ?><br>
            <strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'; ?>
        </div>

        <?php if ($errors === 0): ?>
        <div style="margin-top: 30px; text-align: center;">
            <a href="index.php" style="display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 6px; font-weight: bold;">
                🚀 Go to Application
            </a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
