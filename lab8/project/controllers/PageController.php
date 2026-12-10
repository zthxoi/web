<?php
namespace Project\Controllers;

use \Core\Controller;

class PageController extends Controller
{
    public $pages;

    public function __construct()
    {
        $this->pages = [
            1 => ['title' => 'страница 1', 'text' => 'текст страницы 1'],
            2 => ['title' => 'страница 2', 'text' => 'текст страницы 2'],
            3 => ['title' => 'страница 3', 'text' => 'текст страницы 3'],
        ];
    }

    // Сохраняем действия, использовавшиеся на предыдущем этапе.
    public function show1($params = [])
    {
        echo '1';
    }

    public function show2($params = [])
    {
        echo '2';
    }

    /** Показывает страницу с заданным ID через представление. */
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
