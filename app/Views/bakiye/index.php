<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Bakiye Yükleme</h1>
    <div class="text-muted-soft">Öğrenciyi ara ve yükleme yap.</div>
  </div>
</div>

<?= $mesaj ?>

<div class="card app-card mb-4">
  <div class="card-body">
    <form method="POST" class="row g-2">
      <?= csrf_input() ?>
      <input type="hidden" name="action" value="ara">
      <div class="col-12 col-md-9"><input class="form-control" name="aranan" placeholder="Öğrenci adı veya soyadı" required></div>
      <div class="col-12 col-md-3"><button class="btn btn-brand w-100" type="submit">Ara</button></div>
    </form>
  </div>
</div>

<?php if (!empty($kullanicilar)): ?>
  <div class="card app-card">
    <div class="card-header fw-semibold">Sonuçlar</div>
    <div class="card-body">
      <div class="list-group list-group-flush">
        <?php foreach ($kullanicilar as $k): ?>
          <div class="list-group-item">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
              <div>
                <div class="fw-semibold"><?= e($k['ad'] . ' ' . $k['soyad']) ?></div>
                <div class="small text-muted-soft"><?= e($k['email']) ?></div>
                <div class="mt-2"><span class="badge text-bg-success">Mevcut: <?= number_format((float)$k['bakiye'], 2) ?> TL</span></div>
              </div>
              <form method="POST" class="d-flex gap-2 align-items-end">
                <?= csrf_input() ?>
                <input type="hidden" name="action" value="yukle">
                <input type="hidden" name="uid" value="<?= e($k['kullanici_id']) ?>">
                <div>
                  <label class="form-label small">Tutar</label>
                  <input type="number" step="0.01" class="form-control" name="tutar" placeholder="0" style="width: 140px;" required>
                </div>
                <button class="btn btn-brand" type="submit">Yükle</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php endif; ?>
