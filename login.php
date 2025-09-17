<?php
$host = 'localhost';
$db_name = '3navalhas_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
    PDO::ATTR_EMULATE_PREPARES   => false, 
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    
    $usuario = $_GET['usuario'] ?? ''; 
    $senha = $_GET['senha'] ?? ''; 
    
    $sql = "SELECT USUARIO_ID as usuarioId, USUARIO_NOME as usuarioNome, USUARIO_EMAIL as usuarioEmail, USUARIO_SENHA as usuarioSenha, USUARIO_CPF as usuarioCpf FROM USUARIO WHERE USUARIO_EMAIL = :usuario";
    $stmt = $pdo->prepare($sql); 
    $stmt->execute(['usuario' => $usuario]); 
    $usuarioEncontrado = $stmt->fetch();
    
    if ($usuarioEncontrado && password_verify($senha, $usuarioEncontrado['usuarioSenha'])) {

        $resposta = [
            [
                'usuarioId' => $usuarioEncontrado['usuarioId'],
                'usuarioNome' => $usuarioEncontrado['usuarioNome'],
                'usuarioEmail' => $usuarioEncontrado['usuarioEmail'],
                'usuarioCpf' => $usuarioEncontrado['usuarioCpf']
            ]
        ];
        header('Content-Type: application/json'); 
        echo json_encode($resposta);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Usuário ou senha inválidos.']);
    }

} catch (\PDOException $e) {
    http_response_code(500); 
    echo json_encode(['success' => false, 'message' => "Erro de conexão: " . $e->getMessage()]); 
    exit;
}
?>