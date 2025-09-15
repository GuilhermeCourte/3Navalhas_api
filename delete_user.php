<?php
// Inclui o arquivo de conexão
require 'db.php';

// Adicione as variáveis de conexão se elas não estiverem em db.php
// $host = '...';
// $db = '...';
// $user = '...';
// $pass = '...';
// $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
// $pdo = new PDO($dsn, $user, $pass, $options);

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['id'])) {
    
    $id = $_GET['id'];

    if (!filter_var($id, FILTER_VALIDATE_INT)) {
        http_response_code(400); 
        echo json_encode(['success' => false, 'message' => 'ID de usuário inválido.']);
        exit();
    }

    try {
        // A query agora usa o nome da tabela e do campo corretos
        $sql = "DELETE FROM USUARIO WHERE USUARIO_ID = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Usuário deletado com sucesso.']);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Usuário não encontrado.']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erro ao deletar usuário: ' . $e->getMessage()]);
    }

} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID do usuário não fornecido.']);
}
?>