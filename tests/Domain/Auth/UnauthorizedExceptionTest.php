<?php

declare(strict_types=1);

namespace Tests\Domain\Auth;

use App\Domain\Auth\UnauthorizedException;
use Exception;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class UnauthorizedExceptionTest extends TestCase
{
    #[Test]
    public function it_creates_access_denied_exception(): void
    {
        $exception = UnauthorizedException::accessDenied();

        self::assertSame('Access denied: you can only access your own resources', $exception->getMessage());
    }

    #[Test]
    public function it_creates_invalid_token_exception(): void
    {
        $exception = UnauthorizedException::invalidToken();

        self::assertSame('Invalid or expired token', $exception->getMessage());
    }

    #[Test]
    public function it_is_throwable(): void
    {
        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionMessage('Access denied: you can only access your own resources');

        throw UnauthorizedException::accessDenied();
    }

    #[Test]
    public function invalid_token_is_throwable(): void
    {
        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionMessage('Invalid or expired token');

        throw UnauthorizedException::invalidToken();
    }
}
