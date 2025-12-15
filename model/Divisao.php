<?php



/*extends na declaração da classe significa que 
esta classe está em uma relação de herança com a
classe Operacoes, ou seja, a classe Soma é uma
classe filha (subclasse) da classe Operacoes que é a
classe mãe (superclasse).
*/

final class Divisao extends Operacoes {




    /*Método que faz o cálculo da soma dos valores
armazenados nos atributos $num1 e $num2
*/


public function calcula() : float {
    
   
    return $this->num1 / $this->num2;

}

}




?>