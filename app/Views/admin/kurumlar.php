<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Kurum Yönetimi</h1>
    <div class="text-muted-soft">Kurum oluştur ve sil.</div>
  </div>
</div>

<?= $mesaj ?>

<?php if (!empty($delete_pending) && !empty($pending_kurum_id)): ?>
  <div class="card app-card mb-4">
    <div class="card-header text-danger fw-semibold">Silme Onayı (Son Adım)</div>
    <div class="card-body">
      <p class="text-muted-soft mb-3">E-postanıza gelen 6 haneli kodu girin. (Kurum ID: <?= e($pending_kurum_id) ?>)</p>
      <form method="POST">
        <?= csrf_input() ?>
        <input type="hidden" name="action" value="confirm_delete">
        <div class="row g-2">
          <div class="col-12 col-md-6">
            <input class="form-control" name="otp_kod" placeholder="123456" maxlength="6" required>
          </div>
          <div class="col-12 col-md-6">
            <button class="btn btn-danger w-100" type="submit">Onayla ve Sil</button>
          </div>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<div class="card app-card mb-4">
  <div class="card-header fw-semibold">Yeni Kurum Ekle</div>
  <div class="card-body">
    <form method="POST" class="row g-2">
      <?= csrf_input() ?>
      <input type="hidden" name="action" value="add">
      <div class="col-12 col-md-5"><input class="form-control" name="kurum_adi" placeholder="Kurum Adı" required></div>
      <div class="col-6 col-md-3"><input class="form-control" name="kurum_kodu" placeholder="Kurum Kodu" required></div>
      <div class="col-6 col-md-2"><input class="form-control" name="yemek_ucreti" placeholder="Ücret" inputmode="decimal"></div>
      <div class="col-12 col-md-2"><button class="btn btn-brand w-100" type="submit">Ekle</button></div>
    </form>
  </div>
</div>

<div class="card app-card">
  <div class="card-header fw-semibold">Kurumlar</div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Kurum</th>
            <th>Kod</th>
            <th class="text-end">Ücret</th>
            <th class="text-end">Kasa</th>
            <th class="text-end">İşlem</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($kurumlar as $k): ?>
          <tr>
            <td><?= e($k['kurum_adi']) ?></td>
            <td><span class="badge text-bg-light"><?= e($k['kurum_kodu']) ?></span></td>
            <td class="text-end"><?= number_format((float)$k['yemek_ucreti'], 2) ?> TL</td>
            <td class="text-end"><?= number_format((float)$k['toplam_kasa'], 2) ?> TL</td>
            <td class="text-end">
              <?php if ((int)$k['kurum_id'] <= 1): ?>
                <span class="text-muted-soft">-</span>
              <?php else: ?>
                <form method="POST" class="d-inline" onsubmit="return confirm('Bu kurum silinecek. Emin misiniz?');">
                  <?= csrf_input() ?>
                  <input type="hidden" name="action" value="start_delete">
                  <input type="hidden" name="kurum_id" value="<?= e($k['kurum_id']) ?>">
                  <div class="input-group input-group-sm" style="max-width: 320px;">
                    <input type="password" class="form-control" name="admin_sifre" placeholder="Admin şifresi" required>
                    <button class="btn btn-danger" type="submit">Sil</button>
                  </div>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
