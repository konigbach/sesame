<?php

declare(strict_types=1);

namespace Tests\Application\User\CreateUser;

use App\Application\User\Create\Command;
use App\Application\User\Create\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\PasswordHasherInterface;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HandlerTest extends TestCase
{
    #[Test]
    public function it_creates_a_user(): void
    {
        $savedUser = null;
        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('save')->willReturnCallback(function (User $user) use (&$savedUser): void {
            $savedUser = $user;
        });

        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $passwordHasher->method('hash')->willReturn('hashed_password');

        $handler = new Handler($repository, $passwordHasher);

        $command = new Command(
            id: Uuid::generate(),
            name: 'John Doe',
            email: 'john@example.com',
            password: 'plain_password',
        );

        $handler($command);

        self::assertNotNull($savedUser);
        self::assertSame($command->id, $savedUser->id);
        self::assertSame('John Doe', $savedUser->name);
        self::assertSame('john@example.com', $savedUser->email);
        self::assertSame('hashed_password', $savedUser->password);
    }

    #[Test]
    public function it_hashes_the_password_before_saving(): void
    {
        $hashedPassword = null;
        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $passwordHasher->method('hash')->willReturnCallback(function (string $password) use (&$hashedPassword): string {
            $hashedPassword = 'hashed_' . $password;

            return 'hashed_' . $password;
        });

        $repository = $this->createStub(UserRepositoryInterface::class);

        $handler = new Handler($repository, $passwordHasher);

        $command = new Command(
            id: Uuid::generate(),
            name: 'John Doe',
            email: 'john@example.com',
            password: 'my_secret',
        );

        $handler($command);

        self::assertSame('hashed_my_secret', $hashedPassword);
    }
}
