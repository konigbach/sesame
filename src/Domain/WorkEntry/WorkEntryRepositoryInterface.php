<?php

declare(strict_types=1);

namespace App\Domain\WorkEntry;

use App\Domain\Shared\ValueObject\Uuid;

interface WorkEntryRepositoryInterface
{
    /** @return WorkEntry[] */
    public function findAll(): array;

    public function findById(Uuid $id): ?WorkEntry;

    /** @return WorkEntry[] */
    public function findByUserId(Uuid $userId): array;

    public function remove(WorkEntry $workEntry): void;

    public function save(WorkEntry $workEntry): void;
}
