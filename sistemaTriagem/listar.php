<?php
include("conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Pacientes Cadastrados</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Pacientes Cadastrados</h2>
        <?php
        $sql = "SELECT * FROM triagem ORDER BY data_registro DESC";
        $resultado = $conexao->query($sql);

        if ($resultado->num_rows > 0) {
            while ($linha = $resultado->fetch_assoc()) {
                echo "<div class='paciente'>";
                echo "<b>Nome:</b> " . $linha["nome"] . "<br>";
                echo "<b>Idade:</b> " . $linha["idade"] . " anos<br>";
                echo "<b>Sexo:</b> " . $linha["sexo"] . "<br>";
                echo "<b>Telefone:</b> " . $linha["telefone"] . "<br>";
                echo "<b>Sintomas:</b> " . $linha["sintomas"] . "<br>";
                echo "<b>Doenças pré-existentes:</b> " . $linha["doencas_preexistentes"] . "<br>";
                echo "<b>Medicamentos:</b> " . $linha["medicamentos"] . "<br>";
                echo "<b>Alergias:</b> " . $linha["alergias"] . "<br>";
                echo "<b>Pressão:</b> " . $linha["pressao"] . "<br>";
                echo "<b>Temperatura:</b> " . $linha["temperatura"] . " °C<br>";
                echo "<b>Frequência cardíaca:</b> " . $linha["frequencia_cardiaca"] . " bpm<br>";
                echo "<b>Saturação:</b> " . $linha["saturacao"] . " %<br>";
                echo "<b>Observações:</b> " . $linha["observacoes"] . "<br>";
                echo "<b>Data Registro:</b> " . $linha["data_registro"] . "<br>";

                echo "<br><a href='index.html' class='btn'>Cadastrar Novo Paciente</a> ";
                echo "</div>";
            }
        } else {
            echo "Nenhum paciente cadastrado.";
        }

        $conexao->close();
        ?>
    </div>
</body>

</html>