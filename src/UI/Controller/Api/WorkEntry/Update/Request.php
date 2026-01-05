<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\WorkEntry\Update;

use DateTimeInterface;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class Request
{
    public function __construct(
        #[Assert\NotBlank(message: 'Start date is required')]
        #[Assert\DateTime(format: DateTimeInterface::ATOM, message: 'Invalid start date format. Use ISO 8601 format')]
        public string $startDate,

        #[Assert\DateTime(format: DateTimeInterface::ATOM, message: 'Invalid end date format. Use ISO 8601 format')]
        public ?string $endDate = null,
    ) {}
}
