<?php

declare(strict_types=1);

namespace App\Domain\User;

use App\Domain\Shared\Event\DomainEvent\AggregateRoot;
use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\Event\UserCreated;
use App\Domain\User\Event\UserDeleted;
use App\Domain\User\Event\UserUpdated;
use DateTimeImmutable;

class User
{
    use AggregateRoot;

    private function __construct(
        public Uuid $id,
        public string $name,
        public string $email,
        public string $password,
        public DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt = null,
        public ?DateTimeImmutable $deletedAt = null,
    ) {}

    public static function create(
        Uuid $id,
        string $name,
        string $email,
        string $password,
    ): self {
        $self = new self(
            id: $id,
            name: $name,
            email: $email,
            password: $password,
            createdAt: new DateTimeImmutable(),
        );

        $self->record(new UserCreated(
            id: $id,
            email: $email,
            name: $name,
        ));

        return $self;
    }

    public function delete(): void
    {
        $this->deletedAt = new DateTimeImmutable();

        $this->record(new UserDeleted(
            id: $this->id,
        ));
    }

    public static function reconstitute(
        Uuid $id,
        string $name,
        string $email,
        string $password,
        DateTimeImmutable $createdAt,
        ?DateTimeImmutable $updatedAt,
        ?DateTimeImmutable $deletedAt,
    ): self {
        return new self(
            id: $id,
            name: $name,
            email: $email,
            password: $password,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            deletedAt: $deletedAt,
        );
    }

    public function update(string $name, string $email): void
    {
        $this->name = $name;
        $this->email = $email;
        $this->updatedAt = new DateTimeImmutable();

        $this->record(new UserUpdated(
            id: $this->id,
            name: $name,
            email: $email,
        ));
    }
}
