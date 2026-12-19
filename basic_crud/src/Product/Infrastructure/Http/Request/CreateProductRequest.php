<?php
declare(strict_types=1);

namespace App\Product\Infrastructure\Http\Request;

use App\Product\Application\Create\CreateProductCommand;
use InvalidArgumentException;

final class CreateProductRequest
{
    /** @param array<mixed> $data */
    public static function toCommand(array $data): CreateProductCommand
    {
        $id = $data['id'] ?? null;
        $name = $data['name'] ?? null;
        $price = $data['price'] ?? null;

        if (!is_string($id)) {
            throw new InvalidArgumentException('id must be a string');
        }

        if (!is_string($name)) {
            throw new InvalidArgumentException('name must be a string');
        }

        if (!is_numeric($price)) {
            throw new InvalidArgumentException('price must be numeric');
        }

        return new CreateProductCommand($id, $name, (float) $price);
    }
}
