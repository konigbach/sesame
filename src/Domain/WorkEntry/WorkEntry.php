<?php

declare(strict_types=1);

namespace App\Domain\WorkEntry;

use App\Domain\Shared\Event\DomainEvent\AggregateRoot;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\Event\WorkEntryDeleted;
use App\Domain\WorkEntry\Event\WorkEntryFinished;
use App\Domain\WorkEntry\Event\WorkEntryStarted;
use App\Domain\WorkEntry\Event\WorkEntryUpdated;
use DateTimeImmutable;

class WorkEntry
{
    use AggregateRoot;

    private function __construct(
        public Uuid $id,
        public Uuid $userId,
        public DateTimeImmutable $startDate,
        public ?DateTimeImmutable $endDate,
        public DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
        public ?DateTimeImmutable $deletedAt,
    ) {}

    public static function create(
        Uuid $id,
        Uuid $userId,
        DateTimeImmutable $startDate,
        ?DateTimeImmutable $endDate,
    ): self {
        return new self(
            id: $id,
            userId: $userId,
            startDate: $startDate,
            endDate: $endDate,
            createdAt: new DateTimeImmutable(),
            updatedAt: null,
            deletedAt: null,
        );
    }

    public function delete(): void
    {
        $this->deletedAt = new DateTimeImmutable();

        $this->record(new WorkEntryDeleted(
            id: $this->id,
        ));
    }

    public function finish(DateTimeImmutable $endDate): void
    {
        $this->endDate = $endDate;
        $this->updatedAt = new DateTimeImmutable();

        $this->record(new WorkEntryFinished(
            id: $this->id,
            endDate: $endDate,
        ));
    }

    public static function reconstitute(
        Uuid $id,
        Uuid $userId,
        DateTimeImmutable $startDate,
        ?DateTimeImmutable $endDate,
        DateTimeImmutable $createdAt,
        ?DateTimeImmutable $updatedAt,
        ?DateTimeImmutable $deletedAt,
    ): self {
        return new self(
            id: $id,
            userId: $userId,
            startDate: $startDate,
            endDate: $endDate,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            deletedAt: $deletedAt,
        );
    }

    public static function start(
        Uuid $id,
        Uuid $userId,
        DateTimeImmutable $startDate,
    ): self {
        $self = new self(
            id: $id,
            userId: $userId,
            startDate: $startDate,
            endDate: null,
            createdAt: new DateTimeImmutable(),
            updatedAt: null,
            deletedAt: null,
        );

        $self->record(new WorkEntryStarted(
            id: $id,
            userId: $userId,
            startDate: $startDate,
        ));

        return $self;
    }

    public function update(DateTimeImmutable $startDate, ?DateTimeImmutable $endDate): void
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->updatedAt = new DateTimeImmutable();

        $this->record(new WorkEntryUpdated(
            id: $this->id,
            startDate: $startDate,
            endDate: $endDate,
        ));
    }
}
