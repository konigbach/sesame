<?php

declare(strict_types=1);

namespace App\Application\Shared\Query;

interface QueryBusInterface
{
    /**
     * @template TResponse of object
     *
     * @param QueryInterface<TResponse> $query
     *
     * @return TResponse
     */
    public function ask(QueryInterface $query): mixed;
}
