<?php
require __DIR__.'/../src/autoload.php';
$v = new App\Service\OrderValidator();
$methods = array_column(json_decode(file_get_contents(__DIR__.'/../data/delivery_methods.json'),true),null,'id');
$cases = json_decode(file_get_contents(__DIR__.'/../data/order_cases.json'),true);
$cases[] = ['case'=>'unknown_delivery','input'=>['name'=>'Иван','email'=>'ivan@example.test','delivery'=>'unknown'],'valid'=>false];
$cases[] = ['case'=>'missing_address','input'=>['name'=>'Иван','email'=>'ivan@example.test','delivery'=>'courier'],'valid'=>false];
$cases[] = ['case'=>'courier','input'=>['name'=>'Иван','email'=>'ivan@example.test','delivery'=>'courier','address'=>'Тестовый адрес'],'valid'=>true];
$failed = 0;
foreach ($cases as $case) {
    $ok = (!$v->validate($v->normalize($case['input']),$methods)) === $case['valid'];
    echo ($ok?'OK: ':'FAIL: ').$case['case'].PHP_EOL;
    if (!$ok) $failed++;
}
exit($failed ? 1 : 0);
