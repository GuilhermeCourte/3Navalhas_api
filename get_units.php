<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

try {
    // Prepara a consulta SQL para selecionar todas as unidades
    // Certifique-se de que o nome da sua tabela e colunas correspondem ao seu banco de dados
    $stmt = $conn->prepare("SELECT id, name, city_state, address_cep, image_url FROM units");
    
    // Executa a consulta
    $stmt->execute();

    // Busca todos os resultados como um array associativo
    $units = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retorna as unidades em formato JSON
    echo json_encode($units);

} catch (PDOException $e) {
    // Em caso de erro na consulta, retorna uma mensagem de erro JSON
    echo json_encode([
        "status" => "error", 
        "message" => "Error fetching units: " . $e->getMessage()
    ]);
}
?>