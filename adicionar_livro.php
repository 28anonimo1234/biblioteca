<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $autor_id = $_POST['autor_id'];
    $ano_publicacao = $_POST['ano_publicacao'];
    $genero = $_POST['genero'];

    $sql = "INSERT INTO livros (titulo, autor_id, ano_publicacao, genero) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $autor_id, $ano_publicacao, $genero]);

    echo "Livro adicionado com sucesso!";
}
?>

<form method="POST">
    Título: <input type="text" name="titulo" required><br>
    Autor ID: <input type="number" name="autor_id" required><br>
    Ano de Publicação: <input type="number" name="ano_publicacao" required><br>
    Gênero: <input type="text" name="genero" required><br>
    <input type="submit" value="Adicionar Livro">
</form>
