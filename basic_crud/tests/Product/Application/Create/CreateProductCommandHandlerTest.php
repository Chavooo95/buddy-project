<?php
declare(strict_types=1);

namespace Test\Product\Application\Create;

use App\Product\Application\Create\CreateProductCommand;
use App\Product\Application\Create\CreateProductCommandHandler;
use App\Product\Domain\Exception\ProductAlreadyExistsException;
use App\Product\Domain\Product;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Product\Domain\ValueObject\ProductId;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Ulid;
use Test\Product\Domain\ProductBuilder;
use Test\Product\Infrastructure\Persistence\InMemory\InMemoryProductRepository;

final class CreateProductCommandHandlerTest extends TestCase
{
    public function test_it_creates_and_saves_a_product_with_the_given_id(): void
    {
        $id = (string) new Ulid();
        $repository = new InMemoryProductRepository();
        $handler = new CreateProductCommandHandler($repository);

        $handler(new CreateProductCommand($id, 'Keyboard', 12.34));

        $saved = $repository->find(ProductId::fromStorage($id));
        $this->assertInstanceOf(Product::class, $saved);
        $this->assertSame('Keyboard', $saved->name()->value);
        $this->assertSame(12.34, $saved->price()->value);
    }

    public function test_it_rejects_a_negative_price(): void
    {
        $repository = $this->createMock(ProductRepositoryInterface::class);
        $repository->expects($this->never())->method('save');

        $handler = new CreateProductCommandHandler($repository);

        $this->expectException(InvalidArgumentException::class);
        $handler(new CreateProductCommand((string) new Ulid(), 'Keyboard', -1.0));
    }

    public function test_it_rejects_an_invalid_id(): void
    {
        $repository = $this->createMock(ProductRepositoryInterface::class);
        $repository->expects($this->never())->method('save');

        $handler = new CreateProductCommandHandler($repository);

        $this->expectException(InvalidArgumentException::class);
        $handler(new CreateProductCommand('not-a-ulid', 'Keyboard', 12.34));
    }

    public function test_it_rejects_an_id_that_is_already_taken(): void
    {
        $existing = (new ProductBuilder())->build();
        $repository = new InMemoryProductRepository();
        $repository->save($existing);

        $handler = new CreateProductCommandHandler($repository);

        $this->expectException(ProductAlreadyExistsException::class);
        $handler(new CreateProductCommand($existing->id()->value, 'Other', 1.5));
    }
}
