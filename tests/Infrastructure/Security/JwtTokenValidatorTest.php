<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Security;

use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Infrastructure\Security\JwtTokenGenerator;
use App\Infrastructure\Security\JwtTokenValidator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class JwtTokenValidatorTest extends TestCase
{
    private const string SECRET_KEY = 'test-secret-key';

    #[Test]
    public function it_validates_a_valid_token(): void
    {
        $generator = new JwtTokenGenerator(self::SECRET_KEY);
        $validator = new JwtTokenValidator(self::SECRET_KEY);
        $user = $this->createUser();

        $token = $generator->generate($user);
        $payload = $validator->validate($token);

        self::assertNotNull($payload);
        self::assertSame($user->id->value(), $payload->userId);
        self::assertSame($user->email, $payload->email);
        self::assertFalse($payload->isExpired());
    }

    #[Test]
    public function it_returns_null_for_invalid_token_format(): void
    {
        $validator = new JwtTokenValidator(self::SECRET_KEY);

        $payload = $validator->validate('invalid-token');

        self::assertNull($payload);
    }

    #[Test]
    public function it_returns_null_for_token_with_invalid_signature(): void
    {
        $generator = new JwtTokenGenerator(self::SECRET_KEY);
        $validator = new JwtTokenValidator('different-secret-key');
        $user = $this->createUser();

        $token = $generator->generate($user);
        $payload = $validator->validate($token);

        self::assertNull($payload);
    }

    #[Test]
    public function it_returns_null_for_tampered_token(): void
    {
        $generator = new JwtTokenGenerator(self::SECRET_KEY);
        $validator = new JwtTokenValidator(self::SECRET_KEY);
        $user = $this->createUser();

        $token = $generator->generate($user);
        $parts = explode('.', $token);
        $parts[1] = base64_encode('{"sub":"tampered","email":"hacker@example.com","iat":1234567890,"exp":9999999999}');
        $tamperedToken = implode('.', $parts);

        $payload = $validator->validate($tamperedToken);

        self::assertNull($payload);
    }

    #[Test]
    public function it_returns_null_for_expired_token(): void
    {
        $validator = new JwtTokenValidator(self::SECRET_KEY);

        $header = $this->base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = $this->base64UrlEncode(json_encode([
            'sub' => Uuid::generate()->value(),
            'email' => 'test@example.com',
            'iat' => time() - 7200,
            'exp' => time() - 3600,
        ]));
        $signature = $this->base64UrlEncode(
            hash_hmac('sha256', "{$header}.{$payload}", self::SECRET_KEY, true),
        );

        $expiredToken = "{$header}.{$payload}.{$signature}";

        $result = $validator->validate($expiredToken);

        self::assertNull($result);
    }

    #[Test]
    public function it_returns_null_for_empty_token(): void
    {
        $validator = new JwtTokenValidator(self::SECRET_KEY);

        $payload = $validator->validate('');

        self::assertNull($payload);
    }

    #[Test]
    public function it_returns_null_for_token_with_invalid_json_payload(): void
    {
        $validator = new JwtTokenValidator(self::SECRET_KEY);

        $header = $this->base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $invalidPayload = $this->base64UrlEncode('not-valid-json');
        $signature = $this->base64UrlEncode(
            hash_hmac('sha256', "{$header}.{$invalidPayload}", self::SECRET_KEY, true),
        );

        $token = "{$header}.{$invalidPayload}.{$signature}";

        $result = $validator->validate($token);

        self::assertNull($result);
    }

    private function createUser(): User
    {
        return User::create(
            id: Uuid::generate(),
            name: 'Test User',
            email: 'test@example.com',
            password: 'hashed_password',
        );
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
