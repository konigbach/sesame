<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Search\Elasticsearch\Listener\WorkEntry;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\Event\WorkEntryStarted;
use App\Infrastructure\Search\Elasticsearch\Listener\WorkEntry\IndexWorkEntryOnStartedListener;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class IndexWorkEntryOnStartedListenerTest extends TestCase
{
    #[Test]
    public function it_indexes_work_entry_on_started_event(): void
    {
        $entryId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $userId = Uuid::fromString('660e8400-e29b-41d4-a716-446655440001');
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');

        $event = new WorkEntryStarted($entryId, $userId, $startDate);

        $indexer = $this->createMock(SearchIndexerInterface::class);
        $indexer->expects($this->once())
            ->method('index')
            ->with(
                'work_entries',
                '550e8400-e29b-41d4-a716-446655440000',
                $this->callback(function (array $document) use ($userId, $startDate): bool {
                    return $document['id'] === '550e8400-e29b-41d4-a716-446655440000'
                        && $document['userId'] === $userId->value()
                        && $document['startDate'] === $startDate->format('c')
                        && $document['endDate'] === null
                        && isset($document['createdAt']);
                }),
            );

        $listener = new IndexWorkEntryOnStartedListener($indexer);
        $listener($event);
    }
}
