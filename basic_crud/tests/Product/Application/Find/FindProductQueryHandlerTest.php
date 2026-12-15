<?php
declare(strict_types=1);

namespace Test\Product\Application\Find;

use App\Product\Application\Find\FindProductQuery;
use App\Product\Application\Find\FindProductQueryHandler;
use App\Product\Application\Responses\ProductResponse;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Product\Domain\ValueObject\ProductId;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Ulid;
use Test\Product\Domain\ProductBuilder;

final class FindProductQueryHandlerTest extends TestCase
{
    public function test_it_returns_null_when_the_product_is_not_found(): void
    {
        $id = (string) new Ulid();

        $repository = $this->createMock(ProductRepositoryInterface::class);
        $repository->expects($this->once())
            ->method('find')
            ->with(ProductId::fromStorage($id))
            ->willReturn(null);

        $handler = new FindProductQueryHandler($repository);

        $this->assertNull($handler(new FindProductQuery($id)));
    }

    public function test_it_returns_the_product_when_found(): void
    {
        $product = (new ProductBuilder())->build();

        $repository = $this->createMock(ProductRepositoryInterface::class);
        $repository->expects($this->once())
            ->method('find')
            ->with(ProductId::fromStorage('01HZZZZZZZZZZZZZZZZZZZZZZZ'))
            ->willReturn($product);

        $handler = new FindProductQueryHandler($repository);

        $this->assertEquals(ProductResponse::fromProduct($product), $handler(new FindProductQuery('01HZZZZZZZZZZZZZZZZZZZZZZZ')));
    }
}
