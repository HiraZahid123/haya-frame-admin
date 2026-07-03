<?php
session_start();

// Enforce admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'غير مصرح بالدخول (Unauthorized)']);
    exit;
}

$configFile = __DIR__ . '/campaign_config.json';

// Helper function to read config
function readConfig($path) {
    if (!file_exists($path)) {
        return [];
    }
    $content = file_get_contents($path);
    return json_decode($content, true) ?: [];
}

// Helper function to write config
function writeConfig($path, $config) {
    $json = json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($path, $json) !== false;
}

$config = readConfig($configFile);

$action = $_POST['action'] ?? $_GET['action'] ?? '';

header('Content-Type: application/json');

if ($action === 'save_texts') {
    // Basic text fields validation
    $fields = [
        'meta_title', 'meta_description', 'heading_main', 
        'subheading', 'download_btn_text', 'download_btn_subtext',
        'card_footer_text_1', 'card_footer_text_2', 'default_share_msg'
    ];

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            $config[$field] = $_POST[$field];
        }
    }

    if (writeConfig($configFile, $config)) {
        echo json_encode(['success' => true, 'message' => 'تم حفظ النصوص بنجاح!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'تعذر حفظ الإعدادات في ملف التكوين.']);
    }
    exit;
}

elseif ($action === 'upload_frame') {
    if (!isset($_FILES['frame_file']) || $_FILES['frame_file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'خطأ في رفع الملف.']);
        exit;
    }

    $file = $_FILES['frame_file'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Allowed extensions
    $allowed = ['png', 'jpg', 'jpeg', 'svg'];
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'صيغة الملف غير مدعومة. يسمح فقط بـ PNG, JPG, JPEG, SVG.']);
        exit;
    }

    // Ensure uploads directory exists
    $uploadDir = __DIR__ . '/uploads/frames/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Save with unique name to avoid overwriting
    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
    $destination = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $relativePath = 'uploads/frames/' . $filename;
        
        // Add to previous frames list
        $newFrame = [
            'name' => htmlspecialchars($file['name']),
            'path' => $relativePath,
            'uploaded_at' => date('Y-m-d H:i:s')
        ];
        
        if (!isset($config['previous_frames']) || !is_array($config['previous_frames'])) {
            $config['previous_frames'] = [];
        }
        
        // Set new frame as active frame
        $config['active_frame_path'] = $relativePath;
        $config['previous_frames'][] = $newFrame;

        if (writeConfig($configFile, $config)) {
            echo json_encode([
                'success' => true, 
                'message' => 'تم رفع الإطار وتفعيله بنجاح!',
                'frame_path' => $relativePath
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'تم رفع الإطار ولكن تعذر تحديث الإعدادات.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في حفظ ملف الإطار على الخادم.']);
    }
    exit;
}

elseif ($action === 'select_frame') {
    $framePath = $_POST['frame_path'] ?? '';
    if (empty($framePath)) {
        echo json_encode(['success' => false, 'message' => 'مسار الإطار غير محدد.']);
        exit;
    }

    // Check if it's one of the valid previous frames or default
    $isValid = ($framePath === 'hayyyaa-frame.svg');
    if (!$isValid && isset($config['previous_frames']) && is_array($config['previous_frames'])) {
        foreach ($config['previous_frames'] as $frame) {
            if ($frame['path'] === $framePath) {
                $isValid = true;
                break;
            }
        }
    }

    if (!$isValid) {
        echo json_encode(['success' => false, 'message' => 'الإطار المحدد غير موجود في المكتبة.']);
        exit;
    }

    $config['active_frame_path'] = $framePath;
    if (writeConfig($configFile, $config)) {
        echo json_encode(['success' => true, 'message' => 'تم تفعيل الإطار المحدد بنجاح!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'تعذر حفظ التغييرات.']);
    }
    exit;
}

elseif ($action === 'delete_frame') {
    $framePath = $_POST['frame_path'] ?? '';
    if (empty($framePath)) {
        echo json_encode(['success' => false, 'message' => 'مسار الإطار غير محدد.']);
        exit;
    }

    if ($config['active_frame_path'] === $framePath) {
        echo json_encode(['success' => false, 'message' => 'لا يمكن حذف الإطار النشط حالياً.']);
        exit;
    }

    // Remove from previous_frames list
    $found = false;
    if (isset($config['previous_frames']) && is_array($config['previous_frames'])) {
        foreach ($config['previous_frames'] as $index => $frame) {
            if ($frame['path'] === $framePath) {
                unset($config['previous_frames'][$index]);
                $config['previous_frames'] = array_values($config['previous_frames']); // re-index
                $found = true;
                break;
            }
        }
    }

    if ($found) {
        // Delete actual file if it starts with uploads/frames/
        if (strpos($framePath, 'uploads/frames/') === 0) {
            $fullPath = __DIR__ . '/' . $framePath;
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }
        
        if (writeConfig($configFile, $config)) {
            echo json_encode(['success' => true, 'message' => 'تم حذف الإطار من المكتبة بنجاح!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'تم حذف الملف ولكن تعذر حفظ إعدادات التكوين.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'الإطار المراد حذفه غير موجود.']);
    }
    exit;
}

elseif ($action === 'change_credentials') {
    $currentPass = $_POST['current_password'] ?? '';
    $newUser = $_POST['new_username'] ?? '';
    $newPass = $_POST['new_password'] ?? '';

    if (empty($newUser)) {
        echo json_encode(['success' => false, 'message' => 'اسم المستخدم الجديد لا يمكن أن يكون فارغاً.']);
        exit;
    }

    $storedPass = $config['admin_password'] ?? 'admin123';
    if ($storedPass !== $currentPass) {
        echo json_encode(['success' => false, 'message' => 'كلمة المرور الحالية غير صحيحة.']);
        exit;
    }

    $config['admin_username'] = $newUser;
    if (!empty($newPass)) {
        $config['admin_password'] = $newPass;
    }

    if (writeConfig($configFile, $config)) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث بيانات الاعتماد بنجاح!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'تعذر حفظ البيانات الجديدة.']);
    }
    exit;
}

elseif ($action === 'clear_cache') {
    $scope = $_POST['scope'] ?? 'old'; // 'old' (older than 7 days) or 'all'
    $sharesDir = __DIR__ . '/uploads/shares/';
    
    if (!is_dir($sharesDir)) {
        echo json_encode(['success' => true, 'message' => 'المجلد فارغ، لا توجد ذاكرة تخزين مؤقت لحذفها.', 'bytes' => 0, 'count' => 0]);
        exit;
    }

    $files = glob($sharesDir . '*.png');
    $count = 0;
    $bytes = 0;
    $now = time();
    $cutoff = 7 * 24 * 60 * 60; // 7 days in seconds

    foreach ($files as $file) {
        $mtime = filemtime($file);
        $age = $now - $mtime;

        if ($scope === 'all' || $age > $cutoff) {
            $bytes += filesize($file);
            if (@unlink($file)) {
                $count++;
            }
        }
    }

    $formattedSize = round($bytes / (1024 * 1024), 2) . ' MB';
    if ($bytes < 1024 * 1024) {
        $formattedSize = round($bytes / 1024, 2) . ' KB';
    }

    echo json_encode([
        'success' => true,
        'message' => "تم تنظيف الذاكرة المؤقتة بنجاح! تم حذف $count صور بمساحة إجمالية قدرها $formattedSize.",
        'deleted_count' => $count,
        'deleted_bytes' => $bytes
    ]);
    exit;
}

else {
    echo json_encode(['success' => false, 'message' => 'إجراء غير معروف (Unknown action).']);
    exit;
}
