<?php

declare(strict_types=1);

namespace App\Infrastructure\Search\Elasticsearch;

use App\Domain\Shared\Search\SearchIndexerInterface;

final readonly class ElasticsearchIndexer implements SearchIndexerInterface
{
    public function __construct(
        private ElasticsearchClientInterface $client,
    ) {}

    public function delete(string $index, string $id): void
    {
        $this->client->delete([
            'index' => $index,
            'id' => $id,
        ]);
    }

    public function index(string $index, string $id, array $document): void
    {
        $this->client->index([
            'index' => $index,
            'id' => $id,
            'body' => $document,
        ]);
    }

    /**
     * @param array<string, mixed> $document
     */
    public function update(string $index, string $id, array $document): void
    {
        $this->client->update([
            'index' => $index,
            'id' => $id,
            'body' => [
                'doc' => $document,
            ],
        ]);
    }
}
