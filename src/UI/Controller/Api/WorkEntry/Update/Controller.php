<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\WorkEntry\Update;

use App\Application\WorkEntry\Update\Command as UpdateWorkEntryCommand;
use App\Application\WorkEntry\Update\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/work-entries/{id}', name: 'api.work_entries.update', methods: ['PUT'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $handler,
    ) {}

    public function __invoke(
        #[MapRequestPayload] Request $request,
        string $id,
    ): JsonResponse {
        ($this->handler)(new UpdateWorkEntryCommand(
            id: Uuid::fromString($id),
            startDate: new DateTimeImmutable($request->startDate),
            endDate: $request->endDate !== null ? new DateTimeImmutable($request->endDate) : null,
        ));

        return $this->json([
            'message' => 'Work entry updated',
        ], JsonResponse::HTTP_OK);
    }
}
