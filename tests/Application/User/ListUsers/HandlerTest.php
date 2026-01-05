<?php

declare(strict_types=1);

namespace Tests\Application\User\ListUsers;

use App\Application\User\List\Handler;
use App\Application\User\List\Query;
use App\Application\User\List\UserDto;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HandlerTest extends TestCase
{
    #[Test]
    public function it_returns_list_of_user_dtos(): void
    {
        $user1 = User::create(Uuid::generate(), 'John Doe', 'john@example.com', 'password1');
        $user2 = User::create(Uuid::generate(), 'Jane Doe', 'jane@example.com', 'password2');

        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findAll')->willReturn([$user1, $user2]);

        $handler = new Handler($repository);
        $query = new Query();

        $result = $handler($query);

        self::assertCount(2, $result);
        self::assertContainsOnlyInstancesOf(UserDto::class, $result);

        self::assertSame($user1->id->value(), $result[0]->id);
        self::assertSame('John Doe', $result[0]->name);
        self::assertSame('john@example.com', $result[0]->email);

        self::assertSame($user2->id->value(), $result[1]->id);
        self::assertSame('Jane Doe', $result[1]->name);
        self::assertSame('jane@example.com', $result[1]->email);
    }

    #[Test]
    public function it_returns_empty_array_when_no_users_exist(): void
    {
        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findAll')->willReturn([]);

        $handler = new Handler($repository);
        $query = new Query();

        $result = $handler($query);

        self::assertIsArray($result);
        self::assertEmpty($result);
    }
}
