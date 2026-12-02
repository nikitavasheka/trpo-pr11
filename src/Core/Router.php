<?php
namespace App\Core;
class Router
{
    private array $routes = [];

    public function __construct(string $file)
    {
        $handle = @fopen($file, 'r');
        if (!$handle) throw new \RuntimeException('Не удалось прочитать маршруты.');
        fgetcsv($handle, 0, ';', '"', '');
        while (($row = fgetcsv($handle, 0, ';', '"', '')) !== false) {
            [$method, $path, $controller, $action] = $row;
            $this->routes[$method][$path] = [$controller, $action];
        }
        fclose($handle);
    }

    public function match(string $method, string $path): array
    {
        if ($method === 'GET' && preg_match('~^/product/([0-9]+)$~D', $path, $matches)) {
            return ['CatalogController', 'show', (int)$matches[1]];
        }
        if (isset($this->routes[$method][$path])) return $this->routes[$method][$path];
        foreach ($this->routes as $allowed => $routes) {
            if (isset($routes[$path])) return ['ErrorController', 'methodNotAllowed', $allowed];
        }
        if (preg_match('~^/product/[0-9]+$~D', $path)) return ['ErrorController', 'methodNotAllowed', 'GET'];
        return ['ErrorController', 'notFound'];
    }
}
