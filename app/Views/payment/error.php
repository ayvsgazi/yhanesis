<div class="row justify-content-center mt-4">
  <div class="col-12 col-md-7">
    <div class="card app-card">
      <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3">
          <i class="bi bi-exclamation-octagon" style="font-size: 1.8rem; color: #ef4444;"></i>
          <div>
            <h1 class="h5 mb-1"><?= e($title ?? 'Hata') ?></h1>
            <div class="text-muted-soft"><?= e($message ?? '') ?></div>
            <div class="d-flex gap-2 mt-3">
              <a class="btn btn-outline-dark" href="<?= e(url('/kullanici')) ?>">Panele Dön</a>
              <a class="btn btn-brand" href="<?= e(url('/kullanici/qr_tara')) ?>">QR'ı Tekrar Okut</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
