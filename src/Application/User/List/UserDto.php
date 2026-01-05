<?php

declare(strict_types=1);

namespace App\Application\User\List;

use DateTimeImmutable;

final readonly class UserDto
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
    ) {}
}
