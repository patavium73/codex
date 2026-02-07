<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    private string $basePath;

    public function __construct(string $basePath)
    {
        $this->basePath = rtrim($basePath, '/');
    }

    public function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = $this->basePath . '/' . $template . '.php';
        if (!is_file($viewFile)) {
            http_response_code(404);
            echo 'Template non trovato';
            return;
        }

        require $viewFile;
    }
}
