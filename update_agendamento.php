<?php
require "conexao.php";

$id     = $_POST['id'];
$nome   = $_POST['nome'];
$cpf    = $_POST['cpf'];
$tel    = $_POST['telefone'];
$data   = $_POST['data_agendamento'];
$hora   = $_POST['hora_agendamento'];

/* Verifica conflito de horário */
$sqlVerifica = "SELECT id FROM agendamentos 
                WHERE data_agendamento = '$data' 
                AND hora_agendamento = '$hora'
                AND id != $id";

$result = $conn->query($sqlVerifica);
if ($result->num_rows > 0) {
    echo "<h2 style='color:red;'>Erro: Este horário já está ocupado!</h2>";
    echo "<a href='listar_agendamentos.php'>Voltar</a>";
    exit();
}

/* Verifica se o CPF já tem agendamento no mesmo dia */
$sqlVerificaCPF = "SELECT id FROM agendamentos 
                   WHERE cpf = '$cpf'
                   AND data_agendamento = '$data'
                   AND id != $id";

$resultCPF = $conn->query($sqlVerificaCPF);
if ($resultCPF->num_rows > 0) {
    echo "<h2 style='color:red;'>Erro: Este CPF já tem agendamento nesse dia!</h2>";
    echo "<a href='listar_agendamentos.php'>Voltar</a>";
    exit();
}

$sql = "UPDATE agendamentos SET
        nome='$nome',
        cpf='$cpf',
        telefone='$tel',
        data_agendamento='$data',
        hora_agendamento='$hora'
        WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Agendamento atualizado com sucesso!</h2>";
    echo "<a href='listar_agendamentos.php'>Voltar</a>";
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>