<?php
require "conexao.php";

$nome   = $_POST['nome'];
$cpf    = $_POST['cpf'];
$tel    = $_POST['telefone'];
$data   = $_POST['data_agendamento'];
$hora   = $_POST['hora_agendamento'];

/* Verifica se já existe agendamento na mesma data e hora */
$sqlVerifica = "SELECT id FROM agendamentos 
                WHERE data_agendamento = '$data' 
                AND hora_agendamento = '$hora'";

$result = $conn->query($sqlVerifica);

if ($result->num_rows > 0) {
    echo "<h2 style='color:red;'>Erro: Já existe um agendamento para esta data e horário!</h2>";
    echo "<a href='index.html'>Voltar</a>";
    exit(); 
}

/* Verifica se o CPF já tem agendamento no mesmo dia */
$sqlVerificaCPF = "SELECT id FROM agendamentos 
                   WHERE cpf = '$cpf'
                   AND data_agendamento = '$data'";

$resultCPF = $conn->query($sqlVerificaCPF);

if ($resultCPF->num_rows > 0) {
    echo "<h2 style='color:red;'>Erro: Este CPF já possui um agendamento nesta data!</h2>";
    echo "<a href='index.html'>Voltar</a>";
    exit();
}

/* Insere no banco */
$sql = "INSERT INTO agendamentos (nome, cpf, telefone, data_agendamento, hora_agendamento)
        VALUES ('$nome', '$cpf', '$tel', '$data', '$hora')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Agendamento realizado com sucesso!</h2>";
    echo "<a href='index.html'>Voltar</a>";
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>