<div class="row justify-content-center">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="card app-card">
      <div class="card-body p-4 p-md-5 text-center">
        <div class="mb-3"><i class="bi bi-shield-lock" style="font-size: 2rem; color: #22c55e;"></i></div>
        <h1 class="h4 mb-2">Güvenlik Doğrulaması</h1>
        <p class="text-muted-soft"><?= e($kullanici_email) ?> adresine gönderilen 6 haneli kodu girin.</p>

        <?= $mesaj ?>

        <?php if (!empty($dev_otp)): ?>
          <div class="alert alert-warning small">Dev kodu: <strong><?= e($dev_otp) ?></strong></div>
        <?php endif; ?>

        <form method="POST" action="<?= e(url('/auth/verify')) ?>" class="mt-3">
          <?= csrf_input() ?>
          <input type="text" class="form-control form-control-lg text-center mb-3" name="otp_kod" maxlength="6" inputmode="numeric" style="letter-spacing: 10px; font-weight: 700;" required autofocus>
          <button class="btn btn-brand btn-lg w-100" type="submit">Doğrula</button>
        </form>

        <a class="link-dark d-inline-block mt-4" href="<?= e(url('/auth/logout')) ?>">İptal Et ve Çıkış</a>
      </div>
    </div>
  </div>
</div>
