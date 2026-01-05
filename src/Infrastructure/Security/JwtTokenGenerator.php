<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\Auth\TokenGeneratorInterface;
use App\Domain\User\User;
use DateTimeImmutable;

use function base64_encode;
use function hash_hmac;
use function json_encode;
use function rtrim;
use function strtr;

use const JSON_THROW_ON_ERROR;

final readonly class JwtTokenGenerator implements TokenGeneratorInterface
{
    public function __construct(
        private string $secretKey,
    ) {}

    public function generate(User $user): string
    {
        $header = $this->base64UrlEncode(json_encode([
            'alg' => 'HS256',
            'typ' => 'JWT',
        ], JSON_THROW_ON_ERROR));

        $now = new DateTimeImmutable();
        $payload = $this->base64UrlEncode(json_encode([
            'sub' => $user->id->value(),
            'email' => $user->email,
            'iat' => $now->getTimestamp(),
            'exp' => $now->modify('+1 hour')->getTimestamp(),
        ], JSON_THROW_ON_ERROR));

        $signature = $this->base64UrlEncode(
            hash_hmac('sha256', "{$header}.{$payload}", $this->secretKey, true),
        );

        return "{$header}.{$payload}.{$signature}";
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
