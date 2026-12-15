<?php
declare(strict_types=1);

namespace App\Product\Application\List;

use App\Product\Application\Responses\ProductsResponse;
use App\Shared\Domain\Bus\Query\Query;

/** @implements Query<ProductsResponse> */
final readonly class ListProductsQuery implements Query
{
    public function __construct(public ?string $search = null)
    {
    }
}
