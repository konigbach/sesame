<?php

declare(strict_types=1);

namespace App\Application\Auth\Login;

use App\Application\Shared\Query\QueryHandlerInterface;
use App\Domain\Auth\TokenGeneratorInterface;
use App\Domain\User\PasswordHasherInterface;
use App\Domain\User\UserRepositoryInterface;
use InvalidArgumentException;

final readonly class Handler implements QueryHandlerInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private PasswordHasherInterface $passwordHasher,
        private TokenGeneratorInterface $tokenGenerator,
    ) {}

    public function __invoke(Query $query): Response
    {
        $user = $this->userRepository->findByEmail($query->email);

        if ($user === null) {
            throw new InvalidArgumentException('Invalid credentials');
        }

        if (!$this->passwordHasher->verify($query->password, $user->password)) {
            throw new InvalidArgumentException('Invalid credentials');
        }

        $token = $this->tokenGenerator->generate($user);

        return new Response(
            token: $token,
            userId: $user->id->value(),
        );
    }
}
