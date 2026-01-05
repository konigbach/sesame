<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\User\ListController;

use App\Application\User\List\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use App\UI\Controller\Api\User\List\Controller;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_returns_list_of_users(): void
    {
        $user1 = User::create(Uuid::generate(), 'John Doe', 'john@example.com', 'password1');
        $user2 = User::create(Uuid::generate(), 'Jane Doe', 'jane@example.com', 'password2');

        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findAll')->willReturn([$user1, $user2]);

        $handler = new Handler($repository);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $response = $controller();

        self::assertInstanceOf(JsonResponse::class, $response);
        self::assertSame(Response::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertCount(2, $data);
        self::assertSame('John Doe', $data[0]['name']);
        self::assertSame('Jane Doe', $data[1]['name']);
    }

    #[Test]
    public function it_returns_empty_array_when_no_users(): void
    {
        $repository = $this->createStub(UserRepositoryInterface::class);
        $repository->method('findAll')->willReturn([]);

        $handler = new Handler($repository);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $response = $controller();

        self::assertInstanceOf(JsonResponse::class, $response);
        self::assertSame(Response::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertIsArray($data);
        self::assertEmpty($data);
    }
}
