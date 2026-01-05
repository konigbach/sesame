<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Search\Elasticsearch\Listener\User;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\Event\UserUpdated;
use App\Infrastructure\Search\Elasticsearch\Listener\User\UpdateUserIndexOnUpdatedListener;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class UpdateUserIndexOnUpdatedListenerTest extends TestCase
{
    #[Test]
    public function it_updates_user_index_on_updated_event(): void
    {
        $userId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $event = new UserUpdated($userId, 'Jane Doe', 'jane@example.com');

        $indexer = $this->createMock(SearchIndexerInterface::class);
        $indexer->expects($this->once())
            ->method('update')
            ->with(
                'users',
                '550e8400-e29b-41d4-a716-446655440000',
                $this->callback(function (array $document): bool {
                    return $document['name'] === 'Jane Doe'
                        && $document['email'] === 'jane@example.com'
                        && isset($document['updatedAt']);
                }),
            );

        $listener = new UpdateUserIndexOnUpdatedListener($indexer);
        $listener($event);
    }
}
