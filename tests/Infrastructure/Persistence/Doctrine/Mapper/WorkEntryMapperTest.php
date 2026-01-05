<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Persistence\Doctrine\Mapper;

use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\WorkEntry;
use App\Infrastructure\Persistence\Doctrine\Entity\WorkEntryDoctrine;
use App\Infrastructure\Persistence\Doctrine\Mapper\WorkEntryMapper;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class WorkEntryMapperTest extends TestCase
{
    #[Test]
    public function it_maps_domain_to_doctrine_entity(): void
    {
        $id = Uuid::generate();
        $userId = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');
        $endDate = new DateTimeImmutable('2024-01-15 17:00:00');
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');
        $updatedAt = new DateTimeImmutable('2024-01-15 18:00:00');

        $workEntry = WorkEntry::reconstitute(
            id: $id,
            userId: $userId,
            startDate: $startDate,
            endDate: $endDate,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            deletedAt: null,
        );

        $doctrine = WorkEntryMapper::toDoctrine($workEntry);

        self::assertSame($id->value(), $doctrine->id);
        self::assertSame($userId->value(), $doctrine->userId);
        self::assertEquals($startDate, $doctrine->startDate);
        self::assertEquals($endDate, $doctrine->endDate);
        self::assertEquals($createdAt, $doctrine->createdAt);
        self::assertEquals($updatedAt, $doctrine->updatedAt);
        self::assertNull($doctrine->deletedAt);
    }

    #[Test]
    public function it_maps_domain_to_existing_doctrine_entity(): void
    {
        $id = Uuid::generate();
        $userId = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');

        $existing = new WorkEntryDoctrine();
        $existing->id = $id->value();
        $existing->userId = $userId->value();
        $existing->startDate = new DateTimeImmutable('2024-01-14 09:00:00');
        $existing->createdAt = $createdAt;

        $workEntry = WorkEntry::reconstitute(
            id: $id,
            userId: $userId,
            startDate: $startDate,
            endDate: null,
            createdAt: $createdAt,
            updatedAt: null,
            deletedAt: null,
        );

        $doctrine = WorkEntryMapper::toDoctrine($workEntry, $existing);

        self::assertSame($existing, $doctrine);
        self::assertEquals($startDate, $doctrine->startDate);
    }

    #[Test]
    public function it_maps_doctrine_entity_to_domain(): void
    {
        $id = Uuid::generate()->value();
        $userId = Uuid::generate()->value();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');
        $endDate = new DateTimeImmutable('2024-01-15 17:00:00');
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');
        $updatedAt = new DateTimeImmutable('2024-01-15 18:00:00');
        $deletedAt = new DateTimeImmutable('2024-01-16 10:00:00');

        $doctrine = new WorkEntryDoctrine();
        $doctrine->id = $id;
        $doctrine->userId = $userId;
        $doctrine->startDate = $startDate;
        $doctrine->endDate = $endDate;
        $doctrine->createdAt = $createdAt;
        $doctrine->updatedAt = $updatedAt;
        $doctrine->deletedAt = $deletedAt;

        $workEntry = WorkEntryMapper::toDomain($doctrine);

        self::assertSame($id, $workEntry->id->value());
        self::assertSame($userId, $workEntry->userId->value());
        self::assertEquals($startDate, $workEntry->startDate);
        self::assertEquals($endDate, $workEntry->endDate);
        self::assertEquals($createdAt, $workEntry->createdAt);
        self::assertEquals($updatedAt, $workEntry->updatedAt);
        self::assertEquals($deletedAt, $workEntry->deletedAt);
    }

    #[Test]
    public function it_maps_doctrine_entity_with_null_optional_fields_to_domain(): void
    {
        $id = Uuid::generate()->value();
        $userId = Uuid::generate()->value();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');

        $doctrine = new WorkEntryDoctrine();
        $doctrine->id = $id;
        $doctrine->userId = $userId;
        $doctrine->startDate = $startDate;
        $doctrine->endDate = null;
        $doctrine->createdAt = $createdAt;
        $doctrine->updatedAt = null;
        $doctrine->deletedAt = null;

        $workEntry = WorkEntryMapper::toDomain($doctrine);

        self::assertNull($workEntry->endDate);
        self::assertNull($workEntry->updatedAt);
        self::assertNull($workEntry->deletedAt);
    }

    #[Test]
    public function it_preserves_all_fields_in_round_trip(): void
    {
        $id = Uuid::generate();
        $userId = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');
        $endDate = new DateTimeImmutable('2024-01-15 17:00:00');
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');
        $updatedAt = new DateTimeImmutable('2024-01-15 18:00:00');
        $deletedAt = new DateTimeImmutable('2024-01-16 10:00:00');

        $original = WorkEntry::reconstitute(
            id: $id,
            userId: $userId,
            startDate: $startDate,
            endDate: $endDate,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            deletedAt: $deletedAt,
        );

        $doctrine = WorkEntryMapper::toDoctrine($original);
        $restored = WorkEntryMapper::toDomain($doctrine);

        self::assertSame($original->id->value(), $restored->id->value());
        self::assertSame($original->userId->value(), $restored->userId->value());
        self::assertEquals($original->startDate, $restored->startDate);
        self::assertEquals($original->endDate, $restored->endDate);
        self::assertEquals($original->createdAt, $restored->createdAt);
        self::assertEquals($original->updatedAt, $restored->updatedAt);
        self::assertEquals($original->deletedAt, $restored->deletedAt);
    }
}
