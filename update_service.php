<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se a requisição foi feita via método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Coleta e tipa os dados recebidos via POST
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = (float)($_POST['price'] ?? 0.0);
    $duration = (int)($_POST['duration'] ?? 0);
    $image_url = $_POST['image_url'] ?? null;

    // Validação básica: verifica se todos os campos essenciais estão preenchidos e válidos
    if (empty($id) || empty($name) || empty($description) || $price <= 0 || $duration <= 0) {
        echo json_encode([
            "status" => "error", 
            "message" => "Missing required fields or invalid values for update (ID, Name, Description, Price, or Duration)."
        ]);
        exit();
    }

    try {
        // Prepara a consulta SQL para atualizar o serviço baseado no ID
        $stmt = $conn->prepare("UPDATE services SET 
            name = :name, 
            description = :description, 
            price = :price, 
            duration = :duration, 
            image_url = :image_url 
            WHERE id = :id"
        );
        
        // Binda os parâmetros para execução segura
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':duration', $duration);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':id', $id); // ID usado na cláusula WHERE
        
        // Executa a consulta
        $stmt->execute();

        // Verifica se alguma linha foi afetada
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "status" => "success", 
                "message" => "Service updated successfully."
            ]);
        } else {
            // Isso pode ocorrer se o ID não existe ou se os dados enviados são idênticos aos existentes
            echo json_encode([
                "status" => "error", 
                "message" => "Service not found or no changes made."
            ]);
        }

    } catch (PDOException $e) {
        // Em caso de erro do PDO/Banco de Dados
        echo json_encode([
            "status" => "error", 
            "message" => "Error updating service: " . $e->getMessage()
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