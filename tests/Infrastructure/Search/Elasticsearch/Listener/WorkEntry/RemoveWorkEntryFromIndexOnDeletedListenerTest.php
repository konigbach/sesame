<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Search\Elasticsearch\Listener\WorkEntry;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\Event\WorkEntryDeleted;
use App\Infrastructure\Search\Elasticsearch\Listener\WorkEntry\RemoveWorkEntryFromIndexOnDeletedListener;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class RemoveWorkEntryFromIndexOnDeletedListenerTest extends TestCase
{
    #[Test]
    public function it_removes_work_entry_from_index_on_deleted_event(): void
    {
        $entryId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $event = new WorkEntryDeleted($entryId);

        $indexer = $this->createMock(SearchIndexerInterface::class);
        $indexer->expects($this->once())
            ->method('delete')
            ->with(
                'work_entries',
                '550e8400-e29b-41d4-a716-446655440000',
            );

        $listener = new RemoveWorkEntryFromIndexOnDeletedListener($indexer);
        $listener($event);
    }
}
