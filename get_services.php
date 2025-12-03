<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

try {
    // Prepara a consulta SQL para selecionar todos os serviços
    // Certifique-se de que o nome da sua tabela e colunas correspondem ao seu banco de dados
    $stmt = $conn->prepare("SELECT id, name, description, price, duration, image_url FROM services");

    // Executa a consulta
    $stmt->execute();

    // Busca todos os resultados como um array associativo
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retorna os serviços em formato JSON
    echo json_encode($services);

} catch (PDOException $e) {
    // Em caso de erro na consulta, retorna uma mensagem de erro JSON
    echo json_encode([
        "status" => "error",
        "message" => "Error fetching services: " . $e->getMessage()
    ]);
}
?>