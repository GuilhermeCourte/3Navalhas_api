<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db_connection.php';

// Verifica se a requisição foi feita via método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Coleta os dados recebidos via POST, incluindo o ID
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $city_state = $_POST['city_state'] ?? '';
    $address_cep = $_POST['address_cep'] ?? '';
    $image_url = $_POST['image_url'] ?? null;

    // Validação básica: verifica se os campos obrigatórios e o ID estão preenchidos
    if (empty($id) || empty($name) || empty($city_state) || empty($address_cep)) {
        echo json_encode([
            "status" => "error", 
            "message" => "Missing required fields or invalid values for update (ID, Name, City/State, or Address/CEP)."
        ]);
        exit();
    }

    try {
        // Prepara a consulta SQL para atualizar a unidade baseada no ID
        $stmt = $conn->prepare("UPDATE units SET 
            name = :name, 
            city_state = :city_state, 
            address_cep = :address_cep, 
            image_url = :image_url 
            WHERE id = :id"
        );
        
        // Binda os parâmetros para execução segura
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':city_state', $city_state);
        $stmt->bindParam(':address_cep', $address_cep);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':id', $id); // ID usado na cláusula WHERE
        
        // Executa a consulta
        $stmt->execute();

        // Verifica se alguma linha foi afetada (se o registro foi atualizado)
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "status" => "success", 
                "message" => "Unit updated successfully."
            ]);
        } else {
            // Ocorre se o ID não existe ou se os dados enviados são idênticos aos existentes
            echo json_encode([
                "status" => "error", 
                "message" => "Unit not found or no changes made."
            ]);
        }

    } catch (PDOException $e) {
        // Em caso de erro do PDO/Banco de Dados
        echo json_encode([
            "status" => "error", 
            "message" => "Error updating unit: " . $e->getMessage()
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