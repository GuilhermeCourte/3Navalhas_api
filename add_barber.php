<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Coleta os dados do POST
    $name = $_POST['name'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $image_url = $_POST['image_url'] ?? null;
    $unit_id = $_POST['unit_id'] ?? ''; // O ID da unidade a que o barbeiro pertence

    // Validação básica: verifica se os campos obrigatórios estão preenchidos
    if (empty($name) || empty($specialization) || empty($unit_id)) {
        echo json_encode([
            "status" => "error", 
            "message" => "Missing required fields (Name, Specialization, or Unit ID)."
        ]);
        exit();
    }

    try {
        // Gera um ID único para o novo barbeiro
        $id = uniqid();

        // Prepara a consulta SQL para inserir um novo barbeiro com o ID
        $stmt = $conn->prepare("INSERT INTO barbers (id, name, specialization, image_url, unit_id) VALUES (:id, :name, :specialization, :image_url, :unit_id)");
        
        // Binda os parâmetros, garantindo a segurança da consulta
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':specialization', $specialization);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':unit_id', $unit_id);
        
        // Executa a consulta
        $stmt->execute();
        
        // Retorna sucesso e o ID do novo registro inserido
        echo json_encode([
            "status" => "success", 
            "message" => "Barber added successfully.", 
            "id" => $id // Retorna o ID que foi gerado
        ]);

    } catch (PDOException $e) {
        // Em caso de erro na consulta, retorna uma mensagem de erro JSON
        echo json_encode([
            "status" => "error", 
            "message" => "Error adding barber: " . $e->getMessage()
        ]);
    }

} else {
    // Retorna erro se a requisição não for POST
    echo json_encode([
        "status" => "error", 
        "message" => "Invalid request method. This endpoint only accepts POST requests."
    ]);
}
?>