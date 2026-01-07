<?php
class Auth
{
    // Secret key for signing the token - change in production!
    private static $secret_key = 'SuaChaveSecretaSuperSegura123';
    private static $algorithm = 'HS256';

    // Helper: Base64 URL safe encoding (no padding, replace +/ with -_)
    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }

    // Generate a JWT token
    public static function generateToken(array $payload): string
    {
        $header = [
            'typ' => 'JWT',
            'alg' => self::$algorithm,
        ];
        $headerEncoded = self::base64UrlEncode(json_encode($header));
        $payloadEncoded = self::base64UrlEncode(json_encode($payload));
        $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", self::$secret_key, true);
        $signatureEncoded = self::base64UrlEncode($signature);
        return "$headerEncoded.$payloadEncoded.$signatureEncoded";
    }

    // Verify token and return payload if valid, otherwise false
    public static function verifyToken(string $token)
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            error_log('Token does not have 3 parts.');
            return false;
        }
        list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;
        // Recreate signature using the same base64url encoding
        $expectedSignature = self::base64UrlEncode(
            hash_hmac('sha256', "$headerEncoded.$payloadEncoded", self::$secret_key, true)
        );
        if (!hash_equals($expectedSignature, $signatureEncoded)) {
            error_log("Signature mismatch. Expected: $expectedSignature, Received: $signatureEncoded");
            return false;
        }
        // Decode payload and optionally check expiration
        $payloadJson = self::base64UrlDecode($payloadEncoded);
        $payload = json_decode($payloadJson, true);
        if (isset($payload['exp']) && time() > $payload['exp']) {
            error_log('Token expired.');
            return false;
        }
        return $payload; // valid
    }

    // Check token from request, output JSON error if invalid
    public static function check()
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        error_log("Auth Header Received: $authHeader");
        if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $token = $matches[1];
            $payload = self::verifyToken($token);
            if ($payload !== false) {
                // Token is valid; you could store user info in a session if needed
                return true;
            }
            // Invalid token
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Token inválido ou expirado.']);
            http_response_code(401);
            exit;
        }
        // No token provided
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Token ausente no cabeçalho Authorization.']);
        http_response_code(401);
        exit;
    }
}
