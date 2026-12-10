<?php
namespace Project\Controllers;

use \Core\Controller;
use \Project\Models\Product;

/**
 * Контроллер товаров. Получает данные через модель Product.
 */
class ProductController extends Controller
{
    /** Показывает один товар по ID из адресной строки. */
    public function show($params = [])
    {
        $id = isset($params['n']) ? filter_var($params['n'], FILTER_VALIDATE_INT) : false;

        if ($id === false || $id < 1) {
            $this->title = 'Товар не найден';
            return $this->render('product/notFound');
        }

        $product = (new Product())->getById($id);

        if (!$product) {
            $this->title = 'Товар не найден';
            return $this->render('product/notFound');
        }

        $this->title = (string) $product['name'];
        $total = (float) $product['price'] * (int) $product['quantity'];

        return $this->render('product/show', [
            'product' => $product,
            'total' => $total,
        ]);
    }

    /** Показывает все товары из таблицы products. */
    public function all($params = [])
    {
        $this->title = 'Список всех товаров';
        $products = (new Product())->getAll();

        return $this->render('product/all', [
            'products' => $products,
        ]);
    }
}
