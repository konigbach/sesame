<?php

declare(strict_types=1);

namespace Tests\Domain\User;

use App\Domain\Shared\ValueObject\Uuid;
use App\Domain\User\Event\UserCreated;
use App\Domain\User\Event\UserDeleted;
use App\Domain\User\Event\UserUpdated;
use App\Domain\User\User;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class UserTest extends TestCase
{
    #[Test]
    public function it_creates_a_user(): void
    {
        $id = Uuid::generate();
        $name = 'John Doe';
        $email = 'john@example.com';
        $password = 'hashed_password';

        $user = User::create($id, $name, $email, $password);

        self::assertSame($id, $user->id);
        self::assertSame($name, $user->name);
        self::assertSame($email, $user->email);
        self::assertSame($password, $user->password);
        self::assertNotNull($user->createdAt);
        self::assertNull($user->updatedAt);
        self::assertNull($user->deletedAt);
    }

    #[Test]
    public function it_records_user_created_event_on_creation(): void
    {
        $id = Uuid::generate();
        $name = 'John Doe';
        $email = 'john@example.com';

        $user = User::create($id, $name, $email, 'password');
        $events = $user->pullDomainEvents();

        self::assertCount(1, $events);
        self::assertInstanceOf(UserCreated::class, $events[0]);
        self::assertSame($id, $events[0]->id);
        self::assertSame($email, $events[0]->email);
        self::assertSame($name, $events[0]->name);
    }

    #[Test]
    public function it_updates_a_user(): void
    {
        $user = $this->createUser();
        $user->pullDomainEvents();

        $newName = 'Jane Doe';
        $newEmail = 'jane@example.com';

        $user->update($newName, $newEmail);

        self::assertSame($newName, $user->name);
        self::assertSame($newEmail, $user->email);
        self::assertNotNull($user->updatedAt);
    }

    #[Test]
    public function it_records_user_updated_event_on_update(): void
    {
        $user = $this->createUser();
        $user->pullDomainEvents();

        $newName = 'Jane Doe';
        $newEmail = 'jane@example.com';

        $user->update($newName, $newEmail);
        $events = $user->pullDomainEvents();

        self::assertCount(1, $events);
        self::assertInstanceOf(UserUpdated::class, $events[0]);
        self::assertSame($user->id, $events[0]->id);
        self::assertSame($newName, $events[0]->name);
        self::assertSame($newEmail, $events[0]->email);
    }

    #[Test]
    public function it_deletes_a_user(): void
    {
        $user = $this->createUser();
        $user->pullDomainEvents();

        $user->delete();

        self::assertNotNull($user->deletedAt);
    }

    #[Test]
    public function it_records_user_deleted_event_on_deletion(): void
    {
        $user = $this->createUser();
        $user->pullDomainEvents();

        $user->delete();
        $events = $user->pullDomainEvents();

        self::assertCount(1, $events);
        self::assertInstanceOf(UserDeleted::class, $events[0]);
        self::assertSame($user->id, $events[0]->id);
    }

    #[Test]
    public function it_clears_events_after_pulling(): void
    {
        $user = $this->createUser();

        $firstPull = $user->pullDomainEvents();
        $secondPull = $user->pullDomainEvents();

        self::assertCount(1, $firstPull);
        self::assertCount(0, $secondPull);
    }

    private function createUser(): User
    {
        return User::create(
            id: Uuid::generate(),
            name: 'Test User',
            email: 'test@example.com',
            password: 'hashed_password',
        );
    }
}
