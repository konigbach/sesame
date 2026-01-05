<?php

declare(strict_types=1);

namespace App\Application\WorkEntry\List;

use App\Application\Shared\Query\QueryHandlerInterface;
use App\Application\Shared\Security\SecurityContextInterface;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;

use function array_map;

final readonly class Handler implements QueryHandlerInterface
{
    public function __construct(
        private WorkEntryRepositoryInterface $repository,
        private SecurityContextInterface $securityContext,
    ) {}

    /**
     * @return WorkEntryDto[]
     */
    public function __invoke(Query $query): array
    {
        $userId = $this->securityContext->getAuthenticatedUserId();

        $workEntries = $this->repository->findByUserId($userId);

        return array_map(
            fn ($workEntry) => new WorkEntryDto(
                id: $workEntry->id->value(),
                userId: $workEntry->userId->value(),
                startDate: $workEntry->startDate,
                endDate: $workEntry->endDate,
                createdAt: $workEntry->createdAt,
                updatedAt: $workEntry->updatedAt,
            ),
            $workEntries,
        );
    }
}
