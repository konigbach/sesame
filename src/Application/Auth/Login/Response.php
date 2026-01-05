<?php

declare(strict_types=1);

namespace App\Application\Auth\Login;

final readonly class Response
{
    public function __construct(
        public string $token,
        public string $userId,
    ) {}
}
