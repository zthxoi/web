<?php
use \Core\Route;

return [
    // Исходные маршруты фреймворка и первой проверки.
    new Route('/hello/', 'hello', 'index'),
    new Route('/my-page1/', 'page', 'show1'),
    new Route('/my-page2/', 'page', 'show2'),

    // Этап II: контроллеры, действия и роуты.
    new Route('/test/act1/', 'test', 'act1'),
    new Route('/test/act2/', 'test', 'act2'),
    new Route('/test/act3/', 'test', 'act3'),
    new Route('/nums/:n1/:n2/:n3/', 'num', 'sum'),
    new Route('/user/all/', 'user', 'all'),
    new Route('/user/first/:n/', 'user', 'first'),
    new Route('/user/:id/:key/', 'user', 'info'),
    new Route('/user/:id/', 'user', 'show'),

    // Этап III: продукты и статические страницы.
    new Route('/products/all/', 'product', 'all'),
    new Route('/product/:n/', 'product', 'show'),
    new Route('/page/:id/', 'page', 'show'),

    // Этап V, часть 1: проверка модели для таблицы page.
    // Конкретный маршрут размещён перед параметрическим /page/:id/.
    new Route('/page-model-test/', 'page', 'test'),
];
