<?php

declare(strict_types=1);

namespace App\Domain\Auth;

use Exception;

final class UnauthorizedException extends Exception
{
    public static function accessDenied(): self
    {
        return new self('Access denied: you can only access your own resources');
    }

    public static function invalidToken(): self
    {
        return new self('Invalid or expired token');
    }
}
