<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Kullanıcı Yönetimi</h1>
    <div class="text-muted-soft">Admin tüm rolleri yönetebilir.</div>
  </div>
</div>

<?= $mesaj ?>

<div class="card app-card mb-4">
  <div class="card-header fw-semibold"><i class="bi bi-person-plus me-2"></i>Yeni Kullanıcı Ekle</div>
  <div class="card-body">
    <form method="POST">
      <?= csrf_input() ?>
      <input type="hidden" name="action" value="add_user">
      <div class="row g-2">
        <div class="col-12 col-md-3">
          <select name="kurum_id" class="form-select" required>
            <option value="">Kurum Seç</option>
            <?php foreach ($kurumlar as $k): ?>
              <option value="<?= e($k['kurum_id']) ?>"><?= e($k['kurum_adi']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-md-2"><input class="form-control" name="ad" placeholder="Ad" required></div>
        <div class="col-6 col-md-2"><input class="form-control" name="soyad" placeholder="Soyad" required></div>
        <div class="col-12 col-md-3"><input class="form-control" type="email" name="email" placeholder="E-posta" required></div>
        <div class="col-6 col-md-2"><input class="form-control" name="sifre" placeholder="Şifre" required></div>
        <div class="col-6 col-md-2">
          <select name="rol" class="form-select" required>
            <option value="kullanici">Kullanıcı</option>
            <option value="bakiye_yoneticisi">Gişe</option>
            <option value="sef">Şef</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="col-6 col-md-2"><input class="form-control" name="bakiye" placeholder="Bakiye" inputmode="decimal" value="0"></div>
        <div class="col-6 col-md-2">
          <select name="is_verified" class="form-select">
            <option value="1" selected>Doğrulandı</option>
            <option value="0">Doğrulanmadı</option>
          </select>
        </div>
        <div class="col-12 col-md-2"><button class="btn btn-brand w-100" type="submit">Ekle</button></div>
      </div>
    </form>
  </div>
</div>

<div class="card app-card">
  <div class="card-header fw-semibold">Kullanıcılar</div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Ad Soyad</th>
            <th>Rol</th>
            <th>Kurum</th>
            <th class="text-end">Bakiye</th>
            <th>Doğrulama</th>
            <th class="text-end">İşlem</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $rolMap = [
            'kullanici' => 'Kullanıcı',
            'bakiye_yoneticisi' => 'Gişe',
            'sef' => 'Şef',
            'admin' => 'Admin',
          ];
          ?>
          <?php foreach ($kullanicilar as $u): ?>
            <tr>
              <td>
                <div class="fw-semibold"><?= e($u['ad'] . ' ' . $u['soyad']) ?></div>
                <div class="small text-muted-soft"><?= e($u['email']) ?></div>
              </td>
              <td><span class="badge text-bg-light"><?= e($rolMap[(string)($u['rol'] ?? '')] ?? (string)($u['rol'] ?? '')) ?></span></td>
              <td><?= e($u['kurum_adi'] ?? '-') ?></td>
              <td class="text-end"><?= number_format((float)$u['bakiye'], 2) ?> TL</td>
              <td><?= ((int)$u['is_verified'] === 1) ? '<span class="badge text-bg-success">Evet</span>' : '<span class="badge text-bg-warning">Hayır</span>' ?></td>
              <td class="text-end">
                <div class="btn-group btn-group-sm" role="group">
                  <button
                    type="button"
                    class="btn btn-outline-dark"
                    data-bs-toggle="modal"
                    data-bs-target="#editModal"
                    data-id="<?= e($u['kullanici_id']) ?>"
                    data-kurum_id="<?= e($u['kurum_id']) ?>"
                    data-ad="<?= e($u['ad']) ?>"
                    data-soyad="<?= e($u['soyad']) ?>"
                    data-email="<?= e($u['email']) ?>"
                    data-rol="<?= e($u['rol']) ?>"
                    data-bakiye="<?= e($u['bakiye']) ?>"
                    data-verified="<?= e($u['is_verified']) ?>"
                  >Düzenle</button>
                  <button
                    type="button"
                    class="btn btn-outline-warning"
                    data-bs-toggle="modal"
                    data-bs-target="#passModal"
                    data-id="<?= e($u['kullanici_id']) ?>"
                  >Şifre</button>
                  <form method="POST" class="d-inline" onsubmit="return confirm('Silinsin mi?');">
                    <?= csrf_input() ?>
                    <input type="hidden" name="action" value="delete_user">
                    <input type="hidden" name="id" value="<?= e($u['kullanici_id']) ?>">
                    <button class="btn btn-outline-danger" type="submit">Sil</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <?= csrf_input() ?>
        <input type="hidden" name="action" value="update_user">
        <input type="hidden" name="id" id="edit_id">
        <div class="modal-header">
          <h5 class="modal-title">Kullanıcı Düzenle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-2">
            <div class="col-12">
              <label class="form-label">Kurum</label>
              <select class="form-select" name="kurum_id" id="edit_kurum_id" required>
                <?php foreach ($kurumlar as $k): ?>
                  <option value="<?= e($k['kurum_id']) ?>"><?= e($k['kurum_adi']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6"><label class="form-label">Ad</label><input class="form-control" name="ad" id="edit_ad" required></div>
            <div class="col-6"><label class="form-label">Soyad</label><input class="form-control" name="soyad" id="edit_soyad" required></div>
            <div class="col-12"><label class="form-label">E-posta</label><input class="form-control" name="email" id="edit_email" required></div>
            <div class="col-6">
              <label class="form-label">Rol</label>
              <select class="form-select" name="rol" id="edit_rol" required>
                <option value="kullanici">Kullanıcı</option>
                <option value="bakiye_yoneticisi">Gişe</option>
                <option value="sef">Şef</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            <div class="col-6"><label class="form-label">Bakiye</label><input class="form-control" name="bakiye" id="edit_bakiye" inputmode="decimal"></div>
            <div class="col-12">
              <label class="form-label">Doğrulandı mı?</label>
              <select class="form-select" name="is_verified" id="edit_verified">
                <option value="1">Evet</option>
                <option value="0">Hayır</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-brand w-100" type="submit">Kaydet</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Password Modal -->
<div class="modal fade" id="passModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <?= csrf_input() ?>
        <input type="hidden" name="action" value="set_password">
        <input type="hidden" name="id" id="pass_id">
        <div class="modal-header">
          <h5 class="modal-title">Şifre Değiştir</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label class="form-label">Yeni Şifre</label>
          <input class="form-control" name="new_password" type="password" autocomplete="new-password" required>
        </div>
        <div class="modal-footer">
          <button class="btn btn-brand w-100" type="submit">Güncelle</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.getElementById('editModal').addEventListener('show.bs.modal', function (event) {
  const btn = event.relatedTarget;
  document.getElementById('edit_id').value = btn.getAttribute('data-id');
  document.getElementById('edit_kurum_id').value = btn.getAttribute('data-kurum_id');
  document.getElementById('edit_ad').value = btn.getAttribute('data-ad');
  document.getElementById('edit_soyad').value = btn.getAttribute('data-soyad');
  document.getElementById('edit_email').value = btn.getAttribute('data-email');
  document.getElementById('edit_rol').value = btn.getAttribute('data-rol');
  document.getElementById('edit_bakiye').value = btn.getAttribute('data-bakiye');
  document.getElementById('edit_verified').value = btn.getAttribute('data-verified');
});
document.getElementById('passModal').addEventListener('show.bs.modal', function (event) {
  const btn = event.relatedTarget;
  document.getElementById('pass_id').value = btn.getAttribute('data-id');
});
</script>
