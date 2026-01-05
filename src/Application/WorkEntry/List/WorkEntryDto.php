<?php

declare(strict_types=1);

namespace App\Application\WorkEntry\List;

use DateTimeImmutable;

final readonly class WorkEntryDto
{
    public function __construct(
        public string $id,
        public string $userId,
        public DateTimeImmutable $startDate,
        public ?DateTimeImmutable $endDate,
        public DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
    ) {}
}
