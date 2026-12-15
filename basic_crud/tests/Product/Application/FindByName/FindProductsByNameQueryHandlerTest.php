<?php
declare(strict_types=1);

namespace Test\Product\Application\FindByName;

use App\Product\Application\FindByName\FindProductsByNameQuery;
use App\Product\Application\FindByName\FindProductsByNameQueryHandler;
use App\Product\Application\Responses\ProductsResponse;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Test\Product\Domain\ProductBuilder;

final class FindProductsByNameQueryHandlerTest extends TestCase
{
    public function test_it_returns_products_matching_the_exact_name(): void
    {
        $product = (new ProductBuilder())->build();

        $repository = $this->createMock(ProductRepositoryInterface::class);
        $repository->expects($this->once())
            ->method('findByName')
            ->with('Keyboard')
            ->willReturn([$product]);

        $handler = new FindProductsByNameQueryHandler($repository);

        $this->assertEquals(ProductsResponse::fromProducts([$product]), $handler(new FindProductsByNameQuery('Keyboard')));
    }

    public function test_it_returns_an_empty_array_when_no_product_matches(): void
    {
        $repository = $this->createMock(ProductRepositoryInterface::class);
        $repository->expects($this->once())
            ->method('findByName')
            ->with('NonExistent')
            ->willReturn([]);

        $handler = new FindProductsByNameQueryHandler($repository);

        $this->assertEquals(ProductsResponse::fromProducts([]), $handler(new FindProductsByNameQuery('NonExistent')));
    }
}
