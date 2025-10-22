<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];

    $sql = "INSERT INTO pessoas (nome) VALUES (?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome]);

    echo "Pessoa cadastrada com sucesso!";
}
?>

<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    <input type="submit" value="Cadastrar Pessoa">
</form>
