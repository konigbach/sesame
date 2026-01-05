<?php

declare(strict_types=1);

namespace App\Domain\Shared\Event\DomainEvent;

trait AggregateRoot
{
    /** @var array<object> */
    private array $recordedEvents = [];

    /**
     * @return array<object>
     */
    public function pullDomainEvents(): array
    {
        $events = $this->recordedEvents;
        $this->recordedEvents = [];

        return $events;
    }

    protected function record(object $event): void
    {
        $this->recordedEvents[] = $event;
    }
}
