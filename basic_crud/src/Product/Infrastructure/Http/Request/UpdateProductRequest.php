<?php
declare(strict_types=1);

namespace App\Product\Infrastructure\Http\Request;

use App\Product\Application\Update\UpdateProductCommand;
use InvalidArgumentException;

final class UpdateProductRequest
{
    /** @param array<mixed> $data */
    public static function toCommand(string $id, array $data): UpdateProductCommand
    {
        $name = $data['name'] ?? null;
        $price = $data['price'] ?? null;

        if ($name !== null && !is_string($name)) {
            throw new InvalidArgumentException('name must be a string');
        }

        if ($price !== null && !is_numeric($price)) {
            throw new InvalidArgumentException('price must be numeric');
        }

        return new UpdateProductCommand($id, $name, $price === null ? null : (float) $price);
    }
}
