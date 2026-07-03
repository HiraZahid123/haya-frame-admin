<?php
$configFile = __DIR__ . '/campaign_config.json';
$config = [];
if (file_exists($configFile)) {
    $config = json_decode(file_get_contents($configFile), true) ?: [];
}

// Load campaign variables with default fallbacks
$metaTitle = $config['meta_title'] ?? 'صيدلية حيا – عراقنا فى كأس العالم';
$metaDesc = $config['meta_description'] ?? 'صورة بروفايل لدعم منتخب العراق في كأس العالم – صيدلية حيا';
$headingMain = $config['heading_main'] ?? '<span class="highlight">عراقنا</span> فى كأس العالم<br>خلّي بروفايلك يشجّع';
$subheading = $config['subheading'] ?? 'قم بإنشاء صورة ملفك الشخصى للمنتخب الوطنى';
$downloadBtnText = $config['download_btn_text'] ?? 'تحميل الصورة';
$downloadBtnSubtext = $config['download_btn_subtext'] ?? 'احفظ صورتك مع إطار الدعم للعراق';
$cardFooterText1 = $config['card_footer_text_1'] ?? 'Show your pride. Support Iraq. Together to victory!';
$cardFooterText2 = $config['card_footer_text_2'] ?? 'Haya Pharmacy — Your Partner for Wellbeing';
$defaultShareMsg = $config['default_share_msg'] ?? '';
$activeFramePath = $config['active_frame_path'] ?? 'hayyyaa-frame.svg';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($metaTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>" />
  
  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="<?= htmlspecialchars($metaTitle) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>" />
  <meta property="og:image" content="<?= htmlspecialchars($activeFramePath) ?>" />
  <meta property="og:type" content="website" />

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

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: #F6EDEA;
      font-family: 'Cairo', 'Segoe UI', Arial, sans-serif;
      direction: rtl;
      position: relative;
      overflow-x: hidden;
    }

    @media (min-width: 992px) {
      body {
        height: 100vh;
        overflow: hidden;
      }
    }

    /* ─── NAVBAR ─── */
    .site-navbar {
      background: var(--green-mid);
      padding: 18px 0;
      position: sticky;
      top: 0;
      z-index: 200;
      box-shadow: 0 2px 16px rgba(0, 0, 0, .18);
      direction: ltr;
    }

    .flag-selector-box {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: hsl(30, 25%, 93%);
      padding: 7px 14px;
      border-radius: 10px;
      cursor: pointer;
      border: none;
      transition: opacity .2s;
    }

    .flag-selector-box:hover {
      opacity: .85;
    }

    .flag-chevron {
      color: #333;
      font-size: 13px;
    }

    .iraq-flag {
      width: 52px;
      height: 34px;
      border-radius: 5px;
      overflow: hidden;
      border: 1px solid #aaa;
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
    }

    .iraq-flag .r {
      flex: 1;
      background: var(--red);
    }

    .iraq-flag .w {
      flex: 1;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .iraq-flag .w span {
      font-size: 6px;
      color: #007a3d;
      font-weight: 700;
      letter-spacing: .3px;
      font-family: serif;
    }

    .iraq-flag .b {
      flex: 1;
      background: #000;
    }

    .navbar-logo {
      height: 64px;
      object-fit: contain;
      display: block;
      image-rendering: -webkit-optimize-contrast;
    }

    /* ─── MAIN SECTION ─── */
    .main-section {
      padding: 0;
    }

    @media (min-width: 992px) {
      .main-section {
        height: calc(100vh - 100px);
        overflow: hidden;
        display: flex;
        flex-direction: column;
      }
    }

    .frame-col {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .frame-wrapper {
      position: relative;
      width: 100%;
      max-width: 310px;
      aspect-ratio: 1;
      margin: 0 auto;
    }

    .photo-bg {
      position: absolute;
      inset: 0;
      border-radius: 50%;
      overflow: hidden;
      z-index: 1;
      background: #dde3ea;
    }

    #previewCanvas {
      width: 100%;
      height: 100%;
      display: block;
      border-radius: 50%;
    }

    .photo-placeholder {
      position: absolute;
      inset: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border-radius: 50%;
      background: linear-gradient(160deg, #e4eaf0 55%, #ccd6e0 100%);
      gap: 0;
      overflow: hidden;
    }

    .dummy-svg {
      width: 100%;
      height: 100%;
      display: block;
      object-fit: cover;
    }

    .upload-hint-label {
      position: absolute;
      bottom: 15%;
      z-index: 2;
      font-size: 11px;
      color: #7a8a97;
      background: rgba(255, 255, 255, .75);
      border-radius: 20px;
      padding: 4px 14px;
    }

    .frame-img-overlay {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 3;
      object-fit: fill;
      opacity: 0;
      transition: opacity .4s ease;
    }

    .frame-img-overlay.frame-active {
      opacity: 1;
    }

    .content-col {
      padding: 0 6px;
    }

    .hero-title {
      font-size: clamp(24px, 3.8vw, 38px);
      font-weight: 900;
      color: var(--text-main);
      line-height: 1.25;
      margin-bottom: 10px;
      font-family: 'Cairo', sans-serif;
    }

    .hero-title .highlight {
      color: var(--green-mid);
    }

    .hero-sub {
      font-size: clamp(12px, 1.8vw, 14px);
      color: #666;
      line-height: 1.6;
      font-family: 'Cairo', sans-serif;
      margin-bottom: 4px;
    }

    .gold-divider {
      width: 100%;
      height: 16px;
      background: url('lineee.png') center/contain no-repeat;
      margin: 8px 0 12px;
      border: none;
    }

    .action-cards {
      display: flex;
      gap: 10px;
      margin-bottom: 12px;
    }

    .action-card {
      flex: 1;
      background: #fff;
      border: 2px solid #e4ddd6;
      border-radius: 14px;
      padding: 12px 8px 10px;
      text-align: center;
      cursor: pointer;
      transition: border-color .2s, box-shadow .2s, transform .15s;
      position: relative;
    }

    .action-card:hover {
      border-color: var(--green-mid);
      box-shadow: 0 6px 20px rgba(0, 92, 62, .13);
      transform: translateY(-3px);
    }

    .icon-circle {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 8px;
      font-size: 18px;
    }

    .icon-circle img {
      width: 26px;
      height: 26px;
      object-fit: contain;
    }

    .ic-green {
      background: #e8f5ee;
      color: var(--green-mid);
    }

    .ic-red {
      background: #fdeaea;
      color: var(--red);
    }

    .card-label {
      font-weight: 700;
      font-size: 13px;
      color: #1a1a1a;
      margin-bottom: 4px;
      font-family: 'Cairo', sans-serif;
    }

    .card-sub {
      font-size: 10px;
      color: #888;
      font-family: 'Cairo', sans-serif;
      line-height: 1.45;
    }

    .btn-download {
      background: var(--green-mid);
      color: #fff;
      border: none;
      border-radius: 14px;
      padding: 12px 20px;
      width: 100%;
      font-size: 16px;
      font-weight: 700;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2px;
      cursor: pointer;
      font-family: 'Cairo', sans-serif;
      transition: background .2s, transform .15s, opacity .2s;
      box-shadow: 0 4px 18px rgba(0, 92, 62, .28);
    }

    .btn-download:hover {
      background: #004734;
      transform: translateY(-2px);
    }

    .btn-download:active {
      transform: translateY(0);
    }

    .btn-download:disabled {
      opacity: .5;
      cursor: not-allowed;
      transform: none;
      background: #999;
      box-shadow: none;
    }

    .btn-download .dl-sub {
      font-size: 12px;
      font-weight: 400;
      opacity: .88;
    }

    .card-footer-bar {
      background: #E8EEE8;
      margin: 16px -36px 0 -36px;
      border-radius: 0 0 28px 28px;
      padding: 11px 36px;
      direction: ltr;
    }

    .card-footer-inner {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0;
    }

    .card-footer-item {
      display: flex;
      align-items: center;
      gap: 7px;
      font-size: 12px;
      font-weight: 600;
      font-family: 'Cairo', sans-serif;
      color: #015645;
      padding: 0 28px;
    }

    .card-footer-item i {
      font-size: 14px;
      opacity: 0.85;
    }

    .card-footer-divider {
      width: 1px;
      height: 20px;
      background: rgba(1, 86, 69, 0.3);
      flex-shrink: 0;
    }

    @media (max-width: 991px) {
      .card-footer-bar {
        margin: 20px -20px -20px -20px;
        padding: 20px;
        border-radius: 0 0 20px 20px;
      }

      .card-footer-item {
        padding: 0 14px;
        font-size: 11px;
      }
    }

    @media (max-width: 480px) {
      .card-footer-inner {
        flex-direction: column;
        gap: 6px;
      }

      .card-footer-divider {
        width: 50px;
        height: 1px;
      }

      .card-footer-item {
        padding: 0 8px;
      }
    }

    /* ─── MODALS ─── */
    .gallery-modal-bg {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      z-index: 1000;
      align-items: center;
      justify-content: center;
    }

    .gallery-modal-bg.active {
      display: flex;
    }

    .gallery-sheet {
      background: #fff;
      border-radius: 24px;
      padding: 28px 36px 36px;
      width: 90%;
      max-width: 480px;
      text-align: center;
      direction: rtl;
      animation: fadeScaleIn .3s ease;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.25);
    }

    @keyframes fadeScaleIn {
      from {
        opacity: 0;
        transform: scale(0.92);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @media (max-width: 767px) {
      .gallery-modal-bg {
        align-items: flex-end;
        justify-content: center;
      }

      .gallery-sheet {
        border-radius: 24px 24px 0 0;
        padding: 14px 24px 36px;
        width: 100%;
        max-width: 100%;
        animation: slideUp .35s ease;
        box-shadow: 0 -8px 40px rgba(0, 0, 0, 0.18);
      }

      @keyframes slideUp {
        from {
          transform: translateY(100%);
        }
        to {
          transform: translateY(0);
        }
      }
    }

    .gallery-sheet-handle {
      width: 42px;
      height: 5px;
      background: #ddd;
      border-radius: 99px;
      margin: 0 auto 20px;
      display: none;
    }

    @media (max-width: 767px) {
      .gallery-sheet-handle {
        display: block;
      }
    }

    .gallery-cam-icon {
      width: 78px;
      height: 78px;
      background: #f2f2f2;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 22px;
    }

    .gallery-cam-icon img {
      width: 40px;
      height: 40px;
      object-fit: contain;
    }

    .gallery-title {
      font-size: 22px;
      font-weight: 800;
      color: #111;
      margin-bottom: 10px;
      font-family: 'Cairo', sans-serif;
    }

    .gallery-sub {
      font-size: 13px;
      color: #888;
      line-height: 1.65;
      margin-bottom: 28px;
      font-family: 'Cairo', sans-serif;
      max-width: 340px;
      margin-left: auto;
      margin-right: auto;
    }

    .gallery-btn-allow {
      width: 100%;
      padding: 15px;
      background: #015645;
      color: #fff;
      border: none;
      border-radius: 14px;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      margin-bottom: 12px;
      font-family: 'Cairo', sans-serif;
      transition: background .2s, transform .15s;
      display: block;
    }

    .gallery-btn-allow:hover {
      background: #013d31;
      transform: translateY(-1px);
    }

    .gallery-btn-cancel {
      width: 100%;
      padding: 15px;
      background: #fff;
      color: #444;
      border: 1.5px solid #e0e0e0;
      border-radius: 14px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      font-family: 'Cairo', sans-serif;
      transition: background .2s;
      display: block;
    }

    .gallery-btn-cancel:hover {
      background: #f7f7f7;
    }

    /* ─── WEBCAM MODAL ─── */
    .cam-ui {
      display: none;
      position: absolute;
      inset: 0;
      z-index: 10;
      background: #F6EDEA;
      flex-direction: column;
      border-radius: 28px;
      overflow-y: auto;
      overflow-x: hidden;
    }

    .cam-ui.active {
      display: flex;
    }

    .hero-card.cam-open {
      min-height: 580px;
    }

    .cam-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 20px 10px;
      direction: rtl;
    }

    .cam-header-title {
      font-family: 'Cairo', sans-serif;
      font-size: 20px;
      font-weight: 800;
      color: #111;
      margin: 0;
    }

    .cam-header-btn {
      font-family: 'Cairo', sans-serif;
      font-size: 15px;
      font-weight: 600;
      color: #015645;
      background: none;
      border: none;
      cursor: pointer;
      padding: 4px 10px;
    }

    .cam-iraq-hint {
      text-align: center;
      color: #015645;
      font-family: 'Cairo', sans-serif;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .cam-viewport-wrap {
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 10px 20px;
      min-height: 280px;
    }

    .cam-circle {
      width: 240px;
      height: 240px;
      border-radius: 50%;
      overflow: hidden;
      position: relative;
      background: #222;
      border: 2.5px dashed #aaa;
      flex-shrink: 0;
    }

    #webcamVideo {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scaleX(-1);
      display: block;
    }

    .cam-face-hint {
      margin-top: 14px;
      font-family: 'Cairo', sans-serif;
      font-size: 13px;
      color: #888;
      text-align: center;
    }

    .cam-bottom {
      background: #1c1c1e;
      padding: 12px 0 20px;
      direction: rtl;
      flex-shrink: 0;
    }

    .cam-modes {
      display: flex;
      justify-content: center;
      gap: 18px;
      margin-bottom: 18px;
    }

    .cam-modes span {
      font-family: 'Cairo', sans-serif;
      font-size: 12px;
      font-weight: 600;
      color: #888;
      cursor: pointer;
      padding: 2px 0;
      transition: color .2s;
    }

    .cam-modes span.active {
      color: #f5c842;
      border-bottom: 2px solid #f5c842;
    }

    .cam-controls {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 32px;
    }

    .cam-thumb {
      width: 50px;
      height: 50px;
      border-radius: 10px;
      background: #444;
      overflow: hidden;
      flex-shrink: 0;
    }

    .cam-capture-btn {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: transparent;
      border: 3px solid rgba(255, 255, 255, 0.85);
      cursor: pointer;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform .12s;
      padding: 0;
    }

    .cam-capture-btn::after {
      content: '';
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background: #fff;
      display: block;
      transition: background .12s;
    }

    .cam-capture-btn:active {
      transform: scale(0.91);
    }

    .cam-capture-btn:active::after {
      background: #d0d0d0;
    }

    .cam-flip-btn {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.18);
      border: 1.5px solid rgba(255, 255, 255, 0.3);
      color: #fff;
      font-size: 22px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: background .2s, transform .2s;
    }

    .cam-flip-btn:active {
      background: rgba(255, 255, 255, 0.32);
      transform: rotate(180deg);
    }

    @media (min-width: 992px) {
      .hero-card.cam-open {
        height: 440px;
        min-height: unset;
        overflow: hidden;
      }
    }

    @media (max-width: 991px) {
      .cam-ui {
        position: fixed !important;
        inset: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        height: 100dvh !important;
        z-index: 1500 !important;
        border-radius: 0 !important;
        background: #F6EDEA !important;
        overflow: hidden !important;
        display: none;
      }

      .cam-ui.active {
        display: flex !important;
      }

      .cam-viewport-wrap {
        flex: 1 !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        min-height: 0 !important;
        padding: 10px 20px !important;
      }

      .cam-circle {
        width: min(240px, 45vh, 70vw) !important;
        height: min(240px, 45vh, 70vw) !important;
      }
    }

    /* ─── PHOTO PICKER MODAL ─── */
    .photo-picker-bg {
      display: none;
      position: fixed;
      inset: 0;
      background: #F6EDEA;
      z-index: 1100;
      flex-direction: column;
    }

    .photo-picker-bg.active {
      display: flex;
    }

    .photo-picker-inner {
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      max-width: 100%;
    }

    .photo-picker-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 24px 14px;
      direction: rtl;
      flex-shrink: 0;
      border-bottom: 1px solid rgba(0, 0, 0, 0.07);
      background: #F6EDEA;
    }

    .photo-picker-header h2 {
      font-family: 'Cairo', sans-serif;
      font-size: 20px;
      font-weight: 800;
      color: #111;
      margin: 0;
    }

    .pp-btn-text {
      font-family: 'Cairo', sans-serif;
      font-size: 15px;
      font-weight: 600;
      color: #111;
      background: none;
      border: none;
      cursor: pointer;
      padding: 6px 10px;
      border-radius: 8px;
    }

    .pp-btn-text:hover {
      background: rgba(0, 0, 0, 0.06);
    }

    .photo-picker-grid {
      flex: 1;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 3px;
      padding: 3px;
      overflow-y: auto;
      align-content: start;
    }

    .pp-photo-item {
      position: relative;
      aspect-ratio: 1;
      cursor: pointer;
      overflow: hidden;
      border-radius: 4px;
    }

    .pp-photo-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: opacity .2s;
    }

    .pp-photo-item.selected img {
      opacity: 0.82;
    }

    .pp-checkmark {
      display: none;
      position: absolute;
      top: 8px;
      left: 8px;
      width: 26px;
      height: 26px;
      background: #015645;
      border-radius: 50%;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 13px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    .pp-photo-item.selected .pp-checkmark {
      display: flex;
    }

    .photo-picker-footer {
      padding: 12px 16px 24px;
      flex-shrink: 0;
      background: #F6EDEA;
      border-top: 1px solid rgba(0, 0, 0, 0.07);
    }

    .pp-use-btn {
      width: 100%;
      padding: 15px;
      background: #015645;
      color: #fff;
      border: none;
      border-radius: 14px;
      font-size: 17px;
      font-weight: 700;
      font-family: 'Cairo', sans-serif;
      cursor: pointer;
      opacity: 0.4;
      transition: opacity .2s, background .2s;
      pointer-events: none;
    }

    .pp-use-btn.ready {
      opacity: 1;
      pointer-events: auto;
    }

    .pp-use-btn.ready:hover {
      background: #013d31;
    }

    @media (min-width: 768px) {
      .photo-picker-bg {
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
      }

      .photo-picker-inner {
        width: 92%;
        max-width: 860px;
        height: 88vh;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.3);
        animation: fadeScaleIn .3s ease;
      }
    }

    /* ─── RESULT SCREEN ─── */
    .result-screen {
      display: none;
      position: fixed;
      inset: 0;
      background: #F6EDEA;
      z-index: 150;
      overflow-y: auto;
      padding-top: 100px;
    }

    .result-screen.active {
      display: block;
    }

    .result-screen>.container {
      padding-top: 20px;
      padding-bottom: 24px;
    }

    @media (max-width: 991px) {
      .result-screen {
        padding-top: 90px;
      }
    }

    .result-frame-wrapper {
      width: 360px;
      height: 360px;
      position: relative;
      margin: 0 auto;
      flex-shrink: 0;
      border-radius: 50% !important;
      overflow: hidden !important;
      transform: translateZ(0) !important;
    }

    .result-frame-wrapper .photo-bg {
      position: absolute !important;
      inset: 0 !important;
      z-index: 1 !important;
      background: transparent !important;
      border-radius: 0 !important;
      overflow: visible !important;
    }

    .result-frame-wrapper .photo-bg canvas {
      width: 100% !important;
      height: 100% !important;
      display: block !important;
    }

    .result-frame-wrapper .frame-img-overlay {
      display: none !important;
    }

    .result-btns-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-top: 12px;
    }

    .result-btn-download {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      background: #015645;
      color: #fff;
      border: none;
      border-radius: 14px;
      padding: 15px 20px;
      font-family: 'Cairo', sans-serif;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: background .2s;
      box-shadow: 0 4px 14px rgba(1, 86, 69, 0.2);
    }

    .result-btn-download:hover {
      background: #013d31;
    }

    .result-btn-share-fb {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      background: #1877f2;
      color: #fff;
      border: none;
      border-radius: 14px;
      padding: 15px 20px;
      font-family: 'Cairo', sans-serif;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: background .2s;
      box-shadow: 0 4px 14px rgba(24, 119, 242, 0.2);
    }

    .result-btn-share-fb:hover {
      background: #145dbf;
    }

    .result-btn-outline {
      grid-column: span 2;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      background: #fff;
      color: #015645;
      border: 2px solid #015645;
      border-radius: 14px;
      padding: 15px 20px;
      font-family: 'Cairo', sans-serif;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: background .2s, color .2s;
    }

    .result-btn-outline:hover {
      background: #015645;
      color: #fff;
    }

    @media (max-width: 991px) {
      .result-btns-row {
        grid-template-columns: 1fr;
      }
      .result-btn-outline {
        grid-column: span 1;
      }
      #resultScreen .hg-frame {
        order: -1;
      }
      #resultScreen .hg-title {
        text-align: center;
      }
      .result-frame-wrapper {
        width: 250px;
        height: 250px;
      }
    }

    /* ─── TOAST ─── */
    #toastBox {
      position: fixed;
      bottom: 22px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 9999;
      pointer-events: none;
    }

    #toastMsg {
      background: #1a1a1a;
      color: #fff;
      border-radius: 30px;
      padding: 10px 22px;
      font-size: 14px;
      font-weight: 600;
      box-shadow: 0 4px 20px rgba(0, 0, 0, .3);
      opacity: 0;
      transition: opacity .3s;
      white-space: nowrap;
      font-family: 'Cairo', sans-serif;
    }

    #toastMsg.show {
      opacity: 1;
    }

    #fileInput,
    #exportCanvas {
      display: none;
    }

    /* ─── BACKGROUND LAYOUT PATTERNS ─── */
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

    .hero-card {
      background: #F6EDEA;
      border-radius: 28px;
      box-shadow: 0 8px 48px rgba(0, 0, 0, 0.10);
      padding: 22px 36px 0 36px;
      position: relative;
      overflow: hidden;
      z-index: 2;
      max-width: 920px;
      margin: 18px auto;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 55% 45%;
      grid-template-areas:
        "title frame"
        "actions frame";
      gap: 6px 28px;
      align-items: start;
    }

    .hg-title {
      grid-area: title;
    }

    .hg-frame {
      grid-area: frame;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .hg-actions {
      grid-area: actions;
    }

    .title-arrow {
      width: 26px;
      height: auto;
      vertical-align: middle;
      margin: 0 6px;
      display: inline;
    }

    .frame-wrapper {
      position: relative !important;
      width: 270px !important;
      height: 270px !important;
      max-width: unset !important;
      margin: 0 auto !important;
      border-radius: 50% !important;
      overflow: hidden !important;
      transform: translateZ(0) !important;
    }

    @media (max-width: 991px) {
      .bg-pattern-left,
      .bg-pattern-right {
        display: none;
      }

      .hero-grid {
        grid-template-columns: 1fr;
        grid-template-areas:
          "title"
          "frame"
          "actions";
        gap: 20px;
      }

      .hg-title {
        text-align: center;
      }

      .gold-divider {
        margin: 10px auto 16px;
      }

      .hero-title {
        justify-content: center;
        font-size: 26px;
      }

      .hero-sub {
        text-align: center;
      }

      .frame-wrapper {
        width: 260px !important;
        height: 260px !important;
      }

      .hero-card {
        padding: 20px;
        margin: 16px;
        border-radius: 20px;
      }
    }

    /* ─── FACEBOOK STORY GUIDE MODAL ─── */
    .story-guide-modal {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      z-index: 2000;
      align-items: center;
      justify-content: center;
      direction: rtl;
    }

    .story-guide-modal.active {
      display: flex;
    }

    .story-guide-content {
      background: #fff;
      border-radius: 24px;
      padding: 30px;
      max-width: 480px;
      width: 92%;
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
      text-align: right;
      animation: fadeScaleIn 0.3s ease;
    }

    .sg-title {
      font-size: 22px;
      font-weight: 800;
      color: var(--green-mid);
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .sg-step {
      margin-bottom: 18px;
      position: relative;
      padding-right: 32px;
    }

    .sg-step-num {
      position: absolute;
      right: 0;
      top: 2px;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: var(--green-mid);
      color: #fff;
      font-weight: bold;
      font-size: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .sg-step-title {
      font-weight: 700;
      font-size: 14px;
      color: #111;
      margin-bottom: 4px;
    }

    .sg-step-desc {
      font-size: 12px;
      color: #666;
      line-height: 1.5;
    }

    .sg-text-box {
      background: #f8f9fa;
      border: 1px dashed #ccc;
      border-radius: 10px;
      padding: 10px;
      font-size: 12px;
      color: #333;
      margin-top: 8px;
      word-break: break-word;
      position: relative;
    }

    .btn-copy-sg {
      position: absolute;
      left: 8px;
      bottom: 8px;
      background: var(--green-mid);
      color: #fff;
      border: none;
      border-radius: 6px;
      padding: 3px 8px;
      font-size: 10px;
      font-weight: bold;
      cursor: pointer;
    }

    .btn-sg-action {
      background: var(--green-mid);
      color: #fff;
      border: none;
      border-radius: 12px;
      padding: 12px 20px;
      width: 100%;
      font-weight: 700;
      font-size: 15px;
      margin-top: 15px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
    }

    .btn-sg-action:hover {
      background: #004734;
      color: #fff;
    }

    .sg-close {
      background: none;
      border: 1.5px solid #ddd;
      border-radius: 12px;
      padding: 10px 20px;
      width: 100%;
      font-weight: 600;
      font-size: 14px;
      color: #555;
      margin-top: 10px;
      cursor: pointer;
    }

    .sg-close:hover {
      background: #f5f5f5;
    }
  </style>
</head>

<body>

  <!-- Background patterns -->
  <div class="bg-pattern-left"></div>
  <div class="bg-pattern-right"></div>

  <!-- ════════════════════ NAVBAR ════════════════════ -->
  <nav class="site-navbar">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between">
        <div class="flag-selector-box">
          <i class="fas fa-chevron-down flag-chevron"></i>
          <div class="iraq-flag">
            <div class="r"></div>
            <div class="w"><span>الله أكبر</span></div>
            <div class="b"></div>
          </div>
        </div>
        <div>
          <img src="haya-logo-wide-white.png" alt="صيدلية حيا" class="navbar-logo">
        </div>
      </div>
    </div>
  </nav>

  <!-- ════════════════════ MAIN SECTION ════════════════════ -->
  <main class="main-section">
    <div class="container" style="position:relative; z-index:1;">
      <div class="hero-card">

        <div class="hero-grid">

          <!-- Title Area -->
          <div class="hg-title">
            <h1 class="hero-title">
              <img src="arrow-r.svg" class="title-arrow" alt="">
              <?= $headingMain ?>
              <img src="arrow-l.svg" class="title-arrow" alt="">
            </h1>
            <p class="hero-sub"><?= htmlspecialchars($subheading) ?></p>
            <div class="gold-divider"></div>
          </div>

          <!-- Frame Preview Area -->
          <div class="hg-frame">
            <div class="frame-wrapper" id="frameWrapper">
              <div class="photo-bg" id="photoBg">
                <canvas id="previewCanvas"></canvas>
                <div class="photo-placeholder" id="placeholder" onclick="document.getElementById('fileInput').click()">
                  <img src="dummy.png" alt="dummy" class="dummy-svg" style="object-fit:cover;width:100%;height:100%;border-radius:50%;">
                </div>
              </div>
              <img id="framePng" class="frame-img-overlay frame-active" src="<?= htmlspecialchars($activeFramePath) ?>" crossorigin="anonymous"
                alt="إطار حيا" onload="pngLoaded=true;"
                onerror="pngLoaded=false; console.warn('Frame not found.');" />
            </div>
          </div>

          <!-- Actions -->
          <div class="hg-actions">
            <div class="action-cards">
              <div class="action-card" onclick="openGalleryModal()">
                <div class="icon-circle ic-green">
                  <img src="d.png" alt="upload">
                </div>
                <div class="card-label">تحميل الصورة</div>
                <div class="card-sub">قم بتحميل الصورة من الجهاز</div>
              </div>

              <div class="action-card" onclick="openCameraModal()">
                <div class="icon-circle ic-red">
                  <img src="camera.png" alt="camera">
                </div>
                <div class="card-label">التقاط صورة</div>
                <div class="card-sub">استخدم الكاميرا للالتقاط</div>
              </div>
            </div>

            <button class="btn-download" id="downloadBtn" onclick="downloadAndShare()" disabled>
              <span>
                <img src="down.png" alt="" style="width:22px;height:22px;object-fit:contain;margin-left:8px;vertical-align:middle;">
                <?= htmlspecialchars($downloadBtnText) ?>
              </span>
              <span class="dl-sub" id="downloadBtnSub"><?= htmlspecialchars($downloadBtnSubtext) ?></span>
            </button>
          </div>

        </div>

        <!-- Footer inside card -->
        <div class="card-footer-bar">
          <div class="card-footer-inner">
            <div class="card-footer-item">
              <i class="fas fa-shield-alt"></i>
              <span><?= htmlspecialchars($cardFooterText1) ?></span>
            </div>
            <div class="card-footer-divider"></div>
            <div class="card-footer-item">
              <i class="fas fa-heart"></i>
              <span><?= htmlspecialchars($cardFooterText2) ?></span>
            </div>
          </div>
        </div>

        <!-- Webcam UI Component -->
        <div class="cam-ui" id="webcamModal">
          <div class="cam-header">
            <button class="cam-header-btn" onclick="closeWebcam()">يلغي</button>
            <h2 class="cam-header-title">التقط صورة</h2>
            <button class="cam-header-btn" onclick="flipCamera()" id="camFacingBtn">أمام</button>
          </div>
          <p class="cam-iraq-hint">✓ معاينة الإطار نشطة</p>
          <div class="cam-viewport-wrap">
            <div class="cam-circle" id="camCircle">
              <video id="webcamVideo" autoplay playsinline muted></video>
            </div>
            <p class="cam-face-hint">قم بمحاذاة وجهك هنا</p>
          </div>
          <div class="cam-bottom">
            <div class="cam-modes">
              <span>تلقائي</span>
              <span>صورة</span>
              <span class="active">PHOTO</span>
              <span>PORTRAIT</span>
              <span>فيديو</span>
            </div>
            <div class="cam-controls">
              <div class="cam-thumb" id="camThumb"></div>
              <button class="cam-capture-btn" onclick="captureWebcam()"></button>
              <button class="cam-flip-btn" onclick="flipCamera()">
                <i class="fas fa-sync-alt"></i>
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>

  <!-- ════════════════════ RESULT SCREEN ════════════════════ -->
  <div class="result-screen" id="resultScreen">
    <div class="container" style="position:relative;z-index:1;">
      <div class="hero-card">
        <div class="hero-grid">

          <div class="hg-title result-right-col">
            <h1 class="hero-title">
              <img src="arrow-r.svg" class="title-arrow" alt="">
              الإطار الخاص بك جاهز!
              <img src="arrow-l.svg" class="title-arrow" alt="">
            </h1>
            <p class="hero-sub">قم بتحميل الصورة أو مشاركتها مباشرة لدعم المنتخب</p>
            <div class="gold-divider"></div>
          </div>

          <div class="hg-frame">
            <div class="result-frame-wrapper" id="resultFrameWrapper">
              <div class="photo-bg">
                <canvas id="resultCanvas"></canvas>
              </div>
              <img class="frame-img-overlay frame-active" src="<?= htmlspecialchars($activeFramePath) ?>" alt="frame">
            </div>
          </div>

          <div class="hg-actions">
            <div class="result-btns-row">
              <button class="result-btn-download" onclick="downloadResultPhoto()">
                <i class="fas fa-arrow-down" style="margin-left:8px;"></i> تنزيل الصورة
              </button>
              <button class="result-btn-share-fb" id="shareFbBtn" onclick="shareToFacebook()">
                <i class="fab fa-facebook-square" style="margin-left:8px;"></i> مشاركة على فيسبوك
              </button>
              <button class="result-btn-outline" onclick="tryAnotherPhoto()">
                <i class="fas fa-sync-alt" style="margin-left:8px;"></i> حاول صورة أخرى
              </button>
            </div>
          </div>

        </div>

        <div class="card-footer-bar">
          <div class="card-footer-inner">
            <div class="card-footer-item">
              <i class="fas fa-shield-alt"></i>
              <span><?= htmlspecialchars($cardFooterText1) ?></span>
            </div>
            <div class="card-footer-divider"></div>
            <div class="card-footer-item">
              <i class="fas fa-heart"></i>
              <span><?= htmlspecialchars($cardFooterText2) ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════ PHOTO PICKER MODAL ════════════════════ -->
  <div class="photo-picker-bg" id="photoPickerModal">
    <div class="photo-picker-inner">
      <div class="photo-picker-header">
        <button class="pp-btn-text" onclick="closePhotoPicker()">يلغي</button>
        <h2>اختر صورة</h2>
        <button class="pp-btn-text" onclick="useSelectedPhoto()">يختار</button>
      </div>
      <div class="photo-picker-grid" id="photoGrid"></div>
      <div class="photo-picker-footer">
        <button class="pp-use-btn" id="ppUseBtn" onclick="useSelectedPhoto()">أستخدم هذه الصورة</button>
      </div>
    </div>
  </div>
  <input type="file" id="multiFileInput" accept="image/*" multiple style="display:none">

  <!-- ════════════════════ GALLERY PERMISSION MODAL ════════════════════ -->
  <div class="gallery-modal-bg" id="galleryModal" onclick="closeGalleryModal(event)">
    <div class="gallery-sheet">
      <div class="gallery-sheet-handle"></div>
      <div class="gallery-cam-icon">
        <img src="camera.png" alt="camera" style="width:38px;height:38px;object-fit:contain;">
      </div>
      <h2 class="gallery-title">الوصول إلى الصور الخاصة بك</h2>
      <p class="gallery-sub">نحتاج إلى الوصول إلى معرض الصور الخاص بك لاختيار صورة لملفك الشخصي.</p>
      <button class="gallery-btn-allow" onclick="allowGallery()">السماح بالوصول إلى المعرض</button>
      <button class="gallery-btn-cancel" onclick="closeGalleryModal()">ليس الآن</button>
    </div>
  </div>

  <!-- ════════════════════ CAMERA PERMISSION MODAL ════════════════════ -->
  <div class="gallery-modal-bg" id="cameraModal" onclick="closeCameraModal(event)">
    <div class="gallery-sheet">
      <div class="gallery-sheet-handle"></div>
      <div class="gallery-cam-icon" style="background:#f0f0f0;">
        <img src="mo.png" alt="camera" style="width:44px;height:44px;object-fit:contain;">
      </div>
      <h2 class="gallery-title">السماح بالوصول إلى الكاميرا</h2>
      <p class="gallery-sub">نحتاج إلى الوصول إلى الكاميرا لالتقاط صورة شخصية مباشرة وتطبيق الإطار.</p>
      <button class="gallery-btn-allow" onclick="allowCamera()">السماح بالكاميرا</button>
      <button class="gallery-btn-cancel" onclick="closeCameraModal()">لا تسمح</button>
    </div>
  </div>

  <!-- ════════════════════ FACEBOOK STORIES INSTRUCTION MODAL ════════════════════ -->
  <div class="story-guide-modal" id="storyGuideModal">
    <div class="story-guide-content">
      <div class="sg-title">
        <i class="fab fa-facebook-square text-primary"></i>
        <span>كيفية النشر على قصتك (Story)</span>
      </div>
      
      <div class="sg-step">
        <div class="sg-step-num">1</div>
        <div class="sg-step-title">تم تحميل صورتك</div>
        <div class="sg-step-desc">لقد قمنا بحفظ صورتك المؤطرة في المعرض. (إذا لم يتم تحميلها تلقائياً، يرجى الضغط على زر "تنزيل الصورة").</div>
      </div>

      <div class="sg-step">
        <div class="sg-step-num">2</div>
        <div class="sg-step-title">انسخ النص الداعم</div>
        <div class="sg-step-desc">
          انسخ النص والهاشتاجات التالية لتضعها مع القصة أو المنشور:
          <div class="sg-text-box">
            <span id="sgShareText"></span>
            <button class="btn-copy-sg" onclick="copySgText()">نسخ</button>
          </div>
        </div>
      </div>

      <div class="sg-step">
        <div class="sg-step-num">3</div>
        <div class="sg-step-title">افتح فيسبوك وانشر</div>
        <div class="sg-step-desc">افتح تطبيق فيسبوك، اضغط على "إنشاء قصة"، اختر صورتك، ثم ضع النص والرابط الداعم!</div>
      </div>

      <a href="fb://" class="btn-sg-action">
        <i class="fab fa-facebook"></i> افتح تطبيق فيسبوك الآن
      </a>
      <button class="sg-close" onclick="closeStoryGuide()">إغلاق المساعد</button>
    </div>
  </div>

  <!-- Hidden elements -->
  <input type="file" id="fileInput" accept="image/*" />
  <canvas id="exportCanvas"></canvas>
  <div id="toastBox">
    <div id="toastMsg"></div>
  </div>

  <!-- ════════════════════ JS ════════════════════ -->
  <script>
    /* Dynamic configurations from PHP */
    const ACTIVE_FRAME = <?= json_encode($activeFramePath) ?>;
    const DEFAULT_SHARE_MSG = <?= json_encode($defaultShareMsg) ?>;
    const META_TITLE = <?= json_encode($metaTitle) ?>;

    /* DOM elements */
    const canvas = document.getElementById('previewCanvas');
    const ctx = canvas.getContext('2d');
    const placeholder = document.getElementById('placeholder');
    const fileInput = document.getElementById('fileInput');
    const webcamModal = document.getElementById('webcamModal');
    const webcamVideo = document.getElementById('webcamVideo');
    const framePng = document.getElementById('framePng');
    const downloadBtn = document.getElementById('downloadBtn');

    let userImage = null;
    let camStream = null;
    let pngLoaded = false;
    let lastInputMethod = 'gallery'; // 'camera' or 'gallery'
    let lastDataUrl = null;

    function isIOS() {
      return /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
    }

    async function downloadImageBlob(blob, filename) {
      if (isIOS()) {
        const file = new File([blob], filename, { type: 'image/png' });
        if (navigator.share && navigator.canShare && navigator.canShare({ files: [file] })) {
          try {
            await navigator.share({ files: [file], title: META_TITLE });
            toast('اختر "حفظ الصورة" لحفظها في معرض الصور 📸');
          } catch (e) {
            if (e.name !== 'AbortError') {
              toast('💡 افتح تطبيق الملفات واحفظ الصورة يدوياً');
            }
          }
        } else {
          const url = URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = url; a.download = filename;
          document.body.appendChild(a); a.click(); document.body.removeChild(a);
          setTimeout(() => URL.revokeObjectURL(url), 1000);
          toast('💡 الصورة تُحفظ في الملفات على iPhone — افتح الملفات واحفظها في الصور');
        }
      } else {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = filename;
        document.body.appendChild(a); a.click(); document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 2000);
        toast('⬇️ تم التحميل في الصور بنجاح!');
      }
    }

    function resizeCanvas() {
      const size = 300;
      canvas.width = size; canvas.height = size;
      if (userImage) renderPhoto();
    }
    window.addEventListener('resize', resizeCanvas);
    window.addEventListener('load', resizeCanvas);

    function renderPhoto() {
      const S = canvas.width;
      ctx.clearRect(0, 0, S, S);
      const iw = userImage.naturalWidth || userImage.width || 640;
      const ih = userImage.naturalHeight || userImage.height || 480;
      const sc = Math.max(S / iw, S / ih);
      const dw = iw * sc, dh = ih * sc;
      ctx.drawImage(userImage, (S - dw) / 2, (S - dh) / 2, dw, dh);
    }

    function showImage(src) {
      const img = new Image();
      img.onload = () => {
        userImage = img;
        placeholder.style.display = 'none';
        resizeCanvas();
        framePng.classList.remove('frame-active');
        updateDownloadBtn();
        lastDataUrl = null;
        toast('✅ تم تحميل الصورة! اضغط "تنزيل الصورة" أو "مشاركة".');
      };
      img.onerror = () => toast('❌ تعذر تحميل الصورة.');
      img.src = src;
    }

    function updateDownloadBtn() {
      const sub = document.getElementById('downloadBtnSub');
      if (!userImage) {
        downloadBtn.disabled = true;
        sub.textContent = 'ارفع صورة أولاً للتحميل';
      } else {
        downloadBtn.disabled = false;
        sub.textContent = <?= json_encode($downloadBtnSubtext) ?>;
      }
    }

    /* File upload */
    fileInput.addEventListener('change', function () {
      const file = this.files[0]; if (!file) return;
      lastInputMethod = 'gallery';
      const reader = new FileReader();
      reader.onload = e => showImage(e.target.result);
      reader.readAsDataURL(file);
      this.value = '';
    });

    /* Gallery Modals */
    function openGalleryModal() {
      document.getElementById('galleryModal').classList.add('active');
    }
    function closeGalleryModal(e) {
      if (!e || e.target === document.getElementById('galleryModal') || e.target.classList.contains('gallery-btn-cancel')) {
        document.getElementById('galleryModal').classList.remove('active');
      }
    }
    function allowGallery() {
      document.getElementById('galleryModal').classList.remove('active');
      document.getElementById('multiFileInput').click();
    }

    /* Photo Picker */
    let selectedPhotoSrc = null;

    document.getElementById('multiFileInput').addEventListener('change', function () {
      const files = Array.from(this.files);
      if (!files.length) return;
      const grid = document.getElementById('photoGrid');
      grid.innerHTML = '';
      selectedPhotoSrc = null;
      document.getElementById('ppUseBtn').classList.remove('ready');

      files.forEach(file => {
        const reader = new FileReader();
        reader.onload = function (e) {
          const item = document.createElement('div');
          item.className = 'pp-photo-item';
          item.innerHTML = `
            <img src="${e.target.result}" alt="">
            <div class="pp-checkmark"><i class="fas fa-check"></i></div>
          `;
          item.addEventListener('click', function () {
            document.querySelectorAll('.pp-photo-item').forEach(el => el.classList.remove('selected'));
            item.classList.add('selected');
            selectedPhotoSrc = e.target.result;
            document.getElementById('ppUseBtn').classList.add('ready');
          });
          grid.appendChild(item);
        };
        reader.readAsDataURL(file);
      });

      document.getElementById('photoPickerModal').classList.add('active');
      this.value = '';
    });

    function closePhotoPicker() {
      document.getElementById('photoPickerModal').classList.remove('active');
      document.getElementById('photoGrid').innerHTML = '';
      selectedPhotoSrc = null;
    }

    function useSelectedPhoto() {
      if (!selectedPhotoSrc) return;
      const src = selectedPhotoSrc;
      closePhotoPicker();
      const img = new Image();
      img.onload = () => {
        userImage = img;
        placeholder.style.display = 'none';
        resizeCanvas();
        framePng.classList.add('frame-active');
        updateDownloadBtn();
        lastDataUrl = null;
        showResultScreen();
      };
      img.onerror = () => toast('❌ تعذر تحميل الصورة.');
      img.src = src;
    }

    /* Result Screen Rendering */
    function renderResultCanvas(size) {
      const rc = document.getElementById('resultCanvas');
      rc.width = size; rc.height = size;
      const ctx = rc.getContext('2d');
      ctx.clearRect(0, 0, size, size);

      ctx.save();
      ctx.beginPath();
      ctx.arc(size / 2, size / 2, size / 2, 0, Math.PI * 2);
      ctx.clip();

      const iw = userImage.naturalWidth || 640;
      const ih = userImage.naturalHeight || 480;
      const sc = Math.max(size / iw, size / ih);
      const dw = iw * sc, dh = ih * sc;
      ctx.drawImage(userImage, (size - dw) / 2, (size - dh) / 2, dw, dh);

      const fi = new Image();
      fi.crossOrigin = 'anonymous';
      fi.onload = () => {
        ctx.drawImage(fi, 0, 0, size, size);
        ctx.restore();
      };
      fi.onerror = () => { ctx.restore(); };
      fi.src = ACTIVE_FRAME;
    }

    function showResultScreen() {
      const rs = document.getElementById('resultScreen');
      rs.classList.add('active');
      rs.scrollTop = 0;

      const retakeBtn = rs.querySelector('.result-btn-outline');
      if (retakeBtn) {
        if (lastInputMethod === 'camera') {
          retakeBtn.innerHTML = '<i class="fas fa-camera" style="margin-left:8px;"></i> إعادة التقاط';
        } else {
          retakeBtn.innerHTML = '<i class="fas fa-sync-alt" style="margin-left:8px;"></i> تغيير الصورة';
        }
      }

      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          const wrapper = document.getElementById('resultFrameWrapper');
          const size = wrapper.offsetWidth || 360;
          renderResultCanvas(size);
        });
      });
    }

    function tryAnotherPhoto() {
      document.getElementById('resultScreen').classList.remove('active');
      if (lastInputMethod === 'camera') {
        openCameraModal();
      } else {
        openGalleryModal();
      }
    }

    async function downloadResultPhoto() {
      if (!userImage) return;
      toast('⏳ جاري تجهيز صورتك…');
      const SIZE = 1000;
      const exp = document.createElement('canvas');
      exp.width = SIZE; exp.height = SIZE;
      const ec = exp.getContext('2d');

      ec.save();
      ec.beginPath();
      ec.arc(SIZE / 2, SIZE / 2, SIZE / 2, 0, Math.PI * 2);
      ec.clip();

      const iw = userImage.naturalWidth || 640;
      const ih = userImage.naturalHeight || 480;
      const sc = Math.max(SIZE / iw, SIZE / ih);
      const dw = iw * sc, dh = ih * sc;
      ec.drawImage(userImage, (SIZE - dw) / 2, (SIZE - dh) / 2, dw, dh);

      const fi = new Image();
      fi.crossOrigin = 'anonymous';
      fi.onload = () => {
        ec.drawImage(fi, 0, 0, SIZE, SIZE);
        ec.restore();
        exp.toBlob(blob => downloadImageBlob(blob, 'haya-frame-photo.png'), 'image/png');
      };
      fi.onerror = () => {
        ec.restore();
        exp.toBlob(blob => downloadImageBlob(blob, 'haya-frame-photo.png'), 'image/png');
      };
      fi.src = ACTIVE_FRAME;
    }

    /* ════════════════ FACEBOOK SHARER FLOW ════════════════ */
    async function shareToFacebook() {
      if (!userImage) {
        toast('📸 الرجاء اختيار صورة أولاً.');
        return;
      }

      toast('⏳ جاري تجهيز صورتك للمشاركة...');
      
      try {
        // Generate high resolution framed image
        const exportDataUrl = await buildExportDataUrl();
        
        // Upload the generated image to server
        const response = await fetch('save_image.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ image: exportDataUrl })
        });
        
        const data = await response.json();
        
        if (data.success) {
          const shareUrl = data.share_url;
          const imageUrl = data.image_url;
          
          // Open Facebook sharer dialog in a new window
          const fbShareLink = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(shareUrl);
          window.open(fbShareLink, '_blank', 'width=600,height=400');
          
          // Show Facebook Story instruction helper modal
          openStoryGuide(shareUrl);
        } else {
          toast('❌ فشل تحضير الصورة للمشاركة: ' + data.message);
        }
      } catch (err) {
        toast('❌ حدث خطأ أثناء تجهيز الصورة للمشاركة.');
      }
    }

    function buildExportDataUrl() {
      return new Promise((resolve, reject) => {
        const SIZE = 1000;
        const exp = document.getElementById('exportCanvas');
        exp.width = SIZE; exp.height = SIZE;
        const ec = exp.getContext('2d');

        ec.save();
        ec.beginPath();
        ec.arc(SIZE / 2, SIZE / 2, SIZE / 2, 0, Math.PI * 2);
        ec.clip();

        const iw = userImage.naturalWidth || 640;
        const ih = userImage.naturalHeight || 480;
        const sc = Math.max(SIZE / iw, SIZE / ih);
        const dw = iw * sc, dh = ih * sc;
        ec.drawImage(userImage, (SIZE - dw) / 2, (SIZE - dh) / 2, dw, dh);

        const fi = new Image();
        fi.crossOrigin = 'anonymous';
        fi.onload = () => {
          ec.drawImage(fi, 0, 0, SIZE, SIZE);
          ec.restore();
          resolve(exp.toDataURL('image/png'));
        };
        fi.onerror = () => {
          ec.restore();
          resolve(exp.toDataURL('image/png'));
        };
        fi.src = ACTIVE_FRAME + '?v=' + Date.now();
      });
    }

    /* Facebook Stories Guide */
    function openStoryGuide(shareUrl) {
      const fullMsg = DEFAULT_SHARE_MSG.replace('[URL]', shareUrl);
      document.getElementById('sgShareText').textContent = fullMsg;
      document.getElementById('storyGuideModal').classList.add('active');
      
      // Auto-trigger a download of the framed image so it is in the gallery
      downloadResultPhoto();
    }

    function closeStoryGuide() {
      document.getElementById('storyGuideModal').classList.remove('active');
    }

    function copySgText() {
      const text = document.getElementById('sgShareText').textContent;
      navigator.clipboard.writeText(text).then(() => {
        toast('📋 تم نسخ النص والهاشتاجات إلى الحافظة!');
      }).catch(() => {
        toast('❌ فشل النسخ، يرجى نسخه يدوياً.');
      });
    }

    /* Native Share download helper link (legacy code integration) */
    async function downloadAndShare() {
      await downloadResultPhoto();
    }

    /* Camera Modal Permissions */
    function openCameraModal() {
      document.getElementById('cameraModal').classList.add('active');
    }
    function closeCameraModal(e) {
      if (!e || e.target === document.getElementById('cameraModal') || e.target.classList.contains('gallery-btn-cancel')) {
        document.getElementById('cameraModal').classList.remove('active');
      }
    }
    function allowCamera() {
      document.getElementById('cameraModal').classList.remove('active');
      openWebcam();
    }

    /* Webcam controls */
    let currentFacing = 'user';

    async function openWebcam() {
      currentFacing = 'user';
      document.getElementById('camFacingBtn').textContent = 'أمام';
      await startCamera();
      webcamModal.classList.add('active');
      document.querySelector('.hero-card').classList.add('cam-open');
      const isMobile = window.innerWidth <= 991;
      if (isMobile) {
        document.body.style.overflow = 'hidden';
        document.body.style.height = '100vh';
      } else {
        document.body.style.overflow = 'auto';
        document.body.style.height = 'auto';
      }
    }

    async function startCamera() {
      if (camStream) { camStream.getTracks().forEach(t => t.stop()); camStream = null; }
      try {
        camStream = await navigator.mediaDevices.getUserMedia({
          video: { facingMode: currentFacing, width: { ideal: 720 }, height: { ideal: 720 } },
          audio: false
        });
        webcamVideo.srcObject = camStream;
      } catch (err) {
        toast('⚠️ تم رفض الوصول إلى الكاميرا أو غير متاحة.');
        webcamModal.classList.remove('active');
      }
    }

    async function flipCamera() {
      currentFacing = currentFacing === 'user' ? 'environment' : 'user';
      document.getElementById('camFacingBtn').textContent = currentFacing === 'user' ? 'أمام' : 'خلف';
      await startCamera();
    }

    function captureWebcam() {
      const vw = webcamVideo.videoWidth || 640, vh = webcamVideo.videoHeight || 480;
      const side = Math.min(vw, vh), sx = (vw - side) / 2, sy = (vh - side) / 2;
      const tmp = document.createElement('canvas'); tmp.width = side; tmp.height = side;
      const tc = tmp.getContext('2d');
      if (currentFacing === 'user') { tc.translate(side, 0); tc.scale(-1, 1); }
      tc.drawImage(webcamVideo, sx, sy, side, side, 0, 0, side, side);
      const src = tmp.toDataURL('image/png');
      lastInputMethod = 'camera';
      closeWebcam();
      const img = new Image();
      img.onload = () => {
        userImage = img;
        placeholder.style.display = 'none';
        resizeCanvas();
        framePng.classList.add('frame-active');
        updateDownloadBtn();
        lastDataUrl = null;
        showResultScreen();
      };
      img.src = src;
    }

    function closeWebcam() {
      if (camStream) { camStream.getTracks().forEach(t => t.stop()); camStream = null; }
      webcamVideo.srcObject = null;
      webcamModal.classList.remove('active');
      document.querySelector('.hero-card').classList.remove('cam-open');
      document.body.style.overflow = '';
      document.body.style.height = '';
    }

    function toast(msg) {
      const el = document.getElementById('toastMsg');
      el.textContent = msg; el.classList.add('show');
      clearTimeout(el._t); el._t = setTimeout(() => el.classList.remove('show'), 3500);
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
