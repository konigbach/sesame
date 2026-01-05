<?php

declare(strict_types=1);

namespace Tests\Domain\WorkEntry;

use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\Event\WorkEntryDeleted;
use App\Domain\WorkEntry\Event\WorkEntryFinished;
use App\Domain\WorkEntry\Event\WorkEntryStarted;
use App\Domain\WorkEntry\Event\WorkEntryUpdated;
use App\Domain\WorkEntry\WorkEntry;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class WorkEntryTest extends TestCase
{
    #[Test]
    public function it_starts_a_work_entry(): void
    {
        $id = Uuid::generate();
        $userId = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');

        $workEntry = WorkEntry::start($id, $userId, $startDate);

        self::assertSame($id, $workEntry->id);
        self::assertSame($userId, $workEntry->userId);
        self::assertSame($startDate, $workEntry->startDate);
        self::assertNull($workEntry->endDate);
        self::assertNotNull($workEntry->createdAt);
        self::assertNull($workEntry->updatedAt);
        self::assertNull($workEntry->deletedAt);
    }

    #[Test]
    public function it_records_work_entry_started_event_on_start(): void
    {
        $id = Uuid::generate();
        $userId = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');

        $workEntry = WorkEntry::start($id, $userId, $startDate);
        $events = $workEntry->pullDomainEvents();

        self::assertCount(1, $events);
        self::assertInstanceOf(WorkEntryStarted::class, $events[0]);
        self::assertSame($id, $events[0]->id);
        self::assertSame($userId, $events[0]->userId);
        self::assertSame($startDate, $events[0]->startDate);
    }

    #[Test]
    public function it_updates_a_work_entry(): void
    {
        $workEntry = $this->createWorkEntry();
        $workEntry->pullDomainEvents();

        $newStartDate = new DateTimeImmutable('2024-01-15 08:30:00');
        $newEndDate = new DateTimeImmutable('2024-01-15 17:00:00');

        $workEntry->update($newStartDate, $newEndDate);

        self::assertSame($newStartDate, $workEntry->startDate);
        self::assertSame($newEndDate, $workEntry->endDate);
        self::assertNotNull($workEntry->updatedAt);
    }

    #[Test]
    public function it_records_work_entry_updated_event_on_update(): void
    {
        $workEntry = $this->createWorkEntry();
        $workEntry->pullDomainEvents();

        $newStartDate = new DateTimeImmutable('2024-01-15 08:30:00');
        $newEndDate = new DateTimeImmutable('2024-01-15 17:00:00');

        $workEntry->update($newStartDate, $newEndDate);
        $events = $workEntry->pullDomainEvents();

        self::assertCount(1, $events);
        self::assertInstanceOf(WorkEntryUpdated::class, $events[0]);
        self::assertSame($workEntry->id, $events[0]->id);
        self::assertSame($newStartDate, $events[0]->startDate);
        self::assertSame($newEndDate, $events[0]->endDate);
    }

    #[Test]
    public function it_updates_a_work_entry_without_end_date(): void
    {
        $workEntry = $this->createWorkEntry();
        $workEntry->pullDomainEvents();

        $newStartDate = new DateTimeImmutable('2024-01-15 08:30:00');

        $workEntry->update($newStartDate, null);

        self::assertSame($newStartDate, $workEntry->startDate);
        self::assertNull($workEntry->endDate);
    }

    #[Test]
    public function it_deletes_a_work_entry(): void
    {
        $workEntry = $this->createWorkEntry();
        $workEntry->pullDomainEvents();

        $workEntry->delete();

        self::assertNotNull($workEntry->deletedAt);
    }

    #[Test]
    public function it_records_work_entry_deleted_event_on_deletion(): void
    {
        $workEntry = $this->createWorkEntry();
        $workEntry->pullDomainEvents();

        $workEntry->delete();
        $events = $workEntry->pullDomainEvents();

        self::assertCount(1, $events);
        self::assertInstanceOf(WorkEntryDeleted::class, $events[0]);
        self::assertSame($workEntry->id, $events[0]->id);
    }

    #[Test]
    public function it_clears_events_after_pulling(): void
    {
        $workEntry = $this->createWorkEntry();

        $firstPull = $workEntry->pullDomainEvents();
        $secondPull = $workEntry->pullDomainEvents();

        self::assertCount(1, $firstPull);
        self::assertCount(0, $secondPull);
    }

    #[Test]
    public function it_finishes_a_work_entry(): void
    {
        $workEntry = $this->createWorkEntry();
        $workEntry->pullDomainEvents();

        $endDate = new DateTimeImmutable('2024-01-15 17:30:00');

        $workEntry->finish($endDate);

        self::assertSame($endDate, $workEntry->endDate);
        self::assertNotNull($workEntry->updatedAt);
    }

    #[Test]
    public function it_records_work_entry_finished_event_on_finish(): void
    {
        $workEntry = $this->createWorkEntry();
        $workEntry->pullDomainEvents();

        $endDate = new DateTimeImmutable('2024-01-15 17:30:00');

        $workEntry->finish($endDate);
        $events = $workEntry->pullDomainEvents();

        self::assertCount(1, $events);
        self::assertInstanceOf(WorkEntryFinished::class, $events[0]);
        self::assertSame($workEntry->id, $events[0]->id);
        self::assertSame($endDate, $events[0]->endDate);
    }

    private function createWorkEntry(): WorkEntry
    {
        return WorkEntry::start(
            id: Uuid::generate(),
            userId: Uuid::generate(),
            startDate: new DateTimeImmutable('2024-01-15 09:00:00'),
        );
    }
}
