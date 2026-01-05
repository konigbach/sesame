<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\WorkEntry\Show;

use App\Application\WorkEntry\Get\Handler;
use App\Application\WorkEntry\Get\Query as GetWorkEntryQuery;
use App\Domain\Shared\ValueObject\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/work-entries/{id}', name: 'api.work_entries.show', methods: ['GET'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $handler,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        $workEntry = ($this->handler)(new GetWorkEntryQuery(
            id: Uuid::fromString($id),
        ));

        if ($workEntry === null) {
            return $this->json(['error' => 'Work entry not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $workEntry->id,
            'userId' => $workEntry->userId,
            'startDate' => $workEntry->startDate->format('c'),
            'endDate' => $workEntry->endDate?->format('c'),
            'createdAt' => $workEntry->createdAt->format('c'),
            'updatedAt' => $workEntry->updatedAt?->format('c'),
        ], JsonResponse::HTTP_OK);
    }
}
