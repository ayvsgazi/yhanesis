<?php
declare(strict_types=1);

namespace App\Services;

final class Mailer
{
    private static bool $phpMailerLoaded = false;
    private const LOG_DIR = APP_ROOT . '/storage/logs';
    private const LOG_FILE = APP_ROOT . '/storage/logs/mailer.log';

    private static function loadPHPMailer(): bool
    {
        if (self::$phpMailerLoaded) {
            return class_exists(\PHPMailer\PHPMailer\PHPMailer::class);
        }
        self::$phpMailerLoaded = true;

        if (class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
            return true;
        }

        foreach (self::libraryFiles() as $file) {
            if (!is_file($file)) {
                return false;
            }
        }

        foreach (self::libraryFiles() as $file) {
            require_once $file;
        }

        return class_exists(\PHPMailer\PHPMailer\PHPMailer::class);
    }

    public static function getLibraryFileStatuses(): array
    {
        $statuses = [];
        foreach (self::libraryFiles() as $file) {
            $statuses[] = [
                'path' => $file,
                'exists' => is_file($file),
            ];
        }
        return $statuses;
    }

    private static function libraryFiles(): array
    {
        return [
            APP_ROOT . '/app/Utils/Exception.php',
            APP_ROOT . '/app/Utils/PHPMailer.php',
            APP_ROOT . '/app/Utils/SMTP.php',
        ];
    }

    public function send(string $toEmail, string $toName, string $subject, string $htmlBody): bool
    {
        if ($this->sendWithPHPMailer($toEmail, $toName, $subject, $htmlBody)) {
            self::writeLog('INFO', 'Mail gonderildi', [
                'to' => $toEmail,
                'subject' => $subject,
                'transport' => 'smtp',
            ]);
            return true;
        }

        $headers = [];
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-type: text/html; charset=UTF-8';
        $headers[] = 'From: ' . SMTP_FROM_NAME . ' <' . SMTP_FROM_EMAIL . '>';
        if (!\function_exists('mail')) {
            self::writeLog('ERROR', 'PHP mail() fonksiyonu kullanilamiyor', [
                'to' => $toEmail,
                'subject' => $subject,
            ]);
            return false;
        }

        $sent = @\mail($toEmail, $subject, $htmlBody, implode("\r\n", $headers));
        self::writeLog($sent ? 'INFO' : 'ERROR', $sent ? 'Mail gonderildi' : 'PHP mail() gonderimi basarisiz', [
            'to' => $toEmail,
            'subject' => $subject,
            'transport' => 'mail()',
        ]);

        return $sent;
    }

    private function sendWithPHPMailer(string $toEmail, string $toName, string $subject, string $htmlBody): bool
    {
        if (!self::loadPHPMailer()) {
            self::writeLog('ERROR', 'PHPMailer dosyalari yuklenemedi', [
                'to' => $toEmail,
                'subject' => $subject,
            ]);
            return false;
        }

        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = SMTP_PORT;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($toEmail, $toName);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            return (bool) $mail->send();
        } catch (\Throwable $e) {
            error_log('Mailer error: ' . $e->getMessage());
            self::writeLog('ERROR', 'SMTP gonderimi basarisiz', [
                'to' => $toEmail,
                'subject' => $subject,
                'error' => $e->getMessage(),
                'host' => SMTP_HOST,
                'port' => (string) SMTP_PORT,
                'user' => SMTP_USER,
            ]);
            return false;
        }
    }

    public static function getLastLogEntry(): ?array
    {
        if (!is_file(self::LOG_FILE)) {
            return null;
        }

        $lines = @file(self::LOG_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines) || $lines === []) {
            return null;
        }

        $lastLine = trim((string) end($lines));
        if ($lastLine === '') {
            return null;
        }

        $decoded = json_decode($lastLine, true);
        return is_array($decoded) ? $decoded : ['raw' => $lastLine];
    }

    private static function writeLog(string $level, string $message, array $context = []): void
    {
        self::ensureLogDirectory();

        $payload = [
            'time' => date('Y-m-d H:i:s'),
            'level' => $level,
            'message' => $message,
            'context' => $context,
        ];

        @file_put_contents(self::LOG_FILE, json_encode($payload, JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND);
    }

    private static function ensureLogDirectory(): void
    {
        if (!is_dir(self::LOG_DIR)) {
            @mkdir(self::LOG_DIR, 0775, true);
        }
    }

    public function loginOtpBody(string $name, string $code): string
    {
        $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $code = htmlspecialchars($code, ENT_QUOTES, 'UTF-8');
        return "
        <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
            <h2 style='margin:0 0 10px; color:#0d6efd;'>Giris Dogrulama</h2>
            <p style='margin:0 0 12px;'>Merhaba <strong>{$name}</strong>,</p>
            <p style='margin:0 0 16px;'>Yonetim paneline giris yapmak icin asagidaki 6 haneli kodu kullanin:</p>
            <div style='background:#f8f9fa; padding:18px; font-size:28px; font-weight:700; letter-spacing:6px; text-align:center; border-radius:10px;'>
                {$code}
            </div>
            <p style='color:#666; font-size:12px; margin:16px 0 0;'>Bu kodu siz talep etmediyseniz, sifrenizi degistirmenizi oneririz.</p>
        </div>
        ";
    }

    public function activationBody(string $name, string $activateUrl): string
    {
        $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $activateUrlEsc = htmlspecialchars($activateUrl, ENT_QUOTES, 'UTF-8');
        return "
        <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
            <h2 style='margin:0 0 10px; color:#198754;'>Hesap Aktivasyonu</h2>
            <p style='margin:0 0 12px;'>Merhaba <strong>{$name}</strong>,</p>
            <p style='margin:0 0 16px;'>Hesabinizi aktif etmek icin asagidaki baglantiya tiklayin:</p>
            <p style='margin:0 0 16px;'><a href='{$activateUrlEsc}' style='display:inline-block; padding:10px 14px; background:#198754; color:#fff; text-decoration:none; border-radius:8px;'>Hesabi Aktif Et</a></p>
            <p style='color:#666; font-size:12px; margin:16px 0 0;'>Baglanti bir sure sonra gecersiz olur. Bu islemi siz yapmadiysaniz bu maili yok sayabilirsiniz.</p>
        </div>
        ";
    }

    public function genericOtpBody(string $title, string $code): string
    {
        $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $code = htmlspecialchars($code, ENT_QUOTES, 'UTF-8');
        return "
        <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
            <h2 style='margin:0 0 10px; color:#dc3545;'>{$title}</h2>
            <p style='margin:0 0 16px;'>Islemi tamamlamak icin asagidaki kodu girin:</p>
            <div style='background:#fff3f3; padding:18px; font-size:28px; font-weight:700; letter-spacing:6px; text-align:center; border-radius:10px; border:1px dashed #dc3545;'>
                {$code}
            </div>
        </div>
        ";
    }
}
