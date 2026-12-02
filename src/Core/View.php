<?php
namespace App\Core;
class View
{
    public static int $cartCount = 0;
    public static function render(string $view, array $data): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        require __DIR__ . '/../../views/layout.php';
    }
}
