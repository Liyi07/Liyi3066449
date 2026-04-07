<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionController extends Controller
{
    public function sumar($num1, $num2) {
        $resultado = $num1 + $num2;
        return $resultado;
    }
    public function restar ($num1, $num2) {
        $resultado = $num1 - $num2;
        return $resultado;
    }


    
    public function cuadratica($a, $b, $c) {
        $raiz = ($b * $b) - (4 * $a * $c);
        $x1 = (-$b + sqrt($raiz)) / (2 * $a);
        $x2 = (-$b - sqrt($raiz)) / (2 * $a);
        return [$x1, $x2];

    }
    public function areaEqui ($lado) {
        $resultado = (sqrt(3) / 4) * $lado * $lado;
        return $resultado;
    }
    public function areaCircu($radio) {
        $resultado = 3.1416 * $radio * $radio;
        return $resultado;
    }
    public function factorial($n) {
        $resultado = 1; 
        for ($i = 1; $i <= $n; $i++) { 
            $resultado *= $i;
        }
        return $resultado;
    }
}

