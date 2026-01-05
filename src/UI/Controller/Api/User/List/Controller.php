<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\User\List;

use App\Application\User\List\Handler;
use App\Application\User\List\Query as ListUsersQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

use function array_map;

#[Route('/api/users', name: 'api.users.list', methods: ['GET'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $listUsersHandler,
    ) {}

    public function __invoke(): JsonResponse
    {
        $users = ($this->listUsersHandler)(new ListUsersQuery());

        return $this->json(array_map(
            fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'createdAt' => $user->createdAt->format('c'),
                'updatedAt' => $user->updatedAt?->format('c'),
            ], $users), JsonResponse::HTTP_OK);
    }
}
