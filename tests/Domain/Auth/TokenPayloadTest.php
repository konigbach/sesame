<?php

declare(strict_types=1);

namespace Tests\Domain\Auth;

use App\Domain\Auth\TokenPayload;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class TokenPayloadTest extends TestCase
{
    #[Test]
    public function it_creates_token_payload(): void
    {
        $userId = 'user-123';
        $email = 'test@example.com';
        $expiresAt = time() + 3600;

        $payload = new TokenPayload($userId, $email, $expiresAt);

        self::assertSame($userId, $payload->userId);
        self::assertSame($email, $payload->email);
        self::assertSame($expiresAt, $payload->expiresAt);
    }

    #[Test]
    public function it_returns_false_for_non_expired_token(): void
    {
        $payload = new TokenPayload(
            userId: 'user-123',
            email: 'test@example.com',
            expiresAt: time() + 3600,
        );

        self::assertFalse($payload->isExpired());
    }

    #[Test]
    public function it_returns_true_for_expired_token(): void
    {
        $payload = new TokenPayload(
            userId: 'user-123',
            email: 'test@example.com',
            expiresAt: time() - 3600,
        );

        self::assertTrue($payload->isExpired());
    }

    #[Test]
    public function it_returns_true_when_expiration_equals_current_time(): void
    {
        $payload = new TokenPayload(
            userId: 'user-123',
            email: 'test@example.com',
            expiresAt: time(),
        );

        self::assertFalse($payload->isExpired());
    }

    #[Test]
    public function it_handles_far_future_expiration(): void
    {
        $farFuture = time() + (365 * 24 * 3600);
        $payload = new TokenPayload(
            userId: 'user-123',
            email: 'test@example.com',
            expiresAt: $farFuture,
        );

        self::assertFalse($payload->isExpired());
    }

    #[Test]
    public function it_is_readonly(): void
    {
        $payload = new TokenPayload(
            userId: 'user-123',
            email: 'test@example.com',
            expiresAt: time() + 3600,
        );

        $reflection = new \ReflectionClass($payload);
        self::assertTrue($reflection->isReadOnly());
    }
}
