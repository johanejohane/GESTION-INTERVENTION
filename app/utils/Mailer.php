<?php

declare(strict_types=1);

namespace app\utils;

/**
 * Envoi d'e-mails.
 *  - développement : aucun envoi réel, le message est écrit dans app/log/mail.log
 *  - production    : mail() de PHP (nécessite un serveur de messagerie configuré)
 */
final class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        if (is_dev()) {
            $entry = sprintf(
                "[%s] To: %s\nSubject: %s\n\n%s\n%s\n",
                date('Y-m-d H:i:s'),
                $to,
                $subject,
                $body,
                str_repeat('-', 60)
            );

            return @file_put_contents(__DIR__ . '/../log/mail.log', $entry, FILE_APPEND | LOCK_EX) !== false;
        }

        $host = parse_url(app_url(), PHP_URL_HOST) ?: 'localhost';
        $headers = "From: noreply@{$host}\r\nContent-Type: text/plain; charset=UTF-8";

        return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
    }
}