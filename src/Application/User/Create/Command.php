<?php

declare(strict_types=1);

namespace App\Application\User\Create;

use App\Application\Shared\Command\CommandInterface;
use App\Domain\Shared\ValueObject\Uuid;

final readonly class Command implements CommandInterface
{
    public function __construct(
        public Uuid $id,
        public string $name,
        public string $email,
        public string $password,
    ) {}
}
