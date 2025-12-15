<?php

/*extends na declaração da classe significa que 
esta classe está em uma relação de herança com a
classe Operacoes, ou seja, a classe Soma é uma
classe filha (subclasse) da classe Operacoes que é a
classe mãe (superclasse).
*/

final class Subtracao extends Operacoes {



/*Método que permite receber valor para que seja
armazenado no atributo $num1
*/

public function calcula() : float {
    return $this->num1 - $this->num2;
}

}





?>