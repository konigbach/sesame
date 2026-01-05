<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Security;

use App\Infrastructure\Security\Symfony\SymfonyPasswordHasher;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SymfonyPasswordHasherTest extends TestCase
{
    #[Test]
    public function it_hashes_a_password(): void
    {
        $hasher = new SymfonyPasswordHasher();
        $plainPassword = 'my-secret-password';

        $hashedPassword = $hasher->hash($plainPassword);

        self::assertNotEmpty($hashedPassword);
        self::assertNotSame($plainPassword, $hashedPassword);
    }

    #[Test]
    public function it_generates_different_hashes_for_same_password(): void
    {
        $hasher = new SymfonyPasswordHasher();
        $plainPassword = 'my-secret-password';

        $hash1 = $hasher->hash($plainPassword);
        $hash2 = $hasher->hash($plainPassword);

        self::assertNotSame($hash1, $hash2);
    }

    #[Test]
    public function it_verifies_correct_password(): void
    {
        $hasher = new SymfonyPasswordHasher();
        $plainPassword = 'my-secret-password';

        $hashedPassword = $hasher->hash($plainPassword);
        $isValid = $hasher->verify($plainPassword, $hashedPassword);

        self::assertTrue($isValid);
    }

    #[Test]
    public function it_rejects_incorrect_password(): void
    {
        $hasher = new SymfonyPasswordHasher();
        $plainPassword = 'my-secret-password';
        $wrongPassword = 'wrong-password';

        $hashedPassword = $hasher->hash($plainPassword);
        $isValid = $hasher->verify($wrongPassword, $hashedPassword);

        self::assertFalse($isValid);
    }

    #[Test]
    public function it_rejects_empty_password_against_hash(): void
    {
        $hasher = new SymfonyPasswordHasher();
        $plainPassword = 'my-secret-password';

        $hashedPassword = $hasher->hash($plainPassword);
        $isValid = $hasher->verify('', $hashedPassword);

        self::assertFalse($isValid);
    }

    #[Test]
    public function it_handles_special_characters_in_password(): void
    {
        $hasher = new SymfonyPasswordHasher();
        $plainPassword = 'p@$$w0rd!#%^&*()_+-=[]{}|;:,.<>?';

        $hashedPassword = $hasher->hash($plainPassword);
        $isValid = $hasher->verify($plainPassword, $hashedPassword);

        self::assertTrue($isValid);
    }

    #[Test]
    public function it_handles_unicode_characters_in_password(): void
    {
        $hasher = new SymfonyPasswordHasher();
        $plainPassword = 'contraseña_密码_パスワード';

        $hashedPassword = $hasher->hash($plainPassword);
        $isValid = $hasher->verify($plainPassword, $hashedPassword);

        self::assertTrue($isValid);
    }
}
