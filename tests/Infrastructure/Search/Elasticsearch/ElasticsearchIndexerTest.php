<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Search\Elasticsearch;

use App\Infrastructure\Search\Elasticsearch\ElasticsearchClientInterface;
use App\Infrastructure\Search\Elasticsearch\ElasticsearchIndexer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ElasticsearchIndexerTest extends TestCase
{
    #[Test]
    public function it_indexes_document(): void
    {
        $client = $this->createMock(ElasticsearchClientInterface::class);
        $client->expects($this->once())
            ->method('index')
            ->with([
                'index' => 'users',
                'id' => '123',
                'body' => [
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                ],
            ]);

        $indexer = new ElasticsearchIndexer($client);
        $indexer->index('users', '123', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);
    }

    #[Test]
    public function it_updates_document(): void
    {
        $client = $this->createMock(ElasticsearchClientInterface::class);
        $client->expects($this->once())
            ->method('update')
            ->with([
                'index' => 'users',
                'id' => '123',
                'body' => [
                    'doc' => [
                        'name' => 'Jane Doe',
                    ],
                ],
            ]);

        $indexer = new ElasticsearchIndexer($client);
        $indexer->update('users', '123', [
            'name' => 'Jane Doe',
        ]);
    }

    #[Test]
    public function it_deletes_document(): void
    {
        $client = $this->createMock(ElasticsearchClientInterface::class);
        $client->expects($this->once())
            ->method('delete')
            ->with([
                'index' => 'users',
                'id' => '123',
            ]);

        $indexer = new ElasticsearchIndexer($client);
        $indexer->delete('users', '123');
    }
}
