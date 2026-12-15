<?php
declare(strict_types=1);

namespace App\Product\Application\List;

use App\Product\Application\Responses\ProductsResponse;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Shared\Domain\Bus\Query\QueryHandler;

final readonly class ListProductsQueryHandler implements QueryHandler
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function __invoke(ListProductsQuery $query): ProductsResponse
    {
        $search = $query->search;

        if ($search !== null && trim($search) !== '') {
            return ProductsResponse::fromProducts($this->repository->findByPartialName($search));
        }

        return ProductsResponse::fromProducts($this->repository->findAll());
    }
}
