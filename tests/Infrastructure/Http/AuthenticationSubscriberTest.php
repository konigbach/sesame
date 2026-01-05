<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Http;

use App\Application\Shared\Security\SecurityContext;
use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use App\Infrastructure\Http\AuthenticationSubscriber;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\KernelEvents;

final class AuthenticationSubscriberTest extends TestCase
{
    #[Test]
    public function it_subscribes_to_kernel_request_event(): void
    {
        $events = AuthenticationSubscriber::getSubscribedEvents();

        self::assertArrayHasKey(KernelEvents::REQUEST, $events);
        self::assertSame(['onKernelRequest', 10], $events[KernelEvents::REQUEST]);
    }

    #[Test]
    public function it_allows_login_endpoint_without_authentication(): void
    {
        $securityContext = $this->createSecurityContext();
        $subscriber = new AuthenticationSubscriber($securityContext);

        $request = Request::create('/api/auth/login', 'POST');
        $event = $this->createRequestEvent($request);

        $subscriber->onKernelRequest($event);

        self::assertNull($event->getResponse());
    }

    #[Test]
    public function it_allows_user_creation_without_authentication(): void
    {
        $securityContext = $this->createSecurityContext();
        $subscriber = new AuthenticationSubscriber($securityContext);

        $request = Request::create('/api/users', 'POST');
        $event = $this->createRequestEvent($request);

        $subscriber->onKernelRequest($event);

        self::assertNull($event->getResponse());
    }

    #[Test]
    public function it_ignores_non_api_routes(): void
    {
        $securityContext = $this->createSecurityContext();
        $subscriber = new AuthenticationSubscriber($securityContext);

        $request = Request::create('/some-other-route', 'GET');
        $event = $this->createRequestEvent($request);

        $subscriber->onKernelRequest($event);

        self::assertNull($event->getResponse());
    }

    #[Test]
    public function it_returns_unauthorized_when_no_authorization_header(): void
    {
        $securityContext = $this->createSecurityContext();
        $subscriber = new AuthenticationSubscriber($securityContext);

        $request = Request::create('/api/work-entries', 'GET');
        $event = $this->createRequestEvent($request);

        $subscriber->onKernelRequest($event);

        self::assertNotNull($event->getResponse());
        self::assertSame(401, $event->getResponse()->getStatusCode());
    }

    #[Test]
    public function it_returns_unauthorized_when_authorization_header_is_not_bearer(): void
    {
        $securityContext = $this->createSecurityContext();
        $subscriber = new AuthenticationSubscriber($securityContext);

        $request = Request::create('/api/work-entries', 'GET');
        $request->headers->set('Authorization', 'Basic sometoken');
        $event = $this->createRequestEvent($request);

        $subscriber->onKernelRequest($event);

        self::assertNotNull($event->getResponse());
        self::assertSame(401, $event->getResponse()->getStatusCode());
    }

    #[Test]
    public function it_authenticates_valid_bearer_token(): void
    {
        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $tokenValidator->method('validate')->willReturn(
            new TokenPayload('user-id', 'test@example.com', time() + 3600),
        );

        $securityContext = new SecurityContext($tokenValidator);
        $subscriber = new AuthenticationSubscriber($securityContext);

        $request = Request::create('/api/work-entries', 'GET');
        $request->headers->set('Authorization', 'Bearer valid-token');
        $event = $this->createRequestEvent($request);

        $subscriber->onKernelRequest($event);

        self::assertNull($event->getResponse());
        self::assertTrue($securityContext->isAuthenticated());
    }

    #[Test]
    public function it_returns_unauthorized_for_invalid_token(): void
    {
        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $tokenValidator->method('validate')->willReturn(null);

        $securityContext = new SecurityContext($tokenValidator);
        $subscriber = new AuthenticationSubscriber($securityContext);

        $request = Request::create('/api/work-entries', 'GET');
        $request->headers->set('Authorization', 'Bearer invalid-token');
        $event = $this->createRequestEvent($request);

        $subscriber->onKernelRequest($event);

        self::assertNotNull($event->getResponse());
        self::assertSame(401, $event->getResponse()->getStatusCode());
    }

    private function createSecurityContext(): SecurityContext
    {
        $tokenValidator = $this->createStub(TokenValidatorInterface::class);

        return new SecurityContext($tokenValidator);
    }

    private function createRequestEvent(Request $request): RequestEvent
    {
        $kernel = $this->createStub(HttpKernelInterface::class);

        return new RequestEvent($kernel, $request, HttpKernelInterface::MAIN_REQUEST);
    }
}
