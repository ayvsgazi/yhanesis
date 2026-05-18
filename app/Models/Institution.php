<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Institution extends Model
{
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM kurumlar WHERE kurum_id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByCode(string $code): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM kurumlar WHERE kurum_kodu = ?');
        $stmt->execute([$code]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM kurumlar ORDER BY kurum_adi')->fetchAll();
    }

    public function create(string $name, string $code, float $mealPrice = 0.0): bool
    {
        $stmt = $this->db->prepare('INSERT INTO kurumlar (kurum_adi, kurum_kodu, yemek_ucreti) VALUES (?, ?, ?)');
        return (bool)$stmt->execute([$name, $code, $mealPrice]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kurumlar WHERE kurum_id = ?');
        return (bool)$stmt->execute([$id]);
    }

    public function incrementCash(int $id, float $amount): bool
    {
        $stmt = $this->db->prepare('UPDATE kurumlar SET toplam_kasa = toplam_kasa + ? WHERE kurum_id = ?');
        return (bool)$stmt->execute([$amount, $id]);
    }

    public function updateMealPrice(int $id, float $price): bool
    {
        $stmt = $this->db->prepare('UPDATE kurumlar SET yemek_ucreti = ? WHERE kurum_id = ?');
        return (bool)$stmt->execute([$price, $id]);
    }
}
