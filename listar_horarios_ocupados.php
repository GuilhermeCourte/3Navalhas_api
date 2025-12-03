<?php

require 'db_connection.php';
// --- Cria conexão ---
$conn = new mysqli($servername, $username, $password, $dbname);

// --- Verifica a conexão ---
if ($conn->connect_error) {
    // Retorna um array vazio em caso de falha de conexão
    echo json_encode([]);
    exit();
}

// --- Obtém a data da URL (GET parameter), no formato YYYY-MM-DD ---
$data_agendamento = $_GET['data'] ?? '';
$horarios_ocupados = [];

if (!empty($data_agendamento)) {
    // Prepara a consulta SQL para selecionar os horários ocupados para a data fornecida
    // Usando Prepared Statements para segurança (evitar SQL Injection)
    $sql = "SELECT TIME_FORMAT(hora_agendamento, '%H:%i') AS hora FROM agendamentos WHERE data_agendamento = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        // Em caso de erro na preparação da consulta (útil para depuração)
        // echo json_encode(["erro" => "Erro na preparação da consulta: " . $conn->error]);
        echo json_encode([]);
        exit();
    }

    $stmt->bind_param("s", $data_agendamento);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $horarios_ocupados[] = $row['hora'];
        }
    }

    $stmt->close();
}

// --- Retorna os horários ocupados como um array de strings (ex: ["09:00", "10:30"]) ---
echo json_encode($horarios_ocupados);

// --- Fecha a conexão ---
$conn->close();

?>