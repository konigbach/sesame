<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\WorkEntry\Create;

use App\Application\Shared\Security\SecurityContextInterface;
use App\Application\WorkEntry\Start\Command as StartWorkEntryCommand;
use App\Application\WorkEntry\Start\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/work-entries', name: 'api.work_entries.create', methods: ['POST'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $handler,
        private readonly SecurityContextInterface $securityContext,
    ) {}

    public function __invoke(
        #[MapRequestPayload] Request $request,
    ): JsonResponse {
        $id = Uuid::generate();
        $userId = $this->securityContext->getAuthenticatedUserId();

        ($this->handler)(new StartWorkEntryCommand(
            id: $id,
            userId: $userId,
            startDate: new DateTimeImmutable($request->startDate ?? 'now'),
        ));

        return $this->json([
            'id' => $id->value(),
        ], JsonResponse::HTTP_CREATED);
    }
}
