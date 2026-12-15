<?php
declare(strict_types=1);

namespace Test\Product\Application\List;

use App\Product\Application\List\ListProductsQuery;
use App\Product\Application\List\ListProductsQueryHandler;
use App\Product\Application\Responses\ProductsResponse;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Test\Product\Domain\ProductBuilder;

final class ListProductsQueryHandlerTest extends TestCase
{
    public function test_it_lists_all_products_when_no_search_is_provided(): void
    {
        $first = (new ProductBuilder())->build();
        $second = (new ProductBuilder())->build();

        $repository = $this->createMock(ProductRepositoryInterface::class);
        $repository->expects($this->once())->method('findAll')->willReturn([$first, $second]);
        $repository->expects($this->never())->method('findByPartialName');

        $handler = new ListProductsQueryHandler($repository);

        $this->assertEquals(ProductsResponse::fromProducts([$first, $second]), $handler(new ListProductsQuery()));
    }

    public function test_it_searches_by_partial_name_when_a_search_term_is_provided(): void
    {
        $match = (new ProductBuilder())->build();

        $repository = $this->createMock(ProductRepositoryInterface::class);
        $repository->expects($this->never())->method('findAll');
        $repository->expects($this->once())
            ->method('findByPartialName')
            ->with('Test')
            ->willReturn([$match]);

        $handler = new ListProductsQueryHandler($repository);

        $this->assertEquals(ProductsResponse::fromProducts([$match]), $handler(new ListProductsQuery('Test')));
    }
}
