<?php
declare(strict_types=1);

namespace App\Shared\Infrastructure\Bus\Messenger;

use App\Shared\Domain\Bus\Query\Query;
use App\Shared\Domain\Bus\Query\QueryBus;
use App\Shared\Domain\Bus\Query\Response;
use LogicException;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

final class MessengerQueryBus implements QueryBus
{
    public function __construct(private readonly MessageBusInterface $queryBus)
    {
    }

    /**
     * @template TResponse of Response|null
     * @param Query<TResponse> $query
     * @return TResponse
     */
    public function ask(Query $query): ?Response
    {
        try {
            $envelope = $this->queryBus->dispatch($query);
        } catch (HandlerFailedException $e) {
            throw $e->getPrevious() ?? $e;
        }

        $result = $envelope->last(HandledStamp::class)?->getResult();

        if ($result !== null && !$result instanceof Response) {
            throw new LogicException(sprintf('Handler for "%s" must return a %s', $query::class, Response::class));
        }

        /** @var TResponse $result */
        return $result;
    }
}
