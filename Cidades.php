<?php
class Cidades {
    private $host = '127.0.0.1';
    private $usuario = 'root';  
    private $senha = '';         
    private $banco = 'objects';
    private $conn;
    
    public $nome;
    public $hino;
    public $popu;
    public $distsp;
    public $altpopu;

    public function __construct($nome, $hino, $popu, $distsp, $altpopu) {
        $this->nome = $nome;
        $this->hino = $hino;
        $this->popu = $popu;
        $this->distsp = $distsp;
        $this->altpopu = $altpopu;
        $this->conn = mysqli_connect($this->host, $this->usuario, $this->senha, $this->banco);
        
        if (!$this->conn) {
            die("Falha na conexão!");
        }
    }

    public function tocar_hino() {
        $verifica = "SELECT count(*) as qts FROM instancias WHERE nome = '$this->nome';";
        $resposta = mysqli_query($this->conn, $verifica);
        $linha = mysqli_fetch_assoc($resposta);

        if($linha['qts'] == 0){
            $sql = "INSERT INTO instancias (nome, hino) VALUES ('$this->nome', '$this->hino')";
            mysqli_query($this->conn, $sql);
        }
        return "O Hino de " . $this->nome . " é:<br> " . $this->hino . "."; 
    }

    public function populacao() {
        $sql = "UPDATE instancias SET popu = '$this->popu' WHERE nome = '$this->nome'";
        mysqli_query($this->conn, $sql);
        
        return "A população atual de " . $this->nome . " é: " . $this->popu . " habitantes."; 
    }

    public function distanciaSP() {
        $sql = "UPDATE instancias SET distsp = '$this->distsp' WHERE nome = '$this->nome'";
        mysqli_query($this->conn, $sql);
        
        return $this->nome . " está a " . $this->distsp . "Km de São Paulo."; 
    }

    public function alterapopu() {
        $sql = "UPDATE instancias SET popu = '$this->altpopu' WHERE nome = '$this->nome'";
        mysqli_query($this->conn, $sql);
        
        return "População alterada com sucesso!<br>Antes: " . $this->popu . ";<br>Agora: " . $this->altpopu . ".";
    }
}

$Piracicaba = new Cidades("Piracicaba", "Numa saudade, que punge e mata...", "440835", "384", "440837");
$Sorocaba = new Cidades("Sorocaba", "Saudamos-te, querida Sorocaba. Com muito júbilo e acendrado amor...", "762172", "421", "0");

echo $Piracicaba->tocar_hino() . "<br><br>";
echo $Piracicaba->populacao() . "<br><br>";
echo $Piracicaba->distanciaSP() . "<br><br>";
echo $Piracicaba->alterapopu() . "<br><hr>";

echo $Sorocaba->tocar_hino() . "<br><br>";
echo $Sorocaba->populacao() . "<br><br>";
echo $Sorocaba->distanciaSP() . "<br><br>";
?>