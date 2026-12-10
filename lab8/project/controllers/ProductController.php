<?php
namespace Project\Controllers;

use \Core\Controller;

class ProductController extends Controller
{
    public $products;

    public function __construct()
    {
        $this->products = [
            1 => [
                'name' => 'product1',
                'price' => 100,
                'quantity' => 5,
                'category' => 'category1',
            ],
            2 => [
                'name' => 'product2',
                'price' => 200,
                'quantity' => 6,
                'category' => 'category2',
            ],
            3 => [
                'name' => 'product3',
                'price' => 300,
                'quantity' => 7,
                'category' => 'category2',
            ],
            4 => [
                'name' => 'product4',
                'price' => 400,
                'quantity' => 8,
                'category' => 'category3',
            ],
            5 => [
                'name' => 'product5',
                'price' => 500,
                'quantity' => 9,
                'category' => 'category3',
            ],
        ];
    }

    /** Показывает выбранный продукт через представление. */
    public function show($params = [])
    {
        $id = isset($params['n']) ? filter_var($params['n'], FILTER_VALIDATE_INT) : false;

        if ($id === false || !isset($this->products[$id])) {
            $this->title = 'Продукт не найден';
            return $this->render('product/notFound');
        }

        $product = $this->products[$id];
        $this->title = 'Продукт ' . $product['name'];

        return $this->render('product/show', [
            'product' => $product,
            'total' => $product['price'] * $product['quantity'],
        ]);
    }

    /** Выводит все продукты в виде HTML-таблицы. */
    public function all($params = [])
    {
        $this->title = 'Все продукты';

        return $this->render('product/all', [
            'products' => $this->products,
        ]);
    }
}
