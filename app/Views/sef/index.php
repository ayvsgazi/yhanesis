<?php
$kurumAdi = $kurum['kurum_adi'] ?? '-';
$kasa = (float)($kurum['toplam_kasa'] ?? 0);
$ucret = (float)($kurum['yemek_ucreti'] ?? 0);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h3"><?= e($kurumAdi) ?></h1>
    <div class="text-muted-soft">Kurum paneli</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-md-6">
    <div class="card app-card h-100">
      <div class="card-body">
        <div class="text-muted-soft mb-1">Toplam Kasa</div>
        <div class="display-6 fw-bold"><?= number_format($kasa, 2) ?> TL</div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6">
    <div class="card app-card h-100">
      <div class="card-body">
        <div class="text-muted-soft mb-1">Yemek Ücreti</div>
        <div class="display-6 fw-bold"><?= number_format($ucret, 2) ?> TL</div>
        <a class="btn btn-outline-dark mt-3" href="<?= e(url('/sef/ayarlar')) ?>">Ücreti Güncelle</a>
      </div>
    </div>
  </div>
</div>
