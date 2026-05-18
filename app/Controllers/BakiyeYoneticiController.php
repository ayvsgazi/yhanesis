<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Transaction;
use App\Models\User;

final class BakiyeYoneticiController extends Controller
{
    public function index(): void
    {
        $this->requireRole('bakiye_yoneticisi');

        $kid = (int)$_SESSION['kurum_id'];
        $mesaj = '';
        $kullanicilar = [];

        $userModel = new User();
        $txModel = new Transaction();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!csrf_validate()) {
                $mesaj = '<div class="alert alert-danger">Güvenlik doğrulaması başarısız.</div>';
            } else {
                $action = (string)($_POST['action'] ?? '');

                if ($action === 'ara') {
                    $aranan = (string)($_POST['aranan'] ?? '');
                    $kullanicilar = $userModel->searchUsersByName($kid, $aranan);
                    if (count($kullanicilar) === 0) {
                        $mesaj = '<div class="alert alert-warning">Kayıt bulunamadı.</div>';
                    }
                } elseif ($action === 'yukle') {
                    $uid = (int)($_POST['uid'] ?? 0);
                    $tutar = (float)($_POST['tutar'] ?? 0);

                    if ($tutar <= 0) {
                        $mesaj = '<div class="alert alert-warning">Tutar 0\'dan büyük olmalı.</div>';
                    } else {
                        $db = Database::getInstance()->getConnection();
                        $db->beginTransaction();
                        try {
                            // Ensure user is in same institution and role kullanici
                            $u = $userModel->findById($uid);
                            if (!$u || (int)$u['kurum_id'] !== $kid || (string)$u['rol'] !== 'kullanici') {
                                throw new \RuntimeException('Yetkisiz işlem.');
                            }
                            $userModel->incrementBalance($uid, $tutar);
                            $txModel->create($uid, $kid, $tutar, 'Gişe Yükleme (' . (string)($_SESSION['ad'] ?? '') . ')');
                            $db->commit();
                            $mesaj = '<div class="alert alert-success">Bakiye yüklendi.</div>';
                        } catch (\Throwable $e) {
                            if ($db->inTransaction()) {
                                $db->rollBack();
                            }
                            $mesaj = '<div class="alert alert-danger">Hata: ' . e($e->getMessage()) . '</div>';
                        }
                    }
                }
            }
        }

        $this->render('bakiye/index', [
            'mesaj' => $mesaj,
            'kullanicilar' => $kullanicilar,
        ]);
    }

    public function history(): void
    {
        $this->requireRole('bakiye_yoneticisi');

        $kid = (int)$_SESSION['kurum_id'];
        $db = Database::getInstance()->getConnection();

        $sql = "SELECT i.*, k.ad, k.soyad, k.email
                FROM islemler i
                JOIN kullanicilar k ON k.kullanici_id = i.kullanici_id
                WHERE i.kurum_id = ? AND i.aciklama LIKE 'Gişe%'
                ORDER BY i.tarih DESC LIMIT 100";
        $stmt = $db->prepare($sql);
        $stmt->execute([$kid]);
        $list = $stmt->fetchAll();

        $bugun = date('Y-m-d');
        $tStmt = $db->prepare("SELECT SUM(tutar) FROM islemler WHERE kurum_id = ? AND aciklama LIKE 'Gişe%' AND DATE(tarih) = ?");
        $tStmt->execute([$kid, $bugun]);
        $gunluk = (float)($tStmt->fetchColumn() ?: 0);

        $this->render('bakiye/gecmis', ['list' => $list, 'gunluk' => $gunluk]);
    }
}
