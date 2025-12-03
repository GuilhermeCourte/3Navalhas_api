<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se a requisição foi feita via método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Coleta o ID do serviço a ser excluído
    $id = $_POST['id'] ?? '';

    // Validação básica: verifica se o ID foi fornecido
    if (empty($id)) {
        echo json_encode([
            "status" => "error", 
            "message" => "Service ID not provided for deletion."
        ]);
        exit();
    }

    try {
        // Prepara a consulta SQL para deletar o serviço baseado no ID
        $stmt = $conn->prepare("DELETE FROM services WHERE id = :id");
        
        // Binda o parâmetro ID
        $stmt->bindParam(':id', $id);
        
        // Executa a consulta
        $stmt->execute();

        // Verifica se alguma linha foi afetada (se o serviço foi realmente excluído)
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "status" => "success", 
                "message" => "Service deleted successfully."
            ]);
        } else {
            // O ID foi fornecido, mas o registro não foi encontrado no banco de dados
            echo json_encode([
                "status" => "error", 
                "message" => "Service not found."
            ]);
        }

    } catch (PDOException $e) {
        // Em caso de erro do PDO/Banco de Dados
        echo json_encode([
            "status" => "error", 
            "message" => "Error deleting service: " . $e->getMessage()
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