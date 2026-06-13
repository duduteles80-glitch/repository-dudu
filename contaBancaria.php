<?php 


class ContaBancaria{
    private $titular;
    private $saldo;
    
    
    public function __construct($titular, $saldo) {
        $this->titular = $titular;
        $this->saldo = $saldo;
    }

    public function getTitular() {
        return $this->titular;
    }


    public function getSaldo() {
        return $this->saldo;
    }
    public function depositar($valor) {
        if ($valor > 0) {
            $this->saldo += $valor;
            echo "Depósito de R$ " . $valor . " realizado com sucesso. Novo saldo: R$ " . $this->saldo . "\n";
        } else {
            echo "Valor de depósito inválido. \n";
        }
    }

    public function sacar($valor) {
        if ($valor > 0 && $valor <= $this->saldo) {
            $this->saldo -= $valor;
            echo "Saque de R$ " . $valor . " realizado com sucesso. Novo saldo: R$ " . $this->saldo . "\n";
        } else {
            echo "Valor de saque inválido ou saldo insuficiente. \n";
        }
    }
}



