<?php
$kurumKodu = $kurum['kurum_kodu'] ?? '';
$ucret = (float)($kurum['yemek_ucreti'] ?? 0);
$link = rtrim(SITE_URL, '/') . url('/odeme?kod=' . urlencode((string)$kurumKodu));
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<div class="row justify-content-center">
  <div class="col-12 col-md-7">
    <div class="card app-card text-center">
      <div class="card-body p-4 p-md-5">
        <h1 class="h4 mb-2">Ödeme QR</h1>
        <div class="text-muted-soft mb-4">Kodu okutunca otomatik ödeme sayfasına gider.</div>
        <div id="qr" class="d-flex justify-content-center mb-3"></div>
        <div class="d-flex justify-content-center gap-2">
          <span class="badge text-bg-light">Kod: <?= e($kurumKodu) ?></span>
          <span class="badge text-bg-success">Ücret: <?= number_format($ucret, 2) ?> TL</span>
        </div>
        <div class="small text-muted-soft mt-3" style="word-break: break-all;"><?= e($link) ?></div>
      </div>
    </div>
  </div>
</div>

<script>
new QRCode(document.getElementById('qr'), { text: <?= json_encode($link) ?>, width: 260, height: 260 });
</script>
