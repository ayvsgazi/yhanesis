<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Institution;
use App\Models\Meal;
use App\Models\Transaction;
use App\Models\User;

final class PaymentController extends Controller
{
    public function process(): void
    {
        $this->requireRole('kullanici');

        // Cache prevention
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        $token = trim((string)($_GET['token'] ?? ($_GET['t'] ?? '')));
        $userId = (int)$_SESSION['kullanici_id'];

        try {
            $instModel = new Institution();
            $mealModel = new Meal();
            $userModel = new User();
            $txModel = new Transaction();

            if ($token === '') {
                throw new \RuntimeException('Token eksik.');
            }

            $bugun = date('Y-m-d');
            $ogun = $mealModel->findActiveByTokenForDate($token, $bugun);
            if (!$ogun) {
                throw new \RuntimeException('Geçersiz veya süresi dolmuş token.');
            }

            $kurumId = (int)$ogun['kurum_id'];
            $ogunId = (int)$ogun['ogun_id'];

            $hedef = $instModel->findById($kurumId);
            if (!$hedef) {
                throw new \RuntimeException('Kurum bulunamadı.');
            }

            $user = $userModel->findById($userId);
            if (!$user) {
                throw new \RuntimeException('Kullanıcı bulunamadı.');
            }

            if ((int)$user['kurum_id'] !== (int)$hedef['kurum_id']) {
                throw new \RuntimeException('Hata: Sadece kendi kurumunuzda ödeme yapabilirsiniz.');
            }

            $tutar = (float)$hedef['yemek_ucreti'];
            $kurumId = (int)$hedef['kurum_id'];

            if ($txModel->hasMealPayment($userId, $ogunId)) {
                $this->render('payment/error', [
                    'title' => 'Ödeme Zaten Alındı',
                    'message' => 'Bu öğün için daha önce ödeme yaptınız.',
                ]);
                return;
            }

            $bakiye = (float)$user['bakiye'];
            if ($bakiye < $tutar) {
                $this->render('payment/insufficient_balance', ['tutar' => $tutar, 'bakiye' => $bakiye]);
                return;
            }

            $db = Database::getInstance()->getConnection();
            $db->beginTransaction();

            $yeni = $bakiye - $tutar;
            $userModel->updateBalance($userId, $yeni);
            $instModel->incrementCash($kurumId, $tutar);
            $txModel->create($userId, $kurumId, -$tutar, (string)$hedef['kurum_adi'] . ' Yemek', $ogunId);

            $db->commit();
            $_SESSION['bakiye'] = $yeni;

            $this->render('payment/success', ['tutar' => $tutar, 'yeni_bakiye' => $yeni]);
        } catch (\Throwable $e) {
            $db = Database::getInstance()->getConnection();
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $msg = $e->getMessage();
            if ($e instanceof \PDOException && (string)$e->getCode() === '23000') {
                $msg = 'Bu öğün için ödeme zaten alınmış olabilir.';
            }
            $this->render('payment/error', ['title' => 'İşlem Başarısız', 'message' => $msg]);
        }
    }
}
