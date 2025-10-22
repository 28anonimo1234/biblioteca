<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];

    $sql = "INSERT INTO autores (nome) VALUES (?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome]);

    echo "Autor adicionado com sucesso!";
}
?>

<form method="POST">
    Nome do Autor: <input type="text" name="nome" required><br>
    <input type="submit" value="Adicionar Autor">
</form>
