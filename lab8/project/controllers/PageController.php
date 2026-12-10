<?php
namespace Project\Controllers;

use \Core\Controller;
use \Project\Models\Page;

class PageController extends Controller
{
    public $pages;

    public function __construct()
    {
        // Временный массив сохраняет работу примеров предыдущего этапа.
        $this->pages = [
            1 => ['title' => 'страница 1', 'text' => 'текст страницы 1'],
            2 => ['title' => 'страница 2', 'text' => 'текст страницы 2'],
            3 => ['title' => 'страница 3', 'text' => 'текст страницы 3'],
        ];
    }

    /**
     * Проверка модели Page из первого подпункта этапа V.
     * Выводит запись id=3, запись id=5 и диапазон id от 2 до 5.
     */
    public function test($params = [])
    {
        $page = new Page();

        ob_start();
        echo "Запись с id = 3:\n";
        var_dump($page->getById(3));

        echo "\nЗапись с id = 5:\n";
        var_dump($page->getById(5));

        echo "\nЗаписи с id от 2 до 5:\n";
        var_dump($page->getByRange(2, 5));
        $output = ob_get_clean();

        $this->title = 'Проверка модели Page';
        return $this->render('page/modelTest', [
            'output' => $output,
        ]);
    }

    // Действия предыдущих этапов оставлены, чтобы не ломать старые маршруты.
    public function show1($params = [])
    {
        echo '1';
    }

    public function show2($params = [])
    {
        echo '2';
    }

    public function show($params = [])
    {
        $id = isset($params['id']) ? filter_var($params['id'], FILTER_VALIDATE_INT) : false;

        if ($id === false || !isset($this->pages[$id])) {
            $this->title = 'Страница не найдена';
            return $this->render('page/notFound');
        }

        $page = $this->pages[$id];
        $this->title = $page['title'];

        return $this->render('page/show', [
            'h1' => $page['title'],
            'text' => $page['text'],
        ]);
    }
}
