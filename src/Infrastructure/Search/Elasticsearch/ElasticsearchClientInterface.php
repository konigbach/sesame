<?php

declare(strict_types=1);

namespace App\Infrastructure\Search\Elasticsearch;

interface ElasticsearchClientInterface
{
    /**
     * @param array{index: string, id: string} $params
     */
    public function delete(array $params): void;

    /**
     * @param array{index: string, id: string, body: array<string, mixed>} $params
     */
    public function index(array $params): void;

    /**
     * @param array{index: string, id: string, body: array{doc: array<string, mixed>}} $params
     */
    public function update(array $params): void;
}
