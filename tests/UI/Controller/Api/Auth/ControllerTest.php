<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\Auth;

use App\Application\Auth\Login\Handler as LoginHandler;
use App\Application\Auth\Login\Query;
use App\Application\Auth\Login\Response;
use App\Domain\Auth\TokenGeneratorInterface;
use App\Domain\User\PasswordHasherInterface;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use App\Domain\Shared\ValueObject\Uuid;
use App\UI\Controller\Api\Auth\Controller;
use App\UI\Controller\Api\Auth\Request;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_returns_token_on_successful_login(): void
    {
        $userId = Uuid::generate();
        $user = User::create($userId, 'Test User', 'test@example.com', 'hashed_password');

        $userRepository = $this->createStub(UserRepositoryInterface::class);
        $userRepository->method('findByEmail')->willReturn($user);

        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $passwordHasher->method('verify')->willReturn(true);

        $tokenGenerator = $this->createStub(TokenGeneratorInterface::class);
        $tokenGenerator->method('generate')->willReturn('jwt.token.here');

        $loginHandler = new LoginHandler($userRepository, $passwordHasher, $tokenGenerator);

        $controller = new Controller($loginHandler);
        $this->setContainer($controller);

        $request = new Request(email: 'test@example.com', password: 'password123');

        $response = $controller($request);

        self::assertSame(200, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertSame('jwt.token.here', $data['token']);
        self::assertSame($userId->value(), $data['userId']);
    }

    #[Test]
    public function it_throws_exception_for_invalid_credentials(): void
    {
        $userRepository = $this->createStub(UserRepositoryInterface::class);
        $userRepository->method('findByEmail')->willReturn(null);

        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $tokenGenerator = $this->createStub(TokenGeneratorInterface::class);

        $loginHandler = new LoginHandler($userRepository, $passwordHasher, $tokenGenerator);

        $controller = new Controller($loginHandler);
        $request = new Request(email: 'unknown@example.com', password: 'wrong');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid credentials');

        $controller($request);
    }
}
