<?php

namespace App\Http\Controllers\Api;

use App\Services\ProductService;

class ProductController
{
    public function __construct(private ProductService $service) {}

    public function index(): array
    {
        return $this->service->list();
    }
}
