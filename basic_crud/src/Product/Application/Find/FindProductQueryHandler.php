<?php
declare(strict_types=1);

namespace App\Product\Application\Find;

use App\Product\Application\Responses\ProductResponse;
use App\Product\Domain\Product;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Product\Domain\ValueObject\ProductId;
use App\Shared\Domain\Bus\Query\QueryHandler;

final readonly class FindProductQueryHandler implements QueryHandler
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function __invoke(FindProductQuery $query): ?ProductResponse
    {
        $product = $this->repository->find(ProductId::fromStorage($query->id));

        return $product instanceof Product ? ProductResponse::fromProduct($product) : null;
    }
}
