<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

try {
    // Prepara a consulta SQL para selecionar todos os barbeiros,    // juntando com a tabela de unidades para obter o nome da unidade.
    $stmt = $conn->prepare("
        SELECT 
            b.id, 
            b.name, 
            b.specialization, 
            b.image_url, 
            b.unit_id,
            u.name AS unit_name 
        FROM barbers AS b
        LEFT JOIN units AS u ON b.unit_id = u.id
    ");
    
    // Executa a consulta
    $stmt->execute();

    // Busca todos os resultados como um array associativo
    $barbers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retorna os barbeiros em formato JSON
    echo json_encode($barbers);

} catch (PDOException $e) {
    // Em caso de erro na consulta, retorna uma mensagem de erro JSON
    echo json_encode([
        "status" => "error", 
        "message" => "Error fetching barbers: " . $e->getMessage()
    ]);
}
?>