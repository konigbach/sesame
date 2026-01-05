<?php

declare(strict_types=1);

namespace App\Application\WorkEntry\Get;

use App\Application\Shared\Query\QueryHandlerInterface;
use App\Application\Shared\Security\SecurityContextInterface;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;

final readonly class Handler implements QueryHandlerInterface
{
    public function __construct(
        private WorkEntryRepositoryInterface $repository,
        private SecurityContextInterface $securityContext,
    ) {}

    public function __invoke(Query $query): ?Response
    {
        $workEntry = $this->repository->findById($query->id);

        if ($workEntry === null) {
            return null;
        }

        $this->securityContext->ensureOwnership($workEntry->userId);

        return new Response(
            id: $workEntry->id->value(),
            userId: $workEntry->userId->value(),
            startDate: $workEntry->startDate,
            endDate: $workEntry->endDate,
            createdAt: $workEntry->createdAt,
            updatedAt: $workEntry->updatedAt,
        );
    }
}
