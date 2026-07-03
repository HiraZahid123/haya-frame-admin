<?php
session_start();

// Secure endpoint: enforce admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'غير مصرح بالدخول (Unauthorized)']);
    exit;
}

$sharesDir = __DIR__ . '/uploads/shares/';
$fileCount = 0;
$totalBytes = 0;

if (is_dir($sharesDir)) {
    $files = glob($sharesDir . '*.png');
    if ($files !== false) {
        $fileCount = count($files);
        foreach ($files as $file) {
            $totalBytes += filesize($file);
        }
    }
}

// Format bytes to human readable format
$formattedSize = round($totalBytes / (1024 * 1024), 2) . ' MB';
if ($totalBytes < 1024 * 1024) {
    $formattedSize = round($totalBytes / 1024, 2) . ' KB';
}

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'file_count' => $fileCount,
    'total_bytes' => $totalBytes,
    'formatted_size' => $formattedSize
]);
exit;
