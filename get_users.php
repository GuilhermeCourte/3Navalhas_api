<?php
require 'db.php';

try {
    $sql = "SELECT USUARIO_ID, USUARIO_NOME, USUARIO_EMAIL, USUARIO_CPF FROM USUARIO";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'users' => $users]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao consultar usuários: ' . $e->getMessage()]);
}
?>