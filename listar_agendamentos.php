<?php

// Inclui o arquivo de conexão com o banco de dados
require 'db_connection.php';

// Cria conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    echo json_encode([]); // Retorna um array vazio em caso de falha de conexão
    // Ou, para depuração: echo json_encode(["erro" => "Falha na conexão com o banco de dados: " . $conn->connect_error]);
    exit();
}

// Consulta SQL para selecionar todos os agendamentos
// Certifique-se de que sua tabela 'agendamentos' existe e tem as colunas 'id', 'nome_cliente', 'telefone_cliente', 'data_agendamento', 'hora_agendamento'
$sql = "SELECT id, nome_cliente, telefone_cliente, data_agendamento, hora_agendamento FROM agendamentos ORDER BY data_agendamento DESC, hora_agendamento DESC";
$result = $conn->query($sql);

$agendamentos = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $agendamentos[] = $row;
    }
}

// Retorna os agendamentos como JSON
echo json_encode($agendamentos);

$conn->close();

?>
