<?php

declare(strict_types=1);

namespace App\Application\Shared\Query;

/**
 * @template TResponse of object
 */
interface QueryInterface
{
    /**
     * @return class-string<TResponse>
     */
    public static function getResponseClass(): string;
}
