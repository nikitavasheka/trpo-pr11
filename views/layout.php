<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e($shop['store_name']) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header><div class="wrap nav"><a class="brand" href="/"><?= e($shop['store_name']) ?></a><nav><a href="/">Главная</a><a href="/catalog">Каталог</a><a href="/about">О магазине</a><a href="/cart">Корзина (<?= \App\Core\View::$cartCount ?>)</a></nav></div></header>
<main class="wrap"><?php require $viewFile; ?></main>
<footer class="wrap">Практическая работа №11 · PHP MVC</footer>
</body>
</html>
