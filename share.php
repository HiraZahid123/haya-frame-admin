<?php
$configFile = __DIR__ . '/campaign_config.json';
$config = [];
if (file_exists($configFile)) {
    $config = json_decode(file_get_contents($configFile), true) ?: [];
}

// Fallback values
$metaTitle = $config['meta_title'] ?? 'صيدلية حيا – عراقنا فى كأس العالم';
$metaDesc = $config['meta_description'] ?? 'صورة بروفايل لدعم منتخب العراق في كأس العالم – صيدلية حيا';

$id = $_GET['id'] ?? '';
$imageExists = false;
$imageUrl = '';
$shareUrl = '';

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

if (!empty($id) && preg_match('/^[a-f0-9]{32}$/', $id)) {
    $filePath = __DIR__ . '/uploads/shares/' . $id . '.png';
    if (file_exists($filePath)) {
        $imageExists = true;
        $imageUrl = $protocol . $host . $uri . '/uploads/shares/' . $id . '.png';
        $shareUrl = $protocol . $host . $uri . '/share.php?id=' . $id;
    }
}

// Redirect to home if ID is invalid or image doesn't exist
if (!$imageExists) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($metaTitle) ?></title>
  
  <!-- Open Graph Meta Tags for Facebook -->
  <meta property="og:title" content="<?= htmlspecialchars($metaTitle) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>" />
  <meta property="og:image" content="<?= htmlspecialchars($imageUrl) ?>" />
  <meta property="og:url" content="<?= htmlspecialchars($shareUrl) ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:image:width" content="1000" />
  <meta property="og:image:height" content="1000" />

  <!-- Stylesheets -->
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
      --cream: hsl(30, 25%, 93%);
      --text-main: hsl(150, 40%, 12%);
    }

    body {
      background: #F6EDEA;
      font-family: 'Cairo', sans-serif;
      direction: rtl;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Background patterns */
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
      .bg-pattern-left, .bg-pattern-right {
        display: none;
      }
    }

    /* Navbar */
    .site-navbar {
      background: var(--green-mid);
      padding: 18px 0;
      z-index: 200;
      box-shadow: 0 2px 16px rgba(0, 0, 0, .18);
    }
    .navbar-logo {
      height: 64px;
      object-fit: contain;
      image-rendering: -webkit-optimize-contrast;
    }

    /* Main Card */
    .share-container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 12px;
      position: relative;
      z-index: 10;
    }

    .share-card {
      background: #fff;
      border-radius: 28px;
      box-shadow: 0 8px 48px rgba(0, 0, 0, 0.08);
      padding: 36px;
      max-width: 500px;
      width: 100%;
      text-align: center;
      border: 1px solid rgba(0,0,0,0.03);
    }

    .profile-frame-wrap {
      width: 240px;
      height: 240px;
      border-radius: 50%;
      overflow: hidden;
      margin: 0 auto 24px;
      border: 4px solid var(--green-light);
      box-shadow: 0 8px 24px rgba(1, 86, 69, 0.12);
    }

    .profile-frame-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .share-title {
      font-size: 24px;
      font-weight: 800;
      color: var(--text-main);
      margin-bottom: 12px;
    }

    .share-desc {
      font-size: 14px;
      color: #666;
      line-height: 1.6;
      margin-bottom: 28px;
    }

    .btn-create {
      background: var(--green-mid);
      color: #fff;
      border: none;
      border-radius: 14px;
      padding: 14px 28px;
      font-size: 16px;
      font-weight: 700;
      width: 100%;
      transition: background 0.2s, transform 0.15s;
      box-shadow: 0 4px 18px rgba(1, 86, 69, 0.25);
      text-decoration: none;
      display: inline-block;
    }

    .btn-create:hover {
      background: #004734;
      transform: translateY(-2px);
      color: #fff;
    }

    .btn-create:active {
      transform: translateY(0);
    }

    /* Footer */
    .card-footer-bar {
      background: #E8EEE8;
      margin: 28px -36px -36px -36px;
      border-radius: 0 0 28px 28px;
      padding: 16px 20px;
    }

    .card-footer-item {
      font-size: 12px;
      font-weight: 600;
      color: #015645;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }
  </style>
</head>
<body>

  <!-- Background decorations -->
  <div class="bg-pattern-left"></div>
  <div class="bg-pattern-right"></div>

  <!-- Navbar -->
  <nav class="site-navbar">
    <div class="container text-center">
      <img src="haya-logo-wide-white.png" alt="صيدلية حيا" class="navbar-logo">
    </div>
  </nav>

  <!-- Share Content -->
  <div class="share-container">
    <div class="share-card">
      <div class="profile-frame-wrap">
        <img src="<?= htmlspecialchars($imageUrl) ?>" alt="صورة الملف الشخصي">
      </div>
      <h1 class="share-title">تم تصميم الصورة بنجاح!</h1>
      <p class="share-desc">أنا أدعم منتخب العراق في كأس العالم. انضم إلينا وصمّم صورتك الشخصية بإطار صيدلية حيا المميز لدعم المنتخب الوطني.</p>
      
      <a href="index.php" class="btn-create">
        <i class="fas fa-magic" style="margin-left: 8px;"></i> صمّم صورتك الخاصة الآن
      </a>

      <div class="card-footer-bar">
        <div class="card-footer-item">
          <i class="fas fa-heart"></i>
          <span>صيدلية حيا — شريكك في الصحة والرفاهية</span>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
