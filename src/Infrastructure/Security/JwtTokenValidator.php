<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use JsonException;

use function base64_decode;
use function base64_encode;
use function count;
use function explode;
use function hash_equals;
use function hash_hmac;
use function json_decode;
use function rtrim;
use function strtr;

use const JSON_THROW_ON_ERROR;

final readonly class JwtTokenValidator implements TokenValidatorInterface
{
    public function __construct(
        private string $secretKey,
    ) {}

    public function validate(string $token): ?TokenPayload
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $parts;

        $expectedSignature = $this->base64UrlEncode(
            hash_hmac('sha256', "{$header}.{$payload}", $this->secretKey, true),
        );

        if (!hash_equals($expectedSignature, $signature)) {
            return null;
        }

        try {
            /** @var array{sub: string, email: string, exp: int} $data */
            $data = json_decode($this->base64UrlDecode($payload), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }

        $tokenPayload = new TokenPayload(
            userId: $data['sub'],
            email: $data['email'],
            expiresAt: $data['exp'],
        );

        if ($tokenPayload->isExpired()) {
            return null;
        }

        return $tokenPayload;
    }

    private function base64UrlDecode(string $data): string
    {
        $decoded = base64_decode(strtr($data, '-_', '+/'), true);

        return $decoded !== false ? $decoded : '';
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
