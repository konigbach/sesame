<?php

declare(strict_types=1);

namespace App\Application\Shared\Security;

use App\Domain\Shared\ValueObject\Uuid;

interface SecurityContextInterface
{
    public function authenticate(string $token): void;

    public function ensureOwnership(Uuid $resourceUserId): void;

    public function getAuthenticatedUserId(): Uuid;

    public function isAuthenticated(): bool;
}
