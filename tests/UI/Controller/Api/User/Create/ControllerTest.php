<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\User\Create;

use App\Application\User\Create\Handler;
use App\Domain\User\PasswordHasherInterface;
use App\Domain\User\UserRepositoryInterface;
use App\UI\Controller\Api\User\Create\Controller;
use App\UI\Controller\Api\User\Create\Request;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_creates_a_user_and_returns_id(): void
    {
        $repository = $this->createStub(UserRepositoryInterface::class);
        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $passwordHasher->method('hash')->willReturn('hashed_password');

        $handler = new Handler($repository, $passwordHasher);

        $controller = new Controller($handler);
        $this->setContainer($controller);

        $request = new Request(
            name: 'John Doe',
            email: 'john@example.com',
            password: 'securepassword123',
        );

        $response = $controller($request);

        self::assertSame(Response::HTTP_CREATED, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertArrayHasKey('id', $data);
        self::assertNotEmpty($data['id']);
    }

    #[Test]
    public function it_generates_unique_id_for_each_request(): void
    {
        $repository = $this->createStub(UserRepositoryInterface::class);
        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $passwordHasher->method('hash')->willReturn('hashed_password');

        $handler = new Handler($repository, $passwordHasher);

        $controller = new Controller($handler);
        $this->setContainer($controller);

        $request = new Request(
            name: 'John Doe',
            email: 'john@example.com',
            password: 'securepassword123',
        );

        $response1 = $controller($request);
        $response2 = $controller($request);

        $data1 = json_decode($response1->getContent(), true);
        $data2 = json_decode($response2->getContent(), true);

        self::assertNotSame($data1['id'], $data2['id']);
    }
}
