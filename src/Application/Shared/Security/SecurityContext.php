<?php

declare(strict_types=1);

namespace App\Application\Shared\Security;

use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use App\Domain\Auth\UnauthorizedException;
use App\Domain\Shared\ValueObject\Uuid;

final class SecurityContext implements SecurityContextInterface
{
    private ?TokenPayload $authenticatedUser = null;

    public function __construct(
        private readonly TokenValidatorInterface $tokenValidator,
    ) {}

    public function authenticate(string $token): void
    {
        $payload = $this->tokenValidator->validate($token);

        if ($payload === null) {
            throw UnauthorizedException::invalidToken();
        }

        $this->authenticatedUser = $payload;
    }

    public function ensureOwnership(Uuid $resourceUserId): void
    {
        if ($this->authenticatedUser === null) {
            throw UnauthorizedException::invalidToken();
        }

        if ($this->authenticatedUser->userId !== $resourceUserId->value()) {
            throw UnauthorizedException::accessDenied();
        }
    }

    public function getAuthenticatedUserId(): Uuid
    {
        if ($this->authenticatedUser === null) {
            throw UnauthorizedException::invalidToken();
        }

        return Uuid::fromString($this->authenticatedUser->userId);
    }

    public function isAuthenticated(): bool
    {
        return $this->authenticatedUser !== null;
    }
}
