<?php

declare(strict_types=1);

namespace Tests\Application\WorkEntry\StartWorkEntry;

use App\Application\Shared\Security\SecurityContext;
use App\Application\WorkEntry\Start\Command;
use App\Application\WorkEntry\Start\Handler;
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
    public function it_starts_a_work_entry(): void
    {
        $userId = Uuid::generate();
        $entryId = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');

        $savedEntry = null;
        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('save')->willReturnCallback(function (WorkEntry $entry) use (&$savedEntry): void {
            $savedEntry = $entry;
        });

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);

        $command = new Command(
            id: $entryId,
            userId: $userId,
            startDate: $startDate,
        );

        $handler($command);

        self::assertNotNull($savedEntry);
        self::assertSame($entryId, $savedEntry->id);
        self::assertSame($userId, $savedEntry->userId);
        self::assertSame($startDate, $savedEntry->startDate);
        self::assertNull($savedEntry->endDate);
    }

    #[Test]
    public function it_throws_exception_when_user_does_not_own_resource(): void
    {
        $authenticatedUserId = Uuid::generate();
        $differentUserId = Uuid::generate();

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $securityContext = $this->createAuthenticatedSecurityContext($authenticatedUserId->value());

        $handler = new Handler($repository, $securityContext);

        $command = new Command(
            id: Uuid::generate(),
            userId: $differentUserId,
            startDate: new DateTimeImmutable(),
        );

        $this->expectException(UnauthorizedException::class);

        $handler($command);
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
