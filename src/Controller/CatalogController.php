<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Model\Product;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

final class CatalogController
{
    public function __construct(
        private ProductRepository $productRepository,
        private CategoryRepository $categoryRepository
    ) {}

    public function index(): void
    {
        $products = $this->productRepository->all();
        $categories = $this->categoryRepository->all();

        $categoryMap = [];
        foreach ($categories as $category) {
            $categoryMap[$category->id] = $category->name;
        }

        $rawCategory = trim((string)($_GET['category'] ?? ''));
        $selectedCategoryId = null;

        if ($rawCategory !== '') {
            $parsedId = filter_var($rawCategory, FILTER_VALIDATE_INT);
            $selectedCategoryId = ($parsedId !== false) ? $parsedId : -1;

            $products = array_values(array_filter(
                $products,
                static fn(Product $product): bool => $product->categoryId === $selectedCategoryId
            ));
        }

        $sort = (string)($_GET['sort'] ?? 'default');
        $allowedSorts = ['default', 'price_asc', 'price_desc', 'title_asc'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'default';
        }

        if ($sort === 'price_asc') {
            usort($products, static fn(Product $a, Product $b): int => $a->price <=> $b->price);
        } elseif ($sort === 'price_desc') {
            usort($products, static fn(Product $a, Product $b): int => $b->price <=> $a->price);
        } elseif ($sort === 'title_asc') {
            usort($products, static fn(Product $a, Product $b): int => strcmp($a->title, $b->title));
        }

        View::render('catalog', [
            'title' => 'Каталог товаров',
            'products' => $products,
            'categories' => $categories,
            'categoryMap' => $categoryMap,
            'selectedCategoryId' => $selectedCategoryId,
            'selectedSort' => $sort,
        ]);
    }

    public function show(): void
    {
        $rawId = $_GET['id'] ?? '';
        $id = filter_var($rawId, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            http_response_code(404);
            View::render('404', ['title' => '404: Товар не найден']);
            return;
        }

        $product = $this->productRepository->findById($id);
        if ($product === null) {
            http_response_code(404);
            View::render('404', ['title' => '404: Товар не найден']);
            return;
        }

        $category = $this->categoryRepository->findById($product->categoryId);

        View::render('product', [
            'title' => $product->title,
            'product' => $product,
            'categoryName' => $category?->name ?? 'Без категории',
        ]);
    }
}