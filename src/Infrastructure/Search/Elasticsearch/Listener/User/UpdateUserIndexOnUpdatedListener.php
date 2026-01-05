<?php

declare(strict_types=1);

namespace App\Infrastructure\Search\Elasticsearch\Listener\User;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\User\Event\UserUpdated;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

use function date;

#[AsMessageHandler(bus: 'messenger.event.bus')]
final readonly class UpdateUserIndexOnUpdatedListener
{
    private const string INDEX = 'users';

    public function __construct(
        private SearchIndexerInterface $indexer,
    ) {}

    public function __invoke(UserUpdated $event): void
    {
        $this->indexer->update(
            self::INDEX,
            $event->id->value(),
            [
                'name' => $event->name,
                'email' => $event->email,
                'updatedAt' => date('c'),
            ],
        );
    }
}
