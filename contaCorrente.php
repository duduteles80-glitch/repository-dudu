<?php
include_once 'ContaBancaria.php';
require_once 'index.php';


class ContaCorrente extends ContaBancaria {
    private $limite;

    public function __construct($titular, $saldo) {
        parent::__construct($titular, $saldo);
    }

    

    public function sacar($valor) {
        $valor = $valor - 5; 
        if ($valor > 0 && ($valor <= $this->getSaldo())) {
            parent::sacar($valor);
        } else {
            echo "Valor de saque inválido ou saldo insuficiente, mesmo considerando o limite. \n";
        }
    }
}