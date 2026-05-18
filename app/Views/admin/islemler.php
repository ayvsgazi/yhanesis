<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Raporlar</h1>
    <div class="text-muted-soft">Son 200 işlem.</div>
  </div>
</div>

<div class="card app-card mb-4">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-12 col-md-5">
        <label class="form-label">Kurum</label>
        <select class="form-select" name="kid" onchange="this.form.submit()">
          <option value="">Tüm Kurumlar</option>
          <?php foreach ($kurumlar as $k): ?>
            <option value="<?= e($k['kurum_id']) ?>" <?= ($fk == (int)$k['kurum_id']) ? 'selected' : '' ?>><?= e($k['kurum_adi']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 col-md-5">
        <label class="form-label">Kullanıcı</label>
        <select class="form-select" name="uid">
          <option value="">Tümü</option>
          <?php foreach ($kullanicilar as $u): ?>
            <option value="<?= e($u['kullanici_id']) ?>" <?= ($fu == (int)$u['kullanici_id']) ? 'selected' : '' ?>><?= e($u['ad'] . ' ' . $u['soyad']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 col-md-2">
        <button class="btn btn-brand w-100" type="submit">Filtrele</button>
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
            <th>Kurum</th>
            <th>Açıklama</th>
            <th class="text-end">Tutar</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($islemler as $i): ?>
            <tr>
              <td><?= e(date('d.m.Y H:i', strtotime((string)$i['tarih']))) ?></td>
              <td><?= e($i['ad'] . ' ' . $i['soyad']) ?></td>
              <td><?= e($i['kurum_adi']) ?></td>
              <td><?= e($i['aciklama']) ?></td>
              <td class="text-end <?= ((float)$i['tutar'] > 0) ? 'text-success' : 'text-danger' ?> fw-semibold">
                <?= number_format((float)$i['tutar'], 2) ?> TL
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($islemler)): ?>
            <tr><td colspan="5" class="text-center text-muted-soft p-4">Kayıt yok.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
