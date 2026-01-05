<?php

declare(strict_types=1);

namespace App\Application\WorkEntry\Delete;

use App\Application\Shared\Command\CommandInterface;
use App\Domain\Shared\ValueObject\Uuid;

final readonly class Command implements CommandInterface
{
    public function __construct(
        public Uuid $id,
    ) {}
}
