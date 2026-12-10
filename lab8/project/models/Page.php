<?php
namespace Project\Models;

use \Core\Model;

/**
 * Модель для работы с таблицами page и pages.
 *
 * page  — таблица для упражнения getByRange из первой части этапа V.
 * pages — таблица для полноценного MVC-приложения со страницами.
 */
class Page extends Model
{
    /** Получает одну запись из таблицы pages по идентификатору. */
    public function getById($id)
    {
        $id = (int) $id;
        return $this->findOne("SELECT * FROM pages WHERE id = {$id}");
    }

    /** Получает список всех страниц из таблицы pages. */
    public function getAll()
    {
        return $this->findMany('SELECT id, title FROM pages ORDER BY id');
    }

    /** Получает одну запись из таблицы page (упражнение с getById из первой части этапа V). */
    public function getSingleFromPage($id)
    {
        $id = (int) $id;
        return $this->findOne("SELECT * FROM page WHERE id = {$id}");
    }

    /** Получает записи из таблицы page в заданном диапазоне идентификаторов включительно. */
    public function getByRange($from, $to)
    {
        $from = (int) $from;
        $to = (int) $to;

        return $this->findMany(
            "SELECT * FROM page WHERE id >= {$from} AND id <= {$to} ORDER BY id"
        );
    }
}
