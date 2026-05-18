<div class="row justify-content-center mt-4">
  <div class="col-12 col-md-7">
    <div class="card app-card">
      <div class="card-body p-4">
        <h1 class="h5">Yetersiz Bakiye</h1>
        <p class="text-muted-soft mb-3">Bu ödeme için bakiyen yetersiz.</p>
        <div class="d-flex gap-2 flex-wrap">
          <span class="badge text-bg-warning">Gereken: <?= number_format((float)$tutar, 2) ?> TL</span>
          <span class="badge text-bg-light">Mevcut: <?= number_format((float)$bakiye, 2) ?> TL</span>
        </div>
        <div class="mt-4">
          <a class="btn btn-outline-dark" href="<?= e(url('/kullanici')) ?>">Geri Dön</a>
        </div>
      </div>
    </div>
  </div>
</div>
