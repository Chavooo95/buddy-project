<?php
declare(strict_types=1);

namespace App\Product\Infrastructure\Http\Controller;

use App\Product\Application\Find\FindProductQuery;
use App\Shared\Domain\Bus\Query\QueryBus;
use App\Shared\Infrastructure\Http\ApiResponse;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

#[Route('/api/products/{id}', name: 'product_show', methods: ['GET'])]
final class ShowProductController
{
    public function __construct(private readonly QueryBus $queryBus)
    {
    }

    public function __invoke(string $id): JsonResponse
    {
        try {
            $product = $this->queryBus->ask(new FindProductQuery($id));

            if ($product === null) {
                return ApiResponse::notFound('Product not found');
            }

            return ApiResponse::ok($product->toArray());
        } catch (InvalidArgumentException $e) {
            return ApiResponse::validationError($e->getMessage());
        } catch (Throwable $e) {
            return ApiResponse::serverError('product_retrieval_failed', $e->getMessage());
        }
    }
}
