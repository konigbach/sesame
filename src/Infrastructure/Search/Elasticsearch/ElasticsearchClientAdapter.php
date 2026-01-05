<?php

declare(strict_types=1);

namespace App\Infrastructure\Search\Elasticsearch;

use Elastic\Elasticsearch\Client;

final readonly class ElasticsearchClientAdapter implements ElasticsearchClientInterface
{
    public function __construct(
        private Client $client,
    ) {}

    public function delete(array $params): void
    {
        $this->client->delete($params);
    }

    public function index(array $params): void
    {
        $this->client->index($params);
    }

    public function update(array $params): void
    {
        $this->client->update($params);
    }
}
