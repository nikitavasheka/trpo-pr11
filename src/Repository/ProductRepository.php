<?php
namespace App\Repository;
use App\Model\Product;
use App\Model\Category;
class ProductRepository
{
    public function __construct(private string $directory) {}
    private function read(string $file): array
    {
        $raw = @file_get_contents($this->directory . '/' . $file);
        if ($raw === false) throw new \RuntimeException('Не удалось прочитать каталог.');
        return json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    }
    public function all(): array
    {
        return array_map(fn($r) => new Product($r['id'], $r['name'], $r['price'], ($r['category_id'] ?? [1=>1, 2=>2, 3=>3, 4=>4][$r['id']] ?? 0), $r['stock'] ?? null), $this->read('products.json'));
    }
    public function categories(): array
    {
        $categories = [];
        foreach ($this->read('categories.json') as $r) {
            $categories[$r['id']] = new Category($r['id'], $r['name']);
        }
        return $categories;
    }
    public function find(int $id): ?Product
    {
        foreach ($this->all() as $product) {
            if ($product->id === $id) return $product;
        }
        return null;
    }
    public function search(string $category, string $sort): array
    {
        $items = $this->all();
        if ($category !== '') {
            $items = array_values(array_filter($items, fn($p) => (string)$p->categoryId === $category));
        }
        usort($items, fn($a, $b) => match($sort) {
            'price' => $a->price <=> $b->price,
            'price_desc' => $b->price <=> $a->price,
            default => strnatcmp($a->name, $b->name)
        });
        return $items;
    }
}
