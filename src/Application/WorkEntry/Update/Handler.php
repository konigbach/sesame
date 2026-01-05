<?php

declare(strict_types=1);

namespace App\Application\WorkEntry\Update;

use App\Application\Shared\Command\CommandHandlerInterface;
use App\Application\Shared\Security\SecurityContextInterface;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;
use InvalidArgumentException;

final readonly class Handler implements CommandHandlerInterface
{
    public function __construct(
        private WorkEntryRepositoryInterface $repository,
        private SecurityContextInterface $securityContext,
    ) {}

    public function __invoke(Command $command): void
    {
        $workEntry = $this->repository->findById($command->id);

        if ($workEntry === null) {
            throw new InvalidArgumentException("WorkEntry not found: {$command->id}");
        }

        $this->securityContext->ensureOwnership($workEntry->userId);

        $workEntry->update(
            startDate: $command->startDate,
            endDate: $command->endDate,
        );

        $this->repository->save($workEntry);
    }
}
