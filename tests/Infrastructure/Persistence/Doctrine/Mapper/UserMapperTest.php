<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Persistence\Doctrine\Mapper;

use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Infrastructure\Persistence\Doctrine\Entity\UserDoctrine;
use App\Infrastructure\Persistence\Doctrine\Mapper\UserMapper;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class UserMapperTest extends TestCase
{
    #[Test]
    public function it_maps_domain_to_doctrine_entity(): void
    {
        $id = Uuid::generate();
        $name = 'John Doe';
        $email = 'john@example.com';
        $password = 'hashed_password';
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');
        $updatedAt = new DateTimeImmutable('2024-01-15 18:00:00');

        $user = User::reconstitute(
            id: $id,
            name: $name,
            email: $email,
            password: $password,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            deletedAt: null,
        );

        $doctrine = UserMapper::toDoctrine($user);

        self::assertSame($id->value(), $doctrine->id);
        self::assertSame($name, $doctrine->name);
        self::assertSame($email, $doctrine->email);
        self::assertSame($password, $doctrine->password);
        self::assertEquals($createdAt, $doctrine->createdAt);
        self::assertEquals($updatedAt, $doctrine->updatedAt);
        self::assertNull($doctrine->deletedAt);
    }

    #[Test]
    public function it_maps_domain_to_existing_doctrine_entity(): void
    {
        $id = Uuid::generate();
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');

        $existing = new UserDoctrine();
        $existing->id = $id->value();
        $existing->name = 'Old Name';
        $existing->email = 'old@example.com';
        $existing->password = 'old_password';
        $existing->createdAt = $createdAt;

        $user = User::reconstitute(
            id: $id,
            name: 'New Name',
            email: 'new@example.com',
            password: 'new_password',
            createdAt: $createdAt,
            updatedAt: null,
            deletedAt: null,
        );

        $doctrine = UserMapper::toDoctrine($user, $existing);

        self::assertSame($existing, $doctrine);
        self::assertSame('New Name', $doctrine->name);
        self::assertSame('new@example.com', $doctrine->email);
        self::assertSame('new_password', $doctrine->password);
    }

    #[Test]
    public function it_maps_doctrine_entity_to_domain(): void
    {
        $id = Uuid::generate()->value();
        $name = 'John Doe';
        $email = 'john@example.com';
        $password = 'hashed_password';
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');
        $updatedAt = new DateTimeImmutable('2024-01-15 18:00:00');
        $deletedAt = new DateTimeImmutable('2024-01-16 10:00:00');

        $doctrine = new UserDoctrine();
        $doctrine->id = $id;
        $doctrine->name = $name;
        $doctrine->email = $email;
        $doctrine->password = $password;
        $doctrine->createdAt = $createdAt;
        $doctrine->updatedAt = $updatedAt;
        $doctrine->deletedAt = $deletedAt;

        $user = UserMapper::toDomain($doctrine);

        self::assertSame($id, $user->id->value());
        self::assertSame($name, $user->name);
        self::assertSame($email, $user->email);
        self::assertSame($password, $user->password);
        self::assertEquals($createdAt, $user->createdAt);
        self::assertEquals($updatedAt, $user->updatedAt);
        self::assertEquals($deletedAt, $user->deletedAt);
    }

    #[Test]
    public function it_maps_doctrine_entity_with_null_optional_fields_to_domain(): void
    {
        $id = Uuid::generate()->value();
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');

        $doctrine = new UserDoctrine();
        $doctrine->id = $id;
        $doctrine->name = 'John Doe';
        $doctrine->email = 'john@example.com';
        $doctrine->password = 'hashed_password';
        $doctrine->createdAt = $createdAt;
        $doctrine->updatedAt = null;
        $doctrine->deletedAt = null;

        $user = UserMapper::toDomain($doctrine);

        self::assertNull($user->updatedAt);
        self::assertNull($user->deletedAt);
    }

    #[Test]
    public function it_preserves_all_fields_in_round_trip(): void
    {
        $id = Uuid::generate();
        $name = 'John Doe';
        $email = 'john@example.com';
        $password = 'hashed_password';
        $createdAt = new DateTimeImmutable('2024-01-15 08:00:00');
        $updatedAt = new DateTimeImmutable('2024-01-15 18:00:00');
        $deletedAt = new DateTimeImmutable('2024-01-16 10:00:00');

        $original = User::reconstitute(
            id: $id,
            name: $name,
            email: $email,
            password: $password,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            deletedAt: $deletedAt,
        );

        $doctrine = UserMapper::toDoctrine($original);
        $restored = UserMapper::toDomain($doctrine);

        self::assertSame($original->id->value(), $restored->id->value());
        self::assertSame($original->name, $restored->name);
        self::assertSame($original->email, $restored->email);
        self::assertSame($original->password, $restored->password);
        self::assertEquals($original->createdAt, $restored->createdAt);
        self::assertEquals($original->updatedAt, $restored->updatedAt);
        self::assertEquals($original->deletedAt, $restored->deletedAt);
    }
}
