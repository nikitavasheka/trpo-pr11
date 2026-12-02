# Практическая работа №11 — рефакторинг и безопасность MVC-магазина

Продолжение ПР10 в ветке `pr11`. PHP 8.1+, HTML, CSS, JSON, session. Composer не нужен.

## Запуск

В корне проекта: `php -S localhost:8011 -t public`.
Открыть http://localhost:8011. В другом терминале выполнить `php tests/audit.php` (сервер должен работать), затем `php tests/check.php` и `php tests/order_check.php`.
Проверка синтаксиса: `find . -name '*.php' -exec php -l {} \;`.

## Архитектурный чек-лист (architecture_checklist.csv)

| Пункт | Результат и место реализации |
|---|---|
| Single entry point | Да: public/index.php, запуск и обработка исключений; настройка зависимостей вынесена в src/Core/bootstrap.php. |
| Router without HTML | Да: src/Core/Router.php возвращает контроллер, действие и параметры. |
| Controllers choose views | Да: src/Controller, вызовы View::render. |
| Models without HTTP globals | Да: src/Model не обращается к GET, POST, SESSION. |
| Views without data access | Да: views получают подготовленные данные; не читают JSON. |
| Namespaces | Да: App\Controller, App\Model, App\Repository, App\Service, App\Core. |
| Autoload | Да: src/autoload.php, spl_autoload_register сопоставляет namespace с путём файла. |
| 404 handler | Да: ErrorController::notFound, views/404.php. |

## Схема MVC

Браузер → public/index.php → bootstrap → Router → Controller → Repository → JSON → Model → Controller → View → HTML.
CartController → CartService → ProductRepository и массив корзины из session.
CheckoutController → OrderValidator → OrderData → OrderService → OrderRepository → JSON.
Зависимости передаются конструкторами. View использует общий layout и функцию e из src/helpers.php для экранирования. Изменения корзины и заказа выполняются через POST, затем redirect. GET на POST-маршрут возвращает 405. Для корзины используется 302 согласно route_tests.csv, для checkout — 303.
Неизвестный адрес возвращает 404, неожиданные исключения — 500 с общим сообщением; подробности пишутся в журнал PHP.

## Проверки

`tests/audit.php` читает route_tests.csv и security_cases.json. Сервер PHP 8.4.24: 11 проверок успешно, включая 5 маршрутов (GET /, /catalog, /cart — 200; GET /unknown — 404; POST /cart/add — 302), 3 исходных сценария безопасности (экранирование HTML, отрицательное количество, неизвестный товар), 3 дополнительных (405, массивы в query, пустая форма). Тесты корзины и валидации заказа — ещё 12 успешных проверок. PHP lint — без ошибок.

Вручную: открыть каталог, добавить товар, изменить количество, оформить заказ; проверить /unknown и /cart/add в браузере. Для приватного окна корзина отдельная. Использовать вымышленные контакты. Рабочий orders.json и файлы блокировки исключены из Git.

## Ограничения проекта

Учебный магазин, не production: нет авторизации, оплаты, базы данных, управления остатками и полноценной защиты всех POST-форм от CSRF (токен есть у checkout). JSON подходит для небольших объёмов; встроенный PHP-сервер предназначен для разработки. Нет комплексного аудита безопасности, мониторинга и HTTPS. Не хранить реальные данные покупателей в учебной версии.

## Git

Перед изменениями сохранить тег pr10-backup на исходном коммите ПР10. Развивать ветку pr11 небольшими коммитами, после проверки создать тег pr11-complete. Проверить git status и отсутствие секретов перед push.
