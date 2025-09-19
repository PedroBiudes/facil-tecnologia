<?php

$servername = "localhost";
$username = "seu_usuario";
$password = "sua_senha";
$dbname = "seu_banco_de_dados";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$sql = "
SELECT
    T_banco.nome AS nome_banco,
    T_convenio.verba,
    T_contrato.codigo AS codigo_contrato,
    T_contrato.data_inclusao,
    T_contrato.valor,
    T_contrato.prazo
FROM
    Tb_contrato AS T_contrato
INNER JOIN
    Tb_convenio_servico AS T_convenio_servico
ON
    T_contrato.convenio_servico = T_convenio_servico.codigo
INNER JOIN
    Tb_convenio AS T_convenio
ON
    T_convenio_servico.convenio = T_convenio.codigo
INNER JOIN
    Tb_banco AS T_banco
ON
    T_convenio.banco = T_banco.codigo;
";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h1>Relação de Contratos</h1>";
    echo "<table border='1'>";
    echo "<thead><tr><th>Nome do Banco</th><th>Verba</th><th>Código do Contrato</th><th>Data de Inclusão</th><th>Valor</th><th>Prazo</th></tr></thead>";
    echo "<tbody>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["nome_banco"] . "</td>";
        echo "<td>" . $row["verba"] . "</td>";
        echo "<td>" . $row["codigo_contrato"] . "</td>";
        echo "<td>" . $row["data_inclusao"] . "</td>";
        echo "<td>" . $row["valor"] . "</td>";
        echo "<td>" . $row["prazo"] . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "Nenhum resultado encontrado.";
}

$conn->close();

?>