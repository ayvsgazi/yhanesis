<div class="row justify-content-center">
  <div class="col-12 col-md-9 col-lg-6">
    <div class="card app-card">
      <div class="card-body p-4 p-md-5">
        <h1 class="h3 mb-2">Kayıt Ol</h1>
        <p class="text-muted-soft mb-4">Kurum kodu ile hesap aç.</p>

        <?= $mesaj ?>

        <form method="POST" action="<?= e(url('/auth/register')) ?>">
          <?= csrf_input() ?>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Ad</label>
              <input class="form-control" type="text" name="ad" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Soyad</label>
              <input class="form-control" type="text" name="soyad" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">E-posta</label>
              <input class="form-control" type="email" name="email" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Şifre</label>
              <input class="form-control" type="password" name="sifre" required>
            </div>
            <div class="col-12">
              <label class="form-label">Kurum Kodu</label>
              <input class="form-control" type="text" name="kurum_kodu" required>
            </div>
          </div>

          <button class="btn btn-brand btn-lg w-100 mt-4" type="submit">Kaydet</button>
        </form>

        <div class="text-center mt-4">
          <a class="link-dark" href="<?= e(url('/auth/login')) ?>">Giriş sayfasına dön</a>
        </div>
      </div>
    </div>
  </div>
</div>
