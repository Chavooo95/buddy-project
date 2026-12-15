<?php
declare(strict_types=1);

namespace Test\Shared\Infrastructure\Bus\Messenger;

use App\Shared\Domain\Bus\Query\Query;
use App\Shared\Domain\Bus\Query\Response;
use App\Shared\Infrastructure\Bus\Messenger\MessengerQueryBus;
use DomainException;
use LogicException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Handler\HandlersLocator;
use Symfony\Component\Messenger\MessageBus;
use Symfony\Component\Messenger\Middleware\HandleMessageMiddleware;

final class MessengerQueryBusTest extends TestCase
{
    public function test_it_returns_the_response_of_the_handler(): void
    {
        $query = new class implements Query {};
        $response = new class implements Response {};

        $bus = $this->busHandling($query, static fn (): Response => $response);

        $this->assertSame($response, $bus->ask($query));
    }

    public function test_it_returns_null_when_the_handler_has_no_response(): void
    {
        $query = new class implements Query {};

        $bus = $this->busHandling($query, static fn (): ?Response => null);

        $this->assertNull($bus->ask($query));
    }

    public function test_it_rethrows_the_exception_raised_by_the_handler(): void
    {
        $query = new class implements Query {};

        $bus = $this->busHandling($query, static function (): never {
            throw new DomainException('boom');
        });

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('boom');

        $bus->ask($query);
    }

    public function test_it_rejects_a_handler_that_does_not_return_a_response(): void
    {
        $query = new class implements Query {};

        $bus = $this->busHandling($query, static fn (): string => 'not a response');

        $this->expectException(LogicException::class);

        $bus->ask($query);
    }

    private function busHandling(Query $query, callable $handler): MessengerQueryBus
    {
        return new MessengerQueryBus(new MessageBus([
            new HandleMessageMiddleware(new HandlersLocator([$query::class => [$handler]])),
        ]));
    }
}
