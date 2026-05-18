<?php
$flash = flash_get();
$rol = $_SESSION['rol'] ?? null;
$adSoyad = trim((string)($_SESSION['ad'] ?? '') . ' ' . (string)($_SESSION['soyad'] ?? ''));
$rolEtiket = match ($rol) {
  'admin' => 'Admin',
  'sef' => 'Şef',
  'bakiye_yoneticisi' => 'Gişe',
  'kullanici' => 'Kullanıcı',
  default => null,
};
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e(url('/assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="app-shell">
  <nav class="navbar navbar-expand-lg navbar-dark app-nav sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="<?= e(url('/')) ?>">Yemekhane</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>

      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav me-auto">
          <?php if ($rol === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/admin')) ?>">Panel</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/admin/kurumlar')) ?>">Kurumlar</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/admin/kullanicilar')) ?>">Kullanıcılar</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/admin/islemler')) ?>">Raporlar</a></li>
          <?php elseif ($rol === 'sef'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/sef')) ?>">Panel</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/sef/kullanicilar')) ?>">Kullanıcılar</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/sef/menu')) ?>">Menü</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/sef/hareketler')) ?>">Hareketler</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/sef/canli')) ?>">Canlı Ekran</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/sef/ayarlar')) ?>">Ayarlar</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/sef/arsiv')) ?>">Arşiv</a></li>
          <?php elseif ($rol === 'bakiye_yoneticisi'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/bakiye_yoneticisi')) ?>">Bakiye Yükle</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/bakiye_yoneticisi/gecmis')) ?>">Geçmiş</a></li>
          <?php elseif ($rol === 'kullanici'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/kullanici')) ?>">Ana Sayfa</a></li>
            <li class="nav-item"><a class="nav-link fw-semibold" href="<?= e(url('/kullanici/qr_tara')) ?>"><i class="bi bi-qr-code-scan me-1"></i>QR Öde</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/kullanici/gecmis')) ?>">Geçmiş</a></li>
          <?php endif; ?>
        </ul>

        <ul class="navbar-nav ms-auto">
          <?php if (isset($_SESSION['kullanici_id'])): ?>
            <li class="nav-item d-flex align-items-center">
              <span class="nav-link text-muted-soft">
                <?= e($adSoyad) ?>
                <?php if ($rol): ?>
                  <span class="badge text-bg-light ms-2"><?= e($rolEtiket ?? (string)$rol) ?></span>
                <?php endif; ?>
              </span>
            </li>
            <li class="nav-item"><a class="nav-link text-danger" href="<?= e(url('/auth/logout')) ?>">Çıkış</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/auth/login')) ?>">Giriş</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type'] ?? 'info') ?>">
        <?= e($flash['message'] ?? '') ?>
      </div>
    <?php endif; ?>
