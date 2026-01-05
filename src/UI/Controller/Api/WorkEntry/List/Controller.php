<?php

declare(strict_types=1);

namespace App\UI\Controller\Api\WorkEntry\List;

use App\Application\WorkEntry\List\Handler;
use App\Application\WorkEntry\List\Query as ListWorkEntriesQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

use function array_map;

#[Route('/api/work-entries', name: 'api.work_entries.list', methods: ['GET'])]
final class Controller extends AbstractController
{
    public function __construct(
        private readonly Handler $handler,
    ) {}

    public function __invoke(): JsonResponse
    {
        $workEntries = ($this->handler)(new ListWorkEntriesQuery());

        return $this->json(array_map(
            fn ($entry) => [
                'id' => $entry->id,
                'userId' => $entry->userId,
                'startDate' => $entry->startDate->format('c'),
                'endDate' => $entry->endDate?->format('c'),
                'createdAt' => $entry->createdAt->format('c'),
                'updatedAt' => $entry->updatedAt?->format('c'),
            ], $workEntries), JsonResponse::HTTP_OK);
    }
}
