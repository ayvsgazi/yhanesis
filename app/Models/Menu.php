<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Menu extends Model
{
    public function upsert(
        int $kurumId,
        string $tarih,
        ?string $corba,
        ?string $ana,
        ?string $ara,
        ?string $salata,
        ?string $tatli,
        ?string $icecek,
        ?string $diger
    ): bool {
        $sql = "INSERT INTO menuler (kurum_id, tarih, corba, ana_yemek, ara_sicak, salata, tatli, icecek, diger)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    corba=VALUES(corba),
                    ana_yemek=VALUES(ana_yemek),
                    ara_sicak=VALUES(ara_sicak),
                    salata=VALUES(salata),
                    tatli=VALUES(tatli),
                    icecek=VALUES(icecek),
                    diger=VALUES(diger)";
        $stmt = $this->db->prepare($sql);
        return (bool)$stmt->execute([$kurumId, $tarih, $corba, $ana, $ara, $salata, $tatli, $icecek, $diger]);
    }

    public function delete(int $kurumId, int $menuId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM menuler WHERE menu_id = ? AND kurum_id = ?');
        return (bool)$stmt->execute([$menuId, $kurumId]);
    }

    public function listRecent(int $kurumId, int $limit = 30): array
    {
        $stmt = $this->db->prepare('SELECT * FROM menuler WHERE kurum_id = ? ORDER BY tarih DESC LIMIT ' . (int)$limit);
        $stmt->execute([$kurumId]);
        return $stmt->fetchAll();
    }
}
