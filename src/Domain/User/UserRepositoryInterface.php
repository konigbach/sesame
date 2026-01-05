<?php

declare(strict_types=1);

namespace App\Domain\User;

use App\Domain\Shared\ValueObject\Uuid;

interface UserRepositoryInterface
{
    /** @return User[] */
    public function findAll(): array;

    public function findByEmail(string $email): ?User;

    public function findById(Uuid $id): ?User;

    public function remove(User $user): void;

    public function save(User $user): void;
}
