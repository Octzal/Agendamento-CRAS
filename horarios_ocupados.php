<?php
require "conexao.php";

$data = $_GET['data'];

$sql = "SELECT hora_agendamento FROM agendamentos WHERE data_agendamento = '$data'";
$result = $conn->query($sql);

$horarios = [];

while ($row = $result->fetch_assoc()) {
    $horarios[] = $row['hora_agendamento'];
}

echo json_encode($horarios);
?>