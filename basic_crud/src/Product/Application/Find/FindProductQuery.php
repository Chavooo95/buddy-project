<?php
declare(strict_types=1);

namespace App\Product\Application\Find;

use App\Product\Application\Responses\ProductResponse;
use App\Shared\Domain\Bus\Query\Query;

/** @implements Query<ProductResponse|null> */
final readonly class FindProductQuery implements Query
{
    public function __construct(public string $id)
    {
    }
}
