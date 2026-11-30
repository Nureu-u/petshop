<?php
declare(strict_types=1);

/**
 * Gửi email qua SMTP (không cần cài thư viện ngoài).
 * Cấu hình trong config/config.local.php, mục 'mail' (xem config.local.example.php).
 *
 * Dùng Gmail: bật xác minh 2 bước -> tạo "Mật khẩu ứng dụng" (App password) 16 ký tự
 * -> dán vào 'password'. KHÔNG dùng mật khẩu Gmail thường. Không commit file config.local.php.
 */
final class Mailer
{
    private static string $lastError = '';
    private static string $lastReply = '';

    /** Đã khai báo đủ thông tin gửi mail chưa. */
    public static function isConfigured(): bool
    {
        $c = (array) config('mail', []);
        return !empty($c['host']) && !empty($c['username']) && !empty($c['password']);
    }

    /** Phản hồi cuối cùng của máy chủ SMTP sau khi nhận thư (dùng để chẩn đoán). */
    public static function lastReply(): string
    {
        return self::$lastReply;
    }

    public static function lastError(): string
    {
        return self::$lastError;
    }

    /** Gửi 1 email HTML/văn bản. Trả về true nếu SMTP nhận thư. */
    public static function send(string $to, string $subject, string $htmlBody, ?string $textBody = null): bool
    {
        self::$lastError = '';
        self::$lastReply = '';
        if (!self::isConfigured()) {
            self::$lastError = 'Chưa cấu hình mail trong config.local.php.';
            return false;
        }
        $c      = (array) config('mail', []);
        $host   = (string) $c['host'];
        $secure = strtolower((string) ($c['secure'] ?? 'tls'));       // tls (587) | ssl (465) | none
        $port   = (int) ($c['port'] ?? ($secure === 'ssl' ? 465 : 587));
        $user   = (string) $c['username'];
        $pass   = str_replace(' ', '', (string) $c['password']);
        $from   = (string) ($c['from_email'] ?? $user);
        $name   = (string) ($c['from_name'] ?? 'PetShop');
        $timeout = 15;
        $fromDomain = (string) (substr(strrchr($from, '@') ?: '@localhost', 1) ?: 'localhost');

        $target = ($secure === 'ssl' ? 'ssl://' : '') . $host;
        $ctx = stream_context_create(['ssl' => [
            'verify_peer'      => (bool) ($c['verify_ssl'] ?? true),
            'verify_peer_name' => (bool) ($c['verify_ssl'] ?? true),
        ]]);
        $errno = 0;
        $errstr = '';
        $fp = @stream_socket_client("$target:$port", $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) {
            self::$lastError = "Không kết nối được SMTP $host:$port ($errstr)";
            return false;
        }
        stream_set_timeout($fp, $timeout);

        try {
            self::expect($fp, [220]);
            $ehlo = $_SERVER['SERVER_NAME'] ?? 'localhost';
            self::cmd($fp, "EHLO $ehlo", [250]);

            if ($secure === 'tls') {
                self::cmd($fp, 'STARTTLS', [220]);
                if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new RuntimeException('Không bật được mã hóa TLS.');
                }
                self::cmd($fp, "EHLO $ehlo", [250]);
            }

            self::cmd($fp, 'AUTH LOGIN', [334]);
            self::cmd($fp, base64_encode($user), [334]);
            self::cmd($fp, base64_encode($pass), [235]);
            self::cmd($fp, 'MAIL FROM:<' . $from . '>', [250]);
            self::cmd($fp, 'RCPT TO:<' . $to . '>', [250, 251]);
            self::cmd($fp, 'DATA', [354]);

            $text = $textBody ?? trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '</p>'], "\n", $htmlBody))));
            $boundary = 'b' . bin2hex(random_bytes(8));
            $headers = [
                'Date: ' . date('r'),
                'From: ' . self::encodeHeader($name) . " <$from>",
                'To: <' . $to . '>',
                'Subject: ' . self::encodeHeader($subject),
                'Message-ID: <' . bin2hex(random_bytes(8)) . '@' . $fromDomain . '>',
                'Reply-To: ' . $from,
                'MIME-Version: 1.0',
                "Content-Type: multipart/alternative; boundary=\"$boundary\"",
            ];
            $body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
                  . chunk_split(base64_encode($text))
                  . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
                  . chunk_split(base64_encode($htmlBody))
                  . "--$boundary--\r\n";
            // Base64 không có dòng bắt đầu bằng dấu chấm nên không cần dot-stuffing.
            fwrite($fp, implode("\r\n", $headers) . "\r\n\r\n" . $body . "\r\n.\r\n");
            self::$lastReply = trim(self::expect($fp, [250]));
            @self::cmd($fp, 'QUIT', [221]);
            fclose($fp);
            return true;
        } catch (Throwable $e) {
            self::$lastError = $e->getMessage();
            @fclose($fp);
            return false;
        }
    }

    private static function encodeHeader(string $s): string
    {
        return preg_match('/[^\x20-\x7E]/', $s) ? '=?UTF-8?B?' . base64_encode($s) . '?=' : $s;
    }

    private static function cmd($fp, string $line, array $ok): string
    {
        fwrite($fp, $line . "\r\n");
        return self::expect($fp, $ok);
    }

    /** Đọc phản hồi SMTP (có thể nhiều dòng) và kiểm tra mã. */
    private static function expect($fp, array $ok): string
    {
        $resp = '';
        while (($line = fgets($fp, 515)) !== false) {
            $resp .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        $code = (int) substr($resp, 0, 3);
        if (!in_array($code, $ok, true)) {
            throw new RuntimeException('SMTP lỗi: ' . trim($resp));
        }
        return $resp;
    }
}
