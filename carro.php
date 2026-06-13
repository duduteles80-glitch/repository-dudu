class carro{
    public $cor;
    public $modelo;
    public $ano;

   public function __construct($modelo, $cor, $ano)
   {
    $this->modelo = $modelo;
    $this->cor = $cor;
    $this->ano = $ano;
}
    public function ligar(){    
    echo "$this->modelo, $this->cor esta ligado... <br> ";
}
   public function desligar(){    
    echo "$this->modelo, $this->cor esta desligado... <br>";
}

}

$objCarro = new carro('supra', 'laranja', '2010');
$objCarro->ligar();
$objCarro->desligar();