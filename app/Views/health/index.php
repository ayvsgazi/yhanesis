<?php
$statusBadge = static function (bool $ok): string {
    return $ok ? 'success' : 'danger';
};

$statusText = static function (bool $ok): string {
    return $ok ? 'OK' : 'Hata';
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h1 class="h3 mb-1">Saglik Kontrolu</h1>
    <p class="text-muted mb-0">Uygulama, veritabani ve mail altyapisinin anlik durumunu burada gorebilirsin.</p>
  </div>
  <div class="text-muted small">
    Olusturulma: <?= e($report['generated_at']) ?>
  </div>
</div>

<?php if (!empty($report['failures'])): ?>
  <div class="alert alert-danger">
    <div class="fw-semibold mb-2">Tespit edilen sorunlar</div>
    <ul class="mb-0 ps-3">
      <?php foreach ($report['failures'] as $failure): ?>
        <li class="mb-2">
          <strong><?= e((string)$failure['label']) ?>:</strong>
          <?= e((string)$failure['hint']) ?>
          <?php if (!empty($failure['suggestion'])): ?>
            <div class="small mt-1">Cozum ipucu: <?= e((string)$failure['suggestion']) ?></div>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php else: ?>
  <div class="alert alert-success">Su an kritik bir hata tespit edilmedi.</div>
<?php endif; ?>

<?php if (is_array($mailTest)): ?>
  <div class="alert alert-<?= $mailTest['ok'] ? 'success' : 'danger' ?>">
    <?= e($mailTest['message']) ?>
    <?php if (!empty($mailTest['email'])): ?>
      <div class="small mt-1">Hedef: <?= e((string)$mailTest['email']) ?></div>
    <?php endif; ?>
  </div>
<?php endif; ?>

<div class="card shadow-sm border-0 mb-4">
  <div class="card-body">
    <h2 class="h5 mb-3">Son Mail Logu</h2>
    <?php if (!empty($report['last_mail_log']) && is_array($report['last_mail_log'])): ?>
      <div class="row g-3 small">
        <div class="col-md-3">
          <div class="text-muted">Zaman</div>
          <div><code><?= e((string)($report['last_mail_log']['time'] ?? '-')) ?></code></div>
        </div>
        <div class="col-md-2">
          <div class="text-muted">Seviye</div>
          <div><span class="badge text-bg-<?= (($report['last_mail_log']['level'] ?? '') === 'ERROR') ? 'danger' : 'success' ?>"><?= e((string)($report['last_mail_log']['level'] ?? '-')) ?></span></div>
        </div>
        <div class="col-md-7">
          <div class="text-muted">Mesaj</div>
          <div><?= e((string)($report['last_mail_log']['message'] ?? '-')) ?></div>
        </div>
      </div>
      <div class="mt-3">
        <div class="text-muted small mb-1">Context</div>
        <pre class="bg-light border rounded p-3 small mb-0"><?= e(json_encode($report['last_mail_log']['context'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) ?></pre>
      </div>
    <?php else: ?>
      <div class="text-muted small">Henuz mail logu yok. Bir test maili gonderince burada son sonuc gorunecek.</div>
    <?php endif; ?>
  </div>
</div>

<div class="row g-4">
  <div class="col-12 col-xl-8">
    <?php foreach (['environment' => 'Uygulama', 'database' => 'Veritabani', 'mailer' => 'Mail'] as $sectionKey => $sectionTitle): ?>
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
          <h2 class="h5 mb-3"><?= e($sectionTitle) ?></h2>
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead>
                <tr>
                  <th>Kontrol</th>
                  <th>Durum</th>
                  <th>Deger</th>
                  <th>Detay</th>
                  <th>Cozum</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($report[$sectionKey] as $item): ?>
                  <tr>
                    <td class="fw-semibold"><?= e($item['label']) ?></td>
                    <td><span class="badge text-bg-<?= e($statusBadge((bool)$item['ok'])) ?>"><?= e($statusText((bool)$item['ok'])) ?></span></td>
                    <td><code><?= e((string)$item['value']) ?></code></td>
                    <td class="small text-muted"><?= e((string)$item['hint']) ?></td>
                    <td class="small"><?= e((string)($item['suggestion'] ?? '')) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="col-12 col-xl-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h2 class="h5 mb-3">Test Maili Gonder</h2>
        <p class="text-muted small">Bu form, mevcut SMTP ayarlariyla gercekten mail cikisi yapilabiliyor mu diye deneme yapar.</p>
        <form method="post" action="<?= e(url('/health')) ?>" class="d-grid gap-3">
          <?= csrf_input() ?>
          <div>
            <label for="test_email" class="form-label">Hedef e-posta</label>
            <input
              type="email"
              class="form-control"
              id="test_email"
              name="test_email"
              value="<?= e((string)($_POST['test_email'] ?? '')) ?>"
              placeholder="ornek@mail.com"
              required
            >
          </div>
          <button type="submit" class="btn btn-primary">Test Maili Gonder</button>
        </form>
      </div>
    </div>
  </div>
</div>
