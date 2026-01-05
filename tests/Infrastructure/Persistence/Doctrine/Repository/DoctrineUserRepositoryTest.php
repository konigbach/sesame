<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Shared\Event\DomainEvent\EventBus;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Infrastructure\Persistence\Doctrine\Repository\DoctrineUserRepositoryInterface;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class DoctrineUserRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $em;
    private DoctrineUserRepositoryInterface $repository;

    protected function setUp(): void
    {
        self::bootKernel();

        $this->em = self::getContainer()->get(EntityManagerInterface::class);
        $eventBus = $this->createStub(EventBus::class);
        $this->repository = new DoctrineUserRepositoryInterface($this->em, $eventBus);
    }

    #[Test]
    public function it_saves_and_finds_user_by_id(): void
    {
        $id = Uuid::generate();
        $user = User::create($id, 'John Doe', 'john@example.com', 'hashed_password');

        $this->repository->save($user);

        $this->em->clear();

        $found = $this->repository->findById($id);

        self::assertNotNull($found);
        self::assertSame($id->value(), $found->id->value());
        self::assertSame('John Doe', $found->name);
        self::assertSame('john@example.com', $found->email);
        self::assertSame('hashed_password', $found->password);
    }

    #[Test]
    public function it_returns_null_when_user_not_found_by_id(): void
    {
        $id = Uuid::generate();

        $found = $this->repository->findById($id);

        self::assertNull($found);
    }

    #[Test]
    public function it_finds_user_by_email(): void
    {
        $id = Uuid::generate();
        $email = 'unique-' . $id->value() . '@example.com';
        $user = User::create($id, 'John Doe', $email, 'hashed_password');

        $this->repository->save($user);

        $this->em->clear();

        $found = $this->repository->findByEmail($email);

        self::assertNotNull($found);
        self::assertSame($id->value(), $found->id->value());
        self::assertSame($email, $found->email);
    }

    #[Test]
    public function it_returns_null_when_user_not_found_by_email(): void
    {
        $found = $this->repository->findByEmail('nonexistent@example.com');

        self::assertNull($found);
    }

    #[Test]
    public function it_finds_all_users(): void
    {
        $user1 = User::create(Uuid::generate(), 'User One', 'user1-' . uniqid() . '@example.com', 'password1');
        $user2 = User::create(Uuid::generate(), 'User Two', 'user2-' . uniqid() . '@example.com', 'password2');

        $this->repository->save($user1);
        $this->repository->save($user2);

        $this->em->clear();

        $found = $this->repository->findAll();

        self::assertGreaterThanOrEqual(2, count($found));
        self::assertContainsOnlyInstancesOf(User::class, $found);
    }

    #[Test]
    public function it_updates_existing_user(): void
    {
        $id = Uuid::generate();
        $user = User::create($id, 'John Doe', 'john-' . $id->value() . '@example.com', 'hashed_password');

        $this->repository->save($user);

        $this->em->clear();

        $found = $this->repository->findById($id);
        $found->update('Jane Doe', 'jane-' . $id->value() . '@example.com');

        $this->repository->save($found);

        $this->em->clear();

        $updated = $this->repository->findById($id);

        self::assertNotNull($updated);
        self::assertSame('Jane Doe', $updated->name);
        self::assertSame('jane-' . $id->value() . '@example.com', $updated->email);
        self::assertNotNull($updated->updatedAt);
    }

    #[Test]
    public function it_removes_user(): void
    {
        $id = Uuid::generate();
        $user = User::create($id, 'John Doe', 'john-' . $id->value() . '@example.com', 'hashed_password');

        $this->repository->save($user);

        $this->em->clear();

        $found = $this->repository->findById($id);
        self::assertNotNull($found);

        $this->repository->remove($found);

        $this->em->clear();

        $deleted = $this->repository->findById($id);
        self::assertNull($deleted);
    }

    #[Test]
    public function it_does_nothing_when_removing_non_existent_user(): void
    {
        $nonExistentUser = User::create(
            Uuid::generate(),
            'Non Existent',
            'nonexistent@example.com',
            'password',
        );

        $this->repository->remove($nonExistentUser);

        self::assertTrue(true);
    }

    #[Test]
    public function it_preserves_created_at_timestamp(): void
    {
        $id = Uuid::generate();
        $user = User::create($id, 'John Doe', 'john-' . $id->value() . '@example.com', 'hashed_password');

        $this->repository->save($user);

        $this->em->clear();

        $found = $this->repository->findById($id);

        self::assertNotNull($found);
        self::assertInstanceOf(DateTimeImmutable::class, $found->createdAt);
    }

}
