<?php

declare(strict_types=1);

namespace Tests\Application\WorkEntry\UpdateWorkEntry;

use App\Application\Shared\Security\SecurityContext;
use App\Application\WorkEntry\Update\Command;
use App\Application\WorkEntry\Update\Handler;
use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use App\Domain\Auth\UnauthorizedException;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\WorkEntry;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class HandlerTest extends TestCase
{
    #[Test]
    public function it_updates_a_work_entry(): void
    {
        $userId = Uuid::generate();
        $entryId = Uuid::generate();

        $workEntry = WorkEntry::start($entryId, $userId, new DateTimeImmutable('2024-01-15 09:00:00'));

        $savedEntry = null;
        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn($workEntry);
        $repository->method('save')->willReturnCallback(function (WorkEntry $entry) use (&$savedEntry): void {
            $savedEntry = $entry;
        });

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);

        $newStartDate = new DateTimeImmutable('2024-01-15 08:30:00');
        $newEndDate = new DateTimeImmutable('2024-01-15 17:00:00');

        $command = new Command(
            id: $entryId,
            startDate: $newStartDate,
            endDate: $newEndDate,
        );

        $handler($command);

        self::assertNotNull($savedEntry);
        self::assertSame($newStartDate, $savedEntry->startDate);
        self::assertSame($newEndDate, $savedEntry->endDate);
        self::assertNotNull($savedEntry->updatedAt);
    }

    #[Test]
    public function it_throws_exception_when_entry_not_found(): void
    {
        $userId = Uuid::generate();

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findById')->willReturn(null);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);

        $entryId = Uuid::generate();
        $command = new Command(
            id: $entryId,
            startDate: new DateTimeImmutable(),
            endDate: null,
        );

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("WorkEntry not found: {$entryId}");

        $handler($command);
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

        $command = new Command(
            id: Uuid::generate(),
            startDate: new DateTimeImmutable(),
            endDate: null,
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
