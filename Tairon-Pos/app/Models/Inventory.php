<?php

namespace App\Models;

class Inventory
{
    public function __construct(
        public int $product_id,
        public float $stock,
        public float $min_stock,
        public float $max_stock,
        public string $status,
    ) {}
}
