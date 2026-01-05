<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\User\Show;

use App\Application\User\Get\Handler;
use App\Application\User\Get\Query as GetUserQuery;
use App\Domain\Shared\ValueObject\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/users/{id}', name: 'api.users.show', methods: ['GET'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $getUserHandler,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        $user = ($this->getUserHandler)(new GetUserQuery(
            id: Uuid::fromString($id),
        ));

        if ($user === null) {
            return $this->json([
                'error' => 'User not found'],
                JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return $this->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'createdAt' => $user->createdAt->format('c'),
            'updatedAt' => $user->updatedAt?->format('c'),
        ], JsonResponse::HTTP_OK);
    }
}
