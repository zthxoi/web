<?php
namespace Project\Controllers;

use \Core\Controller;
use \Project\Models\Page;

class PageController extends Controller
{
    /** Проверка работы модели с таблицей page из первой части этапа V. */
    public function test($params = [])
    {
        $model = new Page();

        ob_start();
        echo "Запись с id = 3:\n";
        var_dump($model->getSingleFromPage(3));

        echo "\nЗапись с id = 5:\n";
        var_dump($model->getSingleFromPage(5));

        echo "\nЗаписи с id от 2 до 5:\n";
        var_dump($model->getByRange(2, 5));
        $output = ob_get_clean();

        $this->title = 'Проверка модели Page';
        return $this->render('page/modelTest', ['output' => $output]);
    }

    // Маршруты из предыдущих заданий сохраняются.
    public function show1($params = [])
    {
        echo '1';
    }

    public function show2($params = [])
    {
        echo '2';
    }

    /** Показывает одну страницу из таблицы pages. */
    public function one($params = [])
    {
        $id = isset($params['id']) ? filter_var($params['id'], FILTER_VALIDATE_INT) : false;

        if ($id === false || $id < 1) {
            $this->title = 'Страница не найдена';
            return $this->render('page/notFound');
        }

        $page = (new Page())->getById($id);

        if (!$page) {
            $this->title = 'Страница не найдена';
            return $this->render('page/notFound');
        }

        $this->title = (string) $page['title'];

        return $this->render('page/one', [
            'h1' => (string) $page['title'],
            'text' => (string) $page['text'],
        ]);
    }

    /** Показывает список всех страниц из таблицы pages. */
    public function all($params = [])
    {
        $this->title = 'Список всех страниц';
        $pages = (new Page())->getAll();

        return $this->render('page/all', [
            'pages' => $pages,
            'h1' => $this->title,
        ]);
    }

    /** Совместимость со старым действием show из предыдущего этапа. */
    public function show($params = [])
    {
        return $this->one($params);
    }
}
