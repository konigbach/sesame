<?php

declare(strict_types=1);

namespace App\Infrastructure\Search\Elasticsearch\Listener\WorkEntry;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\WorkEntry\Event\WorkEntryDeleted;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'messenger.event.bus')]
final readonly class RemoveWorkEntryFromIndexOnDeletedListener
{
    private const string INDEX = 'work_entries';

    public function __construct(
        private SearchIndexerInterface $indexer,
    ) {}

    public function __invoke(WorkEntryDeleted $event): void
    {
        $this->indexer->delete(
            self::INDEX,
            $event->id->value(),
        );
    }
}
