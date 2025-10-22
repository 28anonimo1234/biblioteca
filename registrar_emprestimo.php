<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $livro_id = $_POST['livro_id'];
    $pessoa_id = $_POST['pessoa_id'];
    $data_emprestimo = $_POST['data_emprestimo'];

    $sql = "INSERT INTO emprestimos (livro_id, pessoa_id, data_emprestimo) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$livro_id, $pessoa_id, $data_emprestimo]);

    echo "Empréstimo registrado com sucesso!";
}
?>

<form method="POST">
    ID do Livro: <input type="number" name="livro_id" required><br>
    ID da Pessoa: <input type="number" name="pessoa_id" required><br>
    Data do Empréstimo: <input type="date" name="data_emprestimo" required><br>
    <input type="submit" value="Registrar Empréstimo">
</form>
