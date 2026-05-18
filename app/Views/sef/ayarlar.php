<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3">Ayarlar</h1>
    <div class="text-muted-soft">Yemek ücretini güncelle.</div>
  </div>
</div>

<?= $mesaj ?>

<div class="row justify-content-center">
  <div class="col-12 col-md-7">
    <div class="card app-card">
      <div class="card-body">
        <form method="POST">
          <?= csrf_input() ?>
          <label class="form-label">Yemek Ücreti (TL)</label>
          <input class="form-control" name="yemek_ucreti" value="<?= e($kurum['yemek_ucreti'] ?? 0) ?>" inputmode="decimal" required>
          <button class="btn btn-brand w-100 mt-3" type="submit">Kaydet</button>
        </form>
      </div>
    </div>
  </div>
</div>
