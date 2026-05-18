<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = [], bool $withLayout = true): void
    {
        $viewFile = APP_ROOT . '/app/Views/' . $view . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View dosyası bulunamadı. !!!!KRİTİK DOSYA HATASI!!!!: ' . htmlspecialchars($view);
            return;
        }

        extract($data, EXTR_SKIP);

        if ($withLayout) {
            require APP_ROOT . '/app/Views/layouts/header.php';
        }

        require $viewFile;

        if ($withLayout) {
            require APP_ROOT . '/app/Views/layouts/footer.php';
        }
    }

    protected function redirect(string $path): void
    {
        $target = $path;
        if (!preg_match('~^https?://~i', $target)) {
            $target = App::url($target);
        }

        header('Location: ' . $target);
        exit;
    }

    protected function requireLogin(): void
    {
        if (!isset($_SESSION['kullanici_id'])) {
            $_SESSION['return_url'] = $_SERVER['REQUEST_URI'] ?? '/';
            $this->redirect('/auth/login');
        }
    }

    protected function requireRole(string $role): void
    {
        $this->requireLogin();

        $currentRole = $_SESSION['rol'] ?? '';
        if ($currentRole === 'admin') {
            return;
        }
        if ($currentRole !== $role) {
            $this->redirect($this->roleHome($currentRole));
        }
    }

    protected function roleHome(string $role): string
    {
        return match ($role) {
            'admin' => '/admin',
            'sef' => '/sef',
            'bakiye_yoneticisi' => '/bakiye_yoneticisi',
            'kullanici' => '/kullanici',
            default => '/',
        };
    }
}
