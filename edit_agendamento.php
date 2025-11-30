<?php
require "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM agendamentos WHERE id = $id";
$result = $conn->query($sql);
$ag = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Agendamento</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 40px; }
        .container { background: #fff; padding: 20px; max-width: 500px; margin: auto; border-radius: 8px; }
        input, button, select { width: 100%; padding: 10px; margin: 8px 0; }
        button { background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>

    <script>
        function mascaraCPF(campo) {
            let v = campo.value.replace(/\D/g, '');
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            campo.value = v;
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Editar Agendamento</h2>

    <form action="update_agendamento.php" method="POST">

        <input type="hidden" name="id" value="<?= $ag['id'] ?>">

        <label>Nome:</label>
        <input type="text" name="nome" value="<?= $ag['nome'] ?>" required>

        <label>CPF:</label>
        <input type="text" name="cpf" maxlength="14" value="<?= $ag['cpf'] ?>" oninput="mascaraCPF(this)" required>

        <label>Telefone:</label>
        <input type="text" name="telefone" value="<?= $ag['telefone'] ?>">

        <label>Data:</label>
        <input type="date" name="data_agendamento" value="<?= $ag['data_agendamento'] ?>" required>

        <label>Hora:</label>
        <input type="time" name="hora_agendamento" value="<?= $ag['hora_agendamento'] ?>" required>

        <button type="submit">Salvar Alterações</button>
    </form>

    <br>
    <a href="listar_agendamentos.php">Voltar</a>
</div>

</body>
</html>