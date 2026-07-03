<?php
header('Content-Type: application/json');

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير صالحة.']);
    exit;
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);
$imageData = $input['image'] ?? '';

if (empty($imageData)) {
    echo json_encode(['success' => false, 'message' => 'لم يتم استلام بيانات الصورة.']);
    exit;
}

// Remove data URL prefix if present
if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
    $imageData = substr($imageData, strpos($imageData, ',') + 1);
    $type = strtolower($type[1]); // png, jpeg, etc.
    if (!in_array($type, ['png', 'jpg', 'jpeg'])) {
        echo json_encode(['success' => false, 'message' => 'صيغة الصورة غير مدعومة.']);
        exit;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'بيانات الصورة غير صالحة.']);
    exit;
}

$imageData = base64_decode($imageData);
if ($imageData === false) {
    echo json_encode(['success' => false, 'message' => 'فشل فك تشفير الصورة.']);
    exit;
}

// Create directories if they don't exist
$sharesDir = __DIR__ . '/uploads/shares/';
if (!is_dir($sharesDir)) {
    mkdir($sharesDir, 0755, true);
}

// Generate unique image ID
$imageId = md5(uniqid(microtime(), true));
$filename = $imageId . '.png';
$filePath = $sharesDir . $filename;

if (file_put_contents($filePath, $imageData) !== false) {
    // Generate full URL
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    
    $shareUrl = $protocol . $host . $uri . '/share.php?id=' . $imageId;
    $imageUrl = $protocol . $host . $uri . '/uploads/shares/' . $filename;
    
    echo json_encode([
        'success' => true,
        'image_id' => $imageId,
        'share_url' => $shareUrl,
        'image_url' => $imageUrl
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'فشل حفظ ملف الصورة على الخادم.']);
}
exit;
