<?php
require 'db_connection.php';

error_log("incluir_produto.php foi acessado via " . $_SERVER['REQUEST_METHOD'], 0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    error_log("Dados POST recebidos: " . print_r($_POST, true), 0);

    // Captura dos dados POST
    $nome = $_POST['PRODUTO_NOME'] ?? null;
    $desc = $_POST['PRODUTO_DESC'] ?? null;
    $preco = $_POST['PRODUTO_PRECO'] ?? null;
    $imagem = $_POST['PRODUTO_IMAGEM'] ?? null;
    $duracao = $_POST['PRODUTO_DURACAO'] ?? null; // NOVO: Captura da duração
    $desconto = $_POST['PRODUTO_DESCONTO'] ?? '0'; // Assumindo default 0 ou outro valor
    $categoria_id = $_POST['CATEGORIA_ID'] ?? '1'; // Assumindo default 1 ou outro valor
    $ativo = $_POST['PRODUTO_ATIVO'] ?? '1'; // Assumindo default 1 (ativo) ou outro valor

    // Verificação básica para campos obrigatórios (incluindo duração, se for obrigatório)
    if (empty($nome) || empty($desc) || empty($preco) || empty($imagem) || empty($duracao)) { // Duração adicionada aqui
        echo json_encode(["status" => "error", "message" => "Dados essenciais do produto estão faltando."]);
        error_log("Erro: Dados essenciais do produto faltando para inserção (nome, descrição, preço, imagem, duração).", 0);
        exit();
    }

    // Preparar a consulta SQL para incluir todos os campos, incluindo PRODUTO_DURACAO
    $stmt = $conn->prepare("INSERT INTO produtos (PRODUTO_NOME, PRODUTO_DESC, PRODUTO_PRECO, PRODUTO_DESCONTO, CATEGORIA_ID, PRODUTO_ATIVO, PRODUTO_IMAGEM, PRODUTO_DURACAO) 
                            VALUES (:nome, :desc, :preco, :desconto, :categoria_id, :ativo, :imagem, :duracao)");
    
    // Bind dos parâmetros
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':desc', $desc);
    $stmt->bindParam(':preco', $preco);
    $stmt->bindParam(':desconto', $desconto);
    $stmt->bindParam(':categoria_id', $categoria_id);
    $stmt->bindParam(':ativo', $ativo);
    $stmt->bindParam(':imagem', $imagem);
    $stmt->bindParam(':duracao', $duracao); // NOVO: Bind da duração

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Produto incluído com sucesso!", "PRODUTO_ID" => $conn->lastInsertId()]);
        error_log("Produto incluído com sucesso! ID: " . $conn->lastInsertId(), 0);
    } else {
        $errorInfo = $stmt->errorInfo();
        echo json_encode(["status" => "error", "message" => "Erro ao incluir produto: " . $errorInfo[2]]);
        error_log("Erro ao incluir produto. SQLSTATE: " . $errorInfo[0] . ", Code: " . $errorInfo[1] . ", Message: " . $errorInfo[2], 0);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método de requisição inválido."]);
    error_log("Método de requisição inválido para incluir_produto.php. Método: " . $_SERVER['REQUEST_METHOD'], 0);
}
?>
