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

try {
    // A consulta agora usa o nome da tabela e dos campos corretos
    $sql = "SELECT USUARIO_ID, USUARIO_NOME, USUARIO_EMAIL, USUARIO_CPF FROM USUARIO";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Retorna a lista de usuários em um JSON de sucesso
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'users' => $users]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao consultar usuários: ' . $e->getMessage()]);
}
?>