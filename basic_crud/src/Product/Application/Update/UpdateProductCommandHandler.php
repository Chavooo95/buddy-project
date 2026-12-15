<?php
declare(strict_types=1);

namespace App\Product\Application\Update;

use App\Product\Domain\Exception\ProductNotFoundException;
use App\Product\Domain\Product;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Product\Domain\ValueObject\ProductId;
use App\Product\Domain\ValueObject\ProductName;
use App\Product\Domain\ValueObject\ProductPrice;
use App\Shared\Domain\Bus\Command\CommandHandler;

final readonly class UpdateProductCommandHandler implements CommandHandler
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function __invoke(UpdateProductCommand $command): void
    {
        $product = $this->repository->find(ProductId::fromStorage($command->id));
        if (!$product instanceof Product) {
            throw ProductNotFoundException::withId($command->id);
        }

        if ($command->name !== null) {
            $product->rename(ProductName::fromStorage($command->name));
        }

        if ($command->price !== null) {
            $product->changePrice(ProductPrice::fromStorage($command->price));
        }

        $this->repository->save($product);
    }
}
