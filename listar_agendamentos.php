<?php
require "conexao.php";

$result = $conn->query("SELECT * FROM agendamentos ORDER BY data_agendamento, hora_agendamento");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Agendamentos</title>
    <style>
        table { width: 90%; margin: auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #777; text-align: center; }
        body { font-family: Arial; background: #f4f4f4; padding: 40px; }
        a.btn { padding: 6px 12px; text-decoration: none; color: white; border-radius: 4px; }
        .edit { background-color: #007bff; }
        .del { background-color: #dc3545; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Agendamentos</h2>

<table>
    <tr>
        <th>Nome</th>
        <th>CPF</th>
        <th>Telefone</th>
        <th>Data</th>
        <th>Hora</th>
        <th>Ações</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['nome'] ?></td>
            <td><?= $row['cpf'] ?></td>
            <td><?= $row['telefone'] ?></td>
            <td><?= $row['data_agendamento'] ?></td>
            <td><?= $row['hora_agendamento'] ?></td>
            <td>
                <a class="btn edit" href="edit_agendamento.php?id=<?= $row['id'] ?>">Editar</a>
                <a class="btn del" 
                   href="delete_agendamento.php?id=<?= $row['id'] ?>" 
                   onclick="return confirm('Deseja realmente excluir este agendamento?')">Excluir</a>
            </td>
        </tr>
    <?php } ?>

</table>

<br>
<div style="text-align:center;">
    <a href="index.html">Voltar</a>
</div>

</body>
</html>