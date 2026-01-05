<?php

declare(strict_types=1);

namespace App\Application\User\Get;

use App\Application\Shared\Query\QueryHandlerInterface;
use App\Domain\User\UserRepositoryInterface;

final readonly class Handler implements QueryHandlerInterface
{
    public function __construct(
        private UserRepositoryInterface $repository,
    ) {}

    public function __invoke(Query $query): ?Response
    {
        $user = $this->repository->findById($query->id);

        if ($user === null) {
            return null;
        }

        return new Response(
            id: $user->id->value(),
            name: $user->name,
            email: $user->email,
            createdAt: $user->createdAt,
            updatedAt: $user->updatedAt,
        );
    }
}
