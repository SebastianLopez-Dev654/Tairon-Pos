<?php

namespace App\Models;

class SaleDetail
{
    public function __construct(
        public int $id,
        public int $sale_id,
        public int $product_id,
        public float $quantity,
        public float $price,
        public float $subtotal,
    ) {}
}
