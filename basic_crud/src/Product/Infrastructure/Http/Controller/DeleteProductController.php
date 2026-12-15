<?php
declare(strict_types=1);

namespace App\Product\Infrastructure\Http\Controller;

use App\Product\Application\Delete\DeleteProductCommand;
use App\Product\Domain\Exception\ProductNotFoundException;
use App\Shared\Domain\Bus\Command\CommandBus;
use App\Shared\Infrastructure\Http\ApiResponse;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

#[Route('/api/products/{id}', name: 'product_delete', methods: ['DELETE'])]
final class DeleteProductController
{
    public function __construct(private readonly CommandBus $commandBus)
    {
    }

    public function __invoke(string $id): JsonResponse
    {
        try {
            $this->commandBus->dispatch(new DeleteProductCommand($id));

            return ApiResponse::noContent();
        } catch (ProductNotFoundException) {
            return ApiResponse::notFound('Product not found');
        } catch (InvalidArgumentException $e) {
            return ApiResponse::validationError($e->getMessage());
        } catch (Throwable $e) {
            return ApiResponse::serverError('product_deletion_failed', $e->getMessage());
        }
    }
}