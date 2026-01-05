<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Security;

use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Infrastructure\Security\JwtTokenGenerator;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class JwtTokenGeneratorTest extends TestCase
{
    private const string SECRET_KEY = 'test-secret-key';

    #[Test]
    public function it_generates_a_valid_jwt_token(): void
    {
        $generator = new JwtTokenGenerator(self::SECRET_KEY);
        $user = $this->createUser();

        $token = $generator->generate($user);

        self::assertNotEmpty($token);
        self::assertCount(3, explode('.', $token));
    }

    #[Test]
    public function it_generates_token_with_correct_payload(): void
    {
        $generator = new JwtTokenGenerator(self::SECRET_KEY);
        $user = $this->createUser();

        $token = $generator->generate($user);

        $parts = explode('.', $token);
        $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);

        self::assertSame($user->id->value(), $payload['sub']);
        self::assertSame($user->email, $payload['email']);
        self::assertArrayHasKey('iat', $payload);
        self::assertArrayHasKey('exp', $payload);
        self::assertGreaterThan($payload['iat'], $payload['exp']);
    }

    #[Test]
    public function it_generates_token_with_one_hour_expiration(): void
    {
        $generator = new JwtTokenGenerator(self::SECRET_KEY);
        $user = $this->createUser();

        $token = $generator->generate($user);

        $parts = explode('.', $token);
        $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);

        $expectedExpiration = $payload['iat'] + 3600;
        self::assertSame($expectedExpiration, $payload['exp']);
    }

    #[Test]
    public function it_generates_different_tokens_for_different_users(): void
    {
        $generator = new JwtTokenGenerator(self::SECRET_KEY);

        $user1 = $this->createUser('user1@example.com');
        $user2 = $this->createUser('user2@example.com');

        $token1 = $generator->generate($user1);
        $token2 = $generator->generate($user2);

        self::assertNotSame($token1, $token2);
    }

    private function createUser(string $email = 'test@example.com'): User
    {
        return User::create(
            id: Uuid::generate(),
            name: 'Test User',
            email: $email,
            password: 'hashed_password',
        );
    }
}
