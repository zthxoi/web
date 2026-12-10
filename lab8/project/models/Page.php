<?php
namespace Project\Models;

use \Core\Model;

/**
 * Модель для работы с таблицей page.
 */
class Page extends Model
{
    /** Получает одну запись по идентификатору. */
    public function getById($id)
    {
        $id = (int) $id;
        return $this->findOne("SELECT * FROM page WHERE id={$id}");
    }

    /** Получает записи из диапазона идентификаторов включительно. */
    public function getByRange($from, $to)
    {
        $from = (int) $from;
        $to = (int) $to;

        return $this->findMany(
            "SELECT * FROM page WHERE id >= {$from} AND id <= {$to} ORDER BY id"
        );
    }
}
