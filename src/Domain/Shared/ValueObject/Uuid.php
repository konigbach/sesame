<?php

declare(strict_types=1);

namespace App\Domain\Shared\ValueObject;

use InvalidArgumentException;
use Symfony\Component\Uid\Uuid as SymfonyUuid;

final readonly class Uuid
{
    private function __construct(
        private string $value,
    ) {}

    public function __toString(): string
    {
        return $this->value;
    }

    public static function fromString(string $value): self
    {
        if (!SymfonyUuid::isValid($value)) {
            throw new InvalidArgumentException("Invalid UUID: {$value}");
        }

        return new self($value);
    }

    public static function generate(): self
    {
        return new self(SymfonyUuid::v4()->toRfc4122());
    }

    public function value(): string
    {
        return $this->value;
    }
}
