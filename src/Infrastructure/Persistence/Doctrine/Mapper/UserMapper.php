<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Mapper;

use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Infrastructure\Persistence\Doctrine\Entity\UserDoctrine;

final class UserMapper
{
    public static function toDoctrine(User $domain, ?UserDoctrine $existing = null): UserDoctrine
    {
        $doctrine = $existing ?? new UserDoctrine();

        $doctrine->id = $domain->id->value();
        $doctrine->name = $domain->name;
        $doctrine->email = $domain->email;
        $doctrine->password = $domain->password;
        $doctrine->createdAt = $domain->createdAt;
        $doctrine->updatedAt = $domain->updatedAt;
        $doctrine->deletedAt = $domain->deletedAt;

        return $doctrine;
    }

    public static function toDomain(UserDoctrine $doctrine): User
    {
        return User::reconstitute(
            id: Uuid::fromString($doctrine->id),
            name: $doctrine->name,
            email: $doctrine->email,
            password: $doctrine->password,
            createdAt: $doctrine->createdAt,
            updatedAt: $doctrine->updatedAt,
            deletedAt: $doctrine->deletedAt,
        );
    }
}
