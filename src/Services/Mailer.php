<?php

declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;

/**
 * Mailer service. Sends transactional emails (welcome, order confirmation,
 * password reset, notifications). In local development (MAIL_TO_DISK=true)
 * emails are written to /storage/mail instead of being sent, so the flow can
 * be tested without an SMTP server.
 */
final class Mailer
{
    /**
     * @return bool True on success.
     */
    public static function send(string $toEmail, string $toName, string $subject, string $htmlBody): bool
    {
        /** @var array<string,mixed> $cfg */
        $cfg = (require BASE_PATH . '/config/config.php')['mail'];

        if ($cfg['to_disk'] || !class_exists(PHPMailer::class)) {
            return self::writeToDisk($toEmail, $subject, $htmlBody);
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $cfg['host'];
            $mail->Port       = (int) $cfg['port'];
            $mail->SMTPAuth   = $cfg['user'] !== '';
            $mail->Username   = $cfg['user'];
            $mail->Password   = $cfg['pass'];
            if ($cfg['encryption']) {
                $mail->SMTPSecure = $cfg['encryption'];
            }
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($cfg['from_addr'], $cfg['from_name']);
            $mail->addAddress($toEmail, $toName);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = strip_tags($htmlBody);
            return $mail->send();
        } catch (\Throwable $e) {
            error_log('Mailer error: ' . $e->getMessage());
            return false;
        }
    }

    private static function writeToDisk(string $toEmail, string $subject, string $htmlBody): bool
    {
        $dir = BASE_PATH . '/storage/mail';
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        $safe = preg_replace('/[^a-zA-Z0-9._-]/', '_', $toEmail);
        $file = sprintf('%s/%s.html', $dir, uniqid($safe . '_', true));
        $doc = "<!-- To: {$toEmail} | Subject: {$subject} -->\n<h1>{$subject}</h1>\n{$htmlBody}";
        return file_put_contents($file, $doc) !== false;
    }
}
