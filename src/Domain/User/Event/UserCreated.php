<?php

declare(strict_types=1);

namespace App\Domain\User\Event;

use App\Domain\Shared\Event\DomainEvent\DomainEvent;
use App\Domain\Shared\ValueObject\Uuid;

final readonly class UserCreated implements DomainEvent
{
    public function __construct(
        public Uuid $id,
        public string $email,
        public string $name,
    ) {}
}
