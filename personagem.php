<?php

class Personagem{
    public string $nome;
    protected int $vida = 500;
    public int $dano;
    public int $cura;

    public function AtacarFeitico(){
        echo "{$this->nome}, atacou um feitiço de bola de fogo... \n";
}
    public function mostrarVida(){
        echo "$this->nome tem " . $this->vida . " de vida... \n";
}
    public function receberDano($dano){
        $apanhando = $this->vida -= $dano;
        echo "$this->nome levou dano e está com " . $apanhando . " de vida... \n";
}
    public function Cura(){
        $curando = $this->vida += 75;
        echo "$this->nome curou e está com " . $curando . " de vida... \n";
}   
}

$persona = new Personagem;
$persona->nome = 'Loki';
$persona->mostrarVida();
$persona->receberDano(150);
$persona->mostrarVida();
$persona->cura();
$persona->mostrarVida();