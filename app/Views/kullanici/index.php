<?php
$bakiye = (float)($user['bakiye'] ?? ($_SESSION['bakiye'] ?? 0));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h3">Hesabım</h1>
    <div class="text-muted-soft">Bakiye ve hızlı işlemler</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-md-6">
    <div class="card app-card h-100">
      <div class="card-body">
        <div class="text-muted-soft mb-1">Mevcut Bakiye</div>
        <div class="display-6 fw-bold"><?= number_format($bakiye, 2) ?> TL</div>
        <div class="d-flex gap-2 mt-3">
          <a class="btn btn-brand" href="<?= e(url('/kullanici/qr_tara')) ?>"><i class="bi bi-qr-code-scan me-1"></i>QR Öde</a>
          <a class="btn btn-outline-dark" href="<?= e(url('/kullanici/gecmis')) ?>">Geçmiş</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6">
    <div class="card app-card h-100">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-lightning-charge"></i><strong>Hızlı İpuçları</strong></div>
        <div class="text-muted-soft">Ödeme için QR okut. Yetersiz bakiye için gişeden yükleme yap.</div>
      </div>
    </div>
  </div>
</div>
