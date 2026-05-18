<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Menü Yönetimi</h1>
    <div class="text-muted-soft">Günlük menü girişi.</div>
  </div>
</div>

<?= $mesaj ?>

<div class="card app-card mb-4">
  <div class="card-header fw-semibold">Menü Kaydet</div>
  <div class="card-body">
    <form method="POST">
      <?= csrf_input() ?>
      <input type="hidden" name="action" value="save">
      <div class="row g-2">
        <div class="col-12 col-md-3"><label class="form-label">Tarih</label><input type="date" class="form-control" name="tarih" value="<?= e(date('Y-m-d')) ?>" required></div>
        <div class="col-6 col-md-3"><label class="form-label">Çorba</label><input class="form-control" name="corba"></div>
        <div class="col-6 col-md-3"><label class="form-label">Ana Yemek</label><input class="form-control" name="ana_yemek"></div>
        <div class="col-6 col-md-3"><label class="form-label">Ara Sıcak</label><input class="form-control" name="ara_sicak"></div>
        <div class="col-6 col-md-3"><label class="form-label">Salata</label><input class="form-control" name="salata"></div>
        <div class="col-6 col-md-3"><label class="form-label">Tatlı</label><input class="form-control" name="tatli"></div>
        <div class="col-6 col-md-3"><label class="form-label">İçecek</label><input class="form-control" name="icecek"></div>
        <div class="col-12 col-md-3"><label class="form-label">Diğer</label><input class="form-control" name="diger"></div>
        <div class="col-12"><button class="btn btn-brand w-100" type="submit">Kaydet</button></div>
      </div>
    </form>
  </div>
</div>

<div class="card app-card">
  <div class="card-header fw-semibold">Son Menüler</div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Tarih</th>
            <th>Çorba</th>
            <th>Ana</th>
            <th>Ara</th>
            <th>Tatlı</th>
            <th class="text-end">İşlem</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($menuler as $m): ?>
            <tr>
              <td><?= e(date('d.m.Y', strtotime((string)$m['tarih']))) ?></td>
              <td><?= e($m['corba'] ?? '-') ?></td>
              <td><?= e($m['ana_yemek'] ?? '-') ?></td>
              <td><?= e($m['ara_sicak'] ?? '-') ?></td>
              <td><?= e($m['tatli'] ?? '-') ?></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-danger" href="<?= e(url('/sef/menu?sil=' . (int)$m['menu_id'])) ?>" onclick="return confirm('Silinsin mi?');">Sil</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($menuler)): ?>
            <tr><td colspan="6" class="text-center text-muted-soft p-4">Kayıt yok.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
