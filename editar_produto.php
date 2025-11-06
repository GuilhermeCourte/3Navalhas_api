<?php
require 'db_connection.php';

error_log("editar_produto.php foi acessado via " . $_SERVER['REQUEST_METHOD'], 0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    error_log("Dados POST recebidos para edição: " . print_r($_POST, true), 0);

    // Captura dos dados POST
    $id = $_POST['PRODUTO_ID'] ?? null;
    $nome = $_POST['PRODUTO_NOME'] ?? null;
    $desc = $_POST['PRODUTO_DESC'] ?? null;
    $preco = $_POST['PRODUTO_PRECO'] ?? null;
    $imagem = $_POST['PRODUTO_IMAGEM'] ?? null;
    $duracao = $_POST['PRODUTO_DURACAO'] ?? null; // NOVO: Captura da duração
    $desconto = $_POST['PRODUTO_DESCONTO'] ?? null; 
    $categoria_id = $_POST['CATEGORIA_ID'] ?? null; 
    $ativo = $_POST['PRODUTO_ATIVO'] ?? null; 

    // Validação básica
    if (empty($id)) {
        echo json_encode(["status" => "error", "message" => "ID do produto é obrigatório para atualização."]);
        error_log("Erro: ID do produto faltando para edição.", 0);
        exit();
    }
    
    // Construir a parte SET da query dinamicamente para atualizar apenas os campos fornecidos
    $set_clauses = [];
    $params = [':id' => $id];

    if ($nome !== null) { $set_clauses[] = "PRODUTO_NOME = :nome"; $params[':nome'] = $nome; }
    if ($desc !== null) { $set_clauses[] = "PRODUTO_DESC = :desc"; $params[':desc'] = $desc; }
    if ($preco !== null) { $set_clauses[] = "PRODUTO_PRECO = :preco"; $params[':preco'] = $preco; }
    if ($imagem !== null) { $set_clauses[] = "PRODUTO_IMAGEM = :imagem"; $params[':imagem'] = $imagem; }
    if ($duracao !== null) { $set_clauses[] = "PRODUTO_DURACAO = :duracao"; $params[':duracao'] = $duracao; } // NOVO: Duração adicionada aqui
    if ($desconto !== null) { $set_clauses[] = "PRODUTO_DESCONTO = :desconto"; $params[':desconto'] = $desconto; }
    if ($categoria_id !== null) { $set_clauses[] = "CATEGORIA_ID = :categoria_id"; $params[':categoria_id'] = $categoria_id; }
    if ($ativo !== null) { $set_clauses[] = "PRODUTO_ATIVO = :ativo"; $params[':ativo'] = $ativo; }

    if (empty($set_clauses)) {
        echo json_encode(["status" => "error", "message" => "Nenhum campo para atualizar foi fornecido."]);
        error_log("Erro: Nenhuma cláusula SET para edição do produto " . $id, 0);
        exit();
    }

    $sql = "UPDATE produtos SET " . implode(', ', $set_clauses) . " WHERE PRODUTO_ID = :id";
    $stmt = $conn->prepare($sql);

    // Bind dos parâmetros
    foreach ($params as $key => &$val) { // Usar & para passar por referência
        $stmt->bindParam($key, $val);
    }

    if ($stmt->execute()) {
        if ($stmt->rowCount() > 0) {
            echo json_encode(["status" => "success", "message" => "Produto atualizado com sucesso!"]);
            error_log("Produto ID " . $id . " atualizado com sucesso!", 0);
        } else {
            echo json_encode(["status" => "success", "message" => "Nenhum produto foi atualizado (ID não encontrado ou sem alterações)."]);
            error_log("Nenhum produto foi atualizado para o ID " . $id . " (ID não encontrado ou sem alterações).", 0);
        }
    } else {
        $errorInfo = $stmt->errorInfo();
        echo json_encode(["status" => "error", "message" => "Erro ao atualizar produto: " . $errorInfo[2]]);
        error_log("Erro ao atualizar produto ID " . $id . ". SQLSTATE: " . $errorInfo[0] . ", Code: " . $errorInfo[1] . ", Message: " . $errorInfo[2], 0);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método de requisição inválido."]);
    error_log("Método de requisição inválido para editar_produto.php. Método: " . $_SERVER['REQUEST_METHOD'], 0);
}
?>
