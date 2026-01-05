<?php

declare(strict_types=1);

namespace App\Domain\WorkEntry\Event;

use App\Domain\Shared\Event\DomainEvent\DomainEvent;
use App\Domain\Shared\ValueObject\Uuid;

final readonly class WorkEntryDeleted implements DomainEvent
{
    public function __construct(
        public Uuid $id,
    ) {}
}
