<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(string $productName, int $availableStock)
    {
        parent::__construct(
            "Stock {$productName} tidak mencukupi. Sisa stock: {$availableStock}"
        );
    }
}
