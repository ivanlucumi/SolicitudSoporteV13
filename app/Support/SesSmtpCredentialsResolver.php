<?php

namespace App\Support;

/**
 * Resuelve y normaliza credenciales SMTP para endpoints AWS SES (SigV4 SMTP).
 *
 * AWS SES SMTP (`email-smtp.<region>.amazonaws.com`) no acepta direcciones de correo
 * como `MAIL_USERNAME` ni claves secretas IAM sin derivar como `MAIL_PASSWORD`.
 */
final class SesSmtpCredentialsResolver
{
    /**
     * Determina si el host SMTP corresponde a un endpoint AWS SES.
     */
    public static function isSesSmtpHost(?string $host): bool
    {
        if (! is_string($host)) {
            return false;
        }

        return (bool) preg_match('/^email-smtp\.[a-z0-9-]+\.amazonaws\.com$/i', trim($host));
    }

    /**
     * Extrae la región AWS desde un endpoint `email-smtp.<region>.amazonaws.com`.
     */
    public static function extractRegionFromHost(?string $host, ?string $fallbackRegion = 'us-east-2'): string
    {
        if (is_string($host) && preg_match('/^email-smtp\.([a-z0-9-]+)\.amazonaws\.com$/i', trim($host), $matches)) {
            return strtolower($matches[1]);
        }

        $fallback = is_string($fallbackRegion) ? trim($fallbackRegion) : '';

        return $fallback !== '' ? $fallback : 'us-east-2';
    }

    /**
     * Deriva la contraseña SMTP de AWS SES (algoritmo SigV4 oficial) a partir de AWS_SECRET_ACCESS_KEY.
     */
    public static function deriveSmtpPassword(string $secretAccessKey, string $region = 'us-east-2'): string
    {
        $kDate = hash_hmac('sha256', '11111111', 'AWS4' . $secretAccessKey, true);
        $kRegion = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', 'ses', $kRegion, true);
        $kTerminal = hash_hmac('sha256', 'aws4_request', $kService, true);
        $kMessage = hash_hmac('sha256', 'SendRawEmail', $kTerminal, true);

        return base64_encode("\x04" . $kMessage);
    }

    /**
     * Resuelve el par ['username' => ..., 'password' => ...] seguro para SMTP.
     *
     * @return array{username: ?string, password: ?string}
     */
    public static function resolve(
        ?string $host,
        ?string $username,
        ?string $password,
        ?string $awsKey,
        ?string $awsSecret,
        ?string $awsRegion = 'us-east-2'
    ): array {
        if (! self::isSesSmtpHost($host)) {
            return [
                'username' => $username,
                'password' => $password,
            ];
        }

        $cleanKey = is_string($awsKey) ? trim($awsKey) : '';
        $cleanSecret = is_string($awsSecret) ? trim($awsSecret) : '';

        if ($cleanKey === '' || $cleanSecret === '') {
            return [
                'username' => $username,
                'password' => $password,
            ];
        }

        $cleanUser = is_string($username) ? trim($username) : '';
        $region = self::extractRegionFromHost($host, $awsRegion);

        // AWS SES SMTP siempre rechaza correos (@) o usuarios vacíos con 535 Authentication Credentials Invalid.
        if ($cleanUser === '' || str_contains($cleanUser, '@')) {
            return [
                'username' => $cleanKey,
                'password' => self::deriveSmtpPassword($cleanSecret, $region),
            ];
        }

        // Si alguien colocó directamente AWS_ACCESS_KEY_ID + AWS_SECRET_ACCESS_KEY cruda en MAIL_PASSWORD, derivarla.
        if ($cleanUser === $cleanKey && is_string($password) && trim($password) === $cleanSecret) {
            return [
                'username' => $cleanKey,
                'password' => self::deriveSmtpPassword($cleanSecret, $region),
            ];
        }

        return [
            'username' => $username,
            'password' => $password,
        ];
    }
}

