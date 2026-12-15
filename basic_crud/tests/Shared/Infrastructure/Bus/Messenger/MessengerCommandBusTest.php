<?php
declare(strict_types=1);

namespace Test\Shared\Infrastructure\Bus\Messenger;

use App\Shared\Domain\Bus\Command\Command;
use App\Shared\Infrastructure\Bus\Messenger\MessengerCommandBus;
use DomainException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Handler\HandlersLocator;
use Symfony\Component\Messenger\MessageBus;
use Symfony\Component\Messenger\Middleware\HandleMessageMiddleware;

final class MessengerCommandBusTest extends TestCase
{
    public function test_it_sends_the_command_to_its_handler(): void
    {
        $command = new class implements Command {};
        $handled = [];

        $bus = $this->busHandling($command, static function (Command $received) use (&$handled): void {
            $handled[] = $received;
        });

        $bus->dispatch($command);

        $this->assertSame([$command], $handled);
    }

    public function test_it_rethrows_the_exception_raised_by_the_handler(): void
    {
        $command = new class implements Command {};

        $bus = $this->busHandling($command, static function (): never {
            throw new DomainException('boom');
        });

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('boom');

        $bus->dispatch($command);
    }

    private function busHandling(Command $command, callable $handler): MessengerCommandBus
    {
        return new MessengerCommandBus(new MessageBus([
            new HandleMessageMiddleware(new HandlersLocator([$command::class => [$handler]])),
        ]));
    }
}
