<div class="row justify-content-center">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="card app-card">
      <div class="card-body p-4 p-md-5">
        <h1 class="h3 mb-2">Giriş Yap</h1>
        <p class="text-muted-soft mb-4">Hesabınla devam et.</p>

        <?= $mesaj ?>

        <form method="POST" action="<?= e(url('/')) ?>">
          <?= csrf_input() ?>
          <div class="mb-3">
            <label class="form-label">E-posta</label>
            <input type="email" class="form-control" name="email" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label">Şifre</label>
            <input type="password" class="form-control" name="sifre" required>
          </div>
          <button class="btn btn-brand btn-lg w-100" type="submit">Giriş</button>
        </form>

        <div class="d-flex justify-content-between mt-4">
          <a class="link-dark" href="<?= e(url('/auth/register')) ?>">Kayıt ol</a>
          <span class="text-muted-soft">OTP: Yetkili roller için</span>
        </div>
      </div>
    </div>
  </div>
</div>
