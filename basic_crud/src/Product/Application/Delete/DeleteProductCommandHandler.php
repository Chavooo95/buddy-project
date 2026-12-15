<?php
declare(strict_types=1);

namespace App\Product\Application\Delete;

use App\Product\Domain\Exception\ProductNotFoundException;
use App\Product\Domain\Product;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Product\Domain\ValueObject\ProductId;
use App\Shared\Domain\Bus\Command\CommandHandler;

final readonly class DeleteProductCommandHandler implements CommandHandler
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function __invoke(DeleteProductCommand $command): void
    {
        $product = $this->repository->find(ProductId::fromStorage($command->id));
        if (!$product instanceof Product) {
            throw ProductNotFoundException::withId($command->id);
        }

        $this->repository->remove($product);
    }
}
