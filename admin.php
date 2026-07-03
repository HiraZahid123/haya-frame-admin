<?php
session_start();

$configFile = __DIR__ . '/campaign_config.json';

// Read config helper
function readConfig($path) {
    if (!file_exists($path)) {
        return [];
    }
    return json_decode(file_get_contents($path), true) ?: [];
}

$config = readConfig($configFile);
$adminUsername = $config['admin_username'] ?? 'admin';
$adminPassword = $config['admin_password'] ?? 'admin123';

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION['admin_logged_in'] = false;
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Handle Login
$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_username']) && isset($_POST['login_password'])) {
    if ($_POST['login_username'] === $adminUsername && $_POST['login_password'] === $adminPassword) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $loginError = 'اسم المستخدم أو كلمة المرور غير صحيحة. يرجى المحاولة مرة أخرى.';
    }
}

$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة التحكم – إدارة حملات صيدلية حيا</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet" />

  <style>
    :root {
      --green: hsl(153, 55%, 18%);
      --green-mid: #015645;
      --green-light: #e8f5ee;
      --red: #CE1126;
      --gold: hsl(36, 42%, 55%);
      --gold-light: hsl(36, 38%, 88%);
      --cream: hsl(30, 25%, 93%);
      --cream-dark: hsl(30, 18%, 85%);
      --text-main: hsl(150, 40%, 12%);
    }

    body {
      background: #F6EDEA;
      font-family: 'Cairo', sans-serif;
      direction: rtl;
      min-height: 100vh;
    }

    /* Background patterns on page sides */
    .bg-pattern-left,
    .bg-pattern-right {
      position: fixed;
      top: 0;
      bottom: 0;
      width: 288px;
      height: 100vh;
      background-repeat: no-repeat;
      pointer-events: none;
      z-index: 0;
    }

    .bg-pattern-left {
      left: 0;
      background-image: url('left-patterns.svg');
      background-position: left center;
      background-size: contain;
    }

    .bg-pattern-right {
      right: 0;
      background-image: url('right-patterns.svg');
      background-position: right center;
      background-size: contain;
    }

    @media (max-width: 991px) {
      .bg-pattern-left,
      .bg-pattern-right {
        display: none;
      }
    }

    /* ─── LOGIN CARD ─── */
    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
      z-index: 10;
    }

    .login-card {
      background: #fff;
      border-radius: 24px;
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 420px;
      border: 1px solid rgba(0, 0, 0, 0.04);
      overflow: hidden;
    }

    .login-card-header {
      background: var(--green-mid);
      padding: 30px 20px;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-logo {
      height: 60px;
      object-fit: contain;
    }

    .btn-login {
      background: var(--green-mid);
      color: #fff;
      border: none;
      border-radius: 12px;
      padding: 12px;
      font-weight: 700;
      width: 100%;
      transition: background 0.2s;
    }

    .btn-login:hover {
      background: #004734;
    }

    /* ─── DASHBOARD ─── */
    .site-navbar {
      background: var(--green-mid);
      padding: 14px 0;
      box-shadow: 0 2px 10px rgba(0,0,0,0.12);
    }

    .navbar-logo {
      height: 52px;
      object-fit: contain;
    }

    .btn-logout {
      background: rgba(255,255,255,0.12);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 8px;
      padding: 6px 16px;
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.2s;
    }

    .btn-logout:hover {
      background: rgba(255,255,255,0.22);
      color: #fff;
    }

    .dashboard-container {
      max-width: 1200px;
      margin: 30px auto;
      padding: 0 15px;
      position: relative;
      z-index: 10;
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: 58% 42%;
      gap: 24px;
    }

    @media (max-width: 991px) {
      .dashboard-grid {
        grid-template-columns: 1fr;
      }
    }

    .panel-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.04);
      padding: 24px;
      border: 1px solid rgba(0,0,0,0.02);
      margin-bottom: 24px;
    }

    .panel-title {
      font-size: 18px;
      font-weight: 800;
      color: var(--green-mid);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1.5px solid var(--green-light);
      padding-bottom: 10px;
    }

    /* Tabs Styling */
    .nav-tabs-custom {
      display: flex;
      gap: 8px;
      border-bottom: 1.5px solid var(--green-light);
      margin-bottom: 24px;
      overflow-x: auto;
      padding-bottom: 5px;
    }

    .tab-btn {
      background: #fff;
      border: 1px solid #e4ddd6;
      border-radius: 10px;
      padding: 8px 18px;
      font-size: 14px;
      font-weight: 600;
      color: #555;
      cursor: pointer;
      white-space: nowrap;
      transition: all 0.2s;
    }

    .tab-btn:hover {
      border-color: var(--green-mid);
      color: var(--green-mid);
    }

    .tab-btn.active {
      background: var(--green-mid);
      border-color: var(--green-mid);
      color: #fff;
    }

    .tab-content-panel {
      display: none;
    }

    .tab-content-panel.active {
      display: block;
    }

    /* Inputs */
    .form-group {
      margin-bottom: 18px;
    }

    .form-label {
      font-weight: 700;
      font-size: 13px;
      color: #333;
      margin-bottom: 6px;
    }

    .form-control-custom {
      width: 100%;
      border: 1.5px solid #e2dcd5;
      border-radius: 10px;
      padding: 10px 14px;
      font-size: 14px;
      outline: none;
      transition: border-color 0.2s;
    }

    .form-control-custom:focus {
      border-color: var(--green-mid);
    }

    /* Library grid */
    .frame-library-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
      gap: 12px;
      margin-top: 15px;
    }

    .frame-library-item {
      background: #fdfcfb;
      border: 1.5px solid #ede8e2;
      border-radius: 12px;
      padding: 8px;
      text-align: center;
      position: relative;
    }

    .frame-library-item.active {
      border-color: var(--green-mid);
      background: var(--green-light);
    }

    .lib-thumb {
      width: 100%;
      aspect-ratio: 1;
      background: #e8f0eb;
      border-radius: 8px;
      margin-bottom: 8px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1px solid #eaeaea;
    }

    .lib-thumb img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .lib-name {
      font-size: 11px;
      font-weight: 600;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      color: #444;
      margin-bottom: 6px;
    }

    .btn-lib-action {
      font-size: 11px;
      font-weight: 700;
      padding: 4px 8px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      width: 100%;
      margin-bottom: 4px;
    }

    .btn-lib-select {
      background: var(--green-mid);
      color: #fff;
    }

    .btn-lib-select:disabled {
      background: #ccc;
      cursor: not-allowed;
    }

    .btn-lib-delete {
      background: #fff;
      color: var(--red);
      border: 1px solid var(--red);
    }

    .btn-lib-delete:hover {
      background: #fdeaea;
    }

    .btn-save-floating {
      background: var(--green-mid);
      color: #fff;
      border: none;
      border-radius: 14px;
      padding: 14px 28px;
      font-weight: 700;
      font-size: 16px;
      box-shadow: 0 8px 24px rgba(1, 86, 69, 0.25);
      cursor: pointer;
      width: 100%;
      transition: background 0.2s, transform 0.1s;
    }

    .btn-save-floating:hover {
      background: #004734;
      transform: translateY(-2px);
    }

    .btn-save-floating:active {
      transform: translateY(0);
    }

    /* ─── LIVE PREVIEW ─── */
    .preview-card-outer {
      position: sticky;
      top: 30px;
    }

    .preview-badge {
      background: var(--gold);
      color: #fff;
      font-size: 12px;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: 30px;
      display: inline-block;
      margin-bottom: 12px;
    }

    /* Mock layout matching index.php */
    .mock-hero-card {
      background: #F6EDEA;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      padding: 18px;
      overflow: hidden;
      border: 1px solid rgba(0,0,0,0.03);
    }

    .mock-navbar {
      background: var(--green-mid);
      padding: 10px;
      border-radius: 12px;
      text-align: center;
      margin-bottom: 15px;
    }

    .mock-logo {
      height: 32px;
    }

    .mock-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 15px;
      text-align: center;
    }

    .mock-title {
      font-size: 18px;
      font-weight: 900;
      color: var(--text-main);
      line-height: 1.3;
      margin-bottom: 6px;
    }

    .mock-title .highlight {
      color: var(--green-mid);
    }

    .mock-sub {
      font-size: 11px;
      color: #666;
      margin-bottom: 4px;
    }

    .mock-divider {
      width: 100%;
      height: 8px;
      background: url('lineee.png') center/contain no-repeat;
      margin: 4px 0 8px;
    }

    .mock-frame-wrapper {
      position: relative;
      width: 140px;
      height: 140px;
      margin: 0 auto;
      border-radius: 50%;
      overflow: hidden;
      background: #dde3ea;
      border: 2px solid var(--green-light);
    }

    .mock-user-placeholder {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.5;
    }

    .mock-frame-overlay {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: fill;
      pointer-events: none;
      z-index: 3;
    }

    .mock-btn-download {
      background: var(--green-mid);
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 8px;
      width: 100%;
      font-size: 13px;
      font-weight: 700;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1px;
      margin-top: 10px;
    }

    .mock-dl-sub {
      font-size: 10px;
      font-weight: 400;
      opacity: 0.85;
    }

    .mock-footer-bar {
      background: #E8EEE8;
      margin: 15px -18px -18px -18px;
      border-radius: 0 0 20px 20px;
      padding: 8px 12px;
      font-size: 10px;
      font-weight: 600;
      color: #015645;
      text-align: center;
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    /* Share preview msg */
    .share-preview-box {
      background: #f8f9fa;
      border: 1.5px solid #e0e0e0;
      border-radius: 10px;
      padding: 10px;
      font-size: 11px;
      color: #333;
      white-space: pre-wrap;
      word-break: break-word;
      text-align: right;
    }
  </style>
</head>

<body>

  <!-- Background patterns -->
  <div class="bg-pattern-left"></div>
  <div class="bg-pattern-right"></div>

  <?php if (!$isLoggedIn): ?>
    <!-- ════════════════════ LOGIN SCREEN ════════════════════ -->
    <div class="login-container">
      <div class="login-card">
        <div class="login-card-header">
          <img src="haya-logo-wide-white.png" alt="صيدلية حيا" class="login-logo">
        </div>
        <div class="p-4">
          <h3 class="mb-2 fw-bold text-center" style="font-size: 20px;">لوحة تحكم الحملات</h3>
          <p class="text-muted mb-4 text-center" style="font-size: 13px;">يرجى إدخال بيانات الاعتماد للمتابعة</p>
          
          <?php if (!empty($loginError)): ?>
            <div class="alert alert-danger py-2 px-3 mb-3 text-start" style="font-size: 12px;">
              <i class="fas fa-exclamation-circle me-1"></i> <?= $loginError ?>
            </div>
          <?php endif; ?>

          <form method="POST" action="admin.php">
            <div class="mb-3 text-end">
              <label for="login_username" class="form-label d-block text-end">اسم المستخدم</label>
              <input type="text" name="login_username" id="login_username" class="form-control-custom text-center" placeholder="admin" required autocomplete="username">
            </div>
            <div class="mb-3 text-end">
              <label for="login_password" class="form-label d-block text-end">كلمة المرور</label>
              <input type="password" name="login_password" id="login_password" class="form-control-custom text-center" placeholder="••••••••" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn-login mt-2">دخول لوحة التحكم</button>
          </form>
        </div>
      </div>
    </div>
  <?php else: ?>
    <!-- ════════════════════ DASHBOARD PANEL ════════════════════ -->
    <!-- Navbar -->
    <nav class="site-navbar">
      <div class="container d-flex align-items-center justify-content-between px-3">
        <img src="haya-logo-wide-white.png" alt="صيدلية حيا" class="navbar-logo">
        <a href="admin.php?action=logout" class="btn-logout">
          <i class="fas fa-sign-out-alt me-1"></i> تسجيل الخروج
        </a>
      </div>
    </nav>

    <!-- Main Grid -->
    <div class="dashboard-container">
      <div class="dashboard-grid">
        
        <!-- Controls Column (Right on desktop) -->
        <div class="controls-column">
          
          <!-- Tabs Navigation -->
          <div class="nav-tabs-custom">
            <button class="tab-btn active" onclick="switchTab(event, 'copy-tab')">
              <i class="fas fa-pen-fancy me-1"></i> النصوص والمحتوى
            </button>
            <button class="tab-btn" onclick="switchTab(event, 'frames-tab')">
              <i class="fas fa-images me-1"></i> إدارة الإطارات
            </button>
            <button class="tab-btn" onclick="switchTab(event, 'sharing-tab')">
              <i class="fas fa-share-nodes me-1"></i> رسالة المشاركة
            </button>
            <button class="tab-btn" onclick="switchTab(event, 'system-tab')">
              <i class="fas fa-cogs me-1"></i> إعدادات النظام
            </button>
          </div>

          <!-- TAB 1: COPY & CONTENT -->
          <div class="tab-content-panel active" id="copy-tab">
            <form id="textsForm">
              <input type="hidden" name="action" value="save_texts">
              
              <div class="panel-card">
                <div class="panel-title">
                  <i class="fas fa-file-code"></i> نصوص محركات البحث والصفحة (SEO)
                </div>
                
                <div class="form-group">
                  <label class="form-label" for="meta_title">عنوان صفحة الحملة (Meta Title)</label>
                  <input type="text" name="meta_title" id="meta_title" class="form-control-custom" 
                         value="<?= htmlspecialchars($config['meta_title'] ?? '') ?>" onkeyup="updateMockPreview()">
                </div>

                <div class="form-group">
                  <label class="form-label" for="meta_description">وصف الحملة (Meta Description)</label>
                  <textarea name="meta_description" id="meta_description" rows="2" class="form-control-custom" onkeyup="updateMockPreview()"><?= htmlspecialchars($config['meta_description'] ?? '') ?></textarea>
                </div>
              </div>

              <div class="panel-card">
                <div class="panel-title">
                  <i class="fas fa-heading"></i> نصوص صفحة الدعم والبطاقات
                </div>

                <div class="form-group">
                  <label class="form-label" for="heading_main">العنوان الرئيسي للمنشور (Heading Main)</label>
                  <input type="text" name="heading_main" id="heading_main" class="form-control-custom" 
                         value="<?= htmlspecialchars($config['heading_main'] ?? '') ?>" onkeyup="updateMockPreview()">
                  <div class="form-text text-muted" style="font-size: 11px;">ملاحظة: يمكنك استخدام أكواد HTML مثل <code>&lt;span class="highlight"&gt;نص ملوّن&lt;/span&gt;</code> لإبراز كلمة معينة باللون الأخضر.</div>
                </div>

                <div class="form-group">
                  <label class="form-label" for="subheading">الوصف الفرعي (Subheading)</label>
                  <input type="text" name="subheading" id="subheading" class="form-control-custom" 
                         value="<?= htmlspecialchars($config['subheading'] ?? '') ?>" onkeyup="updateMockPreview()">
                </div>

                <div class="form-group">
                  <label class="form-label" for="download_btn_text">عنوان زر التحميل الأساسي</label>
                  <input type="text" name="download_btn_text" id="download_btn_text" class="form-control-custom" 
                         value="<?= htmlspecialchars($config['download_btn_text'] ?? '') ?>" onkeyup="updateMockPreview()">
                </div>

                <div class="form-group">
                  <label class="form-label" for="download_btn_subtext">الوصف الفرعي لزر التحميل</label>
                  <input type="text" name="download_btn_subtext" id="download_btn_subtext" class="form-control-custom" 
                         value="<?= htmlspecialchars($config['download_btn_subtext'] ?? '') ?>" onkeyup="updateMockPreview()">
                </div>
              </div>

              <div class="panel-card">
                <div class="panel-title">
                  <i class="fas fa-quote-left"></i> نصوص التذييل والتعليمات (Footer Line)
                </div>

                <div class="form-group">
                  <label class="form-label" for="card_footer_text_1">التعليمات / الرسالة الأولى</label>
                  <input type="text" name="card_footer_text_1" id="card_footer_text_1" class="form-control-custom" 
                         value="<?= htmlspecialchars($config['card_footer_text_1'] ?? '') ?>" onkeyup="updateMockPreview()">
                </div>

                <div class="form-group">
                  <label class="form-label" for="card_footer_text_2">الرسالة الثانية (الحقوق / الشعار)</label>
                  <input type="text" name="card_footer_text_2" id="card_footer_text_2" class="form-control-custom" 
                         value="<?= htmlspecialchars($config['card_footer_text_2'] ?? '') ?>" onkeyup="updateMockPreview()">
                </div>
              </div>

              <button type="button" class="btn-save-floating" onclick="saveTexts()">
                <i class="fas fa-save me-1"></i> حفظ جميع النصوص والتعديلات
              </button>
            </form>
          </div>

          <!-- TAB 2: FRAME MANAGEMENT -->
          <div class="tab-content-panel" id="frames-tab">
            <div class="panel-card">
              <div class="panel-title">
                <i class="fas fa-upload"></i> رفع إطار حملة جديد
              </div>
              <form id="uploadFrameForm" enctype="multipart/form-data">
                <input type="hidden" name="action" value="upload_frame">
                
                <div class="form-group">
                  <label class="form-label" for="frame_file">اختر ملف الإطار (SVG, PNG, JPG)</label>
                  <input type="file" name="frame_file" id="frame_file" class="form-control" accept=".svg,.png,.jpg,.jpeg" required onchange="previewUploadFile(this)">
                  <div class="form-text text-muted" style="font-size: 11px;">النوع المفضل هو <b>SVG</b> أو <b>PNG شفافة</b> بنسبة أبعاد 1:1 (مربعة) لضمان أعلى جودة مع تداخل الصور.</div>
                </div>

                <div id="uploadFramePreviewContainer" class="my-3 text-center d-none">
                  <span class="d-block form-label mb-2">معاينة الملف المرفوع:</span>
                  <img id="uploadFramePreview" src="" alt="preview" style="max-width: 150px; border: 2px dashed #ccc; padding: 5px; border-radius: 8px;">
                </div>

                <button type="button" class="btn-save-floating" onclick="uploadFrame()">
                  <i class="fas fa-cloud-upload-alt me-1"></i> رفع وتنشيط كإطار حالي
                </button>
              </form>
            </div>

            <div class="panel-card">
              <div class="panel-title">
                <i class="fas fa-photo-film"></i> مكتبة الإطارات المتاحة
              </div>
              <p class="text-muted" style="font-size: 12px; margin-top:-10px;">يمكنك التبديل فوراً بين الإطارات السابقة المرفوعة أو حذف القديم منها.</p>
              
              <div class="frame-library-grid" id="libraryGrid">
                <!-- Default/Reference Frame -->
                <div class="frame-library-item <?= ($config['active_frame_path'] === 'hayyyaa-frame.svg') ? 'active' : '' ?>" data-path="hayyyaa-frame.svg">
                  <div class="lib-thumb">
                    <img src="hayyyaa-frame.svg" alt="Default Frame">
                  </div>
                  <div class="lib-name" title="الإطار الأساسي">الإطار الأساسي</div>
                  <button class="btn-lib-action btn-lib-select" onclick="selectActiveFrame('hayyyaa-frame.svg')" <?= ($config['active_frame_path'] === 'hayyyaa-frame.svg') ? 'disabled' : '' ?>>تفعيل</button>
                  <button class="btn-lib-action btn-lib-delete" style="opacity:0.3; cursor:not-allowed;" disabled>حذف</button>
                </div>

                <!-- Custom Frames -->
                <?php 
                if (isset($config['previous_frames']) && is_array($config['previous_frames'])): 
                  foreach ($config['previous_frames'] as $frame):
                    if ($frame['path'] === 'hayyyaa-frame.svg') continue; // Handled above
                    $isActive = ($config['active_frame_path'] === $frame['path']);
                ?>
                  <div class="frame-library-item <?= $isActive ? 'active' : '' ?>" data-path="<?= htmlspecialchars($frame['path']) ?>">
                    <div class="lib-thumb">
                      <img src="<?= htmlspecialchars($frame['path']) ?>" alt="<?= htmlspecialchars($frame['name']) ?>">
                    </div>
                    <div class="lib-name" title="<?= htmlspecialchars($frame['name']) ?>"><?= htmlspecialchars($frame['name']) ?></div>
                    <button class="btn-lib-action btn-lib-select" onclick="selectActiveFrame('<?= htmlspecialchars($frame['path']) ?>')" <?= $isActive ? 'disabled' : '' ?>>تفعيل</button>
                    <button class="btn-lib-action btn-lib-delete" onclick="deleteFrame('<?= htmlspecialchars($frame['path']) ?>')" <?= $isActive ? 'style="opacity:0.3; cursor:not-allowed;" disabled' : '' ?>>حذف</button>
                  </div>
                <?php 
                  endforeach; 
                endif; 
                ?>
              </div>
            </div>
          </div>

          <!-- TAB 3: SHARING METADATA -->
          <div class="tab-content-panel" id="sharing-tab">
            <form id="sharingForm">
              <input type="hidden" name="action" value="save_texts">
              <div class="panel-card">
                <div class="panel-title">
                  <i class="fas fa-comments"></i> رسالة المشاركة على شبكات التواصل
                </div>
                
                <div class="form-group">
                  <label class="form-label" for="default_share_msg">قالب رسالة المشاركة (Share Template Text)</label>
                  <textarea name="default_share_msg" id="default_share_msg" rows="8" class="form-control-custom" onkeyup="updateMockPreview()"><?= htmlspecialchars($config['default_share_msg'] ?? '') ?></textarea>
                  <div class="form-text text-muted" style="font-size: 11px; line-height: 1.5; margin-top: 8px;">
                    💡 <b>هام جداً:</b> ضع الرمز <code>[URL]</code> في المكان الذي ترغب بظهور رابط الصورة المخصصة للمستخدم فيه. عند قيام المستخدم بالمشاركة، سيقوم النظام باستبدال <code>[URL]</code> بالرابط المباشر لصورته الشخصية.
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">معاينة الرسالة النهائية للمشاركة:</label>
                  <div class="share-preview-box" id="shareMsgPreviewText">
                    <!-- Loaded dynamically via JS -->
                  </div>
                </div>
              </div>

              <button type="button" class="btn-save-floating" onclick="saveSharingText()">
                <i class="fas fa-save me-1"></i> حفظ قالب رسالة المشاركة
              </button>
            </form>
          </div>

          <!-- TAB 4: SYSTEM SETTINGS -->
          <div class="tab-content-panel" id="system-tab">
            <!-- Change Credentials -->
            <div class="panel-card">
              <div class="panel-title">
                <i class="fas fa-user-shield"></i> تغيير بيانات اعتماد المسؤول
              </div>
              <form id="credentialsForm">
                <input type="hidden" name="action" value="change_credentials">
                
                <div class="form-group">
                  <label class="form-label" for="new_username">اسم المستخدم الجديد</label>
                  <input type="text" name="new_username" id="new_username" class="form-control-custom" value="<?= htmlspecialchars($adminUsername) ?>" required autocomplete="username">
                </div>

                <div class="form-group">
                  <label class="form-label" for="new_password">كلمة المرور الجديدة (اختياري)</label>
                  <input type="password" name="new_password" id="new_password" class="form-control-custom" placeholder="اتركه فارغاً للاحتفاظ بالحالي" autocomplete="new-password">
                </div>

                <div class="form-group">
                  <label class="form-label" for="current_password">كلمة المرور الحالية لتأكيد التغيير</label>
                  <input type="password" name="current_password" id="current_password" class="form-control-custom" placeholder="••••••••" required autocomplete="current-password">
                </div>

                <button type="button" class="btn-save-floating" onclick="changeCredentials()">
                  <i class="fas fa-lock me-1"></i> تحديث بيانات الاعتماد
                </button>
              </form>
            </div>

            <!-- Image Cache Control -->
            <div class="panel-card">
              <div class="panel-title">
                <i class="fas fa-database"></i> ذاكرة التخزين المؤقت للصور المشاركة
              </div>
              <p class="text-muted" style="font-size: 12px; margin-top:-10px;">كلما قام زائر بمشاركة صورته، يتم حفظها على الخادم لتوليد روابط Open Graph لفيسبوك. يمكنك إزالتها هنا لتوفير مساحة القرص.</p>
              
              <div class="alert alert-secondary py-3 px-3 mb-4" style="background:#fcfcfa; border:1px solid #e0dec8;">
                <div class="row align-items-center">
                  <div class="col-8">
                    <span class="d-block fw-bold mb-1" style="font-size: 14px;">عدد الصور المشتركة المخزنة:</span>
                    <span class="text-muted" style="font-size: 12px;" id="cacheInfoText">جاري الحساب...</span>
                  </div>
                  <div class="col-4 text-start">
                    <button class="btn btn-outline-secondary btn-sm px-3" onclick="refreshCacheInfo()"><i class="fas fa-sync"></i> تحديث</button>
                  </div>
                </div>
              </div>

              <div class="row g-2">
                <div class="col-6">
                  <button class="btn btn-warning w-100 py-3 fw-bold text-white border-0" onclick="clearCache('old')" style="font-size:13px; border-radius:12px;">
                    <i class="fas fa-trash-arrow-up me-1"></i> تنظيف الصور القديمة (أقدم من 7 أيام)
                  </button>
                </div>
                <div class="col-6">
                  <button class="btn btn-danger w-100 py-3 fw-bold border-0" onclick="clearCache('all')" style="font-size:13px; border-radius:12px;">
                    <i class="fas fa-trash-can me-1"></i> مسح جميع الصور المشتركة
                  </button>
                </div>
              </div>
            </div>
          </div>

        </div> <!-- /controls-column -->
        
        <!-- Live Preview Column (Left on desktop) -->
        <div class="preview-column">
          <div class="preview-card-outer">
            <span class="preview-badge"><i class="fas fa-eye me-1"></i> معاينة مباشرة (تحديث تلقائي)</span>
            
            <div class="mock-hero-card">
              <!-- Mock Header Navbar -->
              <div class="mock-navbar">
                <img src="haya-logo-wide-white.png" alt="logo" class="mock-logo">
              </div>

              <div class="mock-grid">
                <!-- Title section -->
                <div>
                  <h1 class="mock-title" id="previewTitle">عراقنا فى كأس العالم خلّي بروفايلك يشجّع</h1>
                  <p class="mock-sub" id="previewSubheading">قم بإنشاء صورة ملفك الشخصى للمنتخب الوطنى</p>
                  <div class="mock-divider"></div>
                </div>

                <!-- Profile with frame -->
                <div>
                  <div class="mock-frame-wrapper">
                    <img src="dummy.png" alt="avatar" class="mock-user-placeholder">
                    <img src="<?= htmlspecialchars($config['active_frame_path']) ?>" alt="active_frame" class="mock-frame-overlay" id="previewFrameOverlay">
                  </div>
                </div>

                <!-- Download CTA -->
                <div>
                  <button class="mock-btn-download" disabled>
                    <span id="previewDlText">تحميل الصورة</span>
                    <span class="mock-dl-sub" id="previewDlSub">احفظ صورتك مع إطار الدعم للعراق</span>
                  </button>
                </div>
              </div>

              <!-- Footer Bar -->
              <div class="mock-footer-bar">
                <span id="previewFooter1">Show your pride. Support Iraq. Together to victory!</span>
                <span id="previewFooter2">Haya Pharmacy — Your Partner for Wellbeing</span>
              </div>
            </div>
          </div>
        </div> <!-- /preview-column -->

      </div>
    </div>

    <!-- Hidden toast system -->
    <div id="toastBox">
      <div id="toastMsg"></div>
    </div>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Tab switching
    function switchTab(evt, tabId) {
      document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.tab-content-panel').forEach(panel => panel.classList.remove('active'));
      
      evt.currentTarget.classList.add('active');
      document.getElementById(tabId).classList.add('active');
    }

    // File input preview
    function previewUploadFile(input) {
      const container = document.getElementById('uploadFramePreviewContainer');
      const img = document.getElementById('uploadFramePreview');
      
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          img.src = e.target.result;
          container.classList.remove('d-none');
        }
        reader.readAsDataURL(input.files[0]);
      } else {
        container.classList.add('d-none');
      }
    }

    // Live update mock preview layout
    function updateMockPreview() {
      const metaTitle = document.getElementById('meta_title')?.value || '';
      const headingMain = document.getElementById('heading_main')?.value || '';
      const subheading = document.getElementById('subheading')?.value || '';
      const dlText = document.getElementById('download_btn_text')?.value || '';
      const dlSub = document.getElementById('download_btn_subtext')?.value || '';
      const footer1 = document.getElementById('card_footer_text_1')?.value || '';
      const footer2 = document.getElementById('card_footer_text_2')?.value || '';
      const shareMsg = document.getElementById('default_share_msg')?.value || '';

      // Update mock campaign page labels
      const pTitle = document.getElementById('previewTitle');
      if (pTitle) pTitle.innerHTML = headingMain;

      const pSub = document.getElementById('previewSubheading');
      if (pSub) pSub.textContent = subheading;

      const pDlText = document.getElementById('previewDlText');
      if (pDlText) pDlText.textContent = dlText;

      const pDlSub = document.getElementById('previewDlSub');
      if (pDlSub) pDlSub.textContent = dlSub;

      const pFooter1 = document.getElementById('previewFooter1');
      if (pFooter1) pFooter1.textContent = footer1;

      const pFooter2 = document.getElementById('previewFooter2');
      if (pFooter2) pFooter2.textContent = footer2;

      // Update share preview text
      const sharePreview = document.getElementById('shareMsgPreviewText');
      if (sharePreview) {
        sharePreview.textContent = shareMsg.replace('[URL]', 'http://domain.com/share.php?id=example_hash');
      }
    }

    // Call dynamic previews on load
    window.addEventListener('load', () => {
      <?php if ($isLoggedIn): ?>
      updateMockPreview();
      refreshCacheInfo();
      <?php endif; ?>
    });

    // AJAX form saves
    function saveTexts() {
      const form = document.getElementById('textsForm');
      const formData = new FormData(form);

      fetch('save_settings.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          toast('✅ ' + data.message);
        } else {
          toast('❌ ' + data.message);
        }
      })
      .catch(() => toast('❌ حدث خطأ غير متوقع أثناء الحفظ.'));
    }

    function saveSharingText() {
      const form = document.getElementById('sharingForm');
      const formData = new FormData(form);

      fetch('save_settings.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          toast('✅ ' + data.message);
        } else {
          toast('❌ ' + data.message);
        }
      })
      .catch(() => toast('❌ حدث خطأ غير متوقع أثناء الحفظ.'));
    }

    function uploadFrame() {
      const form = document.getElementById('uploadFrameForm');
      const formData = new FormData(form);

      toast('⏳ جاري رفع الإطار وتحديث الخادم...');

      fetch('save_settings.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          toast('✅ ' + data.message);
          
          // Clear file input and preview container
          document.getElementById('frame_file').value = '';
          document.getElementById('uploadFramePreviewContainer').classList.add('d-none');
          
          // Update live preview overlay source
          document.getElementById('previewFrameOverlay').src = data.frame_path;
          
          // Refresh library grid / page reload to load items
          setTimeout(() => location.reload(), 1500);
        } else {
          toast('❌ ' + data.message);
        }
      })
      .catch(() => toast('❌ حدث خطأ أثناء رفع ملف الإطار.'));
    }

    function selectActiveFrame(framePath) {
      const formData = new FormData();
      formData.append('action', 'select_frame');
      formData.append('frame_path', framePath);

      fetch('save_settings.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          toast('✅ ' + data.message);
          
          // Update mock preview frame
          document.getElementById('previewFrameOverlay').src = framePath;
          
          // Update active library UI indicators
          document.querySelectorAll('.frame-library-item').forEach(item => {
            if (item.getAttribute('data-path') === framePath) {
              item.classList.add('active');
              item.querySelector('.btn-lib-select').disabled = true;
              item.querySelector('.btn-lib-delete').disabled = true;
              item.querySelector('.btn-lib-delete').style.opacity = '0.3';
              item.querySelector('.btn-lib-delete').style.cursor = 'not-allowed';
            } else {
              item.classList.remove('active');
              item.querySelector('.btn-lib-select').disabled = false;
              // Default frame has delete disabled
              if (item.getAttribute('data-path') !== 'hayyyaa-frame.svg') {
                item.querySelector('.btn-lib-delete').disabled = false;
                item.querySelector('.btn-lib-delete').style.opacity = '1';
                item.querySelector('.btn-lib-delete').style.cursor = 'pointer';
              }
            }
          });
        } else {
          toast('❌ ' + data.message);
        }
      })
      .catch(() => toast('❌ تعذر إرسال الطلب للخادم.'));
    }

    function deleteFrame(framePath) {
      if (!confirm('هل أنت متأكد من رغبتك في حذف هذا الإطار نهائياً؟')) return;

      const formData = new FormData();
      formData.append('action', 'delete_frame');
      formData.append('frame_path', framePath);

      fetch('save_settings.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          toast('✅ ' + data.message);
          
          // Remove frame card from DOM
          const item = document.querySelector(`.frame-library-item[data-path="${framePath}"]`);
          if (item) item.remove();
        } else {
          toast('❌ ' + data.message);
        }
      })
      .catch(() => toast('❌ حدث خطأ أثناء محاولة حذف الإطار.'));
    }

    function changeCredentials() {
      const form = document.getElementById('credentialsForm');
      const formData = new FormData(form);

      fetch('save_settings.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          toast('✅ ' + data.message);
          document.getElementById('new_password').value = '';
          document.getElementById('current_password').value = '';
          
          // Optionally reload after a successful username change to update form values
          setTimeout(() => location.reload(), 1000);
        } else {
          toast('❌ ' + data.message);
        }
      })
      .catch(() => toast('❌ حدث خطأ أثناء محاولة تحديث بيانات الاعتماد.'));
    }

    // Diagnostics cache reader
    function refreshCacheInfo() {
      const infoText = document.getElementById('cacheInfoText');
      if (infoText) infoText.textContent = 'جاري حساب إحصائيات التخزين...';

      fetch('admin_cache_calc.php')
      .then(res => res.json())
      .then(data => {
        if (infoText) {
          infoText.textContent = `المساحة المستخدمة: ${data.formatted_size} | عدد الصور: ${data.file_count} صورة مشاركة.`;
        }
      })
      .catch(() => {
        if (infoText) infoText.textContent = 'تعذر تحميل إحصائيات التخزين.';
      });
    }

    function clearCache(scope) {
      const msg = scope === 'all' 
        ? 'هل أنت متأكد تماماً من رغبتك في مسح كافة صور المشاركة المولدّة؟ سيؤدي هذا لتعطيل روابط المشاركة السابقة على فيسبوك.'
        : 'هل تريد إزالة الصور القديمة التي مرّ عليها أكثر من 7 أيام لتوفير مساحة التخزين؟';
      
      if (!confirm(msg)) return;

      const formData = new FormData();
      formData.append('action', 'clear_cache');
      formData.append('scope', scope);

      toast('⏳ جاري مسح الذاكرة المؤقتة...');

      fetch('save_settings.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          toast('✅ ' + data.message);
          refreshCacheInfo();
        } else {
          toast('❌ ' + data.message);
        }
      })
      .catch(() => toast('❌ حدث خطأ أثناء تنظيف ذاكرة التخزين.'));
    }

    function toast(msg) {
      const el = document.getElementById('toastMsg');
      el.innerHTML = msg; el.classList.add('show');
      clearTimeout(el._t); el._t = setTimeout(() => el.classList.remove('show'), 3500);
    }
  </script>
</body>

</html>
