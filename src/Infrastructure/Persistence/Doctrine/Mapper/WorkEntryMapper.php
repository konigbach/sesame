<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Mapper;

use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\WorkEntry;
use App\Infrastructure\Persistence\Doctrine\Entity\WorkEntryDoctrine;

final class WorkEntryMapper
{
    public static function toDoctrine(WorkEntry $domain, ?WorkEntryDoctrine $existing = null): WorkEntryDoctrine
    {
        $doctrine = $existing ?? new WorkEntryDoctrine();

        $doctrine->id = $domain->id->value();
        $doctrine->userId = $domain->userId->value();
        $doctrine->startDate = $domain->startDate;
        $doctrine->endDate = $domain->endDate;
        $doctrine->createdAt = $domain->createdAt;
        $doctrine->updatedAt = $domain->updatedAt;
        $doctrine->deletedAt = $domain->deletedAt;

        return $doctrine;
    }

    public static function toDomain(WorkEntryDoctrine $doctrine): WorkEntry
    {
        return WorkEntry::reconstitute(
            id: Uuid::fromString($doctrine->id),
            userId: Uuid::fromString($doctrine->userId),
            startDate: $doctrine->startDate,
            endDate: $doctrine->endDate,
            createdAt: $doctrine->createdAt,
            updatedAt: $doctrine->updatedAt,
            deletedAt: $doctrine->deletedAt,
        );
    }
}
