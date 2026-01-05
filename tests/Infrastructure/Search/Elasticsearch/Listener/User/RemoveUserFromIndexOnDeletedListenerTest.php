<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Search\Elasticsearch\Listener\User;

use App\Domain\Shared\Search\SearchIndexerInterface;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\Event\UserDeleted;
use App\Infrastructure\Search\Elasticsearch\Listener\User\RemoveUserFromIndexOnDeletedListener;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class RemoveUserFromIndexOnDeletedListenerTest extends TestCase
{
    #[Test]
    public function it_removes_user_from_index_on_deleted_event(): void
    {
        $userId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $event = new UserDeleted($userId);

        $indexer = $this->createMock(SearchIndexerInterface::class);
        $indexer->expects($this->once())
            ->method('delete')
            ->with(
                'users',
                '550e8400-e29b-41d4-a716-446655440000',
            );

        $listener = new RemoveUserFromIndexOnDeletedListener($indexer);
        $listener($event);
    }
}
