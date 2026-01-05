<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\WorkEntry\Create;

use App\Application\Shared\Security\SecurityContext;
use App\Application\WorkEntry\Start\Handler;
use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use App\Domain\Auth\UnauthorizedException;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;
use App\UI\Controller\Api\WorkEntry\Create\Controller;
use App\UI\Controller\Api\WorkEntry\Create\Request;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_creates_a_work_entry(): void
    {
        $userId = Uuid::generate();

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler, $securityContext);
        $this->setContainer($controller);

        $request = new Request(startDate: '2024-01-15T09:00:00+00:00');

        $response = $controller($request);

        self::assertSame(Response::HTTP_CREATED, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertArrayHasKey('id', $data);
        self::assertNotEmpty($data['id']);
    }

    #[Test]
    public function it_creates_work_entry_with_current_time_when_no_start_date(): void
    {
        $userId = Uuid::generate();

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler, $securityContext);
        $this->setContainer($controller);

        $request = new Request(startDate: null);

        $response = $controller($request);

        self::assertSame(Response::HTTP_CREATED, $response->getStatusCode());
    }

    #[Test]
    public function it_throws_exception_when_not_authenticated(): void
    {
        $repository = $this->createStub(WorkEntryRepositoryInterface::class);

        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $securityContext = new SecurityContext($tokenValidator);

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler, $securityContext);
        $this->setContainer($controller);

        $request = new Request(startDate: null);

        $this->expectException(UnauthorizedException::class);

        $controller($request);
    }

    private function createAuthenticatedSecurityContext(string $userId): SecurityContext
    {
        $payload = new TokenPayload($userId, 'test@example.com', time() + 3600);

        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $tokenValidator->method('validate')->willReturn($payload);

        $securityContext = new SecurityContext($tokenValidator);
        $securityContext->authenticate('token');

        return $securityContext;
    }
}
