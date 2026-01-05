<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\WorkEntry\Update;

use App\Application\Shared\Security\SecurityContext;
use App\Application\WorkEntry\Update\Handler;
use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use App\Domain\Auth\UnauthorizedException;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\WorkEntry;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;
use App\UI\Controller\Api\WorkEntry\Update\Controller;
use App\UI\Controller\Api\WorkEntry\Update\Request;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_updates_a_work_entry(): void
    {
        $userId = Uuid::generate();
        $entryId = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');

        $workEntry = WorkEntry::start($entryId, $userId, new DateTimeImmutable('2024-01-15 09:00:00'));

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn($workEntry);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $request = new Request(
            startDate: '2024-01-15T08:30:00+00:00',
            endDate: '2024-01-15T17:00:00+00:00',
        );

        $response = $controller($request, '550e8400-e29b-41d4-a716-446655440000');

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertSame('Work entry updated', $data['message']);
    }

    #[Test]
    public function it_throws_exception_when_entry_not_found(): void
    {
        $userId = Uuid::generate();

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $request = new Request(
            startDate: '2024-01-15T08:30:00+00:00',
            endDate: null,
        );

        $this->expectException(InvalidArgumentException::class);

        $controller($request, '550e8400-e29b-41d4-a716-446655440000');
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

        $request = new Request(
            startDate: '2024-01-15T08:30:00+00:00',
            endDate: null,
        );

        $this->expectException(UnauthorizedException::class);

        $controller($request, '550e8400-e29b-41d4-a716-446655440000');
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
