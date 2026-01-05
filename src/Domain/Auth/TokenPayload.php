<?php

declare(strict_types=1);

namespace App\Domain\Auth;

use function time;

final readonly class TokenPayload
{
    public function __construct(
        public string $userId,
        public string $email,
        public int $expiresAt,
    ) {}

    public function isExpired(): bool
    {
        return time() > $this->expiresAt;
    }
}
