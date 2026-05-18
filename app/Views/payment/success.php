<div class="row justify-content-center mt-4">
  <div class="col-12 col-md-7">
    <div class="card app-card text-center">
      <div class="card-body p-4 p-md-5">
        <div class="mb-3"><i class="bi bi-check-circle" style="font-size: 2.2rem; color: #22c55e;"></i></div>
        <h1 class="h4">Afiyet Olsun!</h1>
        <div class="display-6 fw-bold text-success mt-2">-<?= number_format((float)$tutar, 2) ?> TL</div>
        <div class="text-muted-soft mt-2">Kalan: <strong><?= number_format((float)$yeni_bakiye, 2) ?> TL</strong></div>
        <div class="mt-4">
          <div class="spinner-border text-success" role="status"></div>
          <div class="small text-muted-soft mt-2">Yönlendiriliyorsun...</div>
        </div>
      </div>
    </div>
  </div>
</div>

<meta http-equiv="refresh" content="2;url=<?= e(url('/kullanici')) ?>">
