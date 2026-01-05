<?php

declare(strict_types=1);

namespace App\Application\WorkEntry\Start;

use App\Application\Shared\Command\CommandHandlerInterface;
use App\Application\Shared\Security\SecurityContextInterface;
use App\Domain\WorkEntry\WorkEntry;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;

final readonly class Handler implements CommandHandlerInterface
{
    public function __construct(
        private WorkEntryRepositoryInterface $repository,
        private SecurityContextInterface $securityContext,
    ) {}

    public function __invoke(Command $command): void
    {
        $this->securityContext->ensureOwnership($command->userId);

        $workEntry = WorkEntry::start(
            id: $command->id,
            userId: $command->userId,
            startDate: $command->startDate,
        );

        $this->repository->save($workEntry);
    }
}
