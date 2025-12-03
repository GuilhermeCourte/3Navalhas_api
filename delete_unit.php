<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se a requisição foi feita via método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Coleta o ID da unidade a ser excluída
    $id = $_POST['id'] ?? '';

    // Validação básica: verifica se o ID foi fornecido
    if (empty($id)) {
        echo json_encode([
            "status" => "error", 
            "message" => "Unit ID not provided for deletion."
        ]);
        exit();
    }

    try {
        // Prepara a consulta SQL para deletar a unidade baseada no ID
        $stmt = $conn->prepare("DELETE FROM units WHERE id = :id");
        
        // Binda o parâmetro ID, garantindo a segurança
        $stmt->bindParam(':id', $id);
        
        // Executa a consulta
        $stmt->execute();

        // Verifica se alguma linha foi afetada
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "status" => "success", 
                "message" => "Unit deleted successfully."
            ]);
        } else {
            // O registro não foi encontrado para exclusão
            echo json_encode([
                "status" => "error", 
                "message" => "Unit not found."
            ]);
        }

    } catch (PDOException $e) {
        // Em caso de erro do PDO/Banco de Dados
        echo json_encode([
            "status" => "error", 
            "message" => "Error deleting unit: " . $e->getMessage()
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