<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'work_entries')]
class WorkEntryDoctrine
{
    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    public DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'deleted_at', type: 'datetime_immutable', nullable: true)]
    public ?DateTimeImmutable $deletedAt = null;

    #[ORM\Column(name: 'end_date', type: 'datetime_immutable', nullable: true)]
    public ?DateTimeImmutable $endDate = null;
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    public string $id;

    #[ORM\Column(name: 'start_date', type: 'datetime_immutable')]
    public DateTimeImmutable $startDate;

    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable', nullable: true)]
    public ?DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: 'user_id', type: 'guid')]
    public string $userId;
}
