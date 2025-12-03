<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se a requisição foi feita via método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Coleta os dados recebidos via POST, incluindo o ID
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $image_url = $_POST['image_url'] ?? null;
    $unit_id = $_POST['unit_id'] ?? '';

    // Validação básica: verifica se os campos obrigatórios e o ID estão preenchidos
    if (empty($id) || empty($name) || empty($specialization) || empty($unit_id)) {
        echo json_encode([
            "status" => "error", 
            "message" => "Missing required fields or invalid values for update (ID, Name, Specialization, or Unit ID)."
        ]);
        exit();
    }

    try {
        // Prepara a consulta SQL para atualizar o barbeiro baseado no ID
        $stmt = $conn->prepare("UPDATE barbers SET 
            name = :name, 
            specialization = :specialization, 
            image_url = :image_url, 
            unit_id = :unit_id 
            WHERE id = :id"
        );
        
        // Binda os parâmetros para execução segura
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':specialization', $specialization);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':unit_id', $unit_id);
        $stmt->bindParam(':id', $id); // ID usado na cláusula WHERE
        
        // Executa a consulta
        $stmt->execute();

        // Verifica se alguma linha foi afetada (se o registro foi atualizado)
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "status" => "success", 
                "message" => "Barber updated successfully."
            ]);
        } else {
            // Ocorre se o ID não existe ou se os dados enviados são idênticos aos existentes
            echo json_encode([
                "status" => "error", 
                "message" => "Barber not found or no changes made."
            ]);
        }

    } catch (PDOException $e) {
        // Em caso de erro do PDO/Banco de Dados
        echo json_encode([
            "status" => "error", 
            "message" => "Error updating barber: " . $e->getMessage()
        ]);
    }

} else {
    // Retorna erro se a requisição não for POST
    echo json_encode([
        "status" => "error", 
        "message" => "Invalid request method. This endpoint requires a POST request."
    ]);
}
?>