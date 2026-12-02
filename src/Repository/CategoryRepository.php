<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Category;

final class CategoryRepository
{
    public function __construct(
        private string $filePath
    ) {}

    /**
     * @return Category[]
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
            static fn(array $row): Category => new Category(
                id: (int)($row['id'] ?? 0),
                name: (string)($row['name'] ?? $row['title'] ?? 'Без категории')
            ),
            $rows
        );
    }

    public function findById(int $id): ?Category
    {
        foreach ($this->all() as $category) {
            if ($category->id === $id) {
                return $category;
            }
        }

        return null;
    }
}