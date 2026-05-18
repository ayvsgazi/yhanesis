<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<div class="row justify-content-center">
  <div class="col-12 col-lg-8">
    <div class="card app-card">
      <div class="card-header text-center fw-semibold"><i class="bi bi-qr-code-scan me-2"></i>QR Okut</div>
      <div class="card-body p-0 position-relative qr-stage">
        <div id="reader" style="width:100%; min-height: 420px; background:#000;"></div>

        <div id="start" class="position-absolute top-50 start-50 translate-middle w-100 p-4 text-center text-white">
          <i class="bi bi-camera-video" style="font-size: 3rem;"></i>
          <p class="mt-2 mb-3">Ödeme yapmak için kamerayı aç.</p>
          <button class="btn btn-brand btn-lg px-5 rounded-pill" type="button" onclick="startCam()">Kamerayı Aç</button>

          <div class="mt-4 pt-3 border-top border-white border-opacity-25">
            <div class="small text-white-50 mb-2">Kamera çalışmıyorsa kodu elle gir</div>
            <div class="input-group input-group-lg">
              <input id="manualKod" class="form-control" placeholder="Token" inputmode="text" autocomplete="off">
              <button class="btn btn-outline-light" type="button" onclick="goManual()">Gönder</button>
            </div>
          </div>
        </div>

        <div id="status" class="position-absolute bottom-0 w-100 p-2 text-center text-white" style="display:none; background: rgba(0,0,0,0.65);">
          Kamera başlatılıyor...
        </div>
      </div>
      <div class="card-footer" id="footer" style="display:none; background: rgba(255,255,255,0.06);">
        <button class="btn btn-outline-danger w-100" type="button" onclick="stopCam()"><i class="bi bi-x-circle me-1"></i>Kamerayı Kapat</button>
      </div>
    </div>
  </div>
</div>

<script>
const qr = new Html5Qrcode('reader');
const startEl = document.getElementById('start');
const statusEl = document.getElementById('status');
const footerEl = document.getElementById('footer');
const manualKodEl = document.getElementById('manualKod');

function goManual() {
  const kod = (manualKodEl?.value || '').trim();
  if (!kod) return;
  window.location.href = <?= json_encode(url('/odeme?token=')) ?> + encodeURIComponent(kod);
}

manualKodEl?.addEventListener('keydown', (e) => {
  if (e.key === 'Enter') {
    e.preventDefault();
    goManual();
  }
});

function resetUI() {
  startEl.style.display = 'block';
  statusEl.style.display = 'none';
  footerEl.style.display = 'none';
  statusEl.textContent = '';
}

function onScan(decodedText) {
  qr.stop().then(() => resetUI());

  statusEl.style.display = 'block';
  statusEl.innerHTML = '<span class="spinner-border spinner-border-sm text-success"></span> Okundu, yönlendiriliyor...';

  // If QR contains a URL with ?token=... or ?t=..., always redirect into this MVC app.
  const m = decodedText.match(/(?:\?|&)(?:token|t)=([^&]+)/i);
  if (m && m[1]) {
    window.location.href = <?= json_encode(url('/odeme?token=')) ?> + encodeURIComponent(m[1]);
    return;
  }

  // If QR only contains the token
  if (!decodedText.includes('http')) {
    window.location.href = <?= json_encode(url('/odeme?token=')) ?> + encodeURIComponent(decodedText);
    return;
  }

  // Otherwise treat it as a plain URL
  if (decodedText.startsWith('http')) {
    window.location.href = decodedText;
    return;
  }

  alert('Geçersiz QR: ' + decodedText);
}

function startCam() {
  startEl.style.display = 'none';
  statusEl.style.display = 'block';
  statusEl.textContent = 'Kamera başlatılıyor...';

  const config = { fps: 10, qrbox: { width: 250, height: 250 } };
  qr.start({ facingMode: 'environment' }, config, onScan)
    .then(() => {
      statusEl.style.display = 'none';
      footerEl.style.display = 'block';
    })
    .catch((err) => {
      console.error(err);
      alert('Kamera başlatılamadı. İzinleri kontrol edin.\n\nHata: ' + err);
      resetUI();
    });
}

function stopCam() {
  qr.stop().then(() => resetUI()).catch(() => resetUI());
}
</script>
