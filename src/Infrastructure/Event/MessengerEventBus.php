<?php

declare(strict_types=1);

namespace App\Infrastructure\Event;

use App\Domain\Shared\Event\DomainEvent\EventBus;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class MessengerEventBus implements EventBus
{
    public function __construct(
        private MessageBusInterface $bus,
    ) {}

    public function publish(object $event): void
    {
        $this->bus->dispatch($event);
    }
}
