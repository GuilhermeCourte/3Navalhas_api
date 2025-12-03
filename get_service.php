<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se o ID do serviço foi fornecido na URL (método GET)
if (isset($_GET['id'])) {
    $service_id = $_GET['id'];

    try {
        // Prepara a consulta SQL para selecionar um serviço específico pelo ID
        // Utiliza um placeholder (:id) para segurança
        $stmt = $conn->prepare("SELECT id, name, description, price, duration, image_url FROM services WHERE id = :id");
        
        // Associa o valor do ID
        $stmt->bindParam(':id', $service_id);
        
        // Executa a consulta
        $stmt->execute();
        
        // Busca o resultado (apenas uma linha)
        $service = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Retorna o serviço (ou false se não encontrado) em formato JSON
        echo json_encode($service);

    } catch (PDOException $e) {
        // Em caso de erro na consulta, retorna uma mensagem de erro JSON
        echo json_encode([
            "status" => "error",
            "message" => "Error fetching service: " . $e->getMessage()
        ]);
    }

} else {
    // Retorna erro se o ID não foi fornecido
    echo json_encode([
        "status" => "error",
        "message" => "Service ID not provided."
    ]);
}
?>