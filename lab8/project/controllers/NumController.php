<?php
namespace Project\Controllers;

use \Core\Controller;

class NumController extends Controller
{
    public function sum($params = [])
    {
        $n1 = $params['n1'] ?? null;
        $n2 = $params['n2'] ?? null;
        $n3 = $params['n3'] ?? null;

        if (!is_numeric($n1) || !is_numeric($n2) || !is_numeric($n3)) {
            echo '<p>Передайте три числовых параметра.</p>';
            return;
        }

        $sum = (float) $n1 + (float) $n2 + (float) $n3;
        $displaySum = floor($sum) == $sum ? (string) (int) $sum : (string) $sum;

        echo '<p>Сумма чисел ' . htmlspecialchars((string) $n1, ENT_QUOTES, 'UTF-8')
            . ', ' . htmlspecialchars((string) $n2, ENT_QUOTES, 'UTF-8')
            . ' и ' . htmlspecialchars((string) $n3, ENT_QUOTES, 'UTF-8')
            . ' равна: <strong>' . htmlspecialchars($displaySum, ENT_QUOTES, 'UTF-8') . '</strong></p>';
    }
}
