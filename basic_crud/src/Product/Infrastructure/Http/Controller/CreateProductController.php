<?php
declare(strict_types=1);

namespace App\Product\Infrastructure\Http\Controller;

use App\Product\Application\Find\FindProductQuery;
use App\Product\Domain\ValueObject\ProductId;
use App\Product\Infrastructure\Http\Request\Constraint\CreateProductConstraints;
use App\Product\Infrastructure\Http\Request\CreateProductRequest;
use App\Shared\Domain\Bus\Command\CommandBus;
use App\Shared\Domain\Bus\Query\QueryBus;
use App\Shared\Infrastructure\Http\ApiResponse;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Throwable;

#[Route('/api/products', name: 'product_create', methods: ['POST'])]
final class CreateProductController
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly QueryBus $queryBus,
        private readonly ValidatorInterface $validator,
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
                return ApiResponse::invalidJson();
            }

            $violations = $this->validator->validate($data, CreateProductConstraints::collection());

            if (count($violations) > 0) {
                return ApiResponse::invalidPayload($violations);
            }

            $id = ProductId::generate()->value;

            $this->commandBus->dispatch(CreateProductRequest::toCommand($id, $data));

            $product = $this->queryBus->ask(new FindProductQuery($id));

            if ($product === null) {
                return ApiResponse::serverError('product_creation_failed', 'Created product could not be read back');
            }

            return ApiResponse::created($product->toArray(), '/api/products/' . $id);
        } catch (InvalidArgumentException $e) {
            return ApiResponse::validationError($e->getMessage());
        } catch (Throwable $e) {
            return ApiResponse::serverError('product_creation_failed', $e->getMessage());
        }
    }
}
