<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected View $view;
    protected array $config;

    public function __construct(View $view, array $config)
    {
        $this->view = $view;
        $this->config = $config;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}
