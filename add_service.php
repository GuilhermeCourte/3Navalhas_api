<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Coleta os dados do POST, usando o operador null coalescing (??) para defaults seguros
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    // Converte para float e int, garantindo o tipo de dado
    $price = (float)($_POST['price'] ?? 0.0);
    $duration = (int)($_POST['duration'] ?? 0);
    $image_url = $_POST['image_url'] ?? null;

    // Validação básica
    if (empty($name) || empty($description) || $price <= 0 || $duration <= 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Missing required fields or invalid values (Name, Description, Price, or Duration)."
        ]);
        exit();
    }

    try {
        // GERAR UM ID ÚNICO (UUID) para a coluna 'id'
        // Se sua versão do PHP não tiver 'uuid_create()', 'uniqid()' é um fallback comum.
        if (function_exists('uuid_create')) {
            // Requer PHP 7+ e a extensão 'uuid'
            $id = uuid_create(UUID_TYPE_RANDOM);
        } else {
            // Gera um ID único baseado no tempo com mais entropia
            $id = uniqid('', true); 
        }

        // Prepara a consulta SQL para inserir um novo serviço, INCLUINDO o 'id'
        $stmt = $conn->prepare("INSERT INTO services (id, name, description, price, duration, image_url) VALUES (:id, :name, :description, :price, :duration, :image_url)");
        
        // Binda os parâmetros, AGORA INCLUINDO o ID gerado
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':duration', $duration);
        $stmt->bindParam(':image_url', $image_url);
        
        // Executa a consulta
        $stmt->execute();
        
        // Retorna sucesso e o ID gerado
        echo json_encode([
            "status" => "success", 
            "message" => "Service added successfully.", 
            "id" => $id
        ]);

    } catch (PDOException $e) {
        // Em caso de erro na consulta, retorna uma mensagem de erro JSON com detalhes de depuração
        echo json_encode([
            "status" => "error", 
            "message" => "Error adding service: " . $e->getMessage(), 
            "sql_error_code" => $e->getCode(), 
            "sql_state" => $e->errorInfo[0]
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