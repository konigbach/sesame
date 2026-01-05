<?php

declare(strict_types=1);

namespace App\Domain\Shared\Search;

interface SearchIndexerInterface
{
    public function delete(string $index, string $id): void;

    /**
     * @param array<string, mixed> $document
     */
    public function index(string $index, string $id, array $document): void;

    /**
     * @param array<string, mixed> $document
     */
    public function update(string $index, string $id, array $document): void;
}
