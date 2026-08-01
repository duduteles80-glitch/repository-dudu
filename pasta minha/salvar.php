<?php
session_start();

require_once 'conexao.php';


$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$senha = password_hash($senha, PASSWORD_DEFAULT);

echo "$email, criptografada: $senha";

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?,?,?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$nome, $email, $senha]);
header("Location: home.php");
