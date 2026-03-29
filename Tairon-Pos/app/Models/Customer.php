<?php

namespace App\Models;

class Customer
{
    public function __construct(
        public int $id,
        public string $name,
        public string $phone,
        public string $email,
        public string $status,
    ) {}
}
