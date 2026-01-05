<?php

declare(strict_types=1);

namespace App\Infrastructure\Security\Symfony;

use App\Domain\User\PasswordHasherInterface;
use Symfony\Component\PasswordHasher\Hasher\NativePasswordHasher;

final readonly class SymfonyPasswordHasher implements PasswordHasherInterface
{
    private NativePasswordHasher $hasher;

    public function __construct()
    {
        $this->hasher = new NativePasswordHasher();
    }

    public function hash(string $plainPassword): string
    {
        return $this->hasher->hash($plainPassword);
    }

    public function verify(string $plainPassword, string $hashedPassword): bool
    {
        return $this->hasher->verify($hashedPassword, $plainPassword);
    }
}
