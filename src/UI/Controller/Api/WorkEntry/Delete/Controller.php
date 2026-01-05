<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\WorkEntry\Delete;

use App\Application\WorkEntry\Delete\Command as DeleteWorkEntryCommand;
use App\Application\WorkEntry\Delete\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/work-entries/{id}', name: 'api.work_entries.delete', methods: ['DELETE'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $handler,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        ($this->handler)(new DeleteWorkEntryCommand(
            id: Uuid::fromString($id),
        ));

        return $this->json([
            'message' => 'Work entry deleted',
        ], JsonResponse::HTTP_NO_CONTENT);
    }
}
