<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Transaction;
use App\Models\User;

final class KullaniciController extends Controller
{
    public function index(): void
    {
        $this->requireRole('kullanici');
        $user = (new User())->findById((int)$_SESSION['kullanici_id']);
        $this->render('kullanici/index', ['user' => $user]);
    }

    public function history(): void
    {
        $this->requireRole('kullanici');
        $list = (new Transaction())->listForUser((int)$_SESSION['kullanici_id'], 50);
        $this->render('kullanici/gecmis', ['list' => $list]);
    }

    public function qr(): void
    {
        $this->requireRole('kullanici');
        $this->render('kullanici/qr_tara');
    }
}
