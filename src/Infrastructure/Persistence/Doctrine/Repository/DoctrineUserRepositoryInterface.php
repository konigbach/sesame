<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Shared\Event\DomainEvent\EventBus;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\User;
use App\Domain\User\UserRepositoryInterface;
use App\Infrastructure\Persistence\Doctrine\Entity\UserDoctrine;
use App\Infrastructure\Persistence\Doctrine\Mapper\UserMapper;
use Doctrine\ORM\EntityManagerInterface;

use function array_map;

final readonly class DoctrineUserRepositoryInterface implements UserRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private EventBus $eventBus,
    ) {}

    /** @return User[] */
    public function findAll(): array
    {
        $doctrineUsers = $this->em->getRepository(UserDoctrine::class)->findAll();

        return array_map(
            fn (UserDoctrine $doctrine) => UserMapper::toDomain($doctrine),
            $doctrineUsers,
        );
    }

    public function findByEmail(string $email): ?User
    {
        $doctrine = $this->em->getRepository(UserDoctrine::class)->findOneBy([
            'email' => $email,
        ]);

        return $doctrine !== null ? UserMapper::toDomain($doctrine) : null;
    }

    public function findById(Uuid $id): ?User
    {
        $doctrine = $this->em->find(UserDoctrine::class, $id->value());

        return $doctrine !== null ? UserMapper::toDomain($doctrine) : null;
    }

    public function remove(User $user): void
    {
        $doctrine = $this->em->find(UserDoctrine::class, $user->id->value());

        if ($doctrine !== null) {
            $this->em->remove($doctrine);
            $this->em->flush();
        }
    }

    public function save(User $user): void
    {
        $existingDoctrine = $this->em->find(UserDoctrine::class, $user->id->value());
        $doctrine = UserMapper::toDoctrine($user, $existingDoctrine);

        $this->em->persist($doctrine);
        $this->em->flush();

        foreach ($user->pullDomainEvents() as $event) {
            $this->eventBus->publish($event);
        }
    }
}
