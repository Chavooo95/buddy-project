<?php
declare(strict_types=1);

namespace App\Product\Application\FindByName;

use App\Product\Application\Responses\ProductsResponse;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Shared\Domain\Bus\Query\QueryHandler;

final readonly class FindProductsByNameQueryHandler implements QueryHandler
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function __invoke(FindProductsByNameQuery $query): ProductsResponse
    {
        return ProductsResponse::fromProducts($this->repository->findByName($query->name));
    }
}
