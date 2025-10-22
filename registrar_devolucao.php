<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emprestimo_id = $_POST['emprestimo_id'];
    $data_devolucao = $_POST['data_devolucao'];

    $sql = "UPDATE emprestimos SET data_devolucao = ?, status = 'devolvido' WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$data_devolucao, $emprestimo_id]);

    echo "Devolução registrada com sucesso!";
}
?>

<form method="POST">
    ID do Empréstimo: <input type="number" name="emprestimo_id" required><br>
    Data da Devolução: <input type="date" name="data_devolucao" required><br>
    <input type="submit" value="Registrar Devolução">
</form>
