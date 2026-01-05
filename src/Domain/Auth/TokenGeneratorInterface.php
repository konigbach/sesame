<?php

declare(strict_types=1);

namespace App\Domain\Auth;

use App\Domain\User\User;

interface TokenGeneratorInterface
{
    public function generate(User $user): string;
}
