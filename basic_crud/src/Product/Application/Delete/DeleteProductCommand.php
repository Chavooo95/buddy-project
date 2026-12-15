<?php
declare(strict_types=1);

namespace App\Product\Application\Delete;

use App\Shared\Domain\Bus\Command\Command;

final readonly class DeleteProductCommand implements Command
{
    public function __construct(public string $id)
    {
    }
}
