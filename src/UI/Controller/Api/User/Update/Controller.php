<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\User\Update;

use App\Application\User\Update\Command as UpdateUserCommand;
use App\Application\User\Update\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/users/{id}', name: 'api.users.update', methods: ['PUT'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $updateUserHandler,
    ) {}

    public function __invoke(
        #[MapRequestPayload] Request $request,
        string $id,
    ): JsonResponse {
        ($this->updateUserHandler)(new UpdateUserCommand(
            id: Uuid::fromString($id),
            name: $request->name,
            email: $request->email,
        ));

        return $this->json([
            'message' => 'User updated',
        ], JsonResponse::HTTP_OK);
    }
}
