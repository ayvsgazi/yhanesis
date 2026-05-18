<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Institution;
use App\Models\User;
use App\Services\Mailer;
use App\Services\Otp;

final class AuthController extends Controller
{
    public function login(): void
    {
        if (isset($_SESSION['kullanici_id'])) {
            $this->redirect($this->roleHome($_SESSION['rol'] ?? ''));
        }

        $mesaj = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $email = trim((string)($_POST['email'] ?? ''));
                $sifre = (string)($_POST['sifre'] ?? '');

                $userModel = new User();
                $kullanici = $userModel->findByEmail($email);

                if ($kullanici && password_verify($sifre, (string)$kullanici['sifre'])) {
                    if ($kullanici['rol'] === 'kullanici') {
                        if (!(int)$kullanici['is_verified']) {
                            $mesaj = '<div class="alert alert-warning">Hesabınız doğrulanmamış. E-postanızı kontrol edin.</div>';
                        } else {
                            $this->setSession($kullanici);
                            $dest = (string)($_SESSION['return_url'] ?? '/kullanici');
                            unset($_SESSION['return_url']);
                            $this->redirect($dest);
                        }
                    } else {
                        $otp = Otp::numericCode(6);
                        $expires = Otp::expiresAt('+10 minutes');
                        $userModel->setVerificationToken((int)$kullanici['kullanici_id'], $otp, $expires);

                        $mailer = new Mailer();
                        $sent = $mailer->send(
                            (string)$kullanici['email'],
                            (string)$kullanici['ad'],
                            'Güvenli Giriş Kodu',
                            $mailer->loginOtpBody((string)$kullanici['ad'], $otp)
                        );

                        $_SESSION['otp_user_id'] = (int)$kullanici['kullanici_id'];
                        $_SESSION['otp_user_email'] = (string)$kullanici['email'];

                        if (!$sent && APP_ENV !== 'production') {
                            $_SESSION['dev_otp'] = $otp;
                            $mesaj = '<div class="alert alert-warning">Mail gönderilemedi. Geliştirici modu: kod ekranda gösterilecek.</div>';
                        } elseif (!$sent) {
                            $mesaj = '<div class="alert alert-danger">Doğrulama kodu gönderilemedi. Mail ayarlarınızı kontrol edin.</div>';
                        }

                        if ($sent || APP_ENV !== 'production') {
                            $this->redirect('/auth/verify');
                        }
                    }
                } else {
                    $mesaj = '<div class="alert alert-danger">E-posta veya şifre hatalı.</div>';
                }
            }
        }

        $this->render('auth/login', ['mesaj' => $mesaj]);
    }

    public function verify(): void
    {
        if (!isset($_SESSION['otp_user_id'])) {
            flash_set('warning', 'Doğrulama için önce giriş yapın.');
            $this->redirect('/auth/login');
        }

        $mesaj = '';
        $kullaniciEmail = (string)($_SESSION['otp_user_email'] ?? 'e-postaniza');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $girilen = trim((string)($_POST['otp_kod'] ?? ''));
                $userId = (int)$_SESSION['otp_user_id'];

                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare('SELECT * FROM kullanicilar WHERE kullanici_id = ? AND verification_token = ? AND token_expires > NOW()');
                $stmt->execute([$userId, $girilen]);
                $kullanici = $stmt->fetch();

                if ($kullanici) {
                    $this->setSession($kullanici);
                    (new User())->setVerificationToken($userId, null, null);

                    unset($_SESSION['otp_user_id'], $_SESSION['otp_user_email'], $_SESSION['dev_otp']);

                    $dest = (string)($_SESSION['return_url'] ?? $this->roleHome($_SESSION['rol'] ?? ''));
                    unset($_SESSION['return_url']);
                    $this->redirect($dest);
                } else {
                    $mesaj = '<div class="alert alert-danger">Kod hatalı veya süresi dolmuş.</div>';
                }
            }
        }

        $this->render('auth/verify', [
            'mesaj' => $mesaj,
            'kullanici_email' => $kullaniciEmail,
            'dev_otp' => (APP_ENV !== 'production') ? ($_SESSION['dev_otp'] ?? null) : null,
        ]);
    }

    public function register(): void
    {
        if (isset($_SESSION['kullanici_id'])) {
            $this->redirect($this->roleHome($_SESSION['rol'] ?? ''));
        }

        $mesaj = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $ad = trim((string)($_POST['ad'] ?? ''));
                $soyad = trim((string)($_POST['soyad'] ?? ''));
                $email = trim((string)($_POST['email'] ?? ''));
                $sifre = (string)($_POST['sifre'] ?? '');
                $kurumKodu = trim((string)($_POST['kurum_kodu'] ?? ''));

                $inst = (new Institution())->findByCode($kurumKodu);
                if (!$inst) {
                    $mesaj = '<div class="alert alert-danger">Geçersiz kurum kodu.</div>';
                } else {
                    try {
                        $token = Otp::token(32);
                        $expires = Otp::expiresAt('+24 hours');

                        $ok = (new User())->createUser(
                            (int)$inst['kurum_id'],
                            $ad,
                            $soyad,
                            $email,
                            password_hash($sifre, PASSWORD_DEFAULT),
                            'kullanici',
                            0,
                            $token,
                            $expires,
                            0.0
                        );

                        if ($ok) {
                            $activateUrl = rtrim(SITE_URL, '/') . url('/auth/activate?token=' . urlencode($token));
                            $mailer = new Mailer();
                            $sent = $mailer->send($email, $ad . ' ' . $soyad, 'Hesap Aktivasyonu', $mailer->activationBody($ad, $activateUrl));

                            if (!$sent && APP_ENV !== 'production') {
                                $mesaj = '<div class="alert alert-success">Kayıt başarılı. (Dev) Aktivasyon linki: <a href="' . e($activateUrl) . '">Aktif Et</a></div>';
                            } elseif (!$sent) {
                                $mesaj = '<div class="alert alert-warning">Kayıt oluştu ama mail gönderilemedi. Yöneticiye bildirin.</div>';
                            } else {
                                $mesaj = '<div class="alert alert-success">Kayıt başarılı. E-postanızı doğrulayın.</div>';
                            }
                        } else {
                            $mesaj = '<div class="alert alert-danger">Kayıt oluşturulamadı.</div>';
                        }
                    } catch (\Throwable $e) {
                        $mesaj = '<div class="alert alert-danger">Hata: Mail adresi kullanılıyor olabilir.</div>';
                    }
                }
            }
        }

        $this->render('auth/register', ['mesaj' => $mesaj]);
    }

    public function activate(): void
    {
        $token = (string)($_GET['token'] ?? '');
        $ok = false;
        if ($token !== '') {
            $ok = (new User())->activateByToken($token);
        }

        $this->render('auth/activate', ['ok' => $ok]);
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/');
    }

    private function setSession(array $kullanici): void
    {
        $_SESSION['kullanici_id'] = (int)$kullanici['kullanici_id'];
        $_SESSION['ad'] = (string)$kullanici['ad'];
        $_SESSION['soyad'] = (string)$kullanici['soyad'];
        $_SESSION['email'] = (string)$kullanici['email'];
        $_SESSION['kurum_id'] = (int)$kullanici['kurum_id'];
        $_SESSION['rol'] = (string)$kullanici['rol'];
        $_SESSION['bakiye'] = (float)$kullanici['bakiye'];
    }
}
