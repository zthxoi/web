<?php
namespace Project\Models;

use \Core\Model;

/**
 * Модель для получения товаров из таблицы products.
 */
class Product extends Model
{
    /** Получает один товар по его идентификатору. */
    public function getById($id)
    {
        $id = (int) $id;
        return $this->findOne("SELECT * FROM products WHERE id = {$id}");
    }

    /** Получает список всех товаров. */
    public function getAll()
    {
        return $this->findMany(
            'SELECT id, name, price, quantity, description FROM products ORDER BY id'
        );
    }
}
