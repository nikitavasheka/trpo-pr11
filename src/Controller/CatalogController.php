<?php
namespace App\Controller;
use App\Model\Page;
use App\Repository\ProductRepository;
use App\Core\View;
class CatalogController
{
    public function __construct(private Page $page, private ProductRepository $repository) {}
    public function index(): void
    {
        $category = $_GET['category'] ?? '';
        $sort = $_GET['sort'] ?? 'name';
        $category = is_string($category) ? $category : 'invalid';
        $sort = is_string($sort) && in_array($sort, ['name','price','price_desc'], true) ? $sort : 'name';
        $categories = $this->repository->categories();
        $items = $this->repository->search($category, $sort);
        View::render('catalog/index', ['title'=>'Каталог', 'shop'=>$this->page->load(), 'items'=>$items, 'categories'=>$categories, 'category'=>$category, 'sort'=>$sort]);
    }
    public function show(int $id): void
    {
        $product = $this->repository->find($id);
        if (!$product) {
            (new ErrorController($this->page))->notFound();
            return;
        }
        View::render('catalog/show', ['title'=>$product->name, 'shop'=>$this->page->load(), 'product'=>$product, 'categories'=>$this->repository->categories()]);
    }
}
