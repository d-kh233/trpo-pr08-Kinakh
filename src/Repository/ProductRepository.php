<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;

final class ProductRepository
{
    public function __construct(
        private string $filePath
    ) {}

    /**
     * @return Product[]
     */
    public function all(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $raw = file_get_contents($this->filePath);
        $rows = is_string($raw) ? json_decode($raw, true) : null;

        if (!is_array($rows)) {
            return [];
        }

        return array_map(
            static fn(array $row): Product => new Product(
                id: (int)($row['id'] ?? 0),
                title: (string)($row['title'] ?? $row['name'] ?? 'Товар'),
                price: (int)($row['price'] ?? 0),
                categoryId: (int)($row['category_id'] ?? $row['categoryId'] ?? 0),
                description: (string)($row['description'] ?? ''),
                inStock: (bool)($row['in_stock'] ?? $row['inStock'] ?? true)
            ),
            $rows
        );
    }

    public function findById(int $id): ?Product
    {
        foreach ($this->all() as $product) {
            if ($product->id === $id) {
                return $product;
            }
        }

        return null;
    }
}