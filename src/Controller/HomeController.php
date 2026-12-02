<?php

declare(strict_types=1);
namespace App\Controller;

use App\Core\View;
final class HomeController
{
    public function __construct(
        private string $pagesFile
    ) {}

    public function index(): void
    {
        $page = $this->loadPageData();

        View::render('home', [
            'title' => $page['store_name'] ?? 'Учебный магазин',
            'storeName' => $page['store_name'] ?? 'Учебный магазин',
            'tagline' => $page['tagline'] ?? '',
            'benefits' => $page['benefits'] ?? [],
        ]);
    }

    public function about(): void
    {
        $page = $this->loadPageData();

        View::render('about', [
            'title' => 'О магазине',
            'storeName' => $page['store_name'] ?? 'Учебный магазин',
            'tagline' => $page['tagline'] ?? '',
            'benefits' => $page['benefits'] ?? [],
        ]);
    }

    private function loadPageData(): array
    {
        if (!file_exists($this->pagesFile)) {
            return [];
        }

        $raw = file_get_contents($this->pagesFile);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;

        return is_array($decoded) ? $decoded : [];
    }
}