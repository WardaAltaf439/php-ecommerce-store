<?php
// Email bhejta hai. MAIL_MODE 'log' ho to file mein save karta hai, 'smtp' ho to asli email.
// SMTP fail ho jaye to bhi order kabhi nahi rukta: email file mein save ho jati hai.
class Mailer
{
    public static function send(string $to, string $subject, string $html): bool
    {
        $to      = str_replace(["\r", "\n"], '', $to);
        $subject = str_replace(["\r", "\n"], ' ', $subject);

        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        if ((defined('MAIL_MODE') ? MAIL_MODE : 'log') === 'smtp') {
            try {
                self::smtp($to, $subject, $html);
                return true;
            } catch (Throwable $e) {
                self::logError('SMTP failed: ' . $e->getMessage());
            }
        }

        return self::saveToFile($to, $subject, $html);
    }

    public static function logError(string $message): void
    {
        $dir = self::dir();
        file_put_contents($dir . '/errors.log', '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL, FILE_APPEND);
    }

    private static function dir(): string
    {
        $dir = dirname(APP_ROOT) . '/storage/emails';

        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        return $dir;
    }

    private static function saveToFile(string $to, string $subject, string $html): bool
    {
        $name = date('Ymd-His') . '-' . substr(bin2hex(random_bytes(3)), 0, 6) . '-'
              . preg_replace('/[^a-z0-9@._-]/i', '_', $to) . '.html';

        $header = '<!-- To: ' . htmlspecialchars($to, ENT_QUOTES) . ' | Subject: ' . htmlspecialchars($subject, ENT_QUOTES) . ' -->' . PHP_EOL;

        return file_put_contents(self::dir() . '/' . $name, $header . $html) !== false;
    }

    private static function smtp(string $to, string $subject, string $html): void
    {
        $host   = SMTP_HOST;
        $port   = (int) SMTP_PORT;
        $secure = defined('SMTP_SECURE') ? SMTP_SECURE : 'tls';
        $from   = str_replace(["\r", "\n"], '', defined('MAIL_FROM') && MAIL_FROM ? MAIL_FROM : SMTP_USER);
        $name   = str_replace(["\r", "\n"], '', defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : SITE_NAME);

        $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port, $errno, $errstr, 10);

        if (!$fp) {
            throw new RuntimeException("Could not connect to $host:$port ($errstr)");
        }

        stream_set_timeout($fp, 10);

        try {
            self::expect($fp, [220]);
            self::command($fp, 'EHLO localhost', [250]);

            if ($secure === 'tls') {
                self::command($fp, 'STARTTLS', [220]);

                if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new RuntimeException('Could not start TLS.');
                }

                self::command($fp, 'EHLO localhost', [250]);
            }

            self::command($fp, 'AUTH LOGIN', [334]);
            self::command($fp, base64_encode(SMTP_USER), [334]);
            self::command($fp, base64_encode(SMTP_PASS), [235]);
            self::command($fp, 'MAIL FROM:<' . $from . '>', [250]);
            self::command($fp, 'RCPT TO:<' . $to . '>', [250, 251]);
            self::command($fp, 'DATA', [354]);

            $headers = [
                'Date: ' . date('r'),
                'From: =?UTF-8?B?' . base64_encode($name) . '?= <' . $from . '>',
                'To: <' . $to . '>',
                'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];

            // base64 body mein "." wali line nahi aa sakti, isliye dot-stuffing ki zaroorat nahi
            fwrite($fp, implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($html)) . "\r\n.\r\n");
            self::expect($fp, [250]);

            fwrite($fp, "QUIT\r\n");
        } finally {
            fclose($fp);
        }
    }

    private static function command($fp, string $command, array $okCodes): void
    {
        fwrite($fp, $command . "\r\n");
        self::expect($fp, $okCodes);
    }

    private static function expect($fp, array $okCodes): void
    {
        $line = '';
        $code = 0;

        do {
            $line = fgets($fp, 515);

            if ($line === false) {
                throw new RuntimeException('SMTP connection closed unexpectedly.');
            }

            $code = (int) substr($line, 0, 3);
        } while (isset($line[3]) && $line[3] === '-');

        if (!in_array($code, $okCodes, true)) {
            throw new RuntimeException('Unexpected SMTP reply: ' . trim($line));
        }
    }
}
