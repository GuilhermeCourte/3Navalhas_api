<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se o ID da unidade foi fornecido na URL (método GET)
if (isset($_GET['id'])) {
    
    $unit_id = $_GET['id'];
    
    try {
        // Prepara a consulta SQL para selecionar uma unidade específica pelo ID
        $stmt = $conn->prepare("SELECT id, name, city_state, address_cep, image_url FROM units WHERE id = :id");
        
        // Associa o valor do ID
        $stmt->bindParam(':id', $unit_id);
        
        // Executa a consulta
        $stmt->execute();
        
        // Busca o resultado (apenas uma linha)
        $unit = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Retorna a unidade (ou false/null se não encontrada) em formato JSON
        echo json_encode($unit);

    } catch (PDOException $e) {
        // Em caso de erro na consulta, retorna uma mensagem de erro JSON
        echo json_encode([
            "status" => "error", 
            "message" => "Error fetching unit: " . $e->getMessage()
        ]);
    }

} else {
    // Retorna erro se o ID não foi fornecido
    echo json_encode([
        "status" => "error", 
        "message" => "Unit ID not provided."
    ]);
}
?>