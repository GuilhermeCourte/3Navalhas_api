<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['id'])) {
    
    $id = $_GET['id'];

    if (!filter_var($id, FILTER_VALIDATE_INT)) {
        http_response_code(400); 
        echo json_encode(['success' => false, 'message' => 'ID de usuário inválido.']);
        exit();
    }

    try {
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