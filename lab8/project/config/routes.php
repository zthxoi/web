<?php
use \Core\Route;

return [
    // Исходные маршруты фреймворка и первой проверки.
    new Route('/hello/', 'hello', 'index'),
    new Route('/my-page1/', 'page', 'show1'),
    new Route('/my-page2/', 'page', 'show2'),

    // TestController: три действия.
    new Route('/test/act1/', 'test', 'act1'),
    new Route('/test/act2/', 'test', 'act2'),
    new Route('/test/act3/', 'test', 'act3'),

    // NumController: сумма трёх чисел.
    new Route('/nums/:n1/:n2/:n3/', 'num', 'sum'),

    // UserController: специальные маршруты размещены выше параметрических,
    // чтобы /user/all/ и /user/first/:n/ не перехватывались другими роутами.
    new Route('/user/all/', 'user', 'all'),
    new Route('/user/first/:n/', 'user', 'first'),
    new Route('/user/:id/:key/', 'user', 'info'),
    new Route('/user/:id/', 'user', 'show'),
];
