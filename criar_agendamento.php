<?php

// Inclui o arquivo de conexão com o banco de dados
require 'db_connection.php';

// Cria conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    echo json_encode(["sucesso" => false, "erro" => "Falha na conexão com o banco de dados: " . $conn->connect_error]);
    exit();
}

// Obtém os dados JSON brutos da requisição
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Verifica se os dados foram recebidos e decodificados corretamente
if ($data === null) {
    echo json_encode(["sucesso" => false, "erro" => "Dados JSON inválidos ou ausentes."]);
    exit();
}

// Extrai os dados do agendamento
$nome_cliente = $data['nome_cliente'] ?? '';
$telefone_cliente = $data['telefone_cliente'] ?? '';
$data_agendamento = $data['data_agendamento'] ?? ''; // Esperado no formato YYYY-MM-DD
$hora_agendamento = $data['hora_agendamento'] ?? ''; // Esperado no formato HH:MM

// Validação simples (adicione mais validações conforme necessário)
if (empty($nome_cliente) || empty($telefone_cliente) || empty($data_agendamento) || empty($hora_agendamento)) {
    echo json_encode(["sucesso" => false, "erro" => "Todos os campos (nome, telefone, data, hora) são obrigatórios."]);
    exit();
}

// Prepara a consulta SQL para inserção
// Certifique-se de que sua tabela 'agendamentos' existe e tem as colunas 'nome_cliente', 'telefone_cliente', 'data_agendamento', 'hora_agendamento'
$stmt = $conn->prepare("INSERT INTO agendamentos (nome_cliente, telefone_cliente, data_agendamento, hora_agendamento) VALUES (?, ?, ?, ?)");

if ($stmt === false) {
    echo json_encode(["sucesso" => false, "erro" => "Erro na preparação da consulta: " . $conn->error]);
    exit();
}

$stmt->bind_param("ssss", $nome_cliente, $telefone_cliente, $data_agendamento, $hora_agendamento);

if ($stmt->execute()) {
    echo json_encode(["sucesso" => true, "mensagem" => "Agendamento criado com sucesso!"]);
} else {
    echo json_encode(["sucesso" => false, "erro" => "Erro ao criar agendamento: " . $stmt->error]);
}

$stmt->close();
$conn->close();

?>
