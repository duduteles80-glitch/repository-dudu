<?php
include_once 'contaBancaria.php';
require_once 'contaCorrente.php';
require_once 'contaPoupanca.php';

$titular = readline("Digite o nome do titular da conta: ");
$saldo = (float)readline("Digite o saldo inicial da conta: ");

echo "1. Conta Poupança\n";
echo "2. Conta Corrente\n";
$tipoConta = readline("Escolhe o tipo de conta: ");

if($tipoConta == 1){
    $conta = new contaPoupanca($titular, $saldo);
} elseif($tipoConta == 2){
    $conta = new ContaCorrente($titular, $saldo); // Exemplo de limite para conta corrente
}else{
    echo "Tipo de conta inválido. Criando uma conta bancária padrão.\n";
    $conta = new ContaBancaria($titular, $saldo);
}

while(true){
        echo "Escolha uma opção:\n";
        echo "1. Depositar\n";
        echo "2. Sacar\n";
        echo "3. Sair\n";
        $opcao = readline("Opção: ");

        switch ($opcao) {
            case '1':
                $valor = readline("Digite o valor a depositar: ");
                $conta->depositar($valor);
                break;
            case '2':
                $valor = readline("Digite o valor a sacar: ");
                $conta->sacar($valor);
                break;
            case '3':
                echo "Saindo...\n";
                exit;
            default:
                echo "Opção inválida. Tente novamente.\n";
        }
}