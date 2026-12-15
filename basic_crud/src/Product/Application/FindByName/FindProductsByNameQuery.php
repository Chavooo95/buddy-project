<?php
declare(strict_types=1);

namespace App\Product\Application\FindByName;

use App\Product\Application\Responses\ProductsResponse;
use App\Shared\Domain\Bus\Query\Query;

/** @implements Query<ProductsResponse> */
final readonly class FindProductsByNameQuery implements Query
{
    public function __construct(public string $name)
    {
    }
}
