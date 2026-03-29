<?php

namespace App\Services;

use App\Repositories\MockRepository;

class PosEngineService
{
    public function __construct(private MockRepository $repository) {}

    public function saleSummary(): array
    {
        $sales = $this->repository->all('sales');
        $details = $this->repository->all('sale_details');
        $products = $this->repository->all('products');
        $inventories = $this->repository->all('inventories');

        return [
            'sales_count' => count($sales),
            'details_count' => count($details),
            'products_count' => count($products),
            'inventories_count' => count($inventories),
            'total_sales_amount' => array_reduce($sales, fn($carry, $sale) => $carry + (float)($sale['total'] ?? 0), 0),
        ];
    }

    public function creditSummary(): array
    {
        $credits = $this->repository->all('credits');
        $payments = $this->repository->all('payments');

        return [
            'credits_count' => count($credits),
            'payments_count' => count($payments),
            'total_balance' => array_reduce($credits, fn($carry, $credit) => $carry + (float)($credit['balance'] ?? 0), 0),
        ];
    }
}
