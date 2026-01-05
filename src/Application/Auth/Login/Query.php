<?php

declare(strict_types=1);

namespace App\Application\Auth\Login;

use App\Application\Shared\Query\QueryInterface;

/**
 * @implements QueryInterface<Response>
 */
final readonly class Query implements QueryInterface
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}

    public static function getResponseClass(): string
    {
        return Response::class;
    }
}
