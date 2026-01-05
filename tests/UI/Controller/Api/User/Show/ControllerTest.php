<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\User\Show;

use App\Application\User\Get\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use App\UI\Controller\Api\User\Show\Controller;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_returns_user_when_found(): void
    {
        $userId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $user = User::create($userId, 'John Doe', 'john@example.com', 'password');

        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn($user);

        $handler = new Handler($repository);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $response = $controller('550e8400-e29b-41d4-a716-446655440000');

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertSame('550e8400-e29b-41d4-a716-446655440000', $data['id']);
        self::assertSame('John Doe', $data['name']);
        self::assertSame('john@example.com', $data['email']);
    }

    #[Test]
    public function it_returns_not_found_when_user_does_not_exist(): void
    {
        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $handler = new Handler($repository);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $response = $controller('550e8400-e29b-41d4-a716-446655440000');

        self::assertSame(Response::HTTP_NOT_FOUND, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertSame('User not found', $data['error']);
    }
}
