<?php
require __DIR__.'/../src/autoload.php';
require __DIR__.'/../src/helpers.php';
$base = $argv[1] ?? 'http://localhost:8011';
$fail = 0;
function report(bool $ok, string $label): void {
    global $fail;
    echo ($ok ? 'OK: ' : 'FAIL: ').$label.PHP_EOL;
    if (!$ok) $fail++;
}
function request(string $method, string $path, array $data = [], string $cookie = ''): array {
    global $base;
    $context = stream_context_create(['http'=>['method'=>$method,'header'=>"Content-Type: application/x-www-form-urlencoded\r\nCookie: $cookie\r\n",'content'=>http_build_query($data),'ignore_errors'=>true,'follow_location'=>0,'timeout'=>5]]);
    $body = @file_get_contents($base.$path,false,$context);
    $headers = $http_response_header ?? [];
    preg_match('/\s(\d{3})\s/', $headers[0] ?? '', $m);
    return [(int)($m[1] ?? 0), $body ?: '', $headers];
}
$f = fopen(__DIR__.'/../data/route_tests.csv','r');
fgetcsv($f,0,';','"','');
while ($row = fgetcsv($f,0,';','"','')) {
    [$method,$path,$expected] = $row;
    [$status] = request($method,$path,$method === 'POST' ? ['product_id'=>1] : []);
    report($status === (int)$expected,"$method $path ($expected), получен $status");
}
fclose($f);
$repo = new App\Repository\ProductRepository(__DIR__.'/../data');
foreach (json_decode(file_get_contents(__DIR__.'/../data/security_cases.json'),true,512,JSON_THROW_ON_ERROR) as $case) {
    $state = [];
    $cart = new App\Service\CartService($repo,$state);
    if ($case['expected'] === 'escaped') {
        [$status,$body] = request('GET','/catalog?category='.rawurlencode($case['input']));
        report($status === 200 && str_contains($body,e($case['input'])) && !str_contains($body,$case['input']),'HTML экранирован');
    } elseif ($case['expected'] === 'rejected') {
        try { $cart->set(1,$case['qty']); report(false,'Отрицательное количество'); }
        catch (InvalidArgumentException $e) { report($state === [],'Отрицательное количество отклонено'); }
    } elseif ($case['expected'] === 'not_found') {
        [$status] = request('GET','/product/'.$case['product_id']);
        try { $cart->add($case['product_id']); report(false,'Неизвестный товар'); }
        catch (InvalidArgumentException $e) { report($status === 404 && $state === [],'Неизвестный товар отклонён'); }
    } else report(false,'Неизвестный сценарий');
}
[$status] = request('GET','/cart/add?product_id=1');
report($status === 405,'GET не изменяет корзину');
[$status,$body] = request('GET','/catalog?category[]=1&sort[]=2');
report($status === 200 && !str_contains($body,'Warning'),'Некорректные типы параметров');
$v = new App\Service\OrderValidator();
report(count($v->validate($v->normalize([]),[])) >= 3,'Пустая форма');
exit($fail ? 1 : 0);
