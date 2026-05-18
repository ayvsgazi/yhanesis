<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\Mailer;
use PDO;

final class HealthController extends Controller
{
    public function index(): void
    {
        $mailTest = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $mailTest = $this->handleMailTest();
        }

        $this->render('health/index', [
            'report' => $this->buildReport(),
            'mailTest' => $mailTest,
        ]);
    }

    private function handleMailTest(): array
    {
        if (!csrf_validate()) {
            return [
                'ok' => false,
                'message' => 'Guvenlik dogrulamasi basarisiz.',
            ];
        }

        $toEmail = trim((string)($_POST['test_email'] ?? ''));
        if ($toEmail === '' || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return [
                'ok' => false,
                'message' => 'Gecerli bir test e-postasi girin.',
            ];
        }

        $mailer = new Mailer();
        $body = $mailer->genericOtpBody('Saglik Kontrolu Test Maili', substr(bin2hex(random_bytes(4)), 0, 8));
        $ok = $mailer->send($toEmail, 'Health Check', 'Yhanesis test maili', $body);

        return [
            'ok' => $ok,
            'message' => $ok
                ? 'Test maili gonderildi. Gelen kutusu ve spam klasorunu kontrol et.'
                : 'Test maili gonderilemedi. SMTP veya sunucu mail cikisi incelenmeli.',
            'email' => $toEmail,
        ];
    }

    private function buildReport(): array
    {
        $environment = $this->environmentChecks();
        $database = $this->databaseChecks();
        $mailer = $this->mailerChecks();

        return [
            'generated_at' => date('Y-m-d H:i:s'),
            'environment' => $environment,
            'database' => $database,
            'mailer' => $mailer,
            'failures' => $this->collectFailures($environment, $database, $mailer),
            'last_mail_log' => Mailer::getLastLogEntry(),
        ];
    }

    private function environmentChecks(): array
    {
        $checks = [];

        $checks[] = $this->check(
            APP_ENV !== '',
            'APP_ENV',
            APP_ENV !== '' ? APP_ENV : 'Bos',
            'Uygulama ortami tanimli olmali.'
        );

        $checks[] = $this->check(
            APP_NAME !== '',
            'APP_NAME',
            APP_NAME !== '' ? APP_NAME : 'Bos',
            'Uygulama adi bos gorunuyor.'
        );

        $siteUrlValid = SITE_URL !== '' && filter_var(SITE_URL, FILTER_VALIDATE_URL);
        $checks[] = $this->check(
            (bool)$siteUrlValid,
            'SITE_URL',
            SITE_URL !== '' ? SITE_URL : 'Bos',
            'Site URL gecersiz veya bos.'
        );

        $checks[] = $this->check(
            is_dir(APP_ROOT . '/app') && is_dir(APP_ROOT . '/config'),
            'Temel dizinler',
            APP_ROOT,
            'app/ veya config/ dizini eksik gorunuyor.'
        );

        return $checks;
    }

    private function databaseChecks(): array
    {
        $checks = [];
        $checks[] = $this->check(DB_HOST !== '', 'DB_HOST', DB_HOST !== '' ? DB_HOST : 'Bos', 'Veritabani host bos.');
        $checks[] = $this->check(DB_NAME !== '', 'DB_NAME', DB_NAME !== '' ? DB_NAME : 'Bos', 'Veritabani adi bos.');
        $checks[] = $this->check(DB_USER !== '', 'DB_USER', DB_USER !== '' ? DB_USER : 'Bos', 'Veritabani kullanicisi bos.');
        $checks[] = $this->check(DB_PASS !== '', 'DB_PASS', $this->maskSecret(DB_PASS), 'Veritabani sifresi bos.');

        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

            $currentDb = (string)($pdo->query('SELECT DATABASE()')->fetchColumn() ?: '');
            $tableCount = (int)($pdo->query(
                "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = " . $pdo->quote(DB_NAME)
            )->fetchColumn() ?: 0);

            $checks[] = $this->check(
                true,
                'PDO baglantisi',
                'Baglandi. Aktif veritabani: ' . $currentDb . ', tablo sayisi: ' . $tableCount,
                ''
            );
        } catch (\Throwable $e) {
            $checks[] = $this->check(false, 'PDO baglantisi', 'Baglanamadi', $e->getMessage());
        }

        return $checks;
    }

    private function mailerChecks(): array
    {
        $checks = [];

        $checks[] = $this->check(SMTP_HOST !== '', 'SMTP_HOST', SMTP_HOST !== '' ? SMTP_HOST : 'Bos', 'SMTP host bos.');
        $checks[] = $this->check(SMTP_USER !== '', 'SMTP_USER', SMTP_USER !== '' ? SMTP_USER : 'Bos', 'SMTP kullanicisi bos.');
        $checks[] = $this->check(SMTP_PASS !== '', 'SMTP_PASS', $this->maskSecret(SMTP_PASS), 'SMTP sifresi bos.');
        $checks[] = $this->check(SMTP_PORT > 0, 'SMTP_PORT', (string)SMTP_PORT, 'SMTP port gecersiz.');
        $checks[] = $this->check(
            SMTP_FROM_EMAIL !== '' && filter_var(SMTP_FROM_EMAIL, FILTER_VALIDATE_EMAIL),
            'SMTP_FROM_EMAIL',
            SMTP_FROM_EMAIL !== '' ? SMTP_FROM_EMAIL : 'Bos',
            'Gonderici e-posta adresi gecersiz.'
        );

        foreach (Mailer::getLibraryFileStatuses() as $fileStatus) {
            $checks[] = $this->check(
                (bool) $fileStatus['exists'],
                'PHPMailer dosyasi',
                (string) $fileStatus['path'],
                'Gerekli PHPMailer dosyasi bulunamadi.'
            );
        }

        $checks[] = $this->check(
            \function_exists('mail'),
            'PHP mail()',
            \function_exists('mail') ? 'Kullanilabilir' : 'Yok',
            'Native mail() fonksiyonu bu hostta kapali olabilir.'
        );

        $socketCheck = $this->smtpSocketCheck();
        $checks[] = $this->check(
            $socketCheck['ok'],
            'SMTP soket baglantisi',
            $socketCheck['detail'],
            $socketCheck['hint']
        );

        $logFile = APP_ROOT . '/storage/logs/mailer.log';
        $checks[] = $this->check(
            is_dir(APP_ROOT . '/storage') || @mkdir(APP_ROOT . '/storage', 0775, true),
            'Storage dizini',
            APP_ROOT . '/storage',
            'Log dizini olusturulamadi veya yazilamiyor olabilir.'
        );
        $checks[] = $this->check(
            !is_file($logFile) || is_writable($logFile) || is_writable(dirname($logFile)),
            'Mail log yazimi',
            $logFile,
            'Mailer log dosyasina yazilamiyor.'
        );

        return $checks;
    }

    private function smtpSocketCheck(): array
    {
        $scheme = SMTP_PORT === 465 ? 'ssl' : 'tcp';
        $target = $scheme . '://' . SMTP_HOST . ':' . SMTP_PORT;
        $errno = 0;
        $errstr = '';

        $socket = @stream_socket_client($target, $errno, $errstr, 5);
        if ($socket === false) {
            return [
                'ok' => false,
                'detail' => 'Erisilemedi: ' . $target,
                'hint' => trim($errstr) !== '' ? $errstr . ' (kod ' . $errno . ')' : 'SMTP host/port erisimi basarisiz.',
            ];
        }

        fclose($socket);

        return [
            'ok' => true,
            'detail' => 'Baglandi: ' . $target,
            'hint' => '',
        ];
    }

    private function check(bool $ok, string $label, string $value, string $hint): array
    {
        return [
            'ok' => $ok,
            'label' => $label,
            'value' => $value,
            'hint' => $hint,
            'suggestion' => $ok ? '' : $this->suggestFix($label, $hint),
        ];
    }

    private function collectFailures(array ...$sections): array
    {
        $failures = [];

        foreach ($sections as $section) {
            foreach ($section as $item) {
                if (!($item['ok'] ?? false)) {
                    $failures[] = $item;
                }
            }
        }

        return $failures;
    }

    private function suggestFix(string $label, string $hint): string
    {
        return match ($label) {
            'PDO baglantisi' => 'DB host, veritabani adi, kullanici ve sifreyi hosting panelindeki aktif bilgilerle karsilastir.',
            'SMTP soket baglantisi' => 'SMTP host ve port bilgisini kontrol et; host firewall veya provider cikisi engelliyor olabilir.',
            'SMTP_PASS' => 'SMTP sifresinin dogru oldugunu ve mailbox tarafinda degismedigini kontrol et.',
            'SMTP_USER' => 'Mailbox kullanicisinin tam e-posta adresiyle girildiginden emin ol.',
            'SMTP_FROM_EMAIL' => 'Gonderici adresi genelde mailbox adresiyle ayni olmali.',
            'PHP mail()' => 'Hosting tarafinda native mail kapaliysa SMTP uzerinden gonderim calismali; aksi halde sunucu destegi gerekir.',
            'PHPMailer dosyasi' => 'utils altindaki PHPMailer, SMTP ve Exception dosyalarinin deploy edildigini dogrula.',
            default => $hint !== '' ? $hint : 'Bu alani ilgili config veya sunucu ayariyla tekrar kontrol et.',
        };
    }

    private function maskSecret(string $value): string
    {
        if ($value === '') {
            return 'Bos';
        }

        $length = strlen($value);
        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        return substr($value, 0, 2) . str_repeat('*', max(2, $length - 4)) . substr($value, -2);
    }
}
