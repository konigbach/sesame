<?php

declare(strict_types=1);

namespace Tests\Application\WorkEntry\ListWorkEntries;

use App\Application\Shared\Security\SecurityContext;
use App\Application\WorkEntry\List\Handler;
use App\Application\WorkEntry\List\Query;
use App\Application\WorkEntry\List\WorkEntryDto;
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
    public function it_returns_list_of_work_entry_dtos_for_authenticated_user(): void
    {
        $userId = Uuid::generate();

        $entry1 = WorkEntry::start(Uuid::generate(), $userId, new DateTimeImmutable('2024-01-15 09:00:00'));
        $entry2 = WorkEntry::start(Uuid::generate(), $userId, new DateTimeImmutable('2024-01-16 09:00:00'));

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findByUserId')->willReturn([$entry1, $entry2]);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $query = new Query();

        $result = $handler($query);

        self::assertCount(2, $result);
        self::assertContainsOnlyInstancesOf(WorkEntryDto::class, $result);
        self::assertSame($entry1->id->value(), $result[0]->id);
        self::assertSame($entry2->id->value(), $result[1]->id);
    }

    #[Test]
    public function it_returns_empty_array_when_no_entries_exist(): void
    {
        $userId = Uuid::generate();

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findByUserId')->willReturn([]);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $query = new Query();

        $result = $handler($query);

        self::assertIsArray($result);
        self::assertEmpty($result);
    }

    #[Test]
    public function it_throws_exception_when_not_authenticated(): void
    {
        $repository = $this->createStub(WorkEntryRepositoryInterface::class);

        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $securityContext = new SecurityContext($tokenValidator);

        $handler = new Handler($repository, $securityContext);
        $query = new Query();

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
