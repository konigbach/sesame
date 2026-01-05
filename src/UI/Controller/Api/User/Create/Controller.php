<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\User\Create;

use App\Application\User\Create\Command as CreateUserCommand;
use App\Application\User\Create\Handler;
use App\Domain\Shared\ValueObject\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/users', name: 'api.users.create', methods: ['POST'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $createUserHandler,
    ) {}

    public function __invoke(
        #[MapRequestPayload] Request $request,
    ): JsonResponse {
        $id = Uuid::generate();

        ($this->createUserHandler)(new CreateUserCommand(
            id: $id,
            name: $request->name,
            email: $request->email,
            password: $request->password,
        ));

        return $this->json([
            'id' => $id->value(),
        ], Response::HTTP_CREATED);
    }
}
