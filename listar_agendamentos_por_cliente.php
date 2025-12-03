<?php

// Inclui o arquivo de conexão com o banco de dados
require 'db_connection.php';

// Cria conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    echo json_encode([]); // Retorna um array vazio em caso de falha de conexão
    exit();
}

// Obtém o telefone do cliente da URL (GET parameter)
$telefone_cliente = $_GET['telefone_cliente'] ?? '';

$agendamentos = [];

if (!empty($telefone_cliente)) {
    // Prepara a consulta SQL para selecionar agendamentos por telefone do cliente
    $stmt = $conn->prepare("SELECT id, nome_cliente, telefone_cliente, data_agendamento, hora_agendamento FROM agendamentos WHERE telefone_cliente = ? ORDER BY data_agendamento DESC, hora_agendamento DESC");

    if ($stmt === false) {
        // Para depuração: echo json_encode(["erro" => "Erro na preparação da consulta: " . $conn->error]);
        echo json_encode([]);
        exit();
    }

    $stmt->bind_param("s", $telefone_cliente);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $agendamentos[] = $row;
        }
    }
    $stmt->close();
}

// Retorna os agendamentos como JSON
echo json_encode($agendamentos);

$conn->close();

?>
