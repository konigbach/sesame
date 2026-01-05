<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\User\Delete;

use App\Application\User\Delete\Handler as DeleteUserHandler;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use App\UI\Controller\Api\User\Delete\Controller;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_deletes_a_user(): void
    {
        $userId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $user = User::create($userId, 'John Doe', 'john@example.com', 'password');

        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn($user);

        $handler = new DeleteUserHandler($repository);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $response = $controller('550e8400-e29b-41d4-a716-446655440000');

        self::assertSame(Response::HTTP_NO_CONTENT, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertSame('User deleted', $data['message']);
    }

    #[Test]
    public function it_throws_exception_when_user_not_found(): void
    {
        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $handler = new DeleteUserHandler($repository);
        $controller = new Controller($handler);

        $this->expectException(InvalidArgumentException::class);

        $controller('550e8400-e29b-41d4-a716-446655440000');
    }
}
