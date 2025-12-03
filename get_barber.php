<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se o ID do barbeiro foi fornecido na URL (método GET)
if (isset($_GET['id'])) {
    
    $barber_id = $_GET['id'];
    
    try {
        // Prepara a consulta SQL para selecionar um barbeiro específico pelo ID
        $stmt = $conn->prepare("SELECT id, name, specialization, image_url, unit_id FROM barbers WHERE id = :id");
        
        // Associa o valor do ID para execução segura
        $stmt->bindParam(':id', $barber_id);
        
        // Executa a consulta
        $stmt->execute();
        
        // Busca o resultado (apenas uma linha)
        $barber = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Retorna o barbeiro (ou false/null se não encontrado) em formato JSON
        echo json_encode($barber);

    } catch (PDOException $e) {
        // Em caso de erro na consulta, retorna uma mensagem de erro JSON
        echo json_encode([
            "status" => "error", 
            "message" => "Error fetching barber: " . $e->getMessage()
        ]);
    }

} else {
    // Retorna erro se o ID não foi fornecido
    echo json_encode([
        "status" => "error", 
        "message" => "Barber ID not provided."
    ]);
}
?>