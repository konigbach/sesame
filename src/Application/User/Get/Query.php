<?php

declare(strict_types=1);

namespace App\Application\User\Get;

use App\Application\Shared\Query\QueryInterface;
use App\Domain\Shared\ValueObject\Uuid;

/**
 * @implements QueryInterface<Response>
 */
final readonly class Query implements QueryInterface
{
    public function __construct(
        public Uuid $id,
    ) {}

    public static function getResponseClass(): string
    {
        return Response::class;
    }
}
