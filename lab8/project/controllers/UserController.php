<?php
namespace Project\Controllers;

use \Core\Controller;

class UserController extends Controller
{
    public $users;

    public function __construct()
    {
        $this->users = [
            1 => ['name' => 'user1', 'age' => '23', 'salary' => 1000],
            2 => ['name' => 'user2', 'age' => '24', 'salary' => 2000],
            3 => ['name' => 'user3', 'age' => '25', 'salary' => 3000],
            4 => ['name' => 'user4', 'age' => '26', 'salary' => 4000],
            5 => ['name' => 'user5', 'age' => '27', 'salary' => 5000],
        ];
    }

    public function show($params = [])
    {
        $id = isset($params['id']) ? (int) $params['id'] : 0;

        if (!isset($this->users[$id])) {
            echo '<p>Пользователь с таким ID не найден.</p>';
            return;
        }

        echo '<pre>';
        var_dump($this->users[$id]);
        echo '</pre>';
    }

    public function info($params = [])
    {
        $id = isset($params['id']) ? (int) $params['id'] : 0;
        $key = $params['key'] ?? '';

        if (!isset($this->users[$id])) {
            echo '<p>Пользователь с таким ID не найден.</p>';
            return;
        }

        if (!in_array($key, ['name', 'age', 'salary'], true)) {
            echo '<p>Допустимые поля: name, age, salary.</p>';
            return;
        }

        echo '<p>' . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . ': '
            . htmlspecialchars((string) $this->users[$id][$key], ENT_QUOTES, 'UTF-8') . '</p>';
    }

    public function all($params = [])
    {
        echo '<pre>';
        print_r($this->users);
        echo '</pre>';
    }

    public function first($params = [])
    {
        $n = isset($params['n']) ? filter_var($params['n'], FILTER_VALIDATE_INT) : false;

        if ($n === false || $n < 0) {
            echo '<p>Укажите неотрицательное целое количество пользователей.</p>';
            return;
        }

        $firstUsers = array_slice($this->users, 0, $n, true);

        echo '<pre>';
        print_r($firstUsers);
        echo '</pre>';
    }
}
