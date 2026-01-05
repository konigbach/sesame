<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\Auth;

use App\Application\Auth\Login\Handler as LoginHandler;
use App\Application\Auth\Login\Query as LoginQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/auth/login', name: 'api_auth_login', methods: ['POST'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly LoginHandler $loginHandler,
    ) {}

    public function __invoke(
        #[MapRequestPayload] Request $request,
    ): JsonResponse {
        $response = ($this->loginHandler)(new LoginQuery(
            email: $request->email,
            password: $request->password,
        ));

        return $this->json([
            'token' => $response->token,
            'userId' => $response->userId,
        ], JsonResponse::HTTP_OK);
    }
}
