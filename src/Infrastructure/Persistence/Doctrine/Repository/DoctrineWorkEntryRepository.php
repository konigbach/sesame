<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Shared\Event\DomainEvent\EventBus;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\WorkEntry\WorkEntry;
use App\Domain\WorkEntry\WorkEntryRepositoryInterface;
use App\Infrastructure\Persistence\Doctrine\Entity\WorkEntryDoctrine;
use App\Infrastructure\Persistence\Doctrine\Mapper\WorkEntryMapper;
use Doctrine\ORM\EntityManagerInterface;

use function array_map;

final readonly class DoctrineWorkEntryRepository implements WorkEntryRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private EventBus $eventBus,
    ) {}

    /** @return WorkEntry[] */
    public function findAll(): array
    {
        $doctrineEntries = $this->em->getRepository(WorkEntryDoctrine::class)->findAll();

        return array_map(
            fn (WorkEntryDoctrine $doctrine) => WorkEntryMapper::toDomain($doctrine),
            $doctrineEntries,
        );
    }

    public function findById(Uuid $id): ?WorkEntry
    {
        $doctrine = $this->em->find(WorkEntryDoctrine::class, $id->value());

        return $doctrine !== null ? WorkEntryMapper::toDomain($doctrine) : null;
    }

    /** @return WorkEntry[] */
    public function findByUserId(Uuid $userId): array
    {
        $doctrineEntries = $this->em->getRepository(WorkEntryDoctrine::class)->findBy([
            'userId' => $userId->value(),
        ]);

        return array_map(
            fn (WorkEntryDoctrine $doctrine) => WorkEntryMapper::toDomain($doctrine),
            $doctrineEntries,
        );
    }

    public function remove(WorkEntry $workEntry): void
    {
        $doctrine = $this->em->find(WorkEntryDoctrine::class, $workEntry->id->value());

        if ($doctrine !== null) {
            $this->em->remove($doctrine);
            $this->em->flush();
        }
    }

    public function save(WorkEntry $workEntry): void
    {
        $existingDoctrine = $this->em->find(WorkEntryDoctrine::class, $workEntry->id->value());
        $doctrine = WorkEntryMapper::toDoctrine($workEntry, $existingDoctrine);

        $this->em->persist($doctrine);
        $this->em->flush();

        foreach ($workEntry->pullDomainEvents() as $event) {
            $this->eventBus->publish($event);
        }
    }
}
