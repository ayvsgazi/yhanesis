<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Transaction extends Model
{
    public function hasRecentPayment(int $userId, int $kurumId, int $minutes = 3): bool
    {
        $stmt = $this->db->prepare("SELECT islem_id FROM islemler
            WHERE kullanici_id = ? AND kurum_id = ?
              AND tarih > DATE_SUB(NOW(), INTERVAL ? MINUTE)
            ORDER BY tarih DESC LIMIT 1");
        $stmt->execute([$userId, $kurumId, $minutes]);
        return (bool)$stmt->fetch();
    }

    public function create(int $userId, int $kurumId, float $amount, string $description, ?int $ogunId = null): bool
    {
        if ($ogunId === null) {
            $stmt = $this->db->prepare('INSERT INTO islemler (kullanici_id, kurum_id, tutar, aciklama) VALUES (?, ?, ?, ?)');
            return (bool)$stmt->execute([$userId, $kurumId, $amount, $description]);
        }

        $stmt = $this->db->prepare('INSERT INTO islemler (kullanici_id, kurum_id, ogun_id, tutar, aciklama) VALUES (?, ?, ?, ?, ?)');
        return (bool)$stmt->execute([$userId, $kurumId, $ogunId, $amount, $description]);
    }

    public function hasMealPayment(int $userId, int $ogunId): bool
    {
        $stmt = $this->db->prepare('SELECT islem_id FROM islemler WHERE ogun_id = ? AND kullanici_id = ? AND tutar < 0 ORDER BY tarih DESC LIMIT 1');
        $stmt->execute([$ogunId, $userId]);
        return (bool)$stmt->fetch();
    }

    public function listForUser(int $userId, int $limit = 50): array
    {
        $stmt = $this->db->prepare('SELECT * FROM islemler WHERE kullanici_id = ? ORDER BY tarih DESC LIMIT ' . (int)$limit);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function listForInstitution(int $kurumId, ?string $nameQuery = null, ?string $type = null, int $limit = 100): array
    {
        $sql = "SELECT i.*, k.ad, k.soyad FROM islemler i
                JOIN kullanicilar k ON k.kullanici_id = i.kullanici_id
                WHERE i.kurum_id = ?";
        $params = [$kurumId];

        if ($nameQuery !== null && trim($nameQuery) !== '') {
            $sql .= ' AND (k.ad LIKE ? OR k.soyad LIKE ?)';
            $q = '%' . trim($nameQuery) . '%';
            $params[] = $q;
            $params[] = $q;
        }

        if ($type === 'yukleme') {
            $sql .= ' AND i.tutar > 0';
        } elseif ($type === 'harcama') {
            $sql .= ' AND i.tutar < 0';
        }

        $sql .= ' ORDER BY i.tarih DESC LIMIT ' . (int)$limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function adminReport(?int $kurumId, ?int $userId, int $limit = 200): array
    {
        $sql = "SELECT i.*, k.ad, k.soyad, q.kurum_adi
                FROM islemler i
                JOIN kullanicilar k ON k.kullanici_id = i.kullanici_id
                JOIN kurumlar q ON q.kurum_id = i.kurum_id
                WHERE 1=1";
        $params = [];
        if ($kurumId) {
            $sql .= ' AND i.kurum_id = ?';
            $params[] = $kurumId;
        }
        if ($userId) {
            $sql .= ' AND i.kullanici_id = ?';
            $params[] = $userId;
        }
        $sql .= ' ORDER BY i.tarih DESC LIMIT ' . (int)$limit;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
