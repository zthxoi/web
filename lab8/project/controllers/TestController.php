<?php
namespace Project\Controllers;

use \Core\Controller;

class TestController extends Controller
{
    public function act1($params = [])
    {
        echo '<h1>TestController: действие act1</h1>';
    }

    public function act2($params = [])
    {
        echo '<h1>TestController: действие act2</h1>';
    }

    public function act3($params = [])
    {
        echo '<h1>TestController: действие act3</h1>';
    }
}
