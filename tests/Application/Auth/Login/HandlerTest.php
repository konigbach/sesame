<?php

declare(strict_types=1);

namespace Tests\Application\Auth\Login;

use App\Application\Auth\Login\Handler;
use App\Application\Auth\Login\Query;
use App\Application\Auth\Login\Response;
use App\Domain\Auth\TokenGeneratorInterface;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\PasswordHasherInterface;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HandlerTest extends TestCase
{
    #[Test]
    public function it_returns_token_for_valid_credentials(): void
    {
        $userId = Uuid::generate();
        $user = User::create($userId, 'John Doe', 'john@example.com', 'hashed_password');

        $userRepository = $this->createStub(UserRepositoryInterface::class);
        $userRepository->method('findByEmail')->willReturn($user);

        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $passwordHasher->method('verify')->willReturn(true);

        $tokenGenerator = $this->createStub(TokenGeneratorInterface::class);
        $tokenGenerator->method('generate')->willReturn('jwt.token.here');

        $handler = new Handler($userRepository, $passwordHasher, $tokenGenerator);
        $query = new Query('john@example.com', 'password');

        $response = $handler($query);

        self::assertSame('jwt.token.here', $response->token);
        self::assertSame($userId->value(), $response->userId);
    }

    #[Test]
    public function it_throws_exception_when_user_not_found(): void
    {
        $userRepository = $this->createStub(UserRepositoryInterface::class);
        $userRepository->method('findByEmail')->willReturn(null);

        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $tokenGenerator = $this->createStub(TokenGeneratorInterface::class);

        $handler = new Handler($userRepository, $passwordHasher, $tokenGenerator);
        $query = new Query('unknown@example.com', 'password');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid credentials');

        $handler($query);
    }

    #[Test]
    public function it_throws_exception_when_password_is_invalid(): void
    {
        $user = User::create(Uuid::generate(), 'John Doe', 'john@example.com', 'hashed_password');

        $userRepository = $this->createStub(UserRepositoryInterface::class);
        $userRepository->method('findByEmail')->willReturn($user);

        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $passwordHasher->method('verify')->willReturn(false);

        $tokenGenerator = $this->createStub(TokenGeneratorInterface::class);

        $handler = new Handler($userRepository, $passwordHasher, $tokenGenerator);
        $query = new Query('john@example.com', 'wrong_password');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid credentials');

        $handler($query);
    }

    #[Test]
    public function it_verifies_password_against_stored_hash(): void
    {
        $user = User::create(Uuid::generate(), 'John Doe', 'john@example.com', 'stored_hash');

        $userRepository = $this->createStub(UserRepositoryInterface::class);
        $userRepository->method('findByEmail')->willReturn($user);

        $verifiedPlain = null;
        $verifiedHash = null;
        $passwordHasher = $this->createStub(PasswordHasherInterface::class);
        $passwordHasher->method('verify')->willReturnCallback(
            function (string $plain, string $hash) use (&$verifiedPlain, &$verifiedHash): bool {
                $verifiedPlain = $plain;
                $verifiedHash = $hash;

                return true;
            },
        );

        $tokenGenerator = $this->createStub(TokenGeneratorInterface::class);
        $tokenGenerator->method('generate')->willReturn('token');

        $handler = new Handler($userRepository, $passwordHasher, $tokenGenerator);
        $query = new Query('john@example.com', 'my_password');

        $handler($query);

        self::assertSame('my_password', $verifiedPlain);
        self::assertSame('stored_hash', $verifiedHash);
    }
}
