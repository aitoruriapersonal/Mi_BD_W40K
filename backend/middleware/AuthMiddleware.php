<?php

class AuthMiddleware {
    private static function b64urlEncode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function b64urlDecode(string $data): string {
        $padding = 4 - (strlen($data) % 4);
        if ($padding < 4) {
            $data .= str_repeat('=', $padding);
        }
        return (string) base64_decode(strtr($data, '-_', '+/'));
    }

    public static function generateToken(array $payload): string {
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $payload['iat'] = time();
        $payload['exp'] = time() + JWT_EXPIRY;

        $headerEncoded = self::b64urlEncode(json_encode($header));
        $payloadEncoded = self::b64urlEncode(json_encode($payload));
        $signature = hash_hmac('sha256', $headerEncoded . '.' . $payloadEncoded, JWT_SECRET, true);

        return $headerEncoded . '.' . $payloadEncoded . '.' . self::b64urlEncode($signature);
    }

    public static function validateToken(string $token): array|false {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }

        [$header, $payload, $signature] = $parts;
        $expectedSignature = self::b64urlEncode(hash_hmac('sha256', $header . '.' . $payload, JWT_SECRET, true));

        if (!hash_equals($expectedSignature, $signature)) {
            return false;
        }

        $payloadData = json_decode(self::b64urlDecode($payload), true);
        if (!is_array($payloadData)) {
            return false;
        }

        if (($payloadData['exp'] ?? 0) < time()) {
            return false;
        }

        return $payloadData;
    }

    public static function requireAuth(): array {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            json_response(['error' => 'Token no proporcionado'], 401);
            exit;
        }

        $payload = self::validateToken(trim($matches[1]));
        if ($payload === false) {
            json_response(['error' => 'Token inválido o expirado'], 401);
            exit;
        }

        return $payload;
    }
}
