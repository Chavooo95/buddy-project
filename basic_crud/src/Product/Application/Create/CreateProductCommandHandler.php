<?php
declare(strict_types=1);

namespace App\Product\Application\Create;

use App\Product\Domain\Exception\ProductAlreadyExistsException;
use App\Product\Domain\Product;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Product\Domain\ValueObject\ProductId;
use App\Product\Domain\ValueObject\ProductName;
use App\Product\Domain\ValueObject\ProductPrice;
use App\Shared\Domain\Bus\Command\CommandHandler;

final readonly class CreateProductCommandHandler implements CommandHandler
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function __invoke(CreateProductCommand $command): void
    {
        $id = ProductId::fromStorage($command->id);

        if ($this->repository->find($id) instanceof Product) {
            throw ProductAlreadyExistsException::withId($command->id);
        }

        $product = Product::create(
            $id,
            ProductName::fromStorage($command->name),
            ProductPrice::fromStorage($command->price),
        );

        $this->repository->save($product);
    }
}
