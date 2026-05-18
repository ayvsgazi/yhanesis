<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Services\Otp;

final class Meal extends Model
{
    public function findActiveForDate(int $kurumId, string $date): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM ogunler WHERE kurum_id = ? AND ogun_tarihi = ? AND is_active = 1 ORDER BY created_at DESC LIMIT 1');
        $stmt->execute([$kurumId, $date]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findActiveByTokenForDate(string $token, string $date): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM ogunler WHERE token = ? AND ogun_tarihi = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$token, $date]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function startNew(int $kurumId, string $date): array
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('UPDATE ogunler SET is_active = 0 WHERE kurum_id = ? AND ogun_tarihi = ? AND is_active = 1')->execute([$kurumId, $date]);

            $token = null;
            for ($i = 0; $i < 10; $i++) {
                $candidate = Otp::shortToken(8);
                try {
                    $stmt = $this->db->prepare('INSERT INTO ogunler (kurum_id, ogun_tarihi, token, is_active) VALUES (?, ?, ?, 1)');
                    $stmt->execute([$kurumId, $date, $candidate]);
                    $token = $candidate;
                    break;
                } catch (\Throwable $e) {
                    if ($e instanceof \PDOException && (string)$e->getCode() === '23000') {
                        continue;
                    }
                    throw $e;
                }
            }

            if ($token === null) {
                throw new \RuntimeException('Öğün tokeni üretilemedi.');
            }

            $id = (int)$this->db->lastInsertId();
            $stmt = $this->db->prepare('SELECT * FROM ogunler WHERE ogun_id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if (!$row) {
                throw new \RuntimeException('Öğün kaydı bulunamadı.');
            }

            $this->db->commit();
            return $row;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function listRecentPayments(int $ogunId, int $limit = 20): array
    {
        $stmt = $this->db->prepare(
            'SELECT i.islem_id, i.tarih, i.tutar, k.ad, k.soyad, k.email
             FROM islemler i
             JOIN kullanicilar k ON k.kullanici_id = i.kullanici_id
             WHERE i.ogun_id = ? AND i.tutar < 0
             ORDER BY i.tarih DESC
             LIMIT ' . (int)$limit
        );
        $stmt->execute([$ogunId]);
        return $stmt->fetchAll();
    }

    public function stats(int $ogunId): array
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS adet, COALESCE(SUM(ABS(tutar)), 0) AS toplam FROM islemler WHERE ogun_id = ? AND tutar < 0');
        $stmt->execute([$ogunId]);
        $row = $stmt->fetch() ?: [];
        return [
            'adet' => (int)($row['adet'] ?? 0),
            'toplam' => (float)($row['toplam'] ?? 0),
        ];
    }
}
