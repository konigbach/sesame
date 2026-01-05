<?php

declare(strict_types=1);

namespace App\Application\User\List;

use App\Application\Shared\Query\QueryHandlerInterface;
use App\Domain\User\UserRepositoryInterface;

use function array_map;

final readonly class Handler implements QueryHandlerInterface
{
    public function __construct(
        private UserRepositoryInterface $repository,
    ) {}

    /** @return UserDto[] */
    public function __invoke(Query $query): array
    {
        $users = $this->repository->findAll();

        return array_map(
            fn ($user) => new UserDto(
                id: $user->id->value(),
                name: $user->name,
                email: $user->email,
                createdAt: $user->createdAt,
                updatedAt: $user->updatedAt,
            ),
            $users,
        );
    }
}
