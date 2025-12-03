<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Coleta os dados do POST
    $name = $_POST['name'] ?? '';
    $city_state = $_POST['city_state'] ?? '';
    $address_cep = $_POST['address_cep'] ?? '';
    $image_url = $_POST['image_url'] ?? null;

    // Validação básica: verifica se os campos obrigatórios estão preenchidos
    if (empty($name) || empty($city_state) || empty($address_cep)) {
        echo json_encode([
            "status" => "error", 
            "message" => "Missing required fields (Name, City/State, or Address/CEP)."
        ]);
        exit();
    }

    try {
        // Gera um ID único para a nova unidade
        $id = uniqid();

        // Prepara a consulta SQL para inserir uma nova unidade com o ID
        $stmt = $conn->prepare("INSERT INTO units (id, name, city_state, address_cep, image_url) VALUES (:id, :name, :city_state, :address_cep, :image_url)");
        
        // Binda os parâmetros, incluindo o novo ID
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':city_state', $city_state);
        $stmt->bindParam(':address_cep', $address_cep);
        $stmt->bindParam(':image_url', $image_url);
        
        // Executa a consulta
        $stmt->execute();
        
        // Retorna sucesso e o ID gerado
        echo json_encode([
            "status" => "success", 
            "message" => "Unit added successfully.", 
            "id" => $id // Retorna o ID que foi gerado
        ]);

    } catch (PDOException $e) {
        // Em caso de erro na consulta, retorna uma mensagem de erro JSON
        echo json_encode([
            "status" => "error", 
            "message" => "Error adding unit: " . $e->getMessage()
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