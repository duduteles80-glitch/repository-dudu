<?php
session_start();

require_once 'conexao.php';


$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $pdo->prepare($sql);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario){
    if (password_verify($senha, $usuario['senha'])) {
        session_start();
        $_SESSION['usuario'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['email'] = $usuario['email'];

        header("Location: home.php");
        exit();
    }
}
echo "Email ou senha incorretos.";
