<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = __DIR__ . '/../../views/' . $template . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException("Шаблон '{$template}' не найден");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require __DIR__ . '/../../views/layout.php';
    }
}