<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Search\Elasticsearch\Listener\WorkEntry;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\Event\WorkEntryUpdated;
use App\Infrastructure\Search\Elasticsearch\Listener\WorkEntry\UpdateWorkEntryIndexOnUpdatedListener;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class UpdateWorkEntryIndexOnUpdatedListenerTest extends TestCase
{
    #[Test]
    public function it_updates_work_entry_index_on_updated_event(): void
    {
        $entryId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $startDate = new DateTimeImmutable('2024-01-15 08:30:00');
        $endDate = new DateTimeImmutable('2024-01-15 17:00:00');

        $event = new WorkEntryUpdated($entryId, $startDate, $endDate);

        $indexer = $this->createMock(SearchIndexerInterface::class);
        $indexer->expects($this->once())
            ->method('update')
            ->with(
                'work_entries',
                '550e8400-e29b-41d4-a716-446655440000',
                $this->callback(function (array $document) use ($startDate, $endDate): bool {
                    return $document['startDate'] === $startDate->format('c')
                        && $document['endDate'] === $endDate->format('c')
                        && isset($document['updatedAt']);
                }),
            );

        $listener = new UpdateWorkEntryIndexOnUpdatedListener($indexer);
        $listener($event);
    }

    #[Test]
    public function it_updates_work_entry_index_with_null_end_date(): void
    {
        $entryId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $startDate = new DateTimeImmutable('2024-01-15 08:30:00');

        $event = new WorkEntryUpdated($entryId, $startDate, null);

        $indexer = $this->createMock(SearchIndexerInterface::class);
        $indexer->expects($this->once())
            ->method('update')
            ->with(
                'work_entries',
                '550e8400-e29b-41d4-a716-446655440000',
                $this->callback(function (array $document) use ($startDate): bool {
                    return $document['startDate'] === $startDate->format('c')
                        && $document['endDate'] === null
                        && isset($document['updatedAt']);
                }),
            );

        $listener = new UpdateWorkEntryIndexOnUpdatedListener($indexer);
        $listener($event);
    }
}
