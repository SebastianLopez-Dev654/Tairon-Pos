<?php

namespace App\Repositories;

class JsonStoreRepository
{
    public function __construct(private string $basePath) {}

    public function all(string $file): array
    {
        $path = $this->path($file);
        if (!file_exists($path)) return [];
        $json = file_get_contents($path);
        return $json ? (json_decode($json, true) ?: []) : [];
    }

    public function saveAll(string $file, array $items): void
    {
        file_put_contents($this->path($file), json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function nextId(string $file): int
    {
        $items = $this->all($file);
        $max = 0;
        foreach ($items as $item) {
            $max = max($max, (int)($item['id'] ?? 0));
        }
        return $max + 1;
    }

    private function path(string $file): string
    {
        return rtrim($this->basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $file . '.json';
    }
}
