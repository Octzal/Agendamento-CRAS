<?php
require "conexao.php";

$cpf = $_GET['cpf'];

$sql = "SELECT * FROM agendamentos WHERE cpf = '$cpf' ORDER BY data_agendamento, hora_agendamento";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Busca</title>
    <style>
        table { width: 80%; margin: auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #777; text-align: center; }
        body { font-family: Arial; background: #f4f4f4; padding: 40px; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Resultados da Busca para CPF: <?= $cpf ?></h2>

<table>
    <tr>
        <th>Nome</th>
        <th>Telefone</th>
        <th>Data</th>
        <th>Hora</th>
    </tr>

    <?php  
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['nome'] ?></td>
                <td><?= $row['telefone'] ?></td>
                <td><?= $row['data_agendamento'] ?></td>
                <td><?= $row['hora_agendamento'] ?></td>
            </tr>
        <?php }
    } else {
        echo "<tr><td colspan='4'>Nenhum agendamento encontrado.</td></tr>";
    }
    ?>

</table>

<br>
<div style="text-align:center;">
    <a href="buscar_cpf.html">Nova busca</a><br>
    <a href="index.html">Página inicial</a>
</div>

</body>
</html>