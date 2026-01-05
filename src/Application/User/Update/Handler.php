<?php

declare(strict_types=1);

namespace App\Application\User\Update;

use App\Application\Shared\Command\CommandHandlerInterface;
use App\Domain\User\UserRepositoryInterface;
use InvalidArgumentException;

final readonly class Handler implements CommandHandlerInterface
{
    public function __construct(
        private UserRepositoryInterface $repository,
    ) {}

    public function __invoke(Command $command): void
    {
        $user = $this->repository->findById($command->id);

        if ($user === null) {
            throw new InvalidArgumentException("User not found: {$command->id}");
        }

        $user->update(
            name: $command->name,
            email: $command->email,
        );

        $this->repository->save($user);
    }
}
