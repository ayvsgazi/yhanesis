<div class="row justify-content-center">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="card app-card">
      <div class="card-body p-4 p-md-5 text-center">
        <?php if ($ok): ?>
          <div class="mb-3"><i class="bi bi-check-circle" style="font-size: 2rem; color: #22c55e;"></i></div>
          <h1 class="h4">Hesap Doğrulandı</h1>
          <p class="text-muted-soft">Artık giriş yapabilirsin.</p>
        <?php else: ?>
          <div class="mb-3"><i class="bi bi-x-octagon" style="font-size: 2rem; color: #ef4444;"></i></div>
          <h1 class="h4">Link Geçersiz</h1>
          <p class="text-muted-soft">Token hatalı veya süresi dolmuş olabilir.</p>
        <?php endif; ?>

        <a class="btn btn-brand btn-lg w-100 mt-3" href="<?= e(url('/auth/login')) ?>">Giriş Yap</a>
      </div>
    </div>
  </div>
</div>
