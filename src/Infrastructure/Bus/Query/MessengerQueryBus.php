<?php

declare(strict_types=1);

namespace App\Infrastructure\Bus\Query;

use App\Application\Shared\Query\QueryBusInterface;
use App\Application\Shared\Query\QueryInterface;
use App\Infrastructure\Bus\MessageBusExceptionTrait;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

use function assert;
use function sprintf;

final readonly class MessengerQueryBus implements QueryBusInterface
{
    use MessageBusExceptionTrait;

    public function __construct(
        private MessageBusInterface $messageBus,
    ) {}

    public function ask(QueryInterface $query): object
    {
        try {
            $envelope = $this->messageBus->dispatch($query);
            $handled = $envelope->last(HandledStamp::class);
            assert($handled !== null, sprintf('No handler found for query %s', $query::class));

            $result = $handled->getResult();

            $responseClass = $query::getResponseClass();
            assert($result instanceof $responseClass);

            return $result;
        } catch (HandlerFailedException $e) {
            $this->throwException($e);
        }
    }
}
