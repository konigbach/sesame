<?php

declare(strict_types=1);

namespace Tests\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Shared\Event\DomainEvent\EventBus;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Domain\WorkEntry\WorkEntry;
use App\Infrastructure\Persistence\Doctrine\Mapper\UserMapper;
use App\Infrastructure\Persistence\Doctrine\Repository\DoctrineWorkEntryRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class DoctrineWorkEntryRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $em;
    private DoctrineWorkEntryRepository $repository;

    protected function setUp(): void
    {
        self::bootKernel();

        $this->em = self::getContainer()->get(EntityManagerInterface::class);
        $eventBus = $this->createStub(EventBus::class);
        $this->repository = new DoctrineWorkEntryRepository($this->em, $eventBus);
    }

    #[Test]
    public function it_saves_and_finds_work_entry_by_id(): void
    {
        $userId = $this->createUser();
        $id = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');

        $workEntry = WorkEntry::start($id, $userId, $startDate);
        $this->repository->save($workEntry);

        $this->em->clear();

        $found = $this->repository->findById($id);

        self::assertNotNull($found);
        self::assertSame($id->value(), $found->id->value());
        self::assertSame($userId->value(), $found->userId->value());
        self::assertEquals($startDate, $found->startDate);
    }

    #[Test]
    public function it_returns_null_when_work_entry_not_found(): void
    {
        $id = Uuid::generate();

        $found = $this->repository->findById($id);

        self::assertNull($found);
    }

    #[Test]
    public function it_finds_work_entries_by_user_id(): void
    {
        $userId = $this->createUser();
        $otherUserId = $this->createUser();

        $entry1 = WorkEntry::start(Uuid::generate(), $userId, new DateTimeImmutable('2024-01-15 09:00:00'));
        $entry2 = WorkEntry::start(Uuid::generate(), $userId, new DateTimeImmutable('2024-01-16 09:00:00'));
        $otherEntry = WorkEntry::start(Uuid::generate(), $otherUserId, new DateTimeImmutable('2024-01-15 09:00:00'));

        $this->repository->save($entry1);
        $this->repository->save($entry2);
        $this->repository->save($otherEntry);

        $this->em->clear();

        $found = $this->repository->findByUserId($userId);

        self::assertCount(2, $found);
        self::assertContainsOnlyInstancesOf(WorkEntry::class, $found);
    }

    #[Test]
    public function it_returns_work_entries_sorted_by_start_date_descending(): void
    {
        $userId = $this->createUser();

        $entry1 = WorkEntry::start(Uuid::generate(), $userId, new DateTimeImmutable('2024-01-15 09:00:00'));
        $entry2 = WorkEntry::start(Uuid::generate(), $userId, new DateTimeImmutable('2024-01-17 09:00:00'));
        $entry3 = WorkEntry::start(Uuid::generate(), $userId, new DateTimeImmutable('2024-01-16 09:00:00'));

        $this->repository->save($entry1);
        $this->repository->save($entry2);
        $this->repository->save($entry3);

        $this->em->clear();

        $found = $this->repository->findByUserId($userId);

        self::assertCount(3, $found);
        self::assertEquals(new DateTimeImmutable('2024-01-17 09:00:00'), $found[0]->startDate);
        self::assertEquals(new DateTimeImmutable('2024-01-16 09:00:00'), $found[1]->startDate);
        self::assertEquals(new DateTimeImmutable('2024-01-15 09:00:00'), $found[2]->startDate);
    }

    #[Test]
    public function it_returns_empty_array_when_no_entries_for_user(): void
    {
        $userId = Uuid::generate();

        $found = $this->repository->findByUserId($userId);

        self::assertIsArray($found);
        self::assertEmpty($found);
    }

    #[Test]
    public function it_updates_existing_work_entry(): void
    {
        $userId = $this->createUser();
        $id = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');

        $workEntry = WorkEntry::start($id, $userId, $startDate);
        $this->repository->save($workEntry);

        $this->em->clear();

        $found = $this->repository->findById($id);
        $newStartDate = new DateTimeImmutable('2024-01-16 10:00:00');
        $endDate = new DateTimeImmutable('2024-01-16 18:00:00');
        $found->update($newStartDate, $endDate);

        $this->repository->save($found);

        $this->em->clear();

        $updated = $this->repository->findById($id);

        self::assertNotNull($updated);
        self::assertEquals($newStartDate, $updated->startDate);
        self::assertEquals($endDate, $updated->endDate);
        self::assertNotNull($updated->updatedAt);
    }

    #[Test]
    public function it_removes_work_entry(): void
    {
        $userId = $this->createUser();
        $id = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');

        $workEntry = WorkEntry::start($id, $userId, $startDate);
        $this->repository->save($workEntry);

        $this->em->clear();

        $found = $this->repository->findById($id);
        self::assertNotNull($found);

        $this->repository->remove($found);

        $this->em->clear();

        $deleted = $this->repository->findById($id);
        self::assertNull($deleted);
    }

    #[Test]
    public function it_does_nothing_when_removing_non_existent_entry(): void
    {
        $nonExistentEntry = WorkEntry::start(
            Uuid::generate(),
            Uuid::generate(),
            new DateTimeImmutable('2024-01-15 09:00:00'),
        );

        $this->repository->remove($nonExistentEntry);

        self::assertTrue(true);
    }

    #[Test]
    public function it_finishes_work_entry(): void
    {
        $userId = $this->createUser();
        $id = Uuid::generate();
        $startDate = new DateTimeImmutable('2024-01-15 09:00:00');
        $endDate = new DateTimeImmutable('2024-01-15 17:00:00');

        $workEntry = WorkEntry::start($id, $userId, $startDate);
        $workEntry->finish($endDate);

        $this->repository->save($workEntry);

        $this->em->clear();

        $found = $this->repository->findById($id);

        self::assertNotNull($found);
        self::assertEquals($endDate, $found->endDate);
    }

    private function createUser(): Uuid
    {
        $userId = Uuid::generate();
        $user = User::create($userId, 'Test User', 'test-' . $userId->value() . '@example.com', 'password');
        $doctrine = UserMapper::toDoctrine($user);

        $this->em->persist($doctrine);
        $this->em->flush();

        return $userId;
    }
}
