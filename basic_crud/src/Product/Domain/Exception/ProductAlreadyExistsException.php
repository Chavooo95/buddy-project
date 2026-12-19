<?php
declare(strict_types=1);

namespace App\Product\Domain\Exception;

use RuntimeException;

final class ProductAlreadyExistsException extends RuntimeException
{
    private function __construct(string $message)
    {
        parent::__construct($message);
    }

    public static function withId(string $id): self
    {
        return new self(sprintf('Product "%s" already exists', $id));
    }
}
