<?php

declare(strict_types=1);

namespace Tests\Application\User\UpdateUser;

use App\Application\User\Update\Command;
use App\Application\User\Update\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HandlerTest extends TestCase
{
    #[Test]
    public function it_updates_a_user(): void
    {
        $userId = Uuid::generate();
        $user = User::create($userId, 'John Doe', 'john@example.com', 'password');

        $savedUser = null;
        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn($user);
        $repository->method('save')->willReturnCallback(function (User $u) use (&$savedUser): void {
            $savedUser = $u;
        });

        $handler = new Handler($repository);

        $command = new Command(
            id: $userId,
            name: 'Jane Doe',
            email: 'jane@example.com',
        );

        $handler($command);

        self::assertNotNull($savedUser);
        self::assertSame('Jane Doe', $savedUser->name);
        self::assertSame('jane@example.com', $savedUser->email);
        self::assertNotNull($savedUser->updatedAt);
    }

    #[Test]
    public function it_throws_exception_when_user_not_found(): void
    {
        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $handler = new Handler($repository);

        $userId = Uuid::generate();
        $command = new Command(
            id: $userId,
            name: 'Jane Doe',
            email: 'jane@example.com',
        );

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("User not found: {$userId}");

        $handler($command);
    }
}
