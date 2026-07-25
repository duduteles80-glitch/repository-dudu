<?php

require_once 'config.php';
$dns = "mysql:host=localhost;dbname=sistema";


$pdo = new pdo(
    $dns, DB_USER, DB_PASSWORD
);

try {
    $pdo = new PDO($dns, DB_USER, DB_PASSWORD);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage()); 
}

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";

