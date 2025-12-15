<?php

/* controller processa o que vem do form e chama o model adequado
 model faz o cálculo e retorna o resultado para o controller
 controller chama a view para exibir o resultado
*/ 

require_once __DIR__. "/../model/IOperacao.php";
require_once __DIR__. "/../model/Operacoes.php";
require_once __DIR__. "/../model/Soma.php";
require_once __DIR__. "/../model/Subtracao.php";
require_once __DIR__. "/../model/Multiplicacao.php";
require_once __DIR__. "/../model/Divisao.php";
require_once __DIR__. "/../view/TrataeMostra.php";


class CalculadoraController {

    public function processar() {

        $valor1 = $_POST['valor1'] ?? '';
        $valor2 = $_POST['valor2'] ?? '';
        $operacao = $_POST['operacao'] ?? '';

        $val1 = TrataeMostra::parse_num($valor1);
        $val2 = TrataeMostra::parse_num($valor2);

        $error = null;
        $resultado = null;
        $oper = null;

        if ($val1 === null || $val2 === null) {
            $error = 'Entrada inválida.';
        } else {

            switch ($operacao) {
                case 'somar':
                    $oper = new Soma();
                    break;
                case 'subtrair':
                    $oper = new Subtracao();
                    break;
                case 'multiplicar':
                    $oper = new Multiplicacao();
                    break;
                case 'dividir':
                    if ($val2 == 0) {
                        $error = 'Divisão por zero não permitida.';
                    } else {
                        $oper = new Divisao();
                    }
                    break;
                default:
                    $error = 'Operação inválida.';
            }

            if ($error === null && $oper !== null) {
                $oper->setNum1($val1);
                $oper->setNum2($val2);
                $resultado = $oper->calcula();
            }
        }

       require_once __DIR__ . '/../view/resultado.php';

    }
}

?>