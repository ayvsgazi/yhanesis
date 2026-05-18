<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Kurum Hareketleri</h1>
    <div class="text-muted-soft">Son 100 işlem.</div>
  </div>
</div>

<div class="card app-card mb-4">
  <div class="card-body">
    <form method="GET" class="row g-2">
      <div class="col-12 col-md-6">
        <label class="form-label">Ara</label>
        <input class="form-control" name="k" value="<?= e($k) ?>" placeholder="Ad veya Soyad">
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label">Tip</label>
        <select class="form-select" name="t">
          <option value="" <?= ($t === '') ? 'selected' : '' ?>>Tümü</option>
          <option value="yukleme" <?= ($t === 'yukleme') ? 'selected' : '' ?>>Yükleme</option>
          <option value="harcama" <?= ($t === 'harcama') ? 'selected' : '' ?>>Harcama</option>
        </select>
      </div>
      <div class="col-12 col-md-2 d-grid">
        <button class="btn btn-brand" type="submit">Filtrele</button>
      </div>
    </form>
  </div>
</div>

<div class="card app-card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Tarih</th>
            <th>Kişi</th>
            <th>Açıklama</th>
            <th class="text-end">Tutar</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($hareketler as $h): ?>
            <tr>
              <td><?= e(date('d.m.Y H:i', strtotime((string)$h['tarih']))) ?></td>
              <td><?= e($h['ad'] . ' ' . $h['soyad']) ?></td>
              <td><?= e($h['aciklama']) ?></td>
              <td class="text-end <?= ((float)$h['tutar'] > 0) ? 'text-success' : 'text-danger' ?> fw-semibold">
                <?= number_format((float)$h['tutar'], 2) ?> TL
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($hareketler)): ?>
            <tr><td colspan="4" class="text-center text-muted-soft p-4">Kayıt yok.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
