<?php

declare(strict_types=1);

namespace Tests\Application\Shared\Security;

use App\Application\Shared\Security\SecurityContext;
use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use App\Domain\Auth\UnauthorizedException;
use App\Domain\Shared\ValueObject\Uuid;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SecurityContextTest extends TestCase
{
    #[Test]
    public function it_authenticates_with_valid_token(): void
    {
        $payload = new TokenPayload('user-123', 'test@example.com', time() + 3600);

        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $tokenValidator->method('validate')->willReturn($payload);

        $securityContext = new SecurityContext($tokenValidator);
        $securityContext->authenticate('valid-token');

        self::assertTrue($securityContext->isAuthenticated());
    }

    #[Test]
    public function it_throws_exception_for_invalid_token(): void
    {
        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $tokenValidator->method('validate')->willReturn(null);

        $securityContext = new SecurityContext($tokenValidator);

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionMessage('Invalid or expired token');

        $securityContext->authenticate('invalid-token');
    }

    #[Test]
    public function it_is_not_authenticated_by_default(): void
    {
        $tokenValidator = $this->createStub(TokenValidatorInterface::class);

        $securityContext = new SecurityContext($tokenValidator);

        self::assertFalse($securityContext->isAuthenticated());
    }

    #[Test]
    public function it_ensures_ownership_for_matching_user(): void
    {
        $userId = Uuid::generate();
        $payload = new TokenPayload($userId->value(), 'test@example.com', time() + 3600);

        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $tokenValidator->method('validate')->willReturn($payload);

        $securityContext = new SecurityContext($tokenValidator);
        $securityContext->authenticate('token');

        $securityContext->ensureOwnership($userId);

        self::assertTrue(true);
    }

    #[Test]
    public function it_throws_exception_when_not_authenticated_and_ensuring_ownership(): void
    {
        $tokenValidator = $this->createStub(TokenValidatorInterface::class);

        $securityContext = new SecurityContext($tokenValidator);

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionMessage('Invalid or expired token');

        $securityContext->ensureOwnership(Uuid::generate());
    }

    #[Test]
    public function it_throws_exception_for_different_user_ownership(): void
    {
        $authenticatedUserId = Uuid::generate();
        $resourceUserId = Uuid::generate();

        $payload = new TokenPayload($authenticatedUserId->value(), 'test@example.com', time() + 3600);

        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $tokenValidator->method('validate')->willReturn($payload);

        $securityContext = new SecurityContext($tokenValidator);
        $securityContext->authenticate('token');

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionMessage('Access denied: you can only access your own resources');

        $securityContext->ensureOwnership($resourceUserId);
    }

    #[Test]
    public function it_returns_authenticated_user_id(): void
    {
        $userId = Uuid::generate();
        $payload = new TokenPayload($userId->value(), 'test@example.com', time() + 3600);

        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $tokenValidator->method('validate')->willReturn($payload);

        $securityContext = new SecurityContext($tokenValidator);
        $securityContext->authenticate('token');

        $result = $securityContext->getAuthenticatedUserId();

        self::assertSame($userId->value(), $result->value());
    }

    #[Test]
    public function it_throws_exception_when_getting_user_id_without_authentication(): void
    {
        $tokenValidator = $this->createStub(TokenValidatorInterface::class);

        $securityContext = new SecurityContext($tokenValidator);

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionMessage('Invalid or expired token');

        $securityContext->getAuthenticatedUserId();
    }
}
