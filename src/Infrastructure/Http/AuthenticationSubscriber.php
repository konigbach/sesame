<?php

declare(strict_types=1);

namespace App\Infrastructure\Http;

use App\Application\Shared\Security\SecurityContextInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Throwable;

use function str_starts_with;
use function substr;

final class AuthenticationSubscriber implements EventSubscriberInterface
{
    private const array PUBLIC_METHODS = [
        'POST' => ['/api/users'],
    ];

    public function __construct(
        private readonly SecurityContextInterface $securityContext,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 10],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $path = $request->getPathInfo();
        $method = $request->getMethod();

        if (!str_starts_with($path, '/api')) {
            return;
        }

        if ($this->isPublicRoute($path, $method)) {
            return;
        }

        $authHeader = $request->headers->get('Authorization');

        if ($authHeader === null || !str_starts_with($authHeader, 'Bearer ')) {
            $event->setResponse(new JsonResponse(
                ['error' => 'Missing or invalid Authorization header'],
                Response::HTTP_UNAUTHORIZED,
            ));

            return;
        }

        $token = substr($authHeader, 7);

        try {
            $this->securityContext->authenticate($token);
        } catch (Throwable $e) {
            $event->setResponse(new JsonResponse(
                ['error' => $e->getMessage()],
                Response::HTTP_UNAUTHORIZED,
            ));
        }
    }

    private function isPublicRoute(string $path, string $method): bool
    {
        if ($path === '/api/auth/login') {
            return true;
        }

        if (isset(self::PUBLIC_METHODS[$method])) {
            foreach (self::PUBLIC_METHODS[$method] as $publicPath) {
                if ($path === $publicPath) {
                    return true;
                }
            }
        }

        return false;
    }
}
