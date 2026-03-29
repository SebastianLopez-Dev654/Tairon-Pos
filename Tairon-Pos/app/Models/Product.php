<?php

namespace App\Models;

class Product
{
    public function __construct(
        public int $id,
        public string $name,
        public string $sku,
        public string $barcode,
        public float $price,
        public float $cost,
        public string $status,
    ) {}
}
