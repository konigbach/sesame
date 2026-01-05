<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\WorkEntry\Show;

use App\Application\Shared\Security\SecurityContext;
use App\Application\WorkEntry\Get\Handler;
use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use App\Domain\Auth\UnauthorizedException;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\WorkEntry;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;
use App\UI\Controller\Api\WorkEntry\Show\Controller;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_returns_work_entry_when_found(): void
    {
        $userId = Uuid::generate();
        $entryId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');

        $workEntry = WorkEntry::start($entryId, $userId, $startDate);

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn($workEntry);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $response = $controller('550e8400-e29b-41d4-a716-446655440000');

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertSame('550e8400-e29b-41d4-a716-446655440000', $data['id']);
        self::assertSame($userId->value(), $data['userId']);
    }

    #[Test]
    public function it_returns_not_found_when_entry_does_not_exist(): void
    {
        $userId = Uuid::generate();

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $response = $controller('550e8400-e29b-41d4-a716-446655440000');

        self::assertSame(Response::HTTP_NOT_FOUND, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertSame('Work entry not found', $data['error']);
    }

    #[Test]
    public function it_throws_exception_when_access_denied(): void
    {
        $entryOwner = Uuid::generate();
        $authenticatedUser = Uuid::generate();
        $entryId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');

        $workEntry = WorkEntry::start($entryId, $entryOwner, new DateTimeImmutable());

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn($workEntry);

        $securityContext = $this->createAuthenticatedSecurityContext($authenticatedUser->value());

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $this->expectException(UnauthorizedException::class);

        $controller('550e8400-e29b-41d4-a716-446655440000');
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
