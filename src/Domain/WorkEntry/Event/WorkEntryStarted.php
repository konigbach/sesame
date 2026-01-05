<?php

declare(strict_types=1);

namespace App\Domain\WorkEntry\Event;

use App\Domain\Shared\Event\DomainEvent\DomainEvent;
use App\Domain\Shared\ValueObject\Uuid;
use DateTimeImmutable;

final readonly class WorkEntryStarted implements DomainEvent
{
    public function __construct(
        public Uuid $id,
        public Uuid $userId,
        public DateTimeImmutable $startDate,
    ) {}
}
