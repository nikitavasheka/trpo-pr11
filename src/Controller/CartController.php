<?php
namespace App\Controller;
use App\Model\Page;
use App\Service\CartService;
use InvalidArgumentException;
use App\Core\View;

class CartController
{
    public function __construct(private Page $page, private CartService $cart) {}
    public function index(): void
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        View::render('cart', ['title'=>'Корзина', 'shop'=>$this->page->load(), 'flash'=>$flash] + $this->cart->summary());
    }
    private function change(string $action): void
    {
        try {
            $id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$id || $id < 1) throw new InvalidArgumentException('Некорректный товар.');
            if ($action === 'add') {
                $this->cart->add($id);
                $message = 'Товар добавлен.';
            } elseif ($action === 'remove') {
                $this->cart->remove($id);
                $message = 'Товар удалён.';
            } else {
                $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
                if ($quantity === false || $quantity === null) throw new InvalidArgumentException('Введите целое количество.');
                $this->cart->set($id, $quantity);
                $message = 'Количество изменено.';
            }
            $_SESSION['flash'] = ['message'=>$message,'error'=>false];
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash'] = ['message'=>$e->getMessage(),'error'=>true];
        }
        header('Location: /cart', true, 302);
        exit;
    }
    public function add(): void { $this->change('add'); }
    public function update(): void { $this->change('update'); }
    public function remove(): void { $this->change('remove'); }
}
