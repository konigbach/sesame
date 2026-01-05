<?php

declare(strict_types=1);

namespace App\Domain\Shared\Event\DomainEvent;

interface EventBus
{
    public function publish(object $event): void;
}
