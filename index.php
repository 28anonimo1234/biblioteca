<?php
// Incluir a conexão com o banco de dados
include 'conexao.php';

// Buscar livros caso o formulário seja enviado
$livros = [];
if (isset($_POST['buscar'])) {
    $busca = $_POST['buscar'];
    $sql = "SELECT * FROM livros WHERE titulo LIKE :busca";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['busca' => '%' . $busca . '%']);
    $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Caso o formulário não seja enviado, exibir todos os livros
    $sql = "SELECT * FROM livros";
    $stmt = $pdo->query($sql);
    $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Biblioteca</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .livro {
            border: 1px solid #ddd;
            padding: 10px;
            margin: 10px 0;
        }
        form {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h1>Sistema de Biblioteca</h1>

    <!-- Formulário de busca -->
    <form method="POST" action="">
        <label for="buscar">Pesquisar Livro:</label>
        <input type="text" name="buscar" id="buscar" placeholder="Digite o título do livro" required>
        <input type="submit" value="Buscar">
    </form>

    <h2>Livros Cadastrados</h2>

    <?php if (count($livros) > 0): ?>
        <?php foreach ($livros as $livro): ?>
            <div class="livro">
                <h3><?php echo htmlspecialchars($livro['titulo']); ?></h3>
                <p><strong>Autor:</strong> <?php echo htmlspecialchars($livro['autor_id']); ?></p>
                <p><strong>Ano de Publicação:</strong> <?php echo htmlspecialchars($livro['ano_publicacao']); ?></p>
                <p><strong>Gênero:</strong> <?php echo htmlspecialchars($livro['genero']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Nenhum livro encontrado.</p>
    <?php endif; ?>
</body>
</html>
