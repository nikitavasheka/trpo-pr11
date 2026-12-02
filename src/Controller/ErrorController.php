<?php
namespace App\Controller;
use App\Model\Page;
use App\Core\View;
class ErrorController
{
    public function __construct(private Page $page) {}

    public function notFound(): void
    {
        http_response_code(404);
        View::render('404', ['title' => 'Страница не найдена', 'shop' => $this->page->load()]);
    }
    public function methodNotAllowed(string $allowed): void
    {
        http_response_code(405);
        header('Allow: ' . $allowed);
        View::render('error', ['title'=>'Метод не разрешён', 'shop'=>$this->page->load(), 'message'=>'Используйте разрешённый метод HTTP.']);
    }
}
