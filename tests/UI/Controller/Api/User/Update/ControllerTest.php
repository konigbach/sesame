<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\User\Update;

use App\Application\User\Update\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use App\UI\Controller\Api\User\Update\Controller;
use App\UI\Controller\Api\User\Update\Request;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_updates_a_user(): void
    {
        $userId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $user = User::create($userId, 'John Doe', 'john@example.com', 'password');

        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn($user);

        $handler = new Handler($repository);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $request = new Request(
            name: 'Jane Doe',
            email: 'jane@example.com',
        );

        $response = $controller($request, '550e8400-e29b-41d4-a716-446655440000');

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertSame('User updated', $data['message']);
    }

    #[Test]
    public function it_throws_exception_when_user_not_found(): void
    {
        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $handler = new Handler($repository);
        $controller = new Controller($handler);

        $request = new Request(
            name: 'Jane Doe',
            email: 'jane@example.com',
        );

        $this->expectException(InvalidArgumentException::class);

        $controller($request, '550e8400-e29b-41d4-a716-446655440000');
    }
}
