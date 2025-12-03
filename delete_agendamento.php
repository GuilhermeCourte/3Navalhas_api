<?php

require_once 'db_connection.php';

// --- Cria e verifica a conexão ---
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    // Retorna mensagem de erro detalhada em caso de falha de conexão
    echo json_encode([
        "status" => "error",
        "message" => "Falha na conexão com o banco de dados: " . $conn->connect_error
    ]);
    exit();
}

// --- 1. Verifica se o ID do agendamento foi fornecido via POST ---
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "ID do agendamento não fornecido."
    ]);
    $conn->close();
    exit();
}

$id_agendamento = $_POST['id'];

// --- 2. Prepara a consulta SQL para deletar o agendamento (Prepared Statement) ---
$sql = "DELETE FROM agendamentos WHERE id = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    // Trata erros na preparação da query
    echo json_encode([
        "status" => "error",
        "message" => "Erro na preparação da consulta: " . $conn->error
    ]);
    $conn->close();
    exit();
}

// --- 3. Executa a exclusão ---
$stmt->bind_param("i", $id_agendamento); // "i" para integer (inteiro)
$stmt->execute();

// --- 4. Verifica o resultado da exclusão ---
if ($stmt->affected_rows > 0) {
    // Sucesso na exclusão (uma ou mais linhas afetadas)
    echo json_encode([
        "status" => "success",
        "message" => "Agendamento excluído com sucesso."
    ]);
} else {
    // Falha na exclusão (ID não existe ou erro desconhecido)
    echo json_encode([
        "status" => "error",
        "message" => "Agendamento não encontrado ou não foi possível excluir."
    ]);
}

// --- 5. Finaliza ---
$stmt->close();
$conn->close();

?>