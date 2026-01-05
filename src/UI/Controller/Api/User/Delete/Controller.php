<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\User\Delete;

use App\Application\User\Delete\Command as DeleteUserCommand;
use App\Application\User\Delete\Handler as DeleteUserHandler;
use App\Domain\Shared\ValueObject\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/users/{id}', name: 'api.users.delete', methods: ['DELETE'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly DeleteUserHandler $deleteUserHandler,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        ($this->deleteUserHandler)(new DeleteUserCommand(
            id: Uuid::fromString($id),
        ));

        return $this->json([
            'message' => 'User deleted',
        ], JsonResponse::HTTP_NO_CONTENT);
    }
}
