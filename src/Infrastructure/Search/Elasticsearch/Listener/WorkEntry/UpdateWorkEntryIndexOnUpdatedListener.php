<?php

declare(strict_types=1);

namespace App\Infrastructure\Search\Elasticsearch\Listener\WorkEntry;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\WorkEntry\Event\WorkEntryUpdated;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

use function date;

#[AsMessageHandler(bus: 'messenger.event.bus')]
final readonly class UpdateWorkEntryIndexOnUpdatedListener
{
    private const string INDEX = 'work_entries';

    public function __construct(
        private SearchIndexerInterface $indexer,
    ) {}

    public function __invoke(WorkEntryUpdated $event): void
    {
        $this->indexer->update(
            self::INDEX,
            $event->id->value(),
            [
                'startDate' => $event->startDate->format('c'),
                'endDate' => $event->endDate?->format('c'),
                'updatedAt' => date('c'),
            ],
        );
    }
}
