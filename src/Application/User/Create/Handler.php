<?php

declare(strict_types=1);

namespace App\Application\User\Create;

use App\Application\Shared\Command\CommandHandlerInterface;
use App\Domain\User\PasswordHasherInterface;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;

final readonly class Handler implements CommandHandlerInterface
{
    public function __construct(
        private UserRepositoryInterface $repository,
        private PasswordHasherInterface $passwordHasher,
    ) {}

    public function __invoke(Command $command): void
    {
        $user = User::create(
            id: $command->id,
            name: $command->name,
            email: $command->email,
            password: $this->passwordHasher->hash($command->password),
        );

        $this->repository->save($user);
    }
}
