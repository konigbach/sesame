<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Search\Elasticsearch\Listener\User;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\Event\UserCreated;
use App\Infrastructure\Search\Elasticsearch\Listener\User\IndexUserOnCreatedListener;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class IndexUserOnCreatedListenerTest extends TestCase
{
    #[Test]
    public function it_indexes_user_on_created_event(): void
    {
        $userId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $event = new UserCreated($userId, 'john@example.com', 'John Doe');

        $indexer = $this->createMock(SearchIndexerInterface::class);
        $indexer->expects($this->once())
            ->method('index')
            ->with(
                'users',
                '550e8400-e29b-41d4-a716-446655440000',
                $this->callback(function (array $document): bool {
                    return $document['id'] === '550e8400-e29b-41d4-a716-446655440000'
                        && $document['email'] === 'john@example.com'
                        && $document['name'] === 'John Doe'
                        && isset($document['createdAt']);
                }),
            );

        $listener = new IndexUserOnCreatedListener($indexer);
        $listener($event);
    }
}
