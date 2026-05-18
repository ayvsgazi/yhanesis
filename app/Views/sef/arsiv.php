<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Arşiv Yönetimi</h1>
    <div class="text-muted-soft">Dönem kapatma / geri yükleme.</div>
  </div>
</div>

<?= $mesaj ?>

<ul class="nav nav-tabs mb-4" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#incele" type="button" role="tab">Arşiv İncele</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#yonetim" type="button" role="tab">Yönetim</button>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane fade show active" id="incele" role="tabpanel">
    <div class="card app-card mb-3">
      <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
          <div class="col-12 col-md-4">
            <label class="form-label">Dönem</label>
            <select class="form-select" name="donem" onchange="this.form.submit()">
              <option value="">Seçiniz...</option>
              <?php foreach ($donemler as $d): ?>
                <option value="<?= e($d) ?>" <?= ($secili_donem === $d) ? 'selected' : '' ?>><?= e($d) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label">Kişi</label>
            <input class="form-control" name="kisi" value="<?= e($aranan_kisi) ?>" placeholder="Ad Soyad ara">
          </div>
          <div class="col-12 col-md-2"><button class="btn btn-brand w-100" type="submit">Filtrele</button></div>
        </form>
      </div>
    </div>

    <?php if ($secili_donem): ?>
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
                <?php foreach ($arsiv_islemler as $i): ?>
                  <tr>
                    <td><?= e(date('d.m.Y H:i', strtotime((string)$i['tarih']))) ?></td>
                    <td><?= e($i['kullanici_ad_soyad']) ?> <span class="badge text-bg-light">Arşiv</span></td>
                    <td><?= e($i['aciklama']) ?></td>
                    <td class="text-end <?= ((float)$i['tutar'] > 0) ? 'text-success' : 'text-danger' ?> fw-semibold"><?= number_format((float)$i['tutar'], 2) ?> TL</td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($arsiv_islemler)): ?>
                  <tr><td colspan="4" class="text-center text-muted-soft p-4">Kayıt bulunamadı.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-info">İncelemek için bir dönem seçin.</div>
    <?php endif; ?>
  </div>

  <div class="tab-pane fade" id="yonetim" role="tabpanel">
    <div class="row g-3">
      <div class="col-12 col-lg-6">
        <div class="card app-card h-100">
          <div class="card-header fw-semibold">Dönemi Kapat ve Arşivle</div>
          <div class="card-body">
            <p class="text-muted-soft small">Bu işlem mevcut kullanıcı snapshot'ını ve işlemleri arşive kopyalar, sonra canlı işlemleri temizler.</p>
            <form method="POST" onsubmit="return confirm('Mevcut canli hareketler temizlenecek. Emin misiniz?');">
              <?= csrf_input() ?>
              <input type="hidden" name="action" value="arsivle">
              <label class="form-label">Dönem Etiketi</label>
              <input class="form-control" name="donem_etiket" placeholder="Örn: 2025-2026" required>
              <button class="btn btn-brand w-100 mt-3" type="submit">Arşivle ve Sıfırla</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card app-card h-100">
          <div class="card-header fw-semibold">Arşive Dön (Geri Yükle)</div>
          <div class="card-body">
            <p class="text-muted-soft small">Seçilen dönemin hareketlerini ve bakiyeleri canlı sisteme geri getirir. Varsayılan olarak arşiv kaydı korunur.</p>
            <form method="POST" onsubmit="return confirm('Mevcut canli hareketler silinecek ve secili donem geri yuklenecek. Emin misiniz?');">
              <?= csrf_input() ?>
              <input type="hidden" name="action" value="geri_al">
              <label class="form-label">Dönem</label>
              <select class="form-select" name="donem_etiket" required>
                <option value="">Seçiniz...</option>
                <?php foreach ($donemler as $d): ?>
                  <option value="<?= e($d) ?>"><?= e($d) ?></option>
                <?php endforeach; ?>
              </select>

              <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" value="1" id="arsivi_sil" name="arsivi_sil">
                <label class="form-check-label" for="arsivi_sil">Arşiv kaydını da sil (iptal/temizlik)</label>
              </div>

              <button class="btn btn-brand w-100 mt-3" type="submit">Geri Yükle</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
