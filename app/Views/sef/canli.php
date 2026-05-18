<?php
$ucret = (float)($kurum['yemek_ucreti'] ?? 0);
$token = is_array($ogun ?? null) ? (string)($ogun['token'] ?? '') : '';
$link = $token !== '' ? rtrim(SITE_URL, '/') . url('/odeme?token=' . urlencode($token)) : '';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Canlı Ekran</h1>
    <div class="text-muted-soft">Öğün tokeni, QR ve son ödemeler</div>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <span class="badge text-bg-light">Ücret: <?= number_format($ucret, 2) ?> TL</span>
    <?php if (!empty($istatistik)): ?>
      <span class="badge text-bg-success">Ödeme: <?= (int)($istatistik['adet'] ?? 0) ?></span>
      <span class="badge text-bg-dark">Toplam: <?= number_format((float)($istatistik['toplam'] ?? 0), 2) ?> TL</span>
    <?php endif; ?>
  </div>
</div>

<?= $mesaj ?>

<div class="row g-3">
  <div class="col-12 col-lg-5">
    <div class="card app-card">
      <div class="card-header fw-semibold">Öğün Kontrol</div>
      <div class="card-body">
        <form method="POST">
          <?= csrf_input() ?>
          <input type="hidden" name="action" value="start_meal">
          <input type="hidden" name="confirm_start" id="confirm_start" value="0">
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" value="1" id="confirmCheck" onchange="toggleStart()">
            <label class="form-check-label" for="confirmCheck">Yeni öğün başlatmayı onaylıyorum</label>
          </div>
          <button id="startBtn" class="btn btn-brand w-100" type="submit" disabled onclick="return confirm('Yeni öğün başlatılsın mı?');"><i class="bi bi-play-circle me-1"></i>Yeni Öğün Başlat</button>
        </form>

        <?php if ($token === ''): ?>
          <div class="alert alert-warning mt-3 mb-0">Bugün için aktif öğün yok. “Yeni Öğün Başlat” ile oluştur.</div>
        <?php else: ?>
          <hr class="my-3">
          <div class="small text-muted-soft mb-2">Bugünkü aktif token</div>
          <div class="input-group">
            <input id="token" class="form-control" value="<?= e($token) ?>" readonly>
            <button class="btn btn-outline-dark" type="button" onclick="copyToken()">Kopyala</button>
          </div>
          <div class="small text-muted-soft mt-2">Öğrenci manuel girişte bu tokeni kullanır.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-7">
    <div class="card app-card">
      <div class="card-header fw-semibold">Öğün QR</div>
      <div class="card-body text-center">
        <?php if ($token === ''): ?>
          <div class="text-muted-soft">QR için önce öğün başlat.</div>
        <?php else: ?>
          <div id="qr" class="d-flex justify-content-center mb-3"></div>
          <div class="small text-muted-soft" style="word-break: break-all;"><?= e($link) ?></div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card app-card">
      <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
        <span>Son Ödemeler</span>
        <span class="small text-muted-soft">Otomatik yenileme: 5 sn</span>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>Saat</th>
                <th>Kişi</th>
                <th class="text-end">Tutar</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (($odemeler ?? []) as $o): ?>
                <tr>
                  <td><?= e(date('H:i:s', strtotime((string)$o['tarih']))) ?></td>
                  <td>
                    <div class="fw-semibold"><?= e(($o['ad'] ?? '') . ' ' . ($o['soyad'] ?? '')) ?></div>
                    <div class="small text-muted-soft"><?= e($o['email'] ?? '') ?></div>
                  </td>
                  <td class="text-end text-danger fw-semibold"><?= number_format((float)$o['tutar'], 2) ?> TL</td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($odemeler)): ?>
                <tr><td colspan="3" class="text-center text-muted-soft p-4">Henüz ödeme yok.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($token !== ''): ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <script>
  new QRCode(document.getElementById('qr'), { text: <?= json_encode($link) ?>, width: 260, height: 260 });
  function toggleStart() {
    const ok = document.getElementById('confirmCheck')?.checked;
    document.getElementById('startBtn').disabled = !ok;
    document.getElementById('confirm_start').value = ok ? '1' : '0';
  }
  function copyToken() {
    const el = document.getElementById('token');
    el.select();
    el.setSelectionRange(0, 99999);
    navigator.clipboard?.writeText(el.value);
  }
  setTimeout(() => window.location.reload(), 5000);
  </script>
<?php else: ?>
  <script>
  function toggleStart() {
    const ok = document.getElementById('confirmCheck')?.checked;
    document.getElementById('startBtn').disabled = !ok;
    document.getElementById('confirm_start').value = ok ? '1' : '0';
  }
  setTimeout(() => window.location.reload(), 5000);
  </script>
<?php endif; ?>
