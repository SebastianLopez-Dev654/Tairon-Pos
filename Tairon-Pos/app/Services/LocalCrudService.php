<?php

namespace App\Services;

use App\Repositories\JsonStoreRepository;

class LocalCrudService
{
    public function __construct(private JsonStoreRepository $repository) {}

    public function list(string $file): array
    {
        return $this->repository->all($file);
    }

    public function create(string $file, array $data): array
    {
        $items = $this->repository->all($file);
        $data['id'] = $this->repository->nextId($file);
        $items[] = $data;
        $this->repository->saveAll($file, $items);
        return $data;
    }

    public function update(string $file, int $id, array $data): ?array
    {
        $items = $this->repository->all($file);
        foreach ($items as $index => $item) {
            if ((int)($item['id'] ?? 0) === $id) {
                $items[$index] = array_merge($item, $data, ['id' => $id]);
                $this->repository->saveAll($file, $items);
                return $items[$index];
            }
        }
        return null;
    }

    public function delete(string $file, int $id): bool
    {
        $items = $this->repository->all($file);
        $filtered = array_values(array_filter($items, fn($item) => (int)($item['id'] ?? 0) !== $id));
        if (count($filtered) === count($items)) return false;
        $this->repository->saveAll($file, $filtered);
        return true;
    }
}
