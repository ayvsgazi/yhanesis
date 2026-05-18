<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Institution;
use App\Models\Meal;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\User;

final class SefController extends Controller
{
    public function index(): void
    {
        $this->requireRole('sef');
        $kurum = (new Institution())->findById((int)$_SESSION['kurum_id']);
        $this->render('sef/index', ['kurum' => $kurum]);
    }

    public function users(): void
    {
        $this->requireRole('sef');

        $kid = (int)$_SESSION['kurum_id'];
        $userModel = new User();
        $mesaj = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $action = (string)($_POST['action'] ?? '');

                try {
                    if ($action === 'add') {
                        $ad = trim((string)($_POST['ad'] ?? ''));
                        $soyad = trim((string)($_POST['soyad'] ?? ''));
                        $email = trim((string)($_POST['email'] ?? ''));
                        $sifre = (string)($_POST['sifre'] ?? '');
                        $rol = (string)($_POST['rol'] ?? 'kullanici');
                        if (!in_array($rol, ['kullanici', 'bakiye_yoneticisi'], true)) {
                            $rol = 'kullanici';
                        }

                        $userModel->createUser(
                            $kid,
                            $ad,
                            $soyad,
                            $email,
                            password_hash($sifre, PASSWORD_DEFAULT),
                            $rol,
                            1,
                            null,
                            null,
                            0.0
                        );
                        $mesaj = '<div class="alert alert-success">Kullanıcı eklendi.</div>';
                    } elseif ($action === 'update') {
                        $id = (int)($_POST['id'] ?? 0);
                        $ad = trim((string)($_POST['ad'] ?? ''));
                        $soyad = trim((string)($_POST['soyad'] ?? ''));
                        $email = trim((string)($_POST['email'] ?? ''));
                        $userModel->sefUpdateUser($id, $kid, $ad, $soyad, $email);
                        $mesaj = '<div class="alert alert-success">Kullanıcı güncellendi.</div>';
                    } elseif ($action === 'set_password') {
                        $id = (int)($_POST['id'] ?? 0);
                        $newPass = (string)($_POST['new_password'] ?? '');
                        $u = $userModel->findById($id);
                        if ($u && (int)$u['kurum_id'] === $kid && in_array((string)$u['rol'], ['kullanici', 'bakiye_yoneticisi'], true)) {
                            $userModel->setPassword($id, password_hash($newPass, PASSWORD_DEFAULT));
                            $mesaj = '<div class="alert alert-success">Şifre güncellendi.</div>';
                        } else {
                            $mesaj = '<div class="alert alert-danger">Yetkisiz işlem.</div>';
                        }
                    } elseif ($action === 'delete') {
                        $id = (int)($_POST['id'] ?? 0);
                        $u = $userModel->findById($id);
                        if ($u && (int)$u['kurum_id'] === $kid && in_array((string)$u['rol'], ['kullanici', 'bakiye_yoneticisi'], true)) {
                            $userModel->delete($id);
                            $mesaj = '<div class="alert alert-success">Kullanıcı silindi.</div>';
                        } else {
                            $mesaj = '<div class="alert alert-danger">Yetkisiz işlem.</div>';
                        }
                    }
                } catch (\Throwable $e) {
                    $mesaj = '<div class="alert alert-danger">Hata: ' . e($e->getMessage()) . '</div>';
                }
            }
        }

        $users = $userModel->listByInstitution($kid, ['kullanici', 'bakiye_yoneticisi']);
        $this->render('sef/kullanicilar', ['mesaj' => $mesaj, 'users' => $users]);
    }

    public function menu(): void
    {
        $this->requireRole('sef');
        $kid = (int)$_SESSION['kurum_id'];

        $menuModel = new Menu();
        $mesaj = '';

        if (isset($_GET['sil'])) {
            $menuId = (int)$_GET['sil'];
            if ($menuId > 0) {
                $menuModel->delete($kid, $menuId);
                $mesaj = '<div class="alert alert-success">Menü silindi.</div>';
            }
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                try {
                    $tarih = (string)($_POST['tarih'] ?? date('Y-m-d'));
                    $menuModel->upsert(
                        $kid,
                        $tarih,
                        (($_POST['corba'] ?? '') !== '') ? (string)$_POST['corba'] : null,
                        (($_POST['ana_yemek'] ?? '') !== '') ? (string)$_POST['ana_yemek'] : null,
                        (($_POST['ara_sicak'] ?? '') !== '') ? (string)$_POST['ara_sicak'] : null,
                        (($_POST['salata'] ?? '') !== '') ? (string)$_POST['salata'] : null,
                        (($_POST['tatli'] ?? '') !== '') ? (string)$_POST['tatli'] : null,
                        (($_POST['icecek'] ?? '') !== '') ? (string)$_POST['icecek'] : null,
                        (($_POST['diger'] ?? '') !== '') ? (string)$_POST['diger'] : null
                    );
                    $mesaj = '<div class="alert alert-success">Menü kaydedildi.</div>';
                } catch (\Throwable $e) {
                    $mesaj = '<div class="alert alert-danger">Hata: ' . e($e->getMessage()) . '</div>';
                }
            }
        }

        $menuler = $menuModel->listRecent($kid, 30);
        $this->render('sef/menu', ['mesaj' => $mesaj, 'menuler' => $menuler]);
    }

    public function transactions(): void
    {
        $this->requireRole('sef');
        $kid = (int)$_SESSION['kurum_id'];

        $q = isset($_GET['k']) ? (string)$_GET['k'] : null;
        $t = isset($_GET['t']) ? (string)$_GET['t'] : null;

        $hareketler = (new Transaction())->listForInstitution($kid, $q, $t, 100);
        $this->render('sef/hareketler', ['hareketler' => $hareketler, 'k' => $q ?? '', 't' => $t ?? '']);
    }

    public function qr(): void
    {
        $this->requireRole('sef');
        $this->redirect('/sef/canli');
    }

    public function live(): void
    {
        $this->requireRole('sef');

        $kid = (int)$_SESSION['kurum_id'];
        $bugun = date('Y-m-d');

        $instModel = new Institution();
        $mealModel = new Meal();

        $mesaj = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $action = (string)($_POST['action'] ?? '');
                if ($action === 'start_meal') {
                    if (((string)($_POST['confirm_start'] ?? '')) !== '1') {
                        $mesaj = '<div class="alert alert-warning">Yeni öğün başlatmak için onay verin.</div>';
                        goto render;
                    }

                    try {
                        $aktif = $mealModel->findActiveForDate($kid, $bugun);
                        if ($aktif) {
                            $createdAt = (string)($aktif['created_at'] ?? '');
                            if ($createdAt !== '' && (time() - strtotime($createdAt)) < 30) {
                                $mesaj = '<div class="alert alert-warning">Az önce yeni öğün başlatıldı. Lütfen 30 saniye bekleyin.</div>';
                                goto render;
                            }
                        }

                        $mealModel->startNew($kid, $bugun);
                        flash_set('success', 'Yeni öğün başlatıldı.');
                        $this->redirect('/sef/canli');
                    } catch (\Throwable $e) {
                        $mesaj = '<div class="alert alert-danger">Hata: ' . e($e->getMessage()) . '</div>';
                    }
                }
            }
        }

        render:
        $kurum = $instModel->findById($kid);
        $ogun = $mealModel->findActiveForDate($kid, $bugun);
        $odemeler = $ogun ? $mealModel->listRecentPayments((int)$ogun['ogun_id'], 20) : [];
        $istatistik = $ogun ? $mealModel->stats((int)$ogun['ogun_id']) : ['adet' => 0, 'toplam' => 0.0];

        $this->render('sef/canli', [
            'mesaj' => $mesaj,
            'kurum' => $kurum,
            'ogun' => $ogun,
            'odemeler' => $odemeler,
            'istatistik' => $istatistik,
            'bugun' => $bugun,
        ]);
    }

    public function settings(): void
    {
        $this->requireRole('sef');
        $kid = (int)$_SESSION['kurum_id'];
        $instModel = new Institution();
        $mesaj = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $ucret = (float)($_POST['yemek_ucreti'] ?? 0);
                $instModel->updateMealPrice($kid, $ucret);
                $mesaj = '<div class="alert alert-success">Ücret güncellendi.</div>';
            }
        }

        $kurum = $instModel->findById($kid);
        $this->render('sef/ayarlar', ['mesaj' => $mesaj, 'kurum' => $kurum]);
    }

    public function archive(): void
    {
        $this->requireRole('sef');
        $kid = (int)$_SESSION['kurum_id'];
        $db = Database::getInstance()->getConnection();
        $mesaj = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $action = (string)($_POST['action'] ?? '');
                $donem = trim((string)($_POST['donem_etiket'] ?? ''));

                if ($action === 'arsivle' && $donem !== '') {
                    try {
                        $db->beginTransaction();

                        // Prevent duplicate period labels for this institution
                        $chk = $db->prepare('SELECT 1 FROM arsiv_islemler WHERE kurum_id = ? AND donem_etiket = ? LIMIT 1');
                        $chk->execute([$kid, $donem]);
                        if ($chk->fetchColumn()) {
                            throw new \RuntimeException('Bu dönem etiketi zaten arşivlenmiş. Farklı bir etiket girin.');
                        }

                        // Archive users snapshot
                        $sqlUsers = "INSERT INTO arsiv_kullanicilar (kurum_id, kurum_adi, kurum_kodu, ad, soyad, email, rol, bakiye, donem_etiket)
                                    SELECT q.kurum_id, q.kurum_adi, q.kurum_kodu, k.ad, k.soyad, k.email, k.rol, k.bakiye, ?
                                    FROM kullanicilar k
                                    JOIN kurumlar q ON q.kurum_id = k.kurum_id
                                    WHERE k.kurum_id = ?";
                        $db->prepare($sqlUsers)->execute([$donem, $kid]);

                        // Archive transactions
                        $sqlTx = "INSERT INTO arsiv_islemler (kurum_id, kurum_adi, kurum_kodu, kullanici_ad_soyad, kullanici_email, kullanici_rol, tutar, aciklama, tarih, donem_etiket)
                                  SELECT q.kurum_id, q.kurum_adi, q.kurum_kodu,
                                         CONCAT(k.ad, ' ', k.soyad), k.email, k.rol,
                                         i.tutar, i.aciklama, i.tarih, ?
                                  FROM islemler i
                                  JOIN kullanicilar k ON k.kullanici_id = i.kullanici_id
                                  JOIN kurumlar q ON q.kurum_id = i.kurum_id
                                  WHERE i.kurum_id = ?";
                        $db->prepare($sqlTx)->execute([$donem, $kid]);

                        // Clear live transactions for this institution
                        $db->prepare('DELETE FROM islemler WHERE kurum_id = ?')->execute([$kid]);

                        $db->commit();
                        $mesaj = '<div class="alert alert-success">Dönem arşivlendi ve canlı hareketler temizlendi.</div>';
                    } catch (\Throwable $e) {
                        if ($db->inTransaction()) {
                            $db->rollBack();
                        }
                        $mesaj = '<div class="alert alert-danger">Hata: ' . e($e->getMessage()) . '</div>';
                    }
                } elseif ($action === 'geri_al' && $donem !== '') {
                    try {
                        $db->beginTransaction();

                        $silArsiv = isset($_POST['arsivi_sil']) && (string)$_POST['arsivi_sil'] === '1';

                        // Replace current live transactions with the selected archive
                        $db->prepare('DELETE FROM islemler WHERE kurum_id = ?')->execute([$kid]);

                        // Ensure archive exists
                        $chk = $db->prepare('SELECT COUNT(*) FROM arsiv_islemler WHERE kurum_id = ? AND donem_etiket = ?');
                        $chk->execute([$kid, $donem]);
                        $count = (int)$chk->fetchColumn();
                        if ($count === 0) {
                            throw new \RuntimeException('Seçilen dönem için arşiv kaydı bulunamadı.');
                        }

                        // Restore transactions for users that still exist (match by email)
                        $sqlRestore = "INSERT INTO islemler (kullanici_id, kurum_id, tutar, aciklama, tarih)
                                       SELECT k.kullanici_id, a.kurum_id, a.tutar, a.aciklama, a.tarih
                                       FROM arsiv_islemler a
                                       JOIN kullanicilar k ON k.email = a.kullanici_email
                                       WHERE a.kurum_id = ? AND a.donem_etiket = ?";
                        $db->prepare($sqlRestore)->execute([$kid, $donem]);

                        // Optional: restore balances from snapshot (only for still-existing users)
                        $sqlBal = "UPDATE kullanicilar k
                                  JOIN arsiv_kullanicilar a ON a.email = k.email AND a.kurum_id = k.kurum_id
                                  SET k.bakiye = a.bakiye
                                  WHERE k.kurum_id = ? AND a.donem_etiket = ?";
                        $db->prepare($sqlBal)->execute([$kid, $donem]);

                        if ($silArsiv) {
                            $db->prepare('DELETE FROM arsiv_islemler WHERE kurum_id = ? AND donem_etiket = ?')->execute([$kid, $donem]);
                            $db->prepare('DELETE FROM arsiv_kullanicilar WHERE kurum_id = ? AND donem_etiket = ?')->execute([$kid, $donem]);
                        }

                        $db->commit();
                        $mesaj = $silArsiv
                            ? '<div class="alert alert-warning">Geri yükleme tamamlandı. Arşiv kaydı silindi.</div>'
                            : '<div class="alert alert-success">Geri yükleme tamamlandı. Arşiv kaydı korunuyor.</div>';
                    } catch (\Throwable $e) {
                        if ($db->inTransaction()) {
                            $db->rollBack();
                        }
                        $mesaj = '<div class="alert alert-danger">Geri alma hatası: ' . e($e->getMessage()) . '</div>';
                    }
                }
            }
        }

        $donemler = $db->prepare('SELECT DISTINCT donem_etiket FROM arsiv_kullanicilar WHERE kurum_id = ? ORDER BY donem_etiket DESC');
        $donemler->execute([$kid]);
        $donemler = $donemler->fetchAll(\PDO::FETCH_COLUMN);

        $secili = isset($_GET['donem']) ? (string)$_GET['donem'] : '';
        $aranan = isset($_GET['kisi']) ? (string)$_GET['kisi'] : '';
        $arsivIslemler = [];
        if ($secili !== '') {
            $sql = 'SELECT * FROM arsiv_islemler WHERE kurum_id = ? AND donem_etiket = ?';
            $params = [$kid, $secili];
            if (trim($aranan) !== '') {
                $sql .= ' AND kullanici_ad_soyad LIKE ?';
                $params[] = '%' . trim($aranan) . '%';
            }
            $sql .= ' ORDER BY tarih DESC LIMIT 200';
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $arsivIslemler = $stmt->fetchAll();
        }

        $this->render('sef/arsiv', [
            'mesaj' => $mesaj,
            'donemler' => $donemler,
            'secili_donem' => $secili,
            'aranan_kisi' => $aranan,
            'arsiv_islemler' => $arsivIslemler,
        ]);
    }
}
