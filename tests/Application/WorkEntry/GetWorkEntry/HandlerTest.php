<?php

declare(strict_types=1);

namespace Tests\Application\WorkEntry\GetWorkEntry;

use App\Application\Shared\Security\SecurityContext;
use App\Application\WorkEntry\Get\Handler;
use App\Application\WorkEntry\Get\Query;
use App\Application\WorkEntry\Get\Response;
use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use App\Domain\Auth\UnauthorizedException;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\WorkEntry;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HandlerTest extends TestCase
{
    #[Test]
    public function it_returns_work_entry_response_when_entry_exists(): void
    {
        $userId = Uuid::generate();
        $entryId = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');

        $workEntry = WorkEntry::start($entryId, $userId, $startDate);

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn($workEntry);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $query = new Query($entryId);

        $response = $handler($query);

        self::assertInstanceOf(Response::class, $response);
        self::assertSame($entryId->value(), $response->id);
        self::assertSame($userId->value(), $response->userId);
        self::assertSame($startDate, $response->startDate);
    }

    #[Test]
    public function it_returns_null_when_entry_does_not_exist(): void
    {
        $userId = Uuid::generate();

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $query = new Query(Uuid::generate());

        $response = $handler($query);

        self::assertNull($response);
    }

    #[Test]
    public function it_throws_exception_when_user_does_not_own_entry(): void
    {
        $entryOwner = Uuid::generate();
        $authenticatedUser = Uuid::generate();

        $workEntry = WorkEntry::start(Uuid::generate(), $entryOwner, new DateTimeImmutable());

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn($workEntry);

        $securityContext = $this->createAuthenticatedSecurityContext($authenticatedUser->value());

        $handler = new Handler($repository, $securityContext);
        $query = new Query(Uuid::generate());

        $this->expectException(UnauthorizedException::class);

        $handler($query);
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
