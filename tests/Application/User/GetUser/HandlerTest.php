<?php

declare(strict_types=1);

namespace Tests\Application\User\GetUser;

use App\Application\User\Get\Handler;
use App\Application\User\Get\Query;
use App\Application\User\Get\Response;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HandlerTest extends TestCase
{
    #[Test]
    public function it_returns_user_response_when_user_exists(): void
    {
        $userId = Uuid::generate();
        $user = User::create($userId, 'John Doe', 'john@example.com', 'password');

        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn($user);

        $handler = new Handler($repository);
        $query = new Query($userId);

        $response = $handler($query);

        self::assertInstanceOf(Response::class, $response);
        self::assertSame($userId->value(), $response->id);
        self::assertSame('John Doe', $response->name);
        self::assertSame('john@example.com', $response->email);
        self::assertNotNull($response->createdAt);
    }

    #[Test]
    public function it_returns_null_when_user_does_not_exist(): void
    {
        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $handler = new Handler($repository);
        $query = new Query(Uuid::generate());

        $response = $handler($query);

        self::assertNull($response);
    }
}
