<?php

declare(strict_types=1);

namespace App\Application\User\Get;

use DateTimeImmutable;

final readonly class Response
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
    ) {}
}
