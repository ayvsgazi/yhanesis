<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Gişe Geçmişi</h1>
    <div class="text-muted-soft">Son 100 yükleme</div>
  </div>
  <div class="card app-card px-3 py-2">
    <div class="small text-muted-soft">Bugün</div>
    <div class="fw-bold text-success"><?= number_format((float)$gunluk, 2) ?> TL</div>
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
            <th>İşlem</th>
            <th class="text-end">Tutar</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($list as $l): ?>
            <tr>
              <td><?= e(date('d.m H:i', strtotime((string)$l['tarih']))) ?></td>
              <td><?= e($l['ad'] . ' ' . $l['soyad']) ?></td>
              <td><?= e($l['aciklama']) ?></td>
              <td class="text-end text-success fw-semibold">+<?= number_format((float)$l['tutar'], 2) ?> TL</td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($list)): ?>
            <tr><td colspan="4" class="text-center text-muted-soft p-4">Kayıt yok.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
