<?php
$host = 'localhost';
$db_name = '3navalhas_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Define o DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset"; // Corrigido aqui
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
    PDO::ATTR_EMULATE_PREPARES   => false, 
];

try {
    // Cria o objeto PDO para a conexão
    $pdo = new PDO($dsn, $username, $password, $options); // Corrigido aqui
    
    // Pega os dados de usuário e senha da URL (método GET)
    $usuario = $_GET['usuario'] ?? ''; 
    $senha = $_GET['senha'] ?? ''; 
    
    // Altere a query: selecione o USUARIO_SENHA para verificar
    $sql = "SELECT USUARIO_ID as usuarioId, USUARIO_NOME as usuarioNome, USUARIO_EMAIL as usuarioEmail, USUARIO_SENHA as usuarioSenha, USUARIO_CPF as usuarioCpf FROM USUARIO WHERE USUARIO_EMAIL = :usuario";
    $stmt = $pdo->prepare($sql); 
    $stmt->execute(['usuario' => $usuario]); 
    $usuarioEncontrado = $stmt->fetch();
    
    // VERIFICAÇÃO COM password_verify()
    if ($usuarioEncontrado && password_verify($senha, $usuarioEncontrado['usuarioSenha'])) {
        // Se a senha for correta, retorna os dados do usuário
        // Cria um array temporário para remover o campo de senha antes de enviar a resposta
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
        // Se a senha estiver incorreta ou o usuário não for encontrado
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Usuário ou senha inválidos.']);
    }

} catch (\PDOException $e) {
    // Em caso de erro, retorna uma mensagem detalhada
    http_response_code(500); 
    echo json_encode(['success' => false, 'message' => "Erro de conexão: " . $e->getMessage()]); 
    exit;
}
?>