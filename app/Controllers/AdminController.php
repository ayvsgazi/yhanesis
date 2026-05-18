<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Institution;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Mailer;
use App\Services\Otp;

final class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireRole('admin');
        $this->render('admin/index');
    }

    public function institutions(): void
    {
        $this->requireRole('admin');

        $instModel = new Institution();
        $mesaj = '';

        // Final delete confirm
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'confirm_delete') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $otp = trim((string)($_POST['otp_kod'] ?? ''));
                $expected = (string)($_SESSION['delete_kurum_otp'] ?? '');
                $expires = (int)($_SESSION['delete_kurum_expires'] ?? 0);
                $kurumId = (int)($_SESSION['delete_kurum_id'] ?? 0);

                if ($kurumId <= 1) {
                    $mesaj = '<div class="alert alert-danger">Bu kurum silinemez.</div>';
                } elseif ($expected !== '' && time() <= $expires && hash_equals($expected, $otp)) {
                    $db = Database::getInstance()->getConnection();
                    $db->beginTransaction();
                    try {
                        $db->prepare('DELETE FROM arsiv_kullanicilar WHERE kurum_id = ?')->execute([$kurumId]);
                        $db->prepare('DELETE FROM arsiv_islemler WHERE kurum_id = ?')->execute([$kurumId]);
                        $instModel->delete($kurumId);
                        $db->commit();
                        unset($_SESSION['delete_kurum_id'], $_SESSION['delete_kurum_otp'], $_SESSION['delete_kurum_expires']);
                        $mesaj = '<div class="alert alert-success">Kurum ve bağlı veriler silindi.</div>';
                    } catch (\Throwable $e) {
                        if ($db->inTransaction()) {
                            $db->rollBack();
                        }
                        $mesaj = '<div class="alert alert-danger">Silme başarısız: ' . e($e->getMessage()) . '</div>';
                    }
                } else {
                    $mesaj = '<div class="alert alert-danger">Kod hatalı veya süresi dolmuş.</div>';
                }
            }
        }

        // Start delete (password + mail OTP)
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'start_delete') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $kurumId = (int)($_POST['kurum_id'] ?? 0);
                $adminSifre = (string)($_POST['admin_sifre'] ?? '');

                if ($kurumId <= 1) {
                    $mesaj = '<div class="alert alert-danger">Bu kurum silinemez.</div>';
                } else {
                    $me = (new User())->findById((int)$_SESSION['kullanici_id']);
                    if (!$me || !password_verify($adminSifre, (string)$me['sifre'])) {
                        $mesaj = '<div class="alert alert-danger">Admin şifresi hatalı.</div>';
                    } else {
                        $otp = Otp::numericCode(6);
                        $_SESSION['delete_kurum_id'] = $kurumId;
                        $_SESSION['delete_kurum_otp'] = $otp;
                        $_SESSION['delete_kurum_expires'] = time() + 10 * 60;

                        $mailer = new Mailer();
                        $sent = $mailer->send(
                            (string)$me['email'],
                            (string)$me['ad'],
                            'Kurum Silme Onay Kodu',
                            $mailer->genericOtpBody('Kurum Silme Onayı', $otp)
                        );

                        if (!$sent && APP_ENV !== 'production') {
                            $mesaj = '<div class="alert alert-warning">Mail gönderilemedi. (Dev) Kod: <strong>' . e($otp) . '</strong></div>';
                        } elseif (!$sent) {
                            $mesaj = '<div class="alert alert-danger">Kod gönderilemedi. SMTP ayarlarını kontrol edin.</div>';
                        } else {
                            $mesaj = '<div class="alert alert-info">Onay kodu e-postanıza gönderildi.</div>';
                        }
                    }
                }
            }
        }

        // Add institution
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'add') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $adi = trim((string)($_POST['kurum_adi'] ?? ''));
                $kodu = trim((string)($_POST['kurum_kodu'] ?? ''));
                $ucret = (float)($_POST['yemek_ucreti'] ?? 0);

                try {
                    $instModel->create($adi, $kodu, $ucret);
                    $mesaj = '<div class="alert alert-success">Kurum oluşturuldu.</div>';
                } catch (\Throwable $e) {
                    $mesaj = '<div class="alert alert-danger">Hata: ' . e($e->getMessage()) . '</div>';
                }
            }
        }

        $kurumlar = $instModel->all();
        $deletePending = isset($_SESSION['delete_kurum_id'], $_SESSION['delete_kurum_otp'], $_SESSION['delete_kurum_expires']);

        $this->render('admin/kurumlar', [
            'mesaj' => $mesaj,
            'kurumlar' => $kurumlar,
            'delete_pending' => $deletePending,
            'pending_kurum_id' => (int)($_SESSION['delete_kurum_id'] ?? 0),
        ]);
    }

    public function users(): void
    {
        $this->requireRole('admin');

        $userModel = new User();
        $instModel = new Institution();
        $mesaj = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $action = (string)($_POST['action'] ?? '');

                try {
                    if ($action === 'add_user') {
                        $kurumId = (int)($_POST['kurum_id'] ?? 0);
                        $ad = trim((string)($_POST['ad'] ?? ''));
                        $soyad = trim((string)($_POST['soyad'] ?? ''));
                        $email = trim((string)($_POST['email'] ?? ''));
                        $sifre = (string)($_POST['sifre'] ?? '');
                        $rol = (string)($_POST['rol'] ?? 'kullanici');
                        $bakiye = (float)($_POST['bakiye'] ?? 0);
                        $isVerified = (int)($_POST['is_verified'] ?? 1);

                        $userModel->createUser(
                            $kurumId,
                            $ad,
                            $soyad,
                            $email,
                            password_hash($sifre, PASSWORD_DEFAULT),
                            $rol,
                            $isVerified,
                            null,
                            null,
                            $bakiye
                        );
                        $mesaj = '<div class="alert alert-success">Kullanıcı eklendi.</div>';
                    } elseif ($action === 'update_user') {
                        $id = (int)($_POST['id'] ?? 0);
                        $kurumId = (int)($_POST['kurum_id'] ?? 0);
                        $ad = trim((string)($_POST['ad'] ?? ''));
                        $soyad = trim((string)($_POST['soyad'] ?? ''));
                        $email = trim((string)($_POST['email'] ?? ''));
                        $rol = (string)($_POST['rol'] ?? 'kullanici');
                        $bakiye = (float)($_POST['bakiye'] ?? 0);
                        $isVerified = (int)($_POST['is_verified'] ?? 1);

                        $userModel->adminUpdateUser($id, $kurumId, $ad, $soyad, $email, $rol, $bakiye, $isVerified);
                        $mesaj = '<div class="alert alert-success">Kullanıcı güncellendi.</div>';
                    } elseif ($action === 'set_password') {
                        $id = (int)($_POST['id'] ?? 0);
                        $newPass = (string)($_POST['new_password'] ?? '');
                        $userModel->setPassword($id, password_hash($newPass, PASSWORD_DEFAULT));
                        $mesaj = '<div class="alert alert-success">Şifre güncellendi.</div>';
                    } elseif ($action === 'delete_user') {
                        $id = (int)($_POST['id'] ?? 0);
                        if ($id === (int)$_SESSION['kullanici_id']) {
                            $mesaj = '<div class="alert alert-warning">Kendinizi silemezsiniz.</div>';
                        } else {
                            $userModel->delete($id);
                            $mesaj = '<div class="alert alert-success">Kullanıcı silindi.</div>';
                        }
                    }
                } catch (\Throwable $e) {
                    $mesaj = '<div class="alert alert-danger">Hata: ' . e($e->getMessage()) . '</div>';
                }
            }
        }

        $kullanicilar = $userModel->allWithInstitution();
        $kurumlar = $instModel->all();

        $this->render('admin/kullanicilar', [
            'mesaj' => $mesaj,
            'kullanicilar' => $kullanicilar,
            'kurumlar' => $kurumlar,
        ]);
    }

    public function transactions(): void
    {
        $this->requireRole('admin');

        $kid = isset($_GET['kid']) && $_GET['kid'] !== '' ? (int)$_GET['kid'] : null;
        $uid = isset($_GET['uid']) && $_GET['uid'] !== '' ? (int)$_GET['uid'] : null;

        $tModel = new Transaction();
        $islemler = $tModel->adminReport($kid, $uid, 200);

        $kurumlar = (new Institution())->all();

        // For user dropdown, only if kurum filter set
        $kullanicilar = [];
        if ($kid) {
            $kullanicilar = (new User())->listByInstitution($kid, ['kullanici']);
        }

        $this->render('admin/islemler', [
            'islemler' => $islemler,
            'kurumlar' => $kurumlar,
            'kullanicilar' => $kullanicilar,
            'fk' => $kid,
            'fu' => $uid,
        ]);
    }
}
