<?php
declare(strict_types=1);

namespace App\Product\Application\Update;

use App\Shared\Domain\Bus\Command\Command;

final readonly class UpdateProductCommand implements Command
{
    public function __construct(
        public string $id,
        public ?string $name = null,
        public ?float $price = null,
    ) {
    }
}
