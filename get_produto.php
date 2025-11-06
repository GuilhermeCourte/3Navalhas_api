<?php
require 'db_connection.php';

error_log("get_produto.php foi acessado via " . $_SERVER['REQUEST_METHOD'], 0);

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['PRODUTO_ID'])) {
    $id = $_GET['PRODUTO_ID'];
    error_log("Tentando buscar produto com ID: " . $id, 0);

    $stmt = $conn->prepare("SELECT PRODUTO_ID, PRODUTO_NOME, PRODUTO_DESC, PRODUTO_PRECO, PRODUTO_DESCONTO, CATEGORIA_ID, PRODUTO_ATIVO, PRODUTO_IMAGEM, PRODUTO_DURACAO FROM produtos WHERE PRODUTO_ID = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produto) {
        echo json_encode($produto);
        error_log("Produto ID " . $id . " encontrado e retornado.", 0);
    } else {
        echo json_encode(["status" => "error", "message" => "Produto não encontrado."]);
        error_log("Erro: Produto ID " . $id . " não encontrado.", 0);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método de requisição inválido ou PRODUTO_ID não fornecido."]);
    error_log("Método de requisição inválido ou PRODUTO_ID não fornecido para get_produto.php. Método: " . $_SERVER['REQUEST_METHOD'] . ", GET: " . print_r($_GET, true), 0);
}
?>
