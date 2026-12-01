<?php
declare(strict_types=1);

namespace App\Product\Infrastructure\Http\Request;

use App\Product\Application\ProductCreator\CreateProductDto;
use InvalidArgumentException;

final class CreateProductRequest
{
    /** @param array<mixed> $data */
    public static function toDto(array $data): CreateProductDto
    {
        $name = $data['name'] ?? null;
        $price = $data['price'] ?? null;

        if (!is_string($name)) {
            throw new InvalidArgumentException('name must be a string');
        }

        if (!is_numeric($price)) {
            throw new InvalidArgumentException('price must be numeric');
        }

        return new CreateProductDto($name, (float) $price);
    }
}
