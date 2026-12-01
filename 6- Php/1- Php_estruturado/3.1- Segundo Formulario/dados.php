<?php
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
$idade = $_POST['idade'] ?? '';
$sexo = $_POST['sexo'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$paisdeorigem = $_POST['paisdeorigem'] ?? '';
$interesse = $_POST['interesse'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do formulário</title>
    <link rel="stylesheet" href="dados.css">
</head>
<body>
    <main class="card">
        <h1>
            <?php
            if (
                $nome === ''
                || $email === ''
                || $senha === ''
                || $idade === ''
                || $sexo === ''
                || $endereco === ''
                || $paisdeorigem === ''
                || $interesse === ''
            ) {
                echo 'Dados incompletos';
            } else {
                echo 'Usuário cadastrado';
            }
            ?>
        </h1>
        <div class="dados">
            <?php
            echo 'Nome: ' . $nome . '<br>';
            echo 'Email: ' . $email . '<br>';
            echo 'Senha: ' . $senha . '<br>';
            echo 'Idade: ' . $idade . '<br>';
            echo 'Sexo: ' . $sexo . '<br>';
            echo 'Endereço: ' . $endereco . '<br>';
            echo 'País de origem: ' . $paisdeorigem . '<br>';
            echo 'Interesse: ' . $interesse . '<br>';
            ?>
        </div>
        <a class="link-voltar" href="cadastro.html">Voltar ao formulário</a>
    </main>
</body>
</html>
