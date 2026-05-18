<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h3">Admin Paneli</h1>
    <div class="text-muted-soft">Sistemi buradan yönet.</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-md-4">
    <div class="card app-card h-100">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-buildings"></i><strong>Kurumlar</strong></div>
        <div class="text-muted-soft mb-3">Kurum oluştur, sil, ücretleri kontrol et.</div>
        <a class="btn btn-outline-dark w-100" href="<?= e(url('/admin/kurumlar')) ?>">Kurumlara Git</a>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card app-card h-100">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-people"></i><strong>Kullanıcılar</strong></div>
        <div class="text-muted-soft mb-3">Rol, kurum, bakiye ve şifre işlemleri.</div>
        <a class="btn btn-outline-dark w-100" href="<?= e(url('/admin/kullanicilar')) ?>">Kullanıcılara Git</a>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="card app-card h-100">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-receipt"></i><strong>Raporlar</strong></div>
        <div class="text-muted-soft mb-3">İşlemleri filtrele ve görüntüle.</div>
        <a class="btn btn-outline-dark w-100" href="<?= e(url('/admin/islemler')) ?>">Raporlara Git</a>
      </div>
    </div>
  </div>
</div>
