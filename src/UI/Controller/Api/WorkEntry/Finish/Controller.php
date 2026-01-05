<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\WorkEntry\Finish;

use App\Application\WorkEntry\Finish\Command as FinishWorkEntryCommand;
use App\Application\WorkEntry\Finish\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/work-entries/{id}/finish', name: 'api.work_entries.finish', methods: ['POST'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $handler,
    ) {}

    public function __invoke(
        #[MapRequestPayload] Request $request,
        string $id,
    ): JsonResponse {
        ($this->handler)(new FinishWorkEntryCommand(
            id: Uuid::fromString($id),
            endDate: new DateTimeImmutable($request->endDate ?? 'now'),
        ));

        return $this->json([
            'message' => 'Work entry finished',
        ], JsonResponse::HTTP_OK);
    }
}
