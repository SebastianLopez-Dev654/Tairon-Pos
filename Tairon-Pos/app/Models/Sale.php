<?php

namespace App\Models;

class Sale
{
    public function __construct(
        public int $id,
        public int $customer_id,
        public float $subtotal,
        public float $tax,
        public float $discount,
        public float $total,
        public string $status,
        public string $payment_type,
        public string $created_at,
    ) {}
}
