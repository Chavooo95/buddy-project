<?php
declare(strict_types=1);

namespace App\Product\Application\Create;

use App\Shared\Domain\Bus\Command\Command;

final readonly class CreateProductCommand implements Command
{
    public function __construct(
        public string $id,
        public string $name,
        public float $price,
    ) {
    }
}
