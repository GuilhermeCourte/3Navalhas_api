<?php
require 'db_connection.php';

$stmt = $conn->prepare("SELECT PRODUTO_ID, PRODUTO_NOME, PRODUTO_DESC, PRODUTO_PRECO, PRODUTO_DESCONTO, CATEGORIA_ID, PRODUTO_ATIVO, PRODUTO_IMAGEM, PRODUTO_DURACAO FROM produtos WHERE PRODUTO_ATIVO = 1"); // NOVO: PRODUTO_DURACAO adicionado à seleção
$stmt->execute();

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($produtos);
?>
