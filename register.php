<?php
// Certifique-se de que este arquivo define a variável $pdo
require 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lê o corpo da requisição POST (onde está o JSON)
    $data = json_decode(file_get_contents("php://input"));

    // Verifica se os campos existem na requisição
    if (!empty($data->USUARIO_EMAIL) && !empty($data->USUARIO_SENHA) && !empty($data->USUARIO_NOME) && !empty($data->USUARIO_CPF)) {
        
        $email = $data->USUARIO_EMAIL;
        $password = $data->USUARIO_SENHA;
        $nome = $data->USUARIO_NOME;
        $cpf = $data->USUARIO_CPF;
        
        // Criptografa a senha antes de armazenar no banco de dados
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Prepara a query de inserção para a tabela USUARIO
        $sql = "INSERT INTO USUARIO (USUARIO_NOME, USUARIO_EMAIL, USUARIO_SENHA, USUARIO_CPF) VALUES (?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);

        try {
            // Executa a query com os valores
            $stmt->execute([$nome, $email, $hashed_password, $cpf]);
            echo json_encode(['success' => true, 'message' => 'Usuário cadastrado com sucesso!']);
        } catch (PDOException $e) {
            // Se o e-mail já existir (violação de restrição UNIQUE), retorna erro
            if ($e->getCode() == 23000) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Este e-mail ou CPF já está em uso.']);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Erro interno do servidor: ' . $e->getMessage()]);
            }
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Dados incompletos. Por favor, preencha todos os campos.']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido. Use POST.']);
}
?>