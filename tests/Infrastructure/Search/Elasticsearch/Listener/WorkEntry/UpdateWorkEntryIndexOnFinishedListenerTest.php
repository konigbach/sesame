<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Search\Elasticsearch\Listener\WorkEntry;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\Event\WorkEntryFinished;
use App\Infrastructure\Search\Elasticsearch\Listener\WorkEntry\UpdateWorkEntryIndexOnFinishedListener;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class UpdateWorkEntryIndexOnFinishedListenerTest extends TestCase
{
    #[Test]
    public function it_updates_work_entry_index_on_finished_event(): void
    {
        $entryId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $endDate = new DateTimeImmutable('2024-01-15 17:30:00');

        $event = new WorkEntryFinished($entryId, $endDate);

        $indexer = $this->createMock(SearchIndexerInterface::class);
        $indexer->expects($this->once())
            ->method('update')
            ->with(
                'work_entries',
                '550e8400-e29b-41d4-a716-446655440000',
                $this->callback(function (array $document) use ($endDate): bool {
                    return $document['endDate'] === $endDate->format('c')
                        && isset($document['updatedAt']);
                }),
            );

        $listener = new UpdateWorkEntryIndexOnFinishedListener($indexer);
        $listener($event);
    }
}
