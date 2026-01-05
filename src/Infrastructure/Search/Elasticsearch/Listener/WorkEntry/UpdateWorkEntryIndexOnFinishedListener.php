<?php

declare(strict_types=1);

namespace App\Infrastructure\Search\Elasticsearch\Listener\WorkEntry;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\WorkEntry\Event\WorkEntryFinished;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

use function date;

#[AsMessageHandler(bus: 'messenger.event.bus')]
final readonly class UpdateWorkEntryIndexOnFinishedListener
{
    private const string INDEX = 'work_entries';

    public function __construct(
        private SearchIndexerInterface $indexer,
    ) {}

    public function __invoke(WorkEntryFinished $event): void
    {
        $this->indexer->update(
            self::INDEX,
            $event->id->value(),
            [
                'endDate' => $event->endDate->format('c'),
                'updatedAt' => date('c'),
            ],
        );
    }
}
