<?php

declare(strict_types=1);

namespace App\Application\WorkEntry\Update;

use App\Application\Shared\Command\CommandInterface;
use App\Domain\Shared\ValueObject\Uuid;
use DateTimeImmutable;

final readonly class Command implements CommandInterface
{
    public function __construct(
        public Uuid $id,
        public DateTimeImmutable $startDate,
        public ?DateTimeImmutable $endDate,
    ) {}
}
