<?php
require __DIR__ . '/../src/autoload.php';
use App\Repository\ProductRepository;
use App\Service\CartService;
$repo = new ProductRepository(__DIR__ . '/../data');
$cases = json_decode(file_get_contents(__DIR__ . '/../data/cart_scenarios.json'), true, 512, JSON_THROW_ON_ERROR);
$fail = 0;
function check(bool $ok, string $label): void {
    global $fail;
    echo ($ok ? 'OK: ' : 'FAIL: ') . $label . PHP_EOL;
    if (!$ok) $fail++;
}
foreach ($cases as $i => $case) {
    $state = [];
    $cart = new CartService($repo, $state);
    foreach ($case['steps'] as $step) {
        $parts = explode(':', $step);
        $id = (int)$parts[1];
        match($parts[0]) { 'add'=>$cart->add($id), 'remove'=>$cart->remove($id), 'set'=>$cart->set($id, (int)$parts[2]) };
    }
    $expectedTotal = 0;
    foreach ($case['expected'] as $id=>$qty) $expectedTotal += $repo->find((int)$id)->price * $qty;
    check($cart->items() == $case['expected'] && $cart->count() === array_sum($case['expected']) && $cart->summary()['total'] == $expectedTotal, 'Сценарий '.($i+1).', сумма '.$expectedTotal);
}
$state = [];
$cart = new CartService($repo, $state);
foreach ([[999,1],[1,0],[1,-1]] as [$id,$qty]) {
    try { $cart->set($id,$qty); check(false, 'Некорректные данные'); }
    catch (InvalidArgumentException $e) { check($state === [], 'Отклонены некорректные данные: '.$id.'/'.$qty); }
}
exit($fail ? 1 : 0);
