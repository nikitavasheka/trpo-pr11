<?php
namespace App\Controller;
use App\Model\Page;
use App\Model\OrderData;
use App\Service\CartService;
use App\Service\OrderValidator;
use App\Service\OrderService;
use App\Core\View;

class CheckoutController
{
    private array $methods = [];
    public function __construct(private Page $page, private CartService $cart, private OrderValidator $validator, private OrderService $orders, string $file)
    {
        foreach (json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR) as $method) $this->methods[$method['id']] = $method;
    }
    private function form(array $old, array $errors = []): void
    {
        $_SESSION['checkout_token'] ??= bin2hex(random_bytes(32));
        View::render('checkout/form', ['title'=>'Оформление заказа','shop'=>$this->page->load(),'old'=>$old,'errors'=>$errors,'methods'=>$this->methods,'token'=>$_SESSION['checkout_token']] + $this->cart->summary());
    }
    public function index(): void
    {
        $this->form($this->validator->normalize([]));
    }
    public function submit(): void
    {
        $old = $this->validator->normalize($_POST);
        $errors = $this->validator->validate($old, $this->methods);
        $token = $_POST['token'] ?? '';
        if (!is_string($token) || !isset($_SESSION['checkout_token']) || !hash_equals($_SESSION['checkout_token'], $token)) $errors['form'] = 'Обновите форму и повторите отправку.';
        $summary = $this->cart->summary();
        if (!$summary['lines']) $errors['form'] = 'Корзина пуста.';
        if ($errors) { http_response_code(422); $this->form($old,$errors); return; }
        try {
            $data = new OrderData($old['name'],$old['email'],$old['delivery'],$old['address'],$old['comment']);
            $order = $this->orders->create($data,$summary,$this->methods[$data->delivery]);
        } catch (\RuntimeException|\JsonException $e) {
            http_response_code(500);
            $this->form($old,['form'=>'Не удалось сохранить заказ. Корзина сохранена.']);
            return;
        }
        $_SESSION['last_order'] = ['id'=>$order['id'],'total'=>$order['total'],'delivery_title'=>$order['delivery_title']];
        $this->cart->clear();
        unset($_SESSION['checkout_token']);
        header('Location: /checkout/success',true,303);
        exit;
    }
    public function success(): void
    {
        if (!isset($_SESSION['last_order'])) { header('Location: /cart',true,303); exit; }
        View::render('checkout/success',['title'=>'Заказ оформлен','shop'=>$this->page->load(),'order'=>$_SESSION['last_order']]);
    }
}
