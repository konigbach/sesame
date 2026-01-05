<?php

declare(strict_types=1);

namespace App\Infrastructure\Search\Elasticsearch\Listener\WorkEntry;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\WorkEntry\Event\WorkEntryStarted;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

use function date;

#[AsMessageHandler(bus: 'messenger.event.bus')]
final readonly class IndexWorkEntryOnStartedListener
{
    private const string INDEX = 'work_entries';

    public function __construct(
        private SearchIndexerInterface $indexer,
    ) {}

    public function __invoke(WorkEntryStarted $event): void
    {
        $this->indexer->index(
            self::INDEX,
            $event->id->value(),
            [
                'id' => $event->id->value(),
                'userId' => $event->userId->value(),
                'startDate' => $event->startDate->format('c'),
                'endDate' => null,
                'createdAt' => date('c'),
            ],
        );
    }
}
