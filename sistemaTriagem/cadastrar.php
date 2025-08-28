<?php
include("conexao.php");

$nome = $_POST['nome'];
$idade = $_POST['idade'];
$sexo = $_POST['sexo'];
$data_nascimento = $_POST['data_nascimento'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$endereco = $_POST['endereco'];

$sintomas = $_POST['sintomas'];
$inicio_sintomas = $_POST['inicio_sintomas'];
$doencas_preexistentes = $_POST['doencas_preexistentes'];
$medicamentos = $_POST['medicamentos'];
$alergias = $_POST['alergias'];

$pressao = $_POST['pressao'];
$temperatura = $_POST['temperatura'];
$frequencia_cardiaca = $_POST['frequencia_cardiaca'];
$saturacao = $_POST['saturacao'];

$observacoes = $_POST['observacoes'];

$sql = "INSERT INTO triagem 
(nome, idade, sexo, data_nascimento, cpf, telefone, endereco, sintomas, inicio_sintomas, doencas_preexistentes, medicamentos, alergias, pressao, temperatura, frequencia_cardiaca, saturacao, observacoes) 
VALUES 
('$nome', '$idade', '$sexo', '$data_nascimento', '$cpf', '$telefone', '$endereco', '$sintomas', '$inicio_sintomas', '$doencas_preexistentes', '$medicamentos', '$alergias', '$pressao', '$temperatura', '$frequencia_cardiaca', '$saturacao', '$observacoes')";

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Paciente Cadastrado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<?php
if ($conexao->query($sql) === TRUE) {
    echo "<h2>✅ Paciente cadastrado com sucesso!</h2>";
    echo "<div class='paciente'>";
    echo "<b>Nome:</b> $nome<br>";
    echo "<b>Idade:</b> $idade anos<br>";
    echo "<b>Sexo:</b> $sexo<br>";
    echo "<b>Data de Nascimento:</b> $data_nascimento<br>";
    echo "<b>CPF:</b> $cpf<br>";
    echo "<b>Telefone:</b> $telefone<br>";
    echo "<b>Endereço:</b> $endereco<br><br>";

    echo "<b>Sintomas:</b> $sintomas<br>";
    echo "<b>Início dos Sintomas:</b> $inicio_sintomas<br>";
    echo "<b>Doenças Pré-existentes:</b> $doencas_preexistentes<br>";
    echo "<b>Medicamentos:</b> $medicamentos<br>";
    echo "<b>Alergias:</b> $alergias<br><br>";

    echo "<b>Pressão Arterial:</b> $pressao<br>";
    echo "<b>Temperatura:</b> $temperatura °C<br>";
    echo "<b>Frequência Cardíaca:</b> $frequencia_cardiaca bpm<br>";
    echo "<b>Saturação O₂:</b> $saturacao %<br><br>";

    echo "<b>Observações:</b> $observacoes<br>";
    echo "</div>";

    echo "<br><a href='index.html' class='btn'>Cadastrar Novo Paciente</a><br><br> ";
    echo "<a href='listar.php' class='btn'>Ver Todos os Pacientes</a>";
} else {
    echo "<p>❌ Erro ao cadastrar paciente: " . $conexao->error . "</p>";
}
$conexao->close();
?>
</div>
</body>
</html>
