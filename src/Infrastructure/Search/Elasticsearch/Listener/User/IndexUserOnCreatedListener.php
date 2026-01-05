<?php

declare(strict_types=1);

namespace App\Infrastructure\Search\Elasticsearch\Listener\User;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\User\Event\UserCreated;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

use function date;

#[AsMessageHandler(bus: 'messenger.event.bus')]
final readonly class IndexUserOnCreatedListener
{
    private const string INDEX = 'users';

    public function __construct(
        private SearchIndexerInterface $indexer,
    ) {}

    public function __invoke(UserCreated $event): void
    {
        $this->indexer->index(
            self::INDEX,
            $event->id->value(),
            [
                'id' => $event->id->value(),
                'email' => $event->email,
                'name' => $event->name,
                'createdAt' => date('c'),
            ],
        );
    }
}
