
<?php
session_start();

require_once 'autenticar.php';

$_SESSION['usuario'] = $usuario['id'];
$_SESSION['usuario'] = $usuario['nome'];
$_SESSION['usuario'] = $usuario['email'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Home</h1>
    <P>Seja Bem-vindo, <?= $_SESSION['nome'] ?></P>
    <a href="logout.php">Sair</a>
    <ul>
        <li>
            <strong></strong>
        </li>
    </ul>
</body>
</html>