<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM kullanicilar WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM kullanicilar WHERE kullanici_id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function setVerificationToken(int $userId, ?string $token, ?string $expires): bool
    {
        $stmt = $this->db->prepare('UPDATE kullanicilar SET verification_token = ?, token_expires = ? WHERE kullanici_id = ?');
        return (bool)$stmt->execute([$token, $expires, $userId]);
    }

    public function activateByToken(string $token): bool
    {
        $stmt = $this->db->prepare("UPDATE kullanicilar
            SET is_verified = 1, verification_token = NULL, token_expires = NULL, verified_at = NOW()
            WHERE verification_token = ? AND (token_expires IS NULL OR token_expires > NOW())");
        $stmt->execute([$token]);
        return $stmt->rowCount() > 0;
    }

    public function createUser(
        int $kurumId,
        string $ad,
        string $soyad,
        string $email,
        string $passwordHash,
        string $rol,
        int $isVerified,
        ?string $verificationToken,
        ?string $tokenExpires,
        float $bakiye = 0.0
    ): bool {
        $stmt = $this->db->prepare("INSERT INTO kullanicilar
            (kurum_id, ad, soyad, email, sifre, bakiye, rol, is_verified, verification_token, token_expires)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        return (bool)$stmt->execute([
            $kurumId,
            $ad,
            $soyad,
            $email,
            $passwordHash,
            $bakiye,
            $rol,
            $isVerified,
            $verificationToken,
            $tokenExpires,
        ]);
    }

    public function updateBalance(int $userId, float $newBalance): bool
    {
        $stmt = $this->db->prepare('UPDATE kullanicilar SET bakiye = ? WHERE kullanici_id = ?');
        return (bool)$stmt->execute([$newBalance, $userId]);
    }

    public function incrementBalance(int $userId, float $amount): bool
    {
        $stmt = $this->db->prepare('UPDATE kullanicilar SET bakiye = bakiye + ? WHERE kullanici_id = ?');
        return (bool)$stmt->execute([$amount, $userId]);
    }

    public function setPassword(int $userId, string $passwordHash): bool
    {
        $stmt = $this->db->prepare('UPDATE kullanicilar SET sifre = ? WHERE kullanici_id = ?');
        return (bool)$stmt->execute([$passwordHash, $userId]);
    }

    public function delete(int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kullanicilar WHERE kullanici_id = ?');
        return (bool)$stmt->execute([$userId]);
    }

    public function allWithInstitution(): array
    {
        $sql = "SELECT k.*, q.kurum_adi
                FROM kullanicilar k
                LEFT JOIN kurumlar q ON q.kurum_id = k.kurum_id
                ORDER BY k.ad, k.soyad";
        return $this->db->query($sql)->fetchAll();
    }

    public function listByInstitution(int $kurumId, array $roles): array
    {
        if (count($roles) === 0) {
            $stmt = $this->db->prepare('SELECT * FROM kullanicilar WHERE kurum_id = ? ORDER BY ad, soyad');
            $stmt->execute([$kurumId]);
            return $stmt->fetchAll();
        }

        $placeholders = implode(',', array_fill(0, count($roles), '?'));
        $stmt = $this->db->prepare("SELECT * FROM kullanicilar WHERE kurum_id = ? AND rol IN ($placeholders) ORDER BY ad, soyad");
        $stmt->execute(array_merge([$kurumId], $roles));
        return $stmt->fetchAll();
    }

    public function searchUsersByName(int $kurumId, string $q): array
    {
        $q = trim($q);
        $stmt = $this->db->prepare("SELECT * FROM kullanicilar
            WHERE kurum_id = ? AND rol = 'kullanici' AND (ad LIKE ? OR soyad LIKE ?)");
        $stmt->execute([$kurumId, "%$q%", "%$q%"]);
        return $stmt->fetchAll();
    }

    public function adminUpdateUser(int $userId, int $kurumId, string $ad, string $soyad, string $email, string $rol, float $bakiye, int $isVerified): bool
    {
        $stmt = $this->db->prepare('UPDATE kullanicilar SET kurum_id = ?, ad = ?, soyad = ?, email = ?, rol = ?, bakiye = ?, is_verified = ? WHERE kullanici_id = ?');
        return (bool)$stmt->execute([$kurumId, $ad, $soyad, $email, $rol, $bakiye, $isVerified, $userId]);
    }

    public function sefUpdateUser(int $userId, int $kurumId, string $ad, string $soyad, string $email): bool
    {
        $stmt = $this->db->prepare("UPDATE kullanicilar SET ad = ?, soyad = ?, email = ? WHERE kullanici_id = ? AND kurum_id = ?");
        return (bool)$stmt->execute([$ad, $soyad, $email, $userId, $kurumId]);
    }
}
