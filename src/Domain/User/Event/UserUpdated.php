<?php

declare(strict_types=1);

namespace App\Domain\User\Event;

use App\Domain\Shared\Event\DomainEvent\DomainEvent;
use App\Domain\Shared\ValueObject\Uuid;

final readonly class UserUpdated implements DomainEvent
{
    public function __construct(
        public Uuid $id,
        public string $name,
        public string $email,
    ) {}
}
