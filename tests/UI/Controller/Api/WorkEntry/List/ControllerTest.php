<?php

declare(strict_types=1);

namespace Tests\UI\Controller\Api\WorkEntry\List;

use App\Application\Shared\Security\SecurityContext;
use App\Application\WorkEntry\List\Handler;
use App\Domain\Auth\TokenPayload;
use App\Domain\Auth\TokenValidatorInterface;
use App\Domain\Auth\UnauthorizedException;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\WorkEntry;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;
use App\UI\Controller\Api\WorkEntry\List\Controller;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Tests\UI\Controller\ControllerTestCase;

final class ControllerTest extends ControllerTestCase
{
    #[Test]
    public function it_returns_list_of_work_entries(): void
    {
        $userId = Uuid::generate();

        $entry1 = WorkEntry::start(Uuid::generate(), $userId, new DateTimeImmutable('2024-01-15 09:00:00'));
        $entry2 = WorkEntry::start(Uuid::generate(), $userId, new DateTimeImmutable('2024-01-16 09:00:00'));

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findByUserId')->willReturn([$entry1, $entry2]);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $response = $controller();

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertCount(2, $data);
    }

    #[Test]
    public function it_returns_empty_array_when_no_entries(): void
    {
        $userId = Uuid::generate();

        $repository = $this->createStub(WorkEntryRepositoryInterface::class);
        $repository->method('findByUserId')->willReturn([]);

        $securityContext = $this->createAuthenticatedSecurityContext($userId->value());

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $response = $controller();

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        self::assertIsArray($data);
        self::assertEmpty($data);
    }

    #[Test]
    public function it_throws_exception_when_not_authenticated(): void
    {
        $repository = $this->createStub(WorkEntryRepositoryInterface::class);

        $tokenValidator = $this->createStub(TokenValidatorInterface::class);
        $securityContext = new SecurityContext($tokenValidator);

        $handler = new Handler($repository, $securityContext);
        $controller = new Controller($handler);
        $this->setContainer($controller);

        $this->expectException(UnauthorizedException::class);

        $controller();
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
