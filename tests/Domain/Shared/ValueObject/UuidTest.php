<?php

declare(strict_types=1);

namespace Tests\Domain\Shared\ValueObject;

use App\Domain\Shared\ValueObject\Uuid;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class UuidTest extends TestCase
{
    #[Test]
    public function it_generates_a_valid_uuid(): void
    {
        $uuid = Uuid::generate();

        self::assertNotEmpty($uuid->value());
        self::assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            $uuid->value(),
        );
    }

    #[Test]
    public function it_creates_uuid_from_valid_string(): void
    {
        $value = '550e8400-e29b-41d4-a716-446655440000';

        $uuid = Uuid::fromString($value);

        self::assertSame($value, $uuid->value());
    }

    #[Test]
    public function it_throws_exception_for_invalid_uuid_string(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid UUID: invalid-uuid');

        Uuid::fromString('invalid-uuid');
    }

    #[Test]
    public function it_throws_exception_for_empty_string(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid UUID: ');

        Uuid::fromString('');
    }

    #[Test]
    public function it_throws_exception_for_malformed_uuid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Uuid::fromString('550e8400-e29b-41d4-a716');
    }

    #[Test]
    public function it_converts_to_string(): void
    {
        $value = '550e8400-e29b-41d4-a716-446655440000';
        $uuid = Uuid::fromString($value);

        self::assertSame($value, (string) $uuid);
    }

    #[Test]
    public function it_generates_unique_uuids(): void
    {
        $uuid1 = Uuid::generate();
        $uuid2 = Uuid::generate();

        self::assertNotSame($uuid1->value(), $uuid2->value());
    }

    #[Test]
    public function it_value_method_returns_string(): void
    {
        $uuid = Uuid::generate();

        self::assertIsString($uuid->value());
    }
}
