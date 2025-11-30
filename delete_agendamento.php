<?php
require "conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM agendamentos WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Agendamento excluído!</h2>";
    echo "<a href='listar_agendamentos.php'>Voltar</a>";
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>