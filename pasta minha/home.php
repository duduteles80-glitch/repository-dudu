
<?php
session_start();

include_once('conexao.php');

$sql = "SELECT * FROM usuarios ORDER BY nome";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchALL(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sisteminha</title>
</head>
<body style="background-color: #fefefee4">
    <style>
  body {
    color: #0ba058;
  }
  .tabelinha{
    border-collapse: collapse;
  }
  th,td{
            border:1px solid #ccc;
            padding:10px;
            text-align:left;
        }

        th{
            background: #22ffe2;
        }

        .topo{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        a{
            text-decoration:none;
        }

        .acoes a{
            margin-right:10px;
        }
</style>
    <h1>Home</h1><br><br>
    <h2>Seja Bem-vindo, <?= $_SESSION['nome'] ?></h2>
    <hr style="color: #0ba058;">
        <ul>
            <h2>Dados dos Usuário logado</h2>
            <li>
                <strong>ID:</strong>
                <?= $_SESSION['id']  ?>
            </li>
            <li>
                <strong>nome:</strong>
                <?= $_SESSION['nome']  ?>
            </li>
            <li>
                <strong>email:</strong>
                <?= $_SESSION['email']  ?>
            </li>
        </ul>
        <hr style="color: #0ba058;">
        <table class="tabelinha">
            <tr>
                <th>ID</th>
                <th>NOME</th>
                <th>EMAIL</th>
                <th>AÇÃO</th>
            </tr>
            <h2>Usuarios cadastrados</h2>
            
        <?php foreach($usuarios as $usuario){?>
            <tr>
                <td>
                    ID: <? $usuario["id"] ?>  
                </td>
                <td>
                    NOME: <? $usuario["nome"] ?>
                </td>
                <td>
                    EMAIL: <? $usuario["email"] ?>
                </td>
                <td class="ação">
                    <a href="editar.php?id=<?= $usuario["id"] ?>">
                        EDITAR
                    </a>
                    <a href="excluir.php?id=<?= $usuario["id"] ?>"
                    onclick="return('Deseja realmente excluir esse usúario?');"
                    >
                        EXCLUIR
                    </a>
                </td>
            </tr>
            <?php }?>
    </table>
    <a href="cadastro.php">Cadastrar novo usuário</a>
    <a href="logout.php">Sair</a>
    
</body>
</html>