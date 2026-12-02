<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../src/helpers.php';
session_name('TRPO11');
session_start();
try {
    require __DIR__ . '/../src/Core/bootstrap.php';
} catch (Throwable $error) {
    error_log((string)$error);
    http_response_code(500);
    echo '<!doctype html><html lang="ru"><meta charset="UTF-8"><h1>Ошибка сервера</h1><p>Не удалось обработать запрос. Подробности в журнале PHP.</p><a href="/">На главную</a></html>';
}
