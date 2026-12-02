<?php
namespace App\Controller;
use App\Model\Page;
use App\Core\View;
class HomeController
{
    public function __construct(private Page $page) {}

    public function index(): void
    {
        View::render('home', ['title' => 'Главная', 'shop' => $this->page->load()]);
    }

    public function about(): void
    {
        View::render('about', ['title' => 'О магазине', 'shop' => $this->page->load()]);
    }
}
